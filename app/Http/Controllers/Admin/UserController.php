<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use App\Http\Requests\UserRequest;
use App\Models\Group;
//add Role spatie
use Spatie\Permission\Models\Role;
use Illuminate\Routing\Controllers\HasMiddleware;

class UserController extends Controller implements HasMiddleware
{
    /**
    * Display a listing of the resource.
    */

    public static function middleware(): array
    {
        return [
            'permission:manage_users',
        ];
    }
    
    protected $allowedPerPage = [10, 25, 50, 100];
    
    public function index(Request $request)
    {
        //Controlar el número de registros que queremos mostrar por página
        $perPage = in_array($request->input('per_page'), $this->allowedPerPage) ? $request->input('per_page') : 10;
        
        // Obtener el campo de orden y la dirección de la solicitud
        $sortField = $request->get('sortField', 'name');
        $sortDirection = $request->get('sortDirection', 'asc');
        
        // Filtrar y ordenar los usuarios
        $users = User::query()
        ->orderByField($sortField, $sortDirection)
        ->filterByName($request->get('search'))
        ->filterByEmail($request->get('email'))
        ->paginate($perPage);
        
        return view('admin.users.index', compact('users'));
    }
    
    /**
    * Show the form for creating a new resource.
    */
    public function create()
    {
        $groups = Group::orderBy('name')->get();
        return view('admin.users.create', compact('groups'));
    }
    
    /**
    * Store a newly created resource in storage.
    */
    public function store(UserRequest $request)
    {
        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => bcrypt($request->password),
        ]);
        
        // Asignar grupos si existen
        /* if ($request->has('groups')) {
        $user->groups()->attach($request->groups);
        }
        */
        
        return redirect()->route('users.index')->with('success', 'Usuario creado correctamente.');
    }
    
    /**
    * Display the specified resource.
    */
    public function show(User $user)
    {
        // $user->load(['roles', 'groups']); // Cargar relaciones
        return view('admin.users.show', compact('user'));
    }
    
    /**
    * Show the form for editing the specified resource.
    */
    public function edit(User $user)
    {
        $groups = Group::orderBy('name')->get();
        $roles = Role::orderBy('name')->get(); // 
        return view('admin.users.edit', compact('user', 'groups', 'roles'));
    }
    
    /**
    * Update the specified resource in storage.
    */
    public function update(UserRequest $request, User $user)
    {
        $userData = [
            'name' => $request->name,
            'email' => $request->email,
        ];
        
        if ($request->filled('password')) {
            $userData['password'] = bcrypt($request->password);
        }
        
        $user->update($userData);
        
        // Sincronizar roles
        if ($request->has('roles')) {
            // Obtener los roles por ID
            $roles = Role::whereIn('id', $request->roles)->get();
            $user->syncRoles($roles);
        }
        return redirect()->route('users.index')->with('success', 'Usuario actualizado correctamente.');
    }
    
    /**
    * Remove the specified resource from storage.
    */
    public function destroy(User $user)
    {
        $user->groups()->detach();
        
        $user->delete();
        return redirect()->route('users.index')->with('success', 'Usuario eliminado correctamente.');
    }
}
