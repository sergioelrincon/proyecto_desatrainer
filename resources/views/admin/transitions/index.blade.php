@extends('adminlte::page')

@section('title', 'Listado de Transiciones')

@section('content_header')
    <h1>Transiciones</h1>
@endsection

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="bg-default p-4 d-flex align-items-center justify-content-between">
                <div class="buttons">
                    <a href="{{ route('transitions.create') }}" class="btn btn-info btn-sm">
                        <i class="fa fa-plus fa-fw"></i> Crear nueva transición
                    </a>
                </div>
            </div>
            
            <div class="card-body">
                <!-- Formulario de búsqueda y filtros -->
                <form method="GET" action="{{ route('transitions.index') }}" class="mb-4">
                    <div class="row">
                        <div class="col-md-2">
                            <select name="per_page" class="form-control mb-2">
                                <option value="10" {{ request('per_page') == 10 ? 'selected' : '' }}>Mostrar 10</option>
                                <option value="25" {{ request('per_page') == 25 ? 'selected' : '' }}>Mostrar 25</option>
                                <option value="50" {{ request('per_page') == 50 ? 'selected' : '' }}>Mostrar 50</option>
                                <option value="100" {{ request('per_page') == 100 ? 'selected' : '' }}>Mostrar 100</option>
                            </select>
                        </div>
                        <div class="col-md-2">
                            <select name="from_instruction_id" class="form-control mb-2">
                                <option value="">Instrucción origen</option>
                                @foreach($instructions as $id => $name)
                                    <option value="{{ $id }}" {{ request('from_instruction_id') == $id ? 'selected' : '' }}>
                                        {{ $name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-2">
                            <select name="to_instruction_id" class="form-control mb-2">
                                <option value="">Instrucción destino</option>
                                @foreach($instructions as $id => $name)
                                    <option value="{{ $id }}" {{ request('to_instruction_id') == $id ? 'selected' : '' }}>
                                        {{ $name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        
                        <div class="col-md-2">
                            <select name="trigger" class="form-control mb-2">
                                <option value="">Tipo de disparador</option>
                                @foreach($triggerTypes as $value => $label)
                                    <option value="{{ $value }}" {{ request('trigger') == $value ? 'selected' : '' }}>
                                        {{ $label }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-md-2">
                            <select name="scenario_id" class="form-control mb-2">
                                <option value="">Seleccionar escenario</option>
                                @foreach($scenarios as $id => $title)
                                    <option value="{{ $id }}" {{ request('scenario_id') == $id ? 'selected' : '' }}>
                                        {{ $title }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-md-2">
                            <input type="text" name="search" value="{{ request('search') }}" 
                                placeholder="Buscar..." class="form-control mb-2">
                        </div>
                        <div class="col-md-2">
                            <button type="submit" class="btn btn-primary mb-2">Buscar</button>
                            <a href="{{ route('transitions.index') }}" class="btn btn-secondary mb-2">Limpiar</a>
                        </div>
                    </div>
                </form>
                
                <!-- Tabla de transiciones -->
                <table class="table table-bordered table-striped">
                    <thead>
                        <tr>
                            <th>
                                <a href="{{ route('transitions.index', ['sortField' => 'id', 'sortDirection' => request('sortDirection') == 'asc' ? 'desc' : 'asc'] + request()->all()) }}">
                                    ID @if(request('sortField') == 'id') <i class="fa fa-sort-{{ request('sortDirection') == 'asc' ? 'up' : 'down' }}"></i> @endif
                                </a>
                            </th>
                            <th>Escenario</th>
                            <th width="30%">
                                <a href="{{ route('transitions.index', ['sortField' => 'from_instruction_id', 'sortDirection' => request('sortDirection') == 'asc' ? 'desc' : 'asc'] + request()->all()) }}">
                                    Instrucción Origen @if(request('sortField') == 'from_instruction_id') <i class="fa fa-sort-{{ request('sortDirection') == 'asc' ? 'up' : 'down' }}"></i> @endif
                                </a>
                            </th>
                            <th width="30%">
                                <a href="{{ route('transitions.index', ['sortField' => 'to_instruction_id', 'sortDirection' => request('sortDirection') == 'asc' ? 'desc' : 'asc'] + request()->all()) }}">
                                    Instrucción Destino @if(request('sortField') == 'to_instruction_id') <i class="fa fa-sort-{{ request('sortDirection') == 'asc' ? 'up' : 'down' }}"></i> @endif
                                </a>
                            </th>
                            <th>
                                <a href="{{ route('transitions.index', ['sortField' => 'trigger', 'sortDirection' => request('sortDirection') == 'asc' ? 'desc' : 'asc'] + request()->all()) }}">
                                    Disparador @if(request('sortField') == 'trigger') <i class="fa fa-sort-{{ request('sortDirection') == 'asc' ? 'up' : 'down' }}"></i> @endif
                                </a>
                            </th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($transitions as $transition)
                        <tr>
                            <td>{{ $transition->id }}</td>
                            <td>{{ $transition->fromInstruction->scenario->title }}</td>
                            <td>{{ $transition->fromInstruction->title }}</td>
                            <td>{{ $transition->toInstruction->title }}</td>
                            <td>
                                <span class="badge badge-{{ $transition->trigger === 'time' ? 'info' : ($transition->trigger === 'user_choice' ? 'success' : 'warning') }}">
                                    {{ $transition->trigger_name }}
                                </span>
                            </td>
                            <td>
                                {{-- <a href="{{ route('transitions.show', $transition->id) }}" class="btn btn-sm btn-info" title="Ver">
                                    <i class="fas fa-eye"></i>
                                </a> --}}
                                <a href="{{ route('transitions.edit', $transition->id) }}" class="btn btn-sm btn-warning" title="Editar">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <form action="{{ route('transitions.destroy', $transition->id) }}" method="POST" style="display:inline;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger delete-transition" title="Eliminar" data-id="{{ $transition->id }}">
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
                    {{ $transitions->links() }}
                </div>
                <div class="mt-4">
                    {{ __('Showing') }} {{ $transitions->firstItem() }} {{ __('to') }} {{ $transitions->lastItem() }}
                    {{ __('of') }} {{ $transitions->total() }} {{ __('results') }}
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('css')
<style>
    .badge {
        font-size: 0.9em;
        padding: 0.5em 0.75em;
    }
</style>
@endsection

@section('js')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        // Manejo de eliminación con SweetAlert2
        document.querySelectorAll('.delete-transition').forEach(button => {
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
        
        // Mostrar mensaje de éxito con SweetAlert2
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