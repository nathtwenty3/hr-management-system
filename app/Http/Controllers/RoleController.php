<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class RoleController extends Controller implements HasMiddleware
{
    public static function middleware(): array
    {
        return [
            new Middleware('permission:view.roles', only: ['index']),
            new Middleware('permission:create.roles', only: ['create', 'store']),
            new Middleware('permission:edit.roles', only: ['edit', 'update']),
            new Middleware('permission:delete.roles', only: ['destroy']),
        ];
    }

    public function index(Request $request)
    {
        $perPage = in_array($request->query('per_page'), [5, 10, 15, 25, 50])
            ? (int) $request->query('per_page')
            : 10;

        $roles = Role::query()
            ->when($request->filled('search'), function ($query) use ($request) {
                $query->where('name', 'like', '%'.$request->search.'%');
            })

            ->paginate($perPage)
            ->onEachSide(1)
            ->withQueryString();

        \Session::put('roles_url', $request->fullUrl());

        return view('roles.index', compact('roles'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        // $permissions = Permission::orderBy('id', 'ASC')->get();
        // return view('roles.create', [
        //     'permissions' => $permissions,
        // ]);

        $permissionGroups = $this->permissionGroups();

        return view('roles.create', compact('permissionGroups'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|min:3|max:255|unique:roles,name',
            'permissions' => ['sometimes', 'array'],
            'permissions.*' => [
                'distinct',
                'exists:permissions,name',
            ],
        ]);

        $role = Role::create([
            'name' => $validated['name'],
        ]);

        $role->syncPermissions($validated['permissions'] ?? []);

        return $this->redirectAfterSave('Role created successfully.');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Role $role)
    {
        $hasPermissions = $role->permissions->pluck('name');
        $permissionGroups = $this->permissionGroups();

        return view('roles.edit', compact('role', 'hasPermissions', 'permissionGroups'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Role $role)
    {
        $validated = $request->validate([
            'name' => 'required|min:3|max:255|unique:roles,name,'.$role->id,
            'permissions' => ['sometimes', 'array'],
            'permissions.*' => [
                'distinct',
                'exists:permissions,name',
            ],
        ]);

        $role->update([
            'name' => $validated['name'],
        ]);

        $role->syncPermissions($validated['permissions'] ?? []);

        return $this->redirectAfterSave('Role updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Role $role)
    {
        if (in_array($role->name, ['admin', 'super-admin'])) {
            return back()->with('error', 'cannot delete this role.');
        }

        if ($role->users()->count() > 0) {
            return back()->with('error', 'cannot delete role with assigned users.');
        }

        $role->delete();

        return $this->redirectAfterSave('Role deleted successfully.');
    }

    private function permissionGroups()
    {
        return Permission::orderBy('id', 'ASC')
            ->get()
            ->groupBy(fn ($permission) => \Str::after($permission->name, '.'));
    }

    private function redirectAfterSave(string $message)
    {
        return redirect(session('roles_url', route('roles.index')))
            ->with('success', $message);
    }
}
