<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Editar producto
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">

                    <form method="POST" action="{{ route('admin.products.update', $product) }}">
                        @csrf
                        @method('PUT')

                        {{-- Nombre --}}
                        <div class="mb-4">
                            <label class="block text-sm font-medium text-gray-700">Nombre</label>
                            <input
                                type="text"
                                name="name"
                                value="{{ old('name', $product->name) }}"
                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm"
                                required
                            >
                            @error('name')
                                <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        {{-- SKU --}}
                        <div class="mb-4">
                            <label class="block text-sm font-medium text-gray-700">SKU (opcional)</label>
                            <input
                                type="text"
                                name="sku"
                                value={{ old('sku', $product->sku) }}
                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm"
                            >
                            @error('sku')
                                <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        {{-- Categoría --}}
                        <div class="mb-4">
                            <label class="block text-sm font-medium text-gray-700">Categoría</label>
                            <select
                                name="category_id"
                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm"
                            >
                                <option value="">Sin categoría</option>
                                @foreach ($categories as $category)
                                    <option value="{{ $category->id }}"
                                        @selected(old('category_id', $product->category_id) == $category->id)
                                    >
                                        {{ $category->name }}
                                    </option>
                                @endforeach
                            </select>
                            @error('category_id')
                                <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        {{-- Descripción --}}
                        <div class="mb-4">
                            <label class="block text-sm font-medium text-gray-700">Descripción</label>
                            <textarea
                                name="description"
                                rows="3"
                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm"
                            >{{ old('description', $product->description) }}</textarea>
                            @error('description')
                                <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        {{-- Precio --}}
                        <div class="mb-4">
                            <label class="block text-sm font-medium text-gray-700">Precio (entero)</label>
                            <input
                                type="number"
                                name="price"
                                value="{{ old('price', $product->price) }}"
                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm"
                                min="0"
                                required
                            >
                            @error('price')
                                <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        {{-- Flags --}}
                        <div class="mb-4 flex items-center gap-4">
                            <label class="inline-flex items-center">
                                <input
                                    type="checkbox"
                                    name="track_stock"
                                    value="1"
                                    class="rounded border-gray-300"
                                    @checked(old('track_stock', $product->track_stock))
                                >
                                <span class="ml-2 text-sm text-gray-700">Controlar stock</span>
                            </label>

                            <label class="inline-flex items-center">
                                <input
                                    type="checkbox"
                                    name="is_active"
                                    value="1"
                                    class="rounded border-gray-300"
                                    @checked(old('is_active', $product->is_active))
                                >
                                <span class="ml-2 text-sm text-gray-700">Producto activo</span>
                            </label>
                        </div>

                        {{-- Stock --}}
                        <div
                            class="mb-4"
                            id="stock-wrapper"
                            style="{{ old('track_stock', $product->track_stock) ? '' : 'display:none;' }}"
                        >
                            <label class="block text-sm font-medium text-gray-700">Stock</label>
                            <input
                                type="number"
                                name="stock"
                                value="{{ old('stock', $product->stock) }}"
                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm"
                                min="0"
                            >
                            @error('stock')
                                <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        {{-- Botones --}}
                        <div class="flex justify-end gap-3">
                            <a
                                href="{{ route('admin.products.index') }}"
                                class="inline-flex items-center px-4 py-2 border border-gray-300 rounded-md
                                       text-xs font-semibold text-gray-700 uppercase tracking-widest hover:bg-gray-50"
                            >
                                Cancelar
                            </a>

                            <button
                                type="submit"
                                class="inline-flex items-center px-4 py-2 bg-indigo-600 border border-transparent
                                       rounded-md font-semibold text-xs text-white uppercase tracking-widest
                                       hover:bg-indigo-700"
                            >
                                Actualizar
                            </button>
                        </div>
                    </form>

                    <script>
                        document.addEventListener('DOMContentLoaded', () => {
                            const trackStock = document.querySelector('input[name="track_stock"]');
                            const stockWrapper = document.getElementById('stock-wrapper');

                            if (trackStock && stockWrapper) {
                                trackStock.addEventListener('change', () => {
                                    stockWrapper.style.display = trackStock.checked ? '' : 'none';
                                });
                            }
                        });
                    </script>

                </div>
            </div>
        </div>
    </div>
</x-app-layout>
