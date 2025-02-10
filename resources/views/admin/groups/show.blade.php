@extends('adminlte::page')

@section('title', 'Detalles del Grupo')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center">
        <h1>Detalles del Grupo</h1>
        <div>
            <a href="{{ route('groups.edit', $group) }}" class="btn btn-warning">
                <i class="fas fa-edit"></i> Editar
            </a>
            <a href="{{ route('groups.index') }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left"></i> Volver
            </a>
        </div>
    </div>
@stop

@section('content')
    <div class="row">
        <div class="col-12">
            <!-- Información básica del grupo -->
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Información General</h3>
                </div>
                <div class="card-body">
                    <dl class="row">
                        <dt class="col-sm-3">Nombre:</dt>
                        <dd class="col-sm-9">{{ $group->name }}</dd>

                        <dt class="col-sm-3">Descripción:</dt>
                        <dd class="col-sm-9">{{ $group->description ?: 'No hay descripción' }}</dd>

                        <dt class="col-sm-3">Estado:</dt>
                        <dd class="col-sm-9">
                            @if($group->active)
                                <span class="badge badge-success">Activo</span>
                            @else
                                <span class="badge badge-danger">Inactivo</span>
                            @endif
                        </dd>

                        <dt class="col-sm-3">Fecha de creación:</dt>
                        <dd class="col-sm-9">{{ $group->created_at->format('d/m/Y H:i') }}</dd>

                        <dt class="col-sm-3">Última actualización:</dt>
                        <dd class="col-sm-9">{{ $group->updated_at->format('d/m/Y H:i') }}</dd>
                    </dl>
                </div>
            </div>

            <!-- Administradores del grupo -->
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Administradores del Grupo</h3>
                </div>
                <div class="card-body">
                    @if($group->users()->wherePivot('is_admin', true)->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>Nombre</th>
                                        <th>Email</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($group->users()->wherePivot('is_admin', true)->get() as $admin)
                                        <tr>
                                            <td>{{ $admin->name }}</td>
                                            <td>{{ $admin->email }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <p class="text-muted mb-0">No hay administradores asignados.</p>
                    @endif
                </div>
            </div>

            <!-- Miembros del grupo -->
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Miembros del Grupo</h3>
                </div>
                <div class="card-body">
                    @if($group->users()->wherePivot('is_admin', false)->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>Nombre</th>
                                        <th>Email</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($group->users()->wherePivot('is_admin', false)->get() as $member)
                                        <tr>
                                            <td>{{ $member->name }}</td>
                                            <td>{{ $member->email }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <p class="text-muted mb-0">No hay miembros asignados.</p>
                    @endif
                </div>
            </div>

            <!-- Escenarios asignados -->
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Escenarios Disponibles</h3>
                </div>
                <div class="card-body">
                    @if($group->scenarios->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>Título</th>
                                        <th>Descripción</th>
                                        <th>Categoría</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($group->scenarios as $scenario)
                                        <tr>
                                            <td>{{ $scenario->title }}</td>
                                            <td>{!! $scenario->description !!}</td>
                                            <td>{{ $scenario->category->name ?? 'Sin categoría' }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <p class="text-muted mb-0">No hay escenarios asignados.</p>
                    @endif
                </div>
            </div>
        </div>
    </div>
@stop