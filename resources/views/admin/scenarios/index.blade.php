@extends('adminlte::page')

@section('title', 'Listado de Escenarios')

@section('content_header')
    <h1>Escenarios</h1>
@endsection

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="bg-default p-4 d-flex align-items-center justify-content-between">
                <div class="buttons">
                    <a href="{{ route('scenarios.create') }}" class="btn btn-info btn-sm">
                        <i class="fa fa-plus fa-fw"></i> Crear nuevo escenario
                    </a>
                </div>
            </div>
            
            <div class="card-body">
                <!-- Formulario de búsqueda y filtros -->
                <form method="GET" action="{{ route('scenarios.index') }}" class="mb-4">
                    <div class="row">
                        <div class="col-md-2">
                            <select name="per_page" class="form-control mb-2">
                                <option value="10" {{ request('per_page') == 10 ? 'selected' : '' }}>Mostrar 10</option>
                                <option value="25" {{ request('per_page') == 25 ? 'selected' : '' }}>Mostrar 25</option>
                                <option value="50" {{ request('per_page') == 50 ? 'selected' : '' }}>Mostrar 50</option>
                                <option value="100" {{ request('per_page') == 100 ? 'selected' : '' }}>Mostrar 100</option>
                            </select>
                        </div>
                        <div class="col-md-3">
                            <input type="text" name="search" value="{{ request('search') }}" 
                                placeholder="Buscar por título" class="form-control mb-2">
                        </div>
                        <div class="col-md-3">
                            <select name="category_id" class="form-control mb-2">
                                <option value="">Todas las categorías</option>
                                @foreach($categories as $id => $name)
                                    <option value="{{ $id }}" {{ request('category_id') == $id ? 'selected' : '' }}>
                                        {{ $name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-3">
                            <select name="desatrainer_id" class="form-control mb-2">
                                <option value="">Seleccionar DesaTrainer</option>
                                @foreach($desatrainers as $id => $name)
                                    <option value="{{ $id }}" {{ request('desatrainer_id') == $id ? 'selected' : '' }}>
                                        {{ $name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-4">
                            <button type="submit" class="btn btn-primary mb-2">Buscar</button>
                            <a href="{{ route('scenarios.index') }}" class="btn btn-secondary mb-2">Limpiar</a>
                        </div>
                    </div>
                </form>
                
                <!-- Tabla de escenarios -->
                <table class="table table-bordered table-striped">
                    <thead>
                        <tr>
                            <th>
                                <a href="{{ route('scenarios.index', ['sortField' => 'title', 'sortDirection' => request('sortDirection') == 'asc' ? 'desc' : 'asc'] + request()->all()) }}">
                                    Título @if(request('sortField') == 'title') <i class="fa fa-sort-{{ request('sortDirection') == 'asc' ? 'up' : 'down' }}"></i> @endif
                                </a>
                            </th>
                            <th>
                                <a href="{{ route('scenarios.index', ['sortField' => 'category_id', 'sortDirection' => request('sortDirection') == 'asc' ? 'desc' : 'asc'] + request()->all()) }}">
                                    Categoría @if(request('sortField') == 'category_id') <i class="fa fa-sort-{{ request('sortDirection') == 'asc' ? 'up' : 'down' }}"></i> @endif
                                </a>
                            </th>
                            <th>DesaTrainer</th>
                            <th>Descripción</th>
                            <th>Dispositivo</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($scenarios as $scenario)
                        <tr>
                            <td>{{ $scenario->title }}</td> 
                            <td>{{ $scenario->category->name }}</td>
                            <td>{!! $scenario->description !!}</td>
                            <td>{{ $scenario->desaTrainer->name ?? 'Sin trainer' }}</td>
                            <td>
                                <a href="{{ route('scenarios.show', $scenario->id) }}" 
                                    class="btn btn-sm btn-info" 
                                    data-toggle="tooltip" 
                                    data-placement="top" 
                                    title="Ver detalles">
                                     <i class="fas fa-eye"></i>
                                 </a>
                                <a href="{{ route('scenarios.edit', $scenario->id) }}" class="btn btn-sm btn-warning" title="Editar">
                                    <i class="fas fa-edit"></i>
                                </a>
                               {{-- <a href="{{ route('instructions.index', ['scenario_id' => $scenario->id]) }}" 
                                    class="btn btn-sm btn-secondary" 
                                    title="Ver instrucciones">
                                     <i class="fas fa-eye"></i> Ver instrucciones
                                 </a>
                                 <a href="{{ route('instructions.create', ['scenario_id' => $scenario->id]) }}" 
                                    class="btn btn-sm btn-success" 
                                    title="Crear instrucción">
                                     <i class="fas fa-plus"></i> Nueva Instrucción
                                 </a> --}}
                                <form action="{{ route('scenarios.destroy', $scenario->id) }}" method="POST" style="display:inline;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger delete-scenario" title="Eliminar" data-id="{{ $scenario->id }}">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
                
                <!-- Paginación -->
                <div class="mt-4">
                    {{ $scenarios->links() }}
                </div>
                <div class="mt-4">
                    {{ __('Showing') }} {{ $scenarios->firstItem() }} {{ __('to') }} {{ $scenarios->lastItem() }}
                    {{ __('of') }} {{ $scenarios->total() }} {{ __('results') }}
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('js')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        document.querySelectorAll('.delete-scenario').forEach(button => {
            button.addEventListener('click', function(e) {
                e.preventDefault();
                const form = this.closest('form');
                
                Swal.fire({
                    title: '¿Estás seguro?',
                    text: "¡No podrás revertir esta acción!",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#3085d6',
                    cancelButtonColor: '#d33',
                    confirmButtonText: 'Sí, eliminar',
                    cancelButtonText: 'Cancelar'
                }).then((result) => {
                    if (result.isConfirmed) {
                        form.submit();
                    }
                });
            });
        });
        
        @if(session('success'))
        Swal.fire({
            icon: 'success',
            title: '¡Éxito!',
            text: '{{ session('success') }}',
            showConfirmButton: false,
            timer: 3000
        });
        @endif
        
        @if(session('error'))
        Swal.fire({
            icon: 'error',
            title: '¡Error!',
            text: '{{ session('error') }}',
            showConfirmButton: false,
            timer: 3000
        });
        @endif
    });
</script>
@endsection