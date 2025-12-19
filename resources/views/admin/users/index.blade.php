<x-admin-layout title="Usuarios">
    
    @if (session('status'))
        <div class="mb-4 rounded-md bg-green-100 p-3 text-sm text-green-800">
            {{ session('status') }}
        </div>
    @endif

    <div class="flex justify-between items-center mb-4">
        <h2 class="text-lg font-semibold text-slate-800">
            Usuarios del negocio
        </h2>

        <a href="{{ route('admin.users.create') }}"
           style="background:#2563eb;color:#fff;padding:8px 14px;border-radius:6px;
                  font-size:13px;font-weight:bold;text-decoration:none;">
            + Nuevo usuario
        </a>
    </div>

    <div class="bg-white shadow-sm rounded-lg overflow-hidden">
        <table class="min-w-full text-sm">
            <thead>
                <tr class="border-b bg-gray-50">
                    <th class="px-3 py-2 text-left">Nombre</th>
                    <th class="px-3 py-2 text-left">Email</th>
                    <th class="px-3 py-2 text-left">Rol</th>
                    <th class="px-3 py-2 text-right">Acciones</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($users as $user)
                    <tr class="border-b hover:bg-gray-50">
                        <td class="px-3 py-2">
                            {{ $user->name }}
                            @if ($user->id === auth()->id())
                                <span class="ml-1 text-[10px] text-green-700 font-semibold">(Tú)</span>
                            @endif
                        </td>
                        <td class="px-3 py-2">
                            {{ $user->email }}
                        </td>
                        <td class="px-3 py-2 capitalize">
                            {{ $roles[$user->role] ?? $user->role }}
                        </td>
                        <td class="px-3 py-2 text-right space-x-3">
                            <a href="{{ route('admin.users.edit', $user) }}"
                               class="text-indigo-600 hover:underline text-xs">
                                Editar
                            </a>

                            @if ($user->id !== auth()->id())
                                <form action="{{ route('admin.users.destroy', $user) }}"
                                      method="POST"
                                      class="inline-block"
                                      onsubmit="return confirm('¿Eliminar este usuario?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                            class="text-red-600 hover:underline text-xs">
                                        Eliminar
                                    </button>
                                </form>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="px-3 py-4 text-center text-gray-500">
                            No hay usuarios creados todavía.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</x-admin-layout>
