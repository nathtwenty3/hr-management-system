<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;
use Illuminate\Validation\Rules;
use Spatie\Permission\Models\Role;

class UserController extends Controller implements HasMiddleware
{
    public static function middleware(): array
    {
        return [
            new Middleware('permission:view.users', only: ['index']),
            new Middleware('permission:create.users', only: ['create', 'store']),
            new Middleware('permission:edit.users', only: ['edit', 'update']),
            new Middleware('permission:delete.users', only: ['destroy']),
        ];
    }

    public function index(Request $request)
    {
        $perPage = in_array($request->query('per_page'), [5, 10, 15, 25, 50])
            ? (int) $request->query('per_page')
            : 10;

        $users = User::query()
            ->when($request->filled('search'), function ($query) use ($request) {
                $query->where('name', 'like', '%'.$request->search.'%');
            })

            ->paginate($perPage)
            ->onEachSide(1)
            ->withQueryString();

        \Session::put('users_url', $request->fullUrl());

        return view('users.index', compact('users'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(User $user)
    {
        $roles = Role::orderBy('id', 'ASC')->get();
        $hasRoles = $user->roles->pluck('name');

        return view('users.create', compact('user', 'roles', 'hasRoles'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
        ]);

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => \Hash::make($request->password),
        ]);

        $user->syncRoles($request['roles'] ?? []);

        return $this->redirectAfterSave('User created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(User $user)
    {
        $roles = Role::orderBy('id', 'ASC')->get();
        $hasRoles = $user->roles->pluck('name');

        return view('users.edit', compact('user', 'roles', 'hasRoles'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, User $user)
    {
        // Example logic
        if (auth()->id() === $user->id) {
            return back()->with('error', 'You cannot update your own account.');
        }
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:users,email,'.$user->id],
        ]);

        $user->update([
            'name' => $request['name'],
            'email' => $request['email'],
        ]);

        $user->syncRoles($request['roles'] ?? []);

        return $this->redirectAfterSave('User updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(User $user)
    {
        if ($user->hasRole('super-admin') || $user->id === 1) {
            return back()->with('error', 'Super Admin account cannot be deleted.');
        }

        if (auth()->id() === $user->id) {
            return back()->with('error', 'You cannot delete your own account.');
        }

        $user->delete();

        return $this->redirectAfterSave('User deleted successfully.');
    }

    private function redirectAfterSave(string $message)
    {
        return redirect(session('users_url', route('users.index')))
            ->with('success', $message);
    }
}
