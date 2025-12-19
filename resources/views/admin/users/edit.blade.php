<x-admin-layout>
    @section('title', 'Editar usuario')

    <div class="max-w-lg">
        <div class="mb-4 flex justify-between items-center">
            <h2 class="text-lg font-semibold text-slate-800">
                Editar usuario
            </h2>

            <a href="{{ route('admin.users.index') }}"
               class="text-sm text-slate-600 hover:underline">
                Volver a la lista
            </a>
        </div>

        <div class="bg-white shadow-sm rounded-lg p-5">
            <form method="POST" action="{{ route('admin.users.update', $user) }}">
                @csrf
                @method('PUT')

                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700">Nombre</label>
                    <input type="text" name="name" value="{{ old('name', $user->name) }}"
                           class="mt-1 block w-full rounded-md border-gray-300 shadow-sm" required>
                    @error('name')
                        <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700">Email</label>
                    <input type="email" name="email" value="{{ old('email', $user->email) }}"
                           class="mt-1 block w-full rounded-md border-gray-300 shadow-sm" required>
                    @error('email')
                        <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700">Rol</label>
                    <select name="role"
                            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm" required>
                        @foreach ($roles as $value => $label)
                            <option value="{{ $value }}"
                                @selected(old('role', $user->role) == $value)>
                                {{ $label }}
                            </option>
                        @endforeach
                    </select>
                    @error('role')
                        <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div class="mb-6">
                    <label class="block text-sm font-medium text-gray-700">
                        Nueva contraseña (opcional)
                    </label>
                    <input type="password" name="password"
                           class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
                    <p class="text-xs text-gray-500 mt-1">
                        Déjalo en blanco si no quieres cambiar la contraseña.
                    </p>
                    @error('password')
                        <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div class="flex justify-end gap-3">
                    <a href="{{ route('admin.users.index') }}"
                       class="px-4 py-2 border border-gray-300 rounded-md text-xs font-semibold text-gray-700 uppercase tracking-widest">
                        Cancelar
                    </a>

                    <button type="submit"
                            style="background:#2563eb;color:#fff;padding:10px 18px;border-radius:6px;
                                   font-weight:bold;font-size:13px;text-transform:uppercase;cursor:pointer;">
                        Guardar cambios
                    </button>
                </div>
            </form>
        </div>
    </div>
</x-admin-layout>
