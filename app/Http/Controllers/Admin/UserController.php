<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class UserController extends Controller
{
    protected array $roles = [
        'admin' => 'Administrador',
        'comandero' => 'Comandero',
        'cocinero' => 'Cocinero',
    ];

    protected function tenantId(): int
    {
        return (int) auth()->user()->tenant_id;
    }

    public function index()
    {
        $users = User::where('tenant_id', $this->tenantId())
            ->orderBy('name')
            ->get();

        return view('admin.users.index', [
            'users' => $users,
            'roles' => $this->roles,
        ]);
    }

    public function create()
    {
        return view('admin.users.create', [
            'roles' => $this->roles,
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => ['required','string','max:255'],
            'email' => ['required','email','max:255', Rule::unique('users','email')],
            'role' => ['required', Rule::in(array_keys($this->roles))],
            'password' => ['required','string','min:8','confirmed'],
        ]);

        User::create([
            'tenant_id' => $this->tenantId(),
            'name' => $data['name'],
            'email' => $data['email'],
            'role' => $data['role'],
            'password' => Hash::make($data['password']),
        ]);

        return redirect()->route('admin.users.index')->with('status', 'Usuario creado ✅');
    }

    public function edit(User $user)
    {
        abort_unless($user->tenant_id === $this->tenantId(), 404);

        return view('admin.users.edit', [
            'user' => $user,
            'roles' => $this->roles,
        ]);
    }

    public function update(Request $request, User $user)
    {
        abort_unless($user->tenant_id === $this->tenantId(), 404);

        $data = $request->validate([
            'name' => ['required','string','max:255'],
            'email' => ['required','email','max:255', Rule::unique('users','email')->ignore($user->id)],
            'role' => ['required', Rule::in(array_keys($this->roles))],
            'password' => ['nullable','string','min:8','confirmed'],
        ]);

        $user->name = $data['name'];
        $user->email = $data['email'];
        $user->role = $data['role'];

        if (!empty($data['password'])) {
            $user->password = Hash::make($data['password']);
        }

        $user->save();

        return redirect()->route('admin.users.index')->with('status', 'Usuario actualizado ✅');
    }

    public function destroy(User $user)
    {
        abort_unless($user->tenant_id === $this->tenantId(), 404);

        // Evitar borrarte a ti mismo
        if ($user->id === auth()->id()) {
            return back()->with('status', 'No puedes eliminarte a ti mismo.');
        }

        $user->delete();

        return redirect()->route('admin.users.index')->with('status', 'Usuario eliminado ✅');
    }
}
