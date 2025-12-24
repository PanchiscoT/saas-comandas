<x-app-layout>
    <div class="py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

            {{-- Header --}}
            <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between mb-6">
                <div>
                    <h1 class="text-2xl font-bold text-slate-900">Comandas</h1>
                    <p class="text-sm text-slate-600">Listado y control rápido de estados.</p>
                </div>

                <a href="{{ route('orders.create') }}"
                   class="inline-flex items-center justify-center rounded-lg bg-indigo-600 px-4 py-2 text-sm font-semibold text-white hover:bg-indigo-700">
                    + Nueva comanda
                </a>
            </div>

            {{-- Flash --}}
            @if (session('status'))
                <div class="mb-4 rounded-lg bg-green-100 px-4 py-3 text-sm text-green-800">
                    {{ session('status') }}
                </div>
            @endif

            {{-- Filtros --}}
            <div class="mb-5 rounded-xl bg-white shadow-sm ring-1 ring-slate-200 p-4">
                <form method="GET" action="{{ route('orders.index') }}" class="grid grid-cols-1 gap-3 sm:grid-cols-3">
                    <div class="sm:col-span-2">
                        <label class="block text-xs font-semibold text-slate-600 mb-1">Buscar</label>
                        <input
                            type="text"
                            name="q"
                            value="{{ $q }}"
                            placeholder="Cliente, notas o #ID"
                            class="w-full rounded-lg border-slate-300 focus:border-indigo-500 focus:ring-indigo-500"
                        />
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-slate-600 mb-1">Estado</label>
                        <select
                            name="status"
                            class="w-full rounded-lg border-slate-300 focus:border-indigo-500 focus:ring-indigo-500"
                        >
                            @foreach($statusOptions as $value => $label)
                                <option value="{{ $value }}" @selected($status === $value)>{{ $label }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="sm:col-span-3 flex items-center gap-2 pt-1">
                        <button
                            type="submit"
                            class="rounded-lg bg-slate-900 px-4 py-2 text-sm font-semibold text-white hover:bg-slate-800"
                        >
                            Aplicar
                        </button>

                        <a
                            href="{{ route('orders.index') }}"
                            class="rounded-lg bg-slate-100 px-4 py-2 text-sm font-semibold text-slate-700 hover:bg-slate-200"
                        >
                            Limpiar
                        </a>

                        <div class="ml-auto text-xs text-slate-500">
                            Mostrando {{ $orders->count() }} de {{ $orders->total() }}
                        </div>
                    </div>
                </form>
            </div>

            {{-- Tabla --}}
            <div class="rounded-xl bg-white shadow-sm ring-1 ring-slate-200 overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="min-w-full text-sm">
                        <thead class="bg-slate-50 border-b">
                            <tr>
                                <th class="px-4 py-3 text-left font-semibold text-slate-700">#</th>
                                <th class="px-4 py-3 text-left font-semibold text-slate-700">Cliente</th>
                                <th class="px-4 py-3 text-left font-semibold text-slate-700">Estado</th>
                                <th class="px-4 py-3 text-left font-semibold text-slate-700">Items</th>
                                <th class="px-4 py-3 text-right font-semibold text-slate-700">Total</th>
                                <th class="px-4 py-3 text-right font-semibold text-slate-700">Acciones</th>
                            </tr>
                        </thead>

                        <tbody class="divide-y">
                            @forelse($orders as $order)
                                @php
                                    $status = $order->status;

                                    $badge = match($status) {
                                        'pending'   => 'bg-amber-100 text-amber-800',
                                        'preparing' => 'bg-blue-100 text-blue-800',
                                        'ready'     => 'bg-emerald-100 text-emerald-800',
                                        'delivered' => 'bg-slate-100 text-slate-700',
                                        'cancelled' => 'bg-red-100 text-red-800',
                                        default     => 'bg-slate-100 text-slate-700',
                                    };

                                    $statusLabel = match($status) {
                                        'pending'   => 'Pendiente',
                                        'preparing' => 'Preparando',
                                        'ready'     => 'Listo',
                                        'delivered' => 'Entregado',
                                        'cancelled' => 'Cancelado',
                                        default     => $status,
                                    };

                                    $customer = $order->customer_name ?: '—';
                                    $totalCLP = '$' . number_format((int) $order->total, 0, ',', '.');
                                    $itemsCount = (int) ($order->items_count ?: $order->items->sum('quantity'));
                                @endphp

                                <tr class="hover:bg-slate-50">
                                    <td class="px-4 py-3 font-semibold text-slate-900">
                                        #{{ $order->id }}
                                        <div class="text-xs text-slate-500">
                                            {{ $order->created_at->format('d/m/Y H:i') }}
                                        </div>
                                    </td>

                                    <td class="px-4 py-3">
                                        <div class="font-medium text-slate-900">{{ $customer }}</div>
                                        @if($order->notes)
                                            <div class="text-xs text-slate-500 truncate max-w-[320px]">
                                                {{ $order->notes }}
                                            </div>
                                        @endif
                                    </td>

                                    <td class="px-4 py-3">
                                        <span class="inline-flex items-center rounded-full px-2.5 py-1 text-xs font-semibold {{ $badge }}">
                                            {{ $statusLabel }}
                                        </span>
                                    </td>

                                    <td class="px-4 py-3 text-slate-700">
                                        {{ $itemsCount }}
                                        <div class="text-xs text-slate-500">
                                            {{ $order->items->count() }} líneas
                                        </div>
                                    </td>

                                    <td class="px-4 py-3 text-right font-semibold text-slate-900">
                                        {{ $totalCLP }}
                                    </td>

                                    <td class="px-4 py-3">
                                        <div class="flex flex-wrap gap-2 justify-end">

                                            {{-- Pendiente -> Preparando --}}
                                            @if($order->status === 'pending')
                                                <form method="POST" action="{{ route('orders.updateStatus', $order) }}">
                                                    @csrf
                                                    @method('PATCH')
                                                    <input type="hidden" name="status" value="preparing">
                                                    <button class="rounded-lg bg-blue-600 px-3 py-1.5 text-xs font-semibold text-white hover:bg-blue-700">
                                                        Preparando
                                                    </button>
                                                </form>
                                            @endif

                                            {{-- Preparando -> Listo --}}
                                            @if($order->status === 'preparing')
                                                <form method="POST" action="{{ route('orders.updateStatus', $order) }}">
                                                    @csrf
                                                    @method('PATCH')
                                                    <input type="hidden" name="status" value="ready">
                                                    <button class="rounded-lg bg-emerald-600 px-3 py-1.5 text-xs font-semibold text-white hover:bg-emerald-700">
                                                        Listo
                                                    </button>
                                                </form>
                                            @endif

                                            {{-- Listo -> Entregado --}}
                                            @if($order->status === 'ready')
                                                <form method="POST" action="{{ route('orders.updateStatus', $order) }}">
                                                    @csrf
                                                    @method('PATCH')
                                                    <input type="hidden" name="status" value="delivered">
                                                    <button class="rounded-lg bg-slate-900 px-3 py-1.5 text-xs font-semibold text-white hover:bg-slate-800">
                                                        Entregado
                                                    </button>
                                                </form>
                                            @endif

                                            {{-- Cancelar (si no está entregado/cancelado) --}}
                                            @if(!in_array($order->status, ['delivered','cancelled']))
                                                <form method="POST" action="{{ route('orders.updateStatus', $order) }}"
                                                      onsubmit="return confirm('¿Cancelar esta comanda?');">
                                                    @csrf
                                                    @method('PATCH')
                                                    <input type="hidden" name="status" value="cancelled">
                                                    <button class="rounded-lg bg-red-600 px-3 py-1.5 text-xs font-semibold text-white hover:bg-red-700">
                                                        Cancelar
                                                    </button>
                                                </form>
                                            @endif

                                        </div>
                                    </td>
                                </tr>

                            @empty
                                <tr>
                                    <td colspan="6" class="px-4 py-10 text-center text-slate-500">
                                        No hay comandas para mostrar.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                {{-- Paginación --}}
                @if($orders->hasPages())
                    <div class="border-t bg-white px-4 py-3">
                        {{ $orders->links() }}
                    </div>
                @endif
            </div>

        </div>
    </div>
</x-app-layout>
