@section('plugins.select2', true)

@extends('adminlte::page')


@section('title', 'Listado de Categorías')

@section('content_header')
    <h1>Categorías</h1>
@endsection



@section('content')
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="bg-default p-4 d-flex align-items-center justify-content-between">
                    <div class="buttons">
                        <a href="{{ route('categories.create') }}" class="btn btn-info btn-sm">
                            <i class="fa fa-plus fa-fw"></i> Crear nueva categoría
                        </a>
                    </div>
                </div>

                <div class="card-body">
                    <!-- Formulario de búsqueda y filtros -->
                    <form method="GET" action="{{ route('categories.index') }}" class="mb-4">
                        <div class="row">
                            <!-- Primera columna -->
                            <div class="col-md-2">
                                <!-- Selector de cantidad de registros por página -->
                                <select name="per_page" class="form-control mb-2 mr-2">
                                    <option value="10" {{ request('per_page') == 10 ? 'selected' : '' }}>Mostrar 10
                                        registros</option>
                                    <option value="25" {{ request('per_page') == 25 ? 'selected' : '' }}>Mostrar 25
                                        registros</option>
                                    <option value="50" {{ request('per_page') == 50 ? 'selected' : '' }}>Mostrar 50
                                        registros</option>
                                    <option value="100" {{ request('per_page') == 100 ? 'selected' : '' }}>Mostrar
                                        100
                                        registros</option>
                                </select>
                            </div>
                            <div class="col-md-4">
                                <input type="text" name="search" value="{{ request('search') }}"
                                    placeholder="Buscar por nombre" class="form-control mb-2 mr-2">
                            </div>
                            <div class="col-md-4">
                                <button type="submit" class="btn btn-primary mb-2 mr-2">Buscar</button>
                                <a href="{{ route('categories.index') }}" class="btn btn-secondary mb-2">Limpiar</a>
                            </div>

                        </div>
                    </form>

                    <!-- Tabla de categorías -->
                    <table class="table table-bordered table-striped">
                        <thead>
                            <tr>
                                <th>
                                    <a href="{{ route('categories.index', ['sortField' => 'id', 'sortDirection' => request('sortDirection') == 'asc' ? 'desc' : 'asc'] + request()->all()) }}">
                                        ID 
                                        @if (request('sortField') == 'id')
                                            <i class="fa fa-sort-{{ request('sortDirection') == 'asc' ? 'up' : 'down' }}"></i>
                                        @endif
                                    </a>
                                </th>
                                <th>
                                    <a href="{{ route('categories.index', ['sortField' => 'name', 'sortDirection' => request('sortDirection') == 'asc' ? 'desc' : 'asc'] + request()->all()) }}">
                                        Nombre @if (request('sortField') == 'name')
                                            <i class="fa fa-sort-{{ request('sortDirection') == 'asc' ? 'up' : 'down' }}"></i>
                                        @endif
                                    </a>
                                </th>
                                <th width="50%">Descripción</th>
                                <th>Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($categories as $category)
                                <tr>
                                    <td>{{ $category->id }}</td>
                                    <td>{{ $category->name }}</td>
                                    <td>{{ $category->description }}</td>
                                    <td>
                                        <a href="{{ route('categories.show', $category->id) }}" class="btn btn-sm btn-info"
                                            title="Ver">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                        <a href="{{ route('categories.edit', $category->id) }}"
                                            class="btn btn-sm btn-warning" title="Editar">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <form action="{{ route('categories.destroy', $category->id) }}" method="POST"
                                            style="display:inline;">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-danger delete-category"
                                                title="Eliminar" data-id="{{ $category->id }}">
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
                        {{ $categories->links() }}
                    </div>
                    <div class="mt-4">
                        {{ __('Showing') }} {{ $categories->firstItem() }} {{ __('to') }}
                        {{ $categories->lastItem() }}
                        {{ __('of') }} {{ $categories->total() }} {{ __('results') }}
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('js')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            document.querySelectorAll('.delete-category').forEach(button => {
                button.addEventListener('click', function(e) {
                    e.preventDefault();
                    const form = this.closest('form');
                    Swal.fire({
                        title: '¿Estás seguro?',
                        text: "No podrás revertir esta acción",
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
                    title: '',
                    text: '{{ session('success') }}',
                    showConfirmButton: false,
                    timer: 3000
                });
            @endif

            @if (session('error'))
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
