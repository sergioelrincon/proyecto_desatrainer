@extends('adminlte::page')

@section('title', 'Detalles del Grupo')

@section('content_header')
    <h1 class="m-0 text-dark">Detalles del Grupo</h1>
@stop

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">Información del Grupo</h3>
                <div class="card-tools">
                    <a href="{{ route('groups.index') }}" class="btn btn-sm btn-info">
                        <i class="fas fa-arrow-left"></i> Volver
                    </a>
                    <a href="{{ route('groups.edit', $group->id) }}" class="btn btn-sm btn-warning">
                        <i class="fas fa-edit"></i> Editar
                    </a>
                </div>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-12">
                        <div class="table-responsive">
                            <table class="table table-bordered">
                                <tbody>
                                    <tr>
                                        <th style="width: 30%">ID</th>
                                        <td>{{ $group->id }}</td>
                                    </tr>
                                    <tr>
                                        <th>Nombre</th>
                                        <td>{{ $group->name }}</td>
                                    </tr>
                                    <tr>
                                        <th>Descripción</th>
                                        <td>{{ $group->description ?? 'Sin descripción' }}</td>
                                    </tr>
                                    <tr>
                                        <th>Estado</th>
                                        <td>
                                            <span class="badge badge-{{ $group->active ? 'success' : 'danger' }}">
                                                {{ $group->active ? 'Activo' : 'Inactivo' }}
                                            </span>
                                        </td>
                                    </tr>
                                    <tr>
                                        <th>Fecha de Creación</th>
                                        <td>{{ $group->created_at->format('d/m/Y H:i') }}</td>
                                    </tr>
                                    <tr>
                                        <th>Última Actualización</th>
                                        <td>{{ $group->updated_at->format('d/m/Y H:i') }}</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>

                        <!-- Usuarios del grupo -->
                        <div class="mt-4">
                            <h4>Usuarios del Grupo</h4>
                            <div class="table-responsive">
                                <table class="table table-bordered table-striped">
                                    <thead>
                                        <tr>
                                            <th>ID</th>
                                            <th>Nombre</th>
                                            <th>Email</th>
                                            <th>Acciones</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse($group->users as $user)
                                            <tr>
                                                <td>{{ $user->id }}</td>
                                                <td>{{ $user->name }}</td>
                                                <td>{{ $user->email }}</td>
                                                <td>
                                                    <a href="{{ route('users.show', $user->id) }}" 
                                                       class="btn btn-sm btn-info" 
                                                       title="Ver usuario">
                                                        <i class="fas fa-eye"></i>
                                                    </a>
                                                </td>
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="4" class="text-center">No hay usuarios asignados a este grupo</td>
                                            </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                        </div>

                        <!-- Escenarios del grupo -->
                        <div class="mt-4">
                            <h4>Escenarios Asignados</h4>
                            <div class="table-responsive">
                                <table class="table table-bordered table-striped">
                                    <thead>
                                        <tr>
                                            <th>ID</th>
                                            <th>Nombre</th>
                                            <th>Acciones</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse($group->scenarios as $scenario)
                                            <tr>
                                                <td>{{ $scenario->id }}</td>
                                                <td>{{ $scenario->name }}</td>
                                                <td>
                                                    <a href="{{ route('scenarios.show', $scenario->id) }}" 
                                                       class="btn btn-sm btn-info" 
                                                       title="Ver escenario">
                                                        <i class="fas fa-eye"></i>
                                                    </a>
                                                </td>
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="3" class="text-center">No hay escenarios asignados a este grupo</td>
                                            </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@stop

@section('css')
    <style>
        .table th {
            background-color: #f8f9fa;
        }
    </style>
@stop

@section('js')
    <script>
    </script>
@stop