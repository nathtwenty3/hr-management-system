<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;
use Spatie\Permission\Models\Permission;

class PermissionController extends Controller implements HasMiddleware
{
    public static function middleware(): array
    {
        return [
            new Middleware('permission:view.permissions', only: ['index']),
            new Middleware('permission:create.permissions', only: ['create', 'store']),
            new Middleware('permission:edit.permissions', only: ['edit', 'update']),
            new Middleware('permission:delete.permissions', only: ['destroy']),
        ];
    }

    public function index(Request $request)
    {
        $perPage = in_array($request->query('per_page'), [5, 10, 15, 25, 50])
            ? (int) $request->query('per_page')
            : 10;

        // Search
        $permissions = Permission::query()
            ->when($request->filled('search'), function ($query) use ($request) {
                $query->where('name', 'like', '%'.$request->search.'%');
            })

            ->paginate($perPage)
            ->onEachSide(1)
            ->withQueryString();

        // if ($request->ajax()) {
        //     return view('permissions.partials.table', compact('permissions'))->render();
        // }

        \Session::put('permissions_url', $request->fullUrl());

        return view('permissions.index', compact('permissions'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('permissions.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|min:3|max:255|unique:permissions,name',
            // 'name' => ['required', 'string', 'max:255', 'unique:permissions,name'],
        ]);

        Permission::create($validated);

        $redirect = session('permissions_url')
            ? redirect(session('permissions_url'))
            : redirect()->route('permissions.index');

        return $redirect
            ->with('success', 'Permission created successfully.');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Permission $permission)
    {
        return view('permissions.edit', compact('permission'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Permission $permission)
    {
        $validated = $request->validate([
            'name' => 'required|string|min:3|max:255|unique:permissions,name,'.$permission->id,
        ]);

        $permission->update($validated);

        $redirect = session('permissions_url')
            ? redirect(session('permissions_url'))
            : redirect()->route('permissions.index');

        return $redirect
            ->with('success', 'Permission updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Permission $permission)
    {
        $permission->delete();

        if ($permission == null) {
            return redirect()->route('permissions.index')
                ->with('error', 'Permission not found.');
        }

        $redirect = session('permissions_url')
            ? redirect(session('permissions_url'))
            : redirect()->route('permissions.index');

        return $redirect
            ->with('success', 'Permission deleted successfully.');
    }
}
