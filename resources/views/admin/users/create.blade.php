<x-admin-layout>
    @section('title', 'Nuevo usuario')

    <div class="max-w-lg">
        <div class="mb-4 flex justify-between items-center">
            <h2 class="text-lg font-semibold text-slate-800">
                Crear usuario
            </h2>

            <a href="{{ route('admin.users.index') }}"
               class="text-sm text-slate-600 hover:underline">
                Volver a la lista
            </a>
        </div>

        <div class="bg-white shadow-sm rounded-lg p-5">
            <form method="POST" action="{{ route('admin.users.store') }}">
                @csrf

                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700">Nombre</label>
                    <input type="text" name="name" value="{{ old('name') }}"
                           class="mt-1 block w-full rounded-md border-gray-300 shadow-sm" required>
                    @error('name')
                        <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700">Email</label>
                    <input type="email" name="email" value="{{ old('email') }}"
                           class="mt-1 block w-full rounded-md border-gray-300 shadow-sm" required>
                    @error('email')
                        <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700">Rol</label>
                    <select name="role"
                            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm" required>
                        <option value="">Selecciona un rol</option>
                        @foreach ($roles as $value => $label)
                            <option value="{{ $value }}" @selected(old('role') == $value)>
                                {{ $label }}
                            </option>
                        @endforeach
                    </select>
                    @error('role')
                        <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div class="mb-6">
                    <label class="block text-sm font-medium text-gray-700">Contraseña</label>
                    <input type="password" name="password"
                           class="mt-1 block w-full rounded-md border-gray-300 shadow-sm" required>
                    <p class="text-xs text-gray-500 mt-1">
                        Puedes pasarle esta contraseña al usuario. Luego la podrá cambiar (en el futuro podemos hacer pantalla de cambio de contraseña).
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
                            style="background:#4caf50;color:#000;padding:10px 18px;border:2px solid #000;
                                   border-radius:6px;font-weight:bold;font-size:13px;text-transform:uppercase;cursor:pointer;">
                        Crear usuario
                    </button>
                </div>
            </form>
        </div>
    </div>
</x-admin-layout>
