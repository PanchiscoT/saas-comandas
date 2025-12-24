<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Hash;

class DashboardController extends Controller
{
    protected function tenantId(): int
    {
        return auth()->user()->tenant_id;
    }

    protected function roles(): array
    {
        return [
            'admin'     => 'Admin',
            'comandero' => 'Comandero',
            'cocinero'  => 'Cocinero',
        ];
    }

    public function index()
    {
        $users = User::where('tenant_id', $this->tenantId())
            ->orderBy('name')
            ->get();

        return view('admin.users.index', [
            'users' => $users,
            'roles' => $this->roles(),
        ]);
    }

    public function create()
    {
        return view('admin.users.create', [
            'roles' => $this->roles(),
        ]);
    }

    public function store(Request $request)
    {
        $tenantId = $this->tenantId();

        $data = $request->validate([
            'name'     => ['required', 'string', 'max:255'],
            'email'    => ['required', 'email', 'max:255', 'unique:users,email'],
            'role'     => ['required', Rule::in(array_keys($this->roles()))],
            'password' => ['required', 'string', 'min:6', 'max:255'],
        ]);

        User::create([
            'tenant_id'        => $tenantId,
            'name'             => $data['name'],
            'email'            => $data['email'],
            'role'             => $data['role'],
            'password'         => Hash::make($data['password']),
            'email_verified_at'=> now(),
        ]);

        return redirect()
            ->route('admin.users.index')
            ->with('status', 'Usuario creado correctamente.');
    }

    public function edit(User $user)
    {
        if ($user->tenant_id !== $this->tenantId()) {
            abort(403);
        }

        return view('admin.users.edit', [
            'user'  => $user,
            'roles' => $this->roles(),
        ]);
    }

    public function update(Request $request, User $user)
    {
        if ($user->tenant_id !== $this->tenantId()) {
            abort(403);
        }

        $data = $request->validate([
            'name'  => ['required', 'string', 'max:255'],
            'email' => [
                'required',
                'email',
                'max:255',
                Rule::unique('users', 'email')->ignore($user->id),
            ],
            'role'     => ['required', Rule::in(array_keys($this->roles()))],
            'password' => ['nullable', 'string', 'min:6', 'max:255'],
        ]);

        $user->name  = $data['name'];
        $user->email = $data['email'];
        $user->role  = $data['role'];

        if (! empty($data['password'])) {
            $user->password = Hash::make($data['password']);
        }

        $user->save();

        return redirect()
            ->route('admin.users.index')
            ->with('status', 'Usuario actualizado correctamente.');
    }

    public function destroy(User $user)
    {
        if ($user->tenant_id !== $this->tenantId()) {
            abort(403);
        }

        // Evitar que el admin se borre a sí mismo
        if ($user->id === auth()->id()) {
            return redirect()
                ->route('admin.users.index')
                ->with('status', 'No puedes eliminar tu propio usuario.');
        }

        $user->delete();

        return redirect()
            ->route('admin.users.index')
            ->with('status', 'Usuario eliminado correctamente.');
    }
}
