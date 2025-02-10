<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Scenario;
use Illuminate\Http\Request;
use App\Models\Category;
use App\Http\Requests\ScenarioRequest; // Asegúrate de importar el request
use App\Models\DesaTrainer;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Routing\Controllers\Middleware;



class ScenarioController extends Controller implements HasMiddleware
{
    public static function middleware(): array
    {
        return [
            new Middleware('role:Administrador', ['index', 'create', 'store', 'edit', 'update', 'destroy']),
        ];
    }

    protected $allowedPerPage = [10, 25, 50, 100];
    
    public function index(Request $request)
    {

        $perPage = in_array($request->input('per_page'), $this->allowedPerPage) ? $request->input('per_page') : 10;
        
        $sortField = $request->get('sortField', 'title');
        $sortDirection = $request->get('sortDirection', 'asc');
        
        $scenarios = Scenario::with('category')
        ->orderByField($sortField, $sortDirection)
        ->filterByTitle($request->get('search'))
        ->filterByCategory($request->get('category_id'))
        ->filterByDesaTrainer($request->get('desatrainer_id'))
        ->paginate($perPage);

        //add $desatrainers
        $desatrainers = DesaTrainer::pluck('name', 'id');
        $categories = Category::pluck('name', 'id');
        
        return view('admin.scenarios.index', compact('scenarios', 'categories', 'desatrainers'));
    }
    /**
    * Show the form for creating a new resource.
    */
    public function create()
    {
        $categories = Category::pluck('name', 'id');
        $desaTrainers = DesaTrainer::pluck('name', 'id');
        return view('admin.scenarios.create', compact('categories', 'desaTrainers'));
    }
    
    /**
    * Store a newly created resource in storage.
    */
    public function store(ScenarioRequest $request)
    {        
        Scenario::create($request->all());
        return redirect()->route('scenarios.index')
        ->with('success', 'Escenario creado exitosamente.');
    }
    
    /**
    * Display the specified resource.
    */
    public function show(Scenario $scenario)
    {
        return view('admin.scenarios.show', compact('scenario'));
        
    }
    
    /**
    * Show the form for editing the specified resource.
    */
    public function edit(Scenario $scenario)
    {
        $categories = Category::pluck('name', 'id');
        $desaTrainers = Desatrainer::pluck('name', 'id');
        return view('admin.scenarios.edit', compact('scenario', 'categories', 'desaTrainers'));
    }
    
    /**
    * Update the specified resource in storage.
    */
    public function update(ScenarioRequest $request, Scenario $scenario)
    {
        $scenario->update($request->all());        
        return redirect()->route('scenarios.index', $scenario)
        ->with('success', 'Escenario actualizado exitosamente.');
    }
    
    /**
    * Remove the specified resource from storage.
    */
    public function destroy(Scenario $scenario)
    {
        $scenario->delete();
        return redirect()->route('scenarios.index')
        ->with('success', 'Escenario eliminado exitosamente.');
    }
    
    
    public function playList(Request $request)
    {
        // Obtener todas las categorías
        $categories = Category::all();
        
        // Si la categoría está seleccionada, mostramos la vista con Livewire
        if ($request->has('category_id')) {
            return view('scenarios.play-list', compact('categories'));
        }
        
        // Si no hay categoría seleccionada, mostramos la vista de selección
        return view('scenarios.select-category', compact('categories'));
    }
    
    public function play(Scenario $scenario)
    {
        if (!$scenario->desaTrainer) {
            return redirect()->back()->with('error', 'Este escenario no tiene un DESA Trainer asignado.');
        }
        
        return view('scenarios.play', compact('scenario'));
    }
    
}
