<x-admin-layout title="Dashboard">
    <div class="bg-white rounded-lg shadow-sm p-6">
        <h2 class="text-xl font-semibold text-slate-800">Panel de administración</h2>
        <p class="text-slate-600 mt-2">
            Bienvenido. Desde aquí podrás gestionar productos, usuarios y ver métricas del negocio.
        </p>

        <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mt-6">
            <div class="rounded-lg border p-4">
                <div class="text-sm text-slate-500">Productos</div>
                <div class="text-2xl font-bold text-slate-800">{{ $productsCount ?? 0 }}</div>
            </div>
            <div class="rounded-lg border p-4">
                <div class="text-sm text-slate-500">Comandas hoy</div>
                <div class="text-2xl font-bold text-slate-800">{{ $ordersToday ?? 0 }}</div>
            </div>
            <div class="rounded-lg border p-4">
                <div class="text-sm text-slate-500">Ventas hoy</div>
                <div class="text-2xl font-bold text-slate-800">${{ number_format($salesToday ?? 0, 0, ',', '.') }}</div>
            </div>
            <div class="rounded-lg border p-4">
                <div class="text-sm text-slate-500">Pendientes</div>
                <div class="text-2xl font-bold text-slate-800">{{ $pendingOrders ?? 0 }}</div>
            </div>
        </div>

        <div class="mt-6 flex gap-3">
            <a href="{{ route('admin.products.index') }}"
               class="inline-block bg-slate-900 text-white px-4 py-2 rounded-md text-sm">
                Ir a productos
            </a>
            <a href="{{ route('admin.users.index') }}"
               class="inline-block bg-slate-900 text-white px-4 py-2 rounded-md text-sm">
                Ir a usuarios
            </a>
        </div>
    </div>
</x-admin-layout>
