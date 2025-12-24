<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class OrderController extends Controller
{
    private function tenantId(): int
    {
        $tenantId = auth()->user()->tenant_id ?? null;
        if (!$tenantId) abort(403, 'Tenant no detectado.');
        return (int) $tenantId;
    }

    public function index(Request $request)
{
    $tenantId = $this->tenantId();

    $q      = trim((string) $request->get('q', ''));
    $status = (string) $request->get('status', '');

    $orders = Order::query()
        ->where('tenant_id', $tenantId)
        ->when($status !== '', function ($query) use ($status) {
            $query->where('status', $status);
        })
        ->when($q !== '', function ($query) use ($q) {
            $query->where(function ($qq) use ($q) {
                // buscar por ID si viene número
                if (ctype_digit($q)) {
                    $qq->orWhere('id', (int) $q);
                }

                $qq->orWhere('customer_name', 'like', "%{$q}%")
                   ->orWhere('notes', 'like', "%{$q}%");
            });
        })
        ->latest()
        ->with('items')
        ->paginate(20)
        ->withQueryString(); // mantiene filtros al paginar

    $statusOptions = [
        ''           => 'Todos',
        'pending'    => 'Pendiente',
        'preparing'  => 'Preparando',
        'ready'      => 'Listo',
        'delivered'  => 'Entregado',
        'cancelled'  => 'Cancelado',
    ];

    return view('orders.index', compact('orders', 'statusOptions', 'q', 'status'));
}


    public function create()
    {
        $tenantId = $this->tenantId();

        $products = Product::query()
            ->where('tenant_id', $tenantId)
            ->where('is_active', true)
            ->orderBy('name')
            ->get();

        return view('orders.create', compact('products'));
    }

    public function store(Request $request)
    {
        $tenantId = $this->tenantId();

        $validated = $request->validate([
            'customer_name' => ['nullable', 'string', 'max:255'],
            'notes'         => ['nullable', 'string', 'max:500'],

            'items' => ['required', 'array', 'min:1'],
            'items.*.product_id' => ['nullable', 'integer', 'exists:products,id'],
            'items.*.quantity'   => ['nullable', 'integer', 'min:1', 'max:999'],
        ], [
            'items.required' => 'Debes agregar al menos un producto.',
            'items.min'      => 'Debes agregar al menos un producto.',
        ]);

        // Limpieza filas vacías
        $items = collect($validated['items'] ?? [])
            ->filter(fn ($row) => !empty($row['product_id']))
            ->map(fn ($row) => [
                'product_id' => (int) $row['product_id'],
                'quantity'   => (int) ($row['quantity'] ?? 1),
            ])
            ->values();

        if ($items->isEmpty()) {
            return back()
                ->withErrors(['items' => 'Debes seleccionar al menos 1 producto.'])
                ->withInput();
        }

        // Agrupar repetidos (mismo producto varias filas)
        $items = $items->groupBy('product_id')
            ->map(fn ($rows, $productId) => [
                'product_id' => (int) $productId,
                'quantity'   => (int) $rows->sum('quantity'),
            ])
            ->values();

        $order = DB::transaction(function () use ($validated, $items, $tenantId) {

            // Traer todos los productos en 1 query y verificar tenant
            $productIds = $items->pluck('product_id')->all();

            $products = Product::query()
                ->where('tenant_id', $tenantId)
                ->whereIn('id', $productIds)
                ->get()
                ->keyBy('id');

            // Si falta alguno, alguien intentó colar un product_id de otro tenant
            if ($products->count() !== count($productIds)) {
                abort(403, 'Producto inválido para este negocio.');
            }

            $order = Order::create([
                'tenant_id'     => $tenantId,
                'created_by'    => auth()->id(),
                'customer_name' => $validated['customer_name'] ?? null,
                'notes'         => $validated['notes'] ?? null,
                'status'        => 'pending',
                'items_count'   => 0,
                'subtotal'      => 0,
                'total'         => 0,
            ]);

            $itemsCount = 0;
            $subtotal   = 0;

            foreach ($items as $row) {
                $product = $products[$row['product_id']];
                $qty     = (int) $row['quantity'];

                $unitPrice = (int) $product->price;
                $lineTotal = $unitPrice * $qty;

                $itemsCount += $qty;
                $subtotal   += $lineTotal;

                OrderItem::create([
                    'order_id'     => $order->id,
                    'product_id'   => $product->id,
                    'product_name' => $product->name,
                    'unit_price'   => $unitPrice,
                    'quantity'     => $qty,
                    'line_total'   => $lineTotal,
                ]);
            }

            // Si después agregas delivery/propina/impuestos, total puede diferir de subtotal
            $order->update([
                'items_count' => $itemsCount,
                'subtotal'    => $subtotal,
                'total'       => $subtotal,
            ]);

            return $order;
        });

        return redirect()
            ->route('orders.index')
            ->with('status', "Comanda #{$order->id} creada ✅");
    }

    public function updateStatus(Request $request, Order $order)
    {
        $tenantId = $this->tenantId();

        if ((int) $order->tenant_id !== $tenantId) {
            abort(403, 'Orden no pertenece a este negocio.');
        }

        $data = $request->validate([
            'status' => ['required', 'in:pending,preparing,ready,delivered,cancelled'],
        ]);

        $order->update(['status' => $data['status']]);

        return back()->with('status', "Estado actualizado a {$data['status']} ✅");
    }

    public function kitchen()
    {
        $tenantId = $this->tenantId();

        $orders = Order::query()
            ->where('tenant_id', $tenantId)
            ->whereIn('status', ['pending', 'preparing', 'ready'])
            ->latest()
            ->with('items')
            ->get();

        return view('orders.kitchen', compact('orders'));
    }
}
