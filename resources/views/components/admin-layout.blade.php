@props(['title' => 'Panel de administración'])

<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Admin - {{ config('app.name', 'Comanda SaaS') }}</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-gray-100">
    <div class="min-h-screen flex">

        {{-- Sidebar --}}
        <aside class="w-64 bg-slate-900 text-white flex flex-col">
            <div class="h-16 flex items-center px-4 border-b border-slate-700">
                <span class="font-bold text-lg">Comanda SaaS</span>
            </div>

            <nav class="flex-1 px-3 py-4 space-y-1 text-sm">
                <a href="{{ route('admin.dashboard') }}"
                   class="block px-3 py-2 rounded hover:bg-slate-800 {{ request()->routeIs('admin.dashboard') ? 'bg-slate-800' : '' }}">
                    📊 Dashboard
                </a>

                <a href="{{ route('admin.products.index') }}"
                   class="block px-3 py-2 rounded hover:bg-slate-800 {{ request()->routeIs('admin.products.*') ? 'bg-slate-800' : '' }}">
                    📦 Productos
                </a>

                <a href="{{ route('admin.users.index') }}"
                   class="block px-3 py-2 rounded hover:bg-slate-800 {{ request()->routeIs('admin.users.*') ? 'bg-slate-800' : '' }}">
                    👥 Usuarios
                </a>

                <a href="{{ route('orders.index') }}"
                   class="block px-3 py-2 rounded hover:bg-slate-800 {{ request()->routeIs('orders.*') ? 'bg-slate-800' : '' }}">
                    🧾 Comandas
                </a>

                <a href="{{ route('orders.kitchen') }}"
                   class="block px-3 py-2 rounded hover:bg-slate-800 {{ request()->routeIs('orders.kitchen') ? 'bg-slate-800' : '' }}">
                    👨‍🍳 Cocina
                </a>
            </nav>

            <div class="px-4 py-4 border-t border-slate-700 text-xs text-slate-300">
                <div class="font-semibold">{{ auth()->user()->name ?? 'Usuario' }}</div>
                <div class="uppercase text-slate-400">{{ auth()->user()->role ?? '' }}</div>

                <form method="POST" action="{{ route('logout') }}" class="mt-2">
                    @csrf
                    <button type="submit" class="text-slate-200 hover:text-white underline">
                        Cerrar sesión
                    </button>
                </form>
            </div>
        </aside>

        {{-- Main --}}
        <div class="flex-1 flex flex-col">

            {{-- Topbar --}}
            <header class="h-16 bg-white border-b border-slate-200 flex items-center px-6">
                <h1 class="text-lg font-semibold text-slate-800">
                    {{ $title }}
                </h1>
            </header>

            {{-- Content --}}
            <main class="flex-1 p-6">
                {{ $slot }}
            </main>

        </div>
    </div>
</body>
</html>
