<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    protected function tenantId(): int
    {
        return auth()->user()->tenant_id;
    }

    protected function ensureProductBelongsToTenant(Product $product): void
    {
        if ($product->tenant_id !== $this->tenantId()) {
            abort(403, 'No tienes permiso para ver este producto.');
        }
    }

    public function index()
    {
        $products = Product::with('category')
            ->where('tenant_id', $this->tenantId())
            ->orderBy('name')
            ->paginate(15);

        return view('admin.products.index', compact('products'));
    }

    public function create()
    {
        $categories = Category::where('tenant_id', $this->tenantId())
            ->orderBy('sort_order')
            ->orderBy('name')
            ->get();

        return view('admin.products.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $tenantId = $this->tenantId();

        $data = $request->validate([
            'name'        => ['required', 'string', 'max:255'],
            'sku'         => ['nullable', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'price'       => ['required', 'integer', 'min:0'],
            'track_stock' => ['nullable', 'boolean'],
            'stock'       => ['nullable', 'integer', 'min:0'],
            'category_id' => ['nullable', 'exists:categories,id'],
            'is_active'   => ['nullable', 'boolean'],
        ]);

        $data['tenant_id']   = $tenantId;
        $data['track_stock'] = $request->boolean('track_stock');
        $data['is_active']   = $request->boolean('is_active');

        if (! empty($data['category_id'])) {
            $categoryBelongsToTenant = Category::where('tenant_id', $tenantId)
                ->where('id', $data['category_id'])
                ->exists();

            if (! $categoryBelongsToTenant) {
                abort(422, 'La categoría seleccionada no es válida.');
            }
        }

        Product::create($data);

        return redirect()
            ->route('admin.products.index')
            ->with('status', 'Producto creado correctamente.');
    }

    public function edit(Product $product)
    {
        $this->ensureProductBelongsToTenant($product);

        $categories = Category::where('tenant_id', $this->tenantId())
            ->orderBy('sort_order')
            ->orderBy('name')
            ->get();

        return view('admin.products.edit', compact('product', 'categories'));
    }

    public function update(Request $request, Product $product)
    {
        $this->ensureProductBelongsToTenant($product);

        $tenantId = $this->tenantId();

        $data = $request->validate([
            'name'        => ['required', 'string', 'max:255'],
            'sku'         => ['nullable', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'price'       => ['required', 'integer', 'min:0'],
            'track_stock' => ['nullable', 'boolean'],
            'stock'       => ['nullable', 'integer', 'min:0'],
            'category_id' => ['nullable', 'exists:categories,id'],
            'is_active'   => ['nullable', 'boolean'],
        ]);

        $data['track_stock'] = $request->boolean('track_stock');
        $data['is_active']   = $request->boolean('is_active');

        if (! empty($data['category_id'])) {
            $categoryBelongsToTenant = Category::where('tenant_id', $tenantId)
                ->where('id', $data['category_id'])
                ->exists();

            if (! $categoryBelongsToTenant) {
                abort(422, 'La categoría seleccionada no es válida.');
            }
        }

        $product->update($data);

        return redirect()
            ->route('admin.products.index')
            ->with('status', 'Producto actualizado correctamente.');
    }

    public function destroy(Product $product)
    {
        $this->ensureProductBelongsToTenant($product);

        $product->delete();

        return redirect()
            ->route('admin.products.index')
            ->with('status', 'Producto eliminado correctamente.');
    }
}
