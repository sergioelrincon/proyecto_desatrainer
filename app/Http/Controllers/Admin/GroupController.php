<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Group;
use App\Models\User;
use App\Models\Scenario;
use Illuminate\Http\Request;

class GroupController extends Controller
{
    protected $allowedPerPage = [10, 25, 50, 100];

    public function index(Request $request)
    {
        $perPage = in_array($request->input('per_page'), $this->allowedPerPage) ? $request->input('per_page') : 10;
        
        $sortField = $request->get('sortField', 'name');
        $sortDirection = $request->get('sortDirection', 'asc');

        $groups = Group::query()
            ->orderByField($sortField, $sortDirection)
            ->filterByName($request->get('search'))
            ->with(['users', 'scenarios'])
            ->paginate($perPage);

        return view('admin.groups.index', compact('groups'));
    }

    public function create()
    {
        $users = User::orderBy('name')->get();
        $scenarios = Scenario::orderBy('title')->get();
        return view('admin.groups.create', compact('users', 'scenarios'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'active' => 'boolean',
            'users' => 'array',
            'scenarios' => 'array'
        ]);

        $group = Group::create($validated);

        if ($request->has('users')) {
            $group->users()->attach($request->users);
        }

        if ($request->has('scenarios')) {
            $group->scenarios()->attach($request->scenarios);
        }

        return redirect()->route('groups.index')
            ->with('success', 'Grupo creado correctamente.');
    }

    public function edit(Group $group)
    {
        $users = User::orderBy('name')->get();
        $scenarios = Scenario::orderBy('title')->get();
        return view('admin.groups.edit', compact('group', 'users', 'scenarios'));
    }

    public function update(Request $request, Group $group)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'active' => 'boolean',
            'users' => 'array',
            'scenarios' => 'array'
        ]);

        $group->update($validated);

        $group->users()->sync($request->users ?? []);
        $group->scenarios()->sync($request->scenarios ?? []);

        return redirect()->route('groups.index')
            ->with('success', 'Grupo actualizado correctamente.');
    }

    public function destroy(Group $group)
    {
        $group->delete();
        return redirect()->route('groups.index')
            ->with('success', 'Grupo eliminado correctamente.');
    }
}