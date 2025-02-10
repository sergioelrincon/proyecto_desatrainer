@extends('adminlte::page')

@section('title', 'Listado de Grupos')

@section('content_header')
<h1>Grupos</h1>
@endsection

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="bg-default p-4 d-flex align-items-center justify-content-between">
                <div class="buttons">
                    @if(auth()->user()->hasRole('Administrador'))
                    <a href="{{ route('groups.create') }}" class="btn btn-info btn-sm">
                        <i class="fa fa-plus fa-fw"></i> Crear nuevo grupo
                    </a>
                    @endif
                </div>
            </div>
            
            <div class="card-body">
                <!-- Formulario de búsqueda y filtros -->
                <form method="GET" action="{{ route('groups.index') }}" class="mb-4 d-flex flex-wrap">
                    <!-- Selector de cantidad de registros por página -->
                    <select name="per_page" class="form-control mb-2 mr-2">
                        <option value="10" {{ request('per_page') == 10 ? 'selected' : '' }}>Mostrar 10 registros</option>
                        <option value="25" {{ request('per_page') == 25 ? 'selected' : '' }}>Mostrar 25 registros</option>
                        <option value="50" {{ request('per_page') == 50 ? 'selected' : '' }}>Mostrar 50 registros</option>
                        <option value="100" {{ request('per_page') == 100 ? 'selected' : '' }}>Mostrar 100 registros</option>
                    </select> 
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Buscar por nombre" class="form-control mb-2 mr-2">
                    <button type="submit" class="btn btn-primary mb-2 mr-2">Buscar</button>
                    <a href="{{ route('groups.index') }}" class="btn btn-secondary mb-2">Limpiar</a>
                </form>
                
                <!-- Tabla de grupos -->
                <table class="table table-bordered table-striped">
                    <thead>
                        <tr>
                            <th>
                                <a href="{{ route('groups.index', ['sortField' => 'name', 'sortDirection' => request('sortDirection') == 'asc' ? 'desc' : 'asc'] + request()->all()) }}">
                                    Nombre @if(request('sortField') == 'name') <i class="fa fa-sort-{{ request('sortDirection') == 'asc' ? 'up' : 'down' }}"></i> @endif
                                </a>
                            </th>
                            <th>Descripción</th>
                            <th>Estado</th>
                            <th>Usuarios</th>
                            <th>Escenarios</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($groups as $group)
                        <tr>
                            <td>{{ $group->name }}</td>
                            <td>{{ Str::limit($group->description, 50) }}</td>
                            <td>
                                <span class="badge badge-{{ $group->active ? 'success' : 'danger' }}">
                                    {{ $group->active ? 'Activo' : 'Inactivo' }}
                                </span>
                            </td>
                            <td>
                                <span class="badge badge-info">
                                    {{ $group->users->count() }} usuarios
                                </span>
                            </td>
                            <td>
                                <span class="badge badge-info">
                                    {{ $group->scenarios->count() }} escenarios
                                </span>
                            </td>
                            <td>
                                <a href="{{ route('groups.show', $group->id) }}" class="btn btn-sm btn-info" title="Ver">
                                    <i class="fas fa-eye"></i>
                                </a>
                                <a href="{{ route('groups.edit', $group->id) }}" class="btn btn-sm btn-warning" title="Editar">
                                    <i class="fas fa-edit"></i>
                                </a>
                                @if(auth()->user()->hasRole('Administrador'))
                                <form action="{{ route('groups.destroy', $group->id) }}" method="POST" style="display:inline;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger delete-group" title="Eliminar" data-id="{{ $group->id }}">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                                @endif
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
                
                <!-- Paginación -->
                <div class="mt-4">
                    {{ $groups->links() }}
                </div>
                <div class="mt-4">
                    {{ __('Showing') }} {{ $groups->firstItem() }} {{ __('to') }} {{ $groups->lastItem() }}
                    {{ __('of') }} {{ $groups->total() }} {{ __('results') }}
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('js')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        // Manejo de eliminación con SweetAlert2
        document.querySelectorAll('.delete-group').forEach(button => {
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