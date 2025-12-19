<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Cocina – Comandas
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-6xl mx-auto sm:px-6 lg:px-8">

            @if (session('status'))
                <div class="mb-4 rounded-md bg-green-100 p-3 text-sm text-green-800">
                    {{ session('status') }}
                </div>
            @endif

            <div class="bg-white shadow-sm sm:rounded-lg">
                <div class="p-4 text-gray-900">

                    @if ($orders->isEmpty())
                        <p class="text-gray-500">No hay comandas pendientes.</p>
                    @else
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            @foreach ($orders as $order)
                                <div class="border rounded-md p-3">
                                    <div class="flex justify-between items-center mb-2">
                                        <div>
                                            <div class="font-semibold">
                                                Comanda #{{ $order->id }}
                                            </div>
                                            <div class="text-xs text-gray-500">
                                                Cliente: {{ $order->customer_name ?? 'Sin nombre' }}
                                            </div>
                                        </div>
                                        <div class="text-xs">
                                            Estado: <strong>{{ ucfirst(str_replace('_', ' ', $order->status)) }}</strong>
                                        </div>
                                    </div>

                                    <div class="mb-2">
                                        @foreach ($order->items as $item)
                                            <div>
                                                {{ $item->quantity }} x {{ $item->product->name ?? 'Producto' }}
                                            </div>
                                        @endforeach
                                    </div>

                                    @if ($order->items->first()?->notes)
                                        <div class="mb-2 text-xs text-gray-700">
                                            <strong>Notas:</strong> {{ $order->items->first()->notes }}
                                        </div>
                                    @endif

                                    <div class="flex justify-between items-center mt-2 text-sm">
                                        <div>
                                            Total: ${{ number_format($order->total, 0, ',', '.') }}
                                        </div>

                                        <form action="{{ route('orders.updateStatus', $order) }}" method="POST">
                                            @csrf
                                            @method('PATCH')
                                            <input type="hidden" name="from" value="kitchen">

                                            @if ($order->status === 'pending')
                                                <input type="hidden" name="status" value="in_kitchen">
                                                <button type="submit"
                                                        style="background:#ff9800;color:#000;padding:6px 10px;border:1px solid #000;
                                                               border-radius:4px;font-size:12px;cursor:pointer;">
                                                    Pasar a "En cocina"
                                                </button>
                                            @elseif ($order->status === 'in_kitchen')
                                                <input type="hidden" name="status" value="ready">
                                                <button type="submit"
                                                        style="background:#4caf50;color:#000;padding:6px 10px;border:1px solid #000;
                                                               border-radius:4px;font-size:12px;cursor:pointer;">
                                                    Marcar "Listo"
                                                </button>
                                            @endif
                                        </form>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @endif

                </div>
            </div>
        </div>
    </div>
</x-app-layout>
