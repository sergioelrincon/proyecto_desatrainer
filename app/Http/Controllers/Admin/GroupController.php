<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Group;
use App\Models\User;
use App\Models\Scenario;
use Illuminate\Http\Request;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;


class GroupController extends Controller implements HasMiddleware
{

    public static function middleware(): array
    {
        return [
            new Middleware('role:Administrador', ['create', 'store', 'destroy']),
            'permission:manage_groups'
        ];
    }

    protected $allowedPerPage = [10, 25, 50, 100];
    
    public function index(Request $request)
    {
        $perPage = in_array($request->input('per_page'), $this->allowedPerPage) ? $request->input('per_page') : 10;
        
        $sortField = $request->get('sortField', 'name');
        $sortDirection = $request->get('sortDirection', 'asc');
        /* En el caso de que un profesor pueda administrar todos los grupos */
       /* $groups = Group::query()
        ->orderByField($sortField, $sortDirection)
        ->filterByName($request->get('search'))
        ->with(['users', 'scenarios'])
        ->paginate($perPage); */


        $query = Group::query()
        ->orderByField($sortField, $sortDirection)
        ->filterByName($request->get('search'))
        ->with(['users', 'scenarios']);

        // Si el usuario es profesor, solo mostrar sus grupos
        if (auth()->user()->hasRole('Profesor')) {
            $query->whereHas('users', function($q) {
                $q->where('users.id', auth()->id())
                ->where('is_admin', true);  // Solo grupos donde es administrador
            });
        }
        $groups = $query->paginate($perPage);

        return view('admin.groups.index', compact('groups'));
    }
    
    public function show(Group $group)
    {
        $group->load(['users' => function($query) {
            $query->orderBy('name');
        }, 'scenarios' => function($query) {
            $query->orderBy('title');
        }]);
        
        return view('admin.groups.show', compact('group'));
    }
    
    public function create()
    {
        $teachers = User::role('Profesor')->orderBy('name')->get();
        $students = User::role('Alumno')->orderBy('name')->get();
        $scenarios = Scenario::orderBy('title')->get();
        return view('admin.groups.create', compact('teachers', 'students', 'scenarios'));
    }
    
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'active' => 'boolean',
            'users' => 'array',
            'admins' => 'array', // Nuevo campo para administradores
            'scenarios' => 'array'
        ]);
        
        $group = Group::create($validated);
        
        // Asociar usuarios normales
        if ($request->has('users')) {
            $userRoles = collect($request->users)->mapWithKeys(function ($userId) {
                return [$userId => ['is_admin' => false]];
            });
            $group->users()->attach($userRoles);
        }
        
        // Asociar administradores
        if ($request->has('admins')) {
            $adminRoles = collect($request->admins)->mapWithKeys(function ($userId) {
                return [$userId => ['is_admin' => true]];
            });
            $group->users()->attach($adminRoles);
        }
    
        // Asociar escenarios
        if ($request->has('scenarios')) {
            $group->scenarios()->attach($request->scenarios);
        }
        
        return redirect()->route('groups.index')
        ->with('success', 'Grupo creado correctamente.');
    }
    
    
    public function edit(Group $group)
    {
        $students = User::role('Alumno')->orderBy('name')->get();
        $teachers = User::role('Profesor')->orderBy('name')->get();
        $scenarios = Scenario::orderBy('title')->get();
        return view('admin.groups.edit', compact('group', 'teachers', 'students', 'scenarios'));
    }
    
    public function update(Request $request, Group $group)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'active' => 'boolean',
            'users' => 'array',
            'admins' => 'array', // Nuevo campo para administradores
            'scenarios' => 'array'
        ]);
        
        $group->update($validated);
        
        // Eliminar todas las relaciones existentes
        $group->users()->detach();
        
        // Asociar usuarios normales
        if ($request->has('users')) {
            $userRoles = collect($request->users)->mapWithKeys(function ($userId) {
                return [$userId => ['is_admin' => false]];
            });
            $group->users()->attach($userRoles);
        }
        
        // Asociar administradores
        if ($request->has('admins')) {
            $adminRoles = collect($request->admins)->mapWithKeys(function ($userId) {
                return [$userId => ['is_admin' => true]];
            });
            $group->users()->attach($adminRoles);
        }
        
        // Actualizar escenarios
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
    
    public function manageScenarios(Request $request, Group $group)
    {
        // Verificar si el usuario actual es administrador del grupo
        if (!auth()->user()->isGroupAdmin($group->id)) {
            abort(403);
        }
        
        $validated = $request->validate([
            'scenarios' => 'array'
        ]);
        
        $group->scenarios()->sync($request->scenarios ?? []);
        
        return redirect()->back()
        ->with('success', 'Escenarios actualizados correctamente.');
    }
}