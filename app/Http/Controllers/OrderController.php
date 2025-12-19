<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class OrderController extends Controller
{
    public function store(Request $request)
    {
        // 1) Validación base (no confiamos en front)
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

        // 2) Limpieza: eliminamos filas vacías (product_id vacío)
        $rawItems = collect($validated['items'] ?? []);

        $items = $rawItems
            ->filter(fn ($row) => !empty($row['product_id']))
            ->map(function ($row) {
                return [
                    'product_id' => (int) $row['product_id'],
                    'quantity'   => (int) ($row['quantity'] ?? 1),
                ];
            })
            ->values();

        if ($items->isEmpty()) {
            return back()
                ->withErrors(['items' => 'Debes seleccionar al menos 1 producto.'])
                ->withInput();
        }

        // 3) Opcional pero recomendado: agrupar repetidos (si eligieron el mismo producto 2 veces)
        $items = $items
            ->groupBy('product_id')
            ->map(fn ($rows, $productId) => [
                'product_id' => (int) $productId,
                'quantity'   => (int) $rows->sum('quantity'),
            ])
            ->values();

        // 4) Obtener tenant_id (ajusta esto a tu app)
        // Opción A: desde el usuario
        $tenantId = auth()->user()->tenant_id ?? null;

        // Si usas un helper tipo tenant()->id, cámbialo aquí
        if (!$tenantId) {
            abort(403, 'Tenant no detectado.');
        }

        // 5) Transacción + cálculos reales
        $order = DB::transaction(function () use ($validated, $items, $tenantId) {

            // Creamos la orden primero (estado inicial)
            $order = Order::create([
                'tenant_id'     => $tenantId,
                'user_id'       => auth()->id(),
                'customer_name' => $validated['customer_name'] ?? null,
                'notes'         => $validated['notes'] ?? null,
                'status'        => 'pending', // pending | preparing | ready | delivered | cancelled
                'total'         => 0, // se calcula abajo
            ]);

            $total = 0;

            foreach ($items as $item) {
                // IMPORTANTE: aseguramos tenant y (opcional) lock para stock/concurrencia
                $productQuery = Product::query()
                    ->where('tenant_id', $tenantId)
                    ->where('id', $item['product_id']);

                // ✅ Si vas a manejar stock REAL, descomenta lockForUpdate()
                // $productQuery->lockForUpdate();

                $product = $productQuery->first();

                if (!$product) {
                    // Producto no pertenece a este tenant (o no existe)
                    throw new \RuntimeException('Producto inválido para este negocio.');
                }

                $qty = (int) $item['quantity'];

                // ✅ Si tienes stock, valida aquí (opcional)
                // if (!is_null($product->stock) && $product->stock < $qty) {
                //     throw new \RuntimeException("Stock insuficiente para {$product->name}.");
                // }

                $unitPrice = (int) $product->price; // precio actual del producto
                $lineTotal = $unitPrice * $qty;

                $total += $lineTotal;

                // Snapshot: nombre y precio guardado en el item
                OrderItem::create([
                    'tenant_id'    => $tenantId,     // recomendado si estás multitenant
                    'order_id'     => $order->id,
                    'product_id'   => $product->id,
                    'product_name' => $product->name,
                    'unit_price'   => $unitPrice,
                    'quantity'     => $qty,
                    'line_total'   => $lineTotal,
                ]);

                // ✅ Si stock existe, descontar (opcional)
                // if (!is_null($product->stock)) {
                //     $product->decrement('stock', $qty);
                // }
            }

            $order->update(['total' => $total]);

            return $order;
        });

        return redirect()
            ->route('orders.index')
            ->with('status', "Comanda #{$order->id} creada ✅");
    }
}
