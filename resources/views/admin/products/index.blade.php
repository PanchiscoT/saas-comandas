<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Productos
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-6xl mx-auto sm:px-6 lg:px-8">

            {{-- Mensaje de éxito --}}
            @if (session('status'))
                <div class="mb-4 rounded-md bg-green-100 p-3 text-sm text-green-800">
                    {{ session('status') }}
                </div>
            @endif

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-4 text-gray-900">

                    {{-- Título + BOTÓN AGREGAR PRODUCTO SIEMPRE VISIBLE --}}
                    <div class="flex justify-between items-center mb-4">
                        <h3 class="text-lg font-semibold text-gray-900">
                            Lista de productos
                        </h3>

                        <a href="{{ route('admin.products.create') }}"
   style="background: #ff9800; color: #000; padding: 10px 16px; border: 2px solid #000; border-radius: 6px; font-weight: bold; font-size: 14px; text-transform: uppercase; text-decoration: none;">
    🟧 AGREGAR PRODUCTO
</a>

                    </div>

                    {{-- Si no hay productos --}}
                    @if ($products->isEmpty())
                        <div class="flex flex-col items-start gap-2">
                            <p class="text-gray-500">No hay productos creados aún.</p>

                            <a href="{{ route('admin.products.create') }}"
   style="background: #ff9800; color: #000; padding: 8px 14px; border: 2px solid #000; border-radius: 6px; font-weight: bold; font-size: 12px; text-transform: uppercase; text-decoration: none;">
    🟧 CREAR PRIMER PRODUCTO
</a>
                        </div>
                    @else
                        <div class="overflow-x-auto">
                            <table class="min-w-full text-sm">
                                <thead>
                                    <tr class="border-b bg-gray-50">
                                        <th class="px-3 py-2 text-left">Nombre</th>
                                        <th class="px-3 py-2 text-left">Categoría</th>
                                        <th class="px-3 py-2 text-right">Precio</th>
                                        <th class="px-3 py-2 text-center">Activo</th>
                                        <th class="px-3 py-2 text-right">Acciones</th>
                                    </tr>
                                </thead>

                                <tbody>
                                    @foreach ($products as $product)
                                        <tr class="border-b hover:bg-gray-50">
                                            <td class="px-3 py-2">
                                                <div class="font-medium text-gray-900">
                                                    {{ $product->name }}
                                                </div>

                                                @if ($product->sku)
                                                    <div class="text-xs text-gray-500">
                                                        SKU: {{ $product->sku }}
                                                    </div>
                                                @endif
                                            </td>

                                            <td class="px-3 py-2">
                                                {{ $product->category?->name ?? '-' }}
                                            </td>

                                            <td class="px-3 py-2 text-right">
                                                ${{ number_format($product->price, 0, ',', '.') }}
                                            </td>

                                            <td class="px-3 py-2 text-center">
                                                @if ($product->is_active)
                                                    <span class="inline-flex px-2 py-1 text-xs rounded-full bg-green-100 text-green-700">
                                                        Activo
                                                    </span>
                                                @else
                                                    <span class="inline-flex px-2 py-1 text-xs rounded-full bg-gray-200 text-gray-600">
                                                        Inactivo
                                                    </span>
                                                @endif
                                            </td>

                                            <td class="px-3 py-2 text-right space-x-3">
                                                <a href="{{ route('admin.products.edit', $product) }}"
                                                   class="text-indigo-600 hover:underline text-xs">
                                                    Editar
                                                </a>

                                                <form action="{{ route('admin.products.destroy', $product) }}"
                                                      method="POST"
                                                      class="inline-block"
                                                      onsubmit="return confirm('¿Eliminar este producto?');">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit"
                                                            class="text-red-600 hover:underline text-xs">
                                                        Eliminar
                                                    </button>
                                                </form>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>

                        <div class="mt-4">
                            {{ $products->links() }}
                        </div>
                    @endif

                </div>
            </div>

        </div>
    </div>
</x-app-layout>
