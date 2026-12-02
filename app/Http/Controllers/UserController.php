<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreUserRequest;
use App\Http\Requests\UpdateUserRequest;
use App\Models\User;
use App\Services\AuditLogger;
use Illuminate\Http\Request;
use Spatie\Permission\Models\Role;

class UserController extends Controller
{
    public function __construct(private AuditLogger $audit) {}

    public function index()
    {
        $users = User::with('roles')->orderBy('name')->paginate(15);

        return view('users.index', compact('users'));
    }

    public function create()
    {
        $roles = Role::orderBy('name')->get();

        return view('users.create', compact('roles'));
    }

    public function store(StoreUserRequest $request)
    {
        $data = $request->validated();
        $user = User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => $data['password'],
            'is_active' => true,
        ]);
        $user->syncRoles($data['roles'] ?? []);

        $this->audit->log('user.created', User::class, $user->id, ['roles' => $data['roles'] ?? []]);

        return redirect()->route('users.index')->with('status', 'User created.');
    }

    public function show(User $user)
    {
        $user->load('roles', 'permissions');

        return view('users.show', compact('user'));
    }

    public function edit(User $user)
    {
        $roles = Role::orderBy('name')->get();

        return view('users.edit', compact('user', 'roles'));
    }

    public function update(UpdateUserRequest $request, User $user)
    {
        $data = $request->validated();
        $user->update([
            'name' => $data['name'],
            'email' => $data['email'],
        ]);
        if (! empty($data['password'])) {
            $user->update(['password' => $data['password']]);
        }
        $user->syncRoles($data['roles'] ?? []);

        $this->audit->log('user.updated', User::class, $user->id, ['roles' => $data['roles'] ?? []]);

        return redirect()->route('users.index')->with('status', 'User updated.');
    }

    public function destroy(User $user)
    {
        if ($user->id === auth()->id()) {
            return back()->with('error', 'Cannot delete yourself.');
        }
        $user->delete();
        $this->audit->log('user.deleted', User::class, $user->id);

        return redirect()->route('users.index')->with('status', 'User deleted.');
    }

    public function toggleActive(User $user, Request $request)
    {
        if ($user->id === auth()->id()) {
            return back()->with('error', 'Cannot deactivate yourself.');
        }
        $user->update(['is_active' => ! $user->is_active]);
        $this->audit->log('user.toggled_active', User::class, $user->id, ['is_active' => $user->is_active]);

        return back()->with('status', 'User status updated.');
    }
}
