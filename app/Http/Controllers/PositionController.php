<?php

namespace App\Http\Controllers;

use App\Models\Position;
use Illuminate\Http\Request;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;
use Illuminate\Support\Facades\Session;

class PositionController extends Controller implements HasMiddleware
{
    public static function middleware(): array
    {
        return [
            new Middleware('permission:view.positions', only: ['index']),
            new Middleware('permission:create.positions', only: ['create', 'store']),
            new Middleware('permission:edit.positions', only: ['edit', 'update']),
            new Middleware('permission:delete.positions', only: ['destroy']),
        ];
    }

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $perPage = in_array($request->query('per_page'), [5, 10, 15, 25, 50])
            ? (int) $request->query('per_page')
            : 10;

        // Sort
        $sortableColumns = ['position_name', 'id', 'is_active'];

        $sort = in_array($request->query('sort'), $sortableColumns) ? $request->query('sort') : 'position_name';
        $direction = strtolower($request->query('direction')) === 'desc' ? 'desc' : 'asc';

        // Search
        $positions = Position::query()
            ->when($request->filled('search'), function ($query) use ($request) {
                $query->where('position_name', 'like', '%'.$request->search.'%');
            })

            ->orderBy($sort, $direction)
            ->paginate($perPage)
            ->onEachSide(1)
            ->withQueryString();

        Session::put('positions_url', $request->fullUrl());

        return view('positions.index', compact('positions'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('positions.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'position_name' => ['required', 'string', 'max:255', 'unique:positions,position_name'],
            'description' => ['nullable', 'string'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $validated['is_active'] = $request->boolean('is_active');

        Position::create($validated);

        $redirect = session('positions_url')
            ? redirect(session('positions_url'))
            : redirect()->route('positions.index');

        return $redirect
            ->with('success', 'Position created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Position $position)
    {
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Position $position)
    {
        return view('positions.edit', compact('position'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Position $position)
    {
        $validated = $request->validate([
            'position_name' => [
                'required',
                'string',
                'max:255',
                'unique:positions,position_name,'.$position->id,
            ],

            'description' => ['nullable', 'string', 'max:1000'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $validated['is_active'] = $request->boolean('is_active');

        $position->update($validated);

        // go to current url
        if (session('positions_url')) {
            return redirect(session('positions_url'))
                ->with('success', 'Position updated successfully.');
        }

        return redirect()
            ->route('positions.index')
            ->with('success', 'Position updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Position $position)
    {
        $position->delete();

        if (session('positions_url')) {
            return redirect(session('positions_url'))
                ->with('success', 'Position deleted successfully.');
        }

        return redirect()
            ->route('positions.index')
            ->with('success', 'Position deleted successfully.');
    }
}
