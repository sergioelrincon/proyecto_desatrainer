@extends('adminlte::page')

@section('title', 'Editar Grupo')

@section('content_header')
    <h1 class="m-0 text-dark">Editar Grupo</h1>
@stop

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <form action="{{ route('groups.update', $group->id) }}" method="POST">
                @csrf
                @method('PUT')
                
                <div class="card-header">
                    <h3 class="card-title">Información del Grupo</h3>
                </div>

                <div class="card-body">
                    @if ($errors->any())
                        <div class="alert alert-danger">
                            <ul class="mb-0">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <div class="row">
                        <div class="col-md-12">
                            <div class="form-group">
                                <label for="name">Nombre</label>
                                <input type="text" 
                                       class="form-control @error('name') is-invalid @enderror" 
                                       id="name" 
                                       name="name" 
                                       value="{{ old('name', $group->name) }}" 
                                       required>
                                @error('name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label for="description">Descripción</label>
                                <textarea class="form-control @error('description') is-invalid @enderror" 
                                          id="description" 
                                          name="description" 
                                          rows="3">{{ old('description', $group->description) }}</textarea>
                                @error('description')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="form-group">
                                <div class="custom-control custom-switch">
                                    <input type="checkbox" 
                                           class="custom-control-input" 
                                           id="active" 
                                           name="active" 
                                           value="1" 
                                           {{ old('active', $group->active) ? 'checked' : '' }}>
                                    <label class="custom-control-label" for="active">Activo</label>
                                </div>
                            </div>

                            <div class="form-group">
                                <label for="users">Usuarios</label>
                                <select name="users[]" 
                                        id="users" 
                                        class="select2 form-control @error('users') is-invalid @enderror" 
                                        multiple="multiple" 
                                        data-placeholder="Selecciona los usuarios">
                                    @foreach($users as $user)
                                        <option value="{{ $user->id }}" 
                                            {{ (collect(old('users', $group->users->pluck('id')))->contains($user->id)) ? 'selected' : '' }}>
                                            {{ $user->name }} ({{ $user->email }})
                                        </option>
                                    @endforeach
                                </select>
                                @error('users')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label for="scenarios">Escenarios</label>
                                <select name="scenarios[]" 
                                        id="scenarios" 
                                        class="select2 form-control @error('scenarios') is-invalid @enderror" 
                                        multiple="multiple" 
                                        data-placeholder="Selecciona los escenarios">
                                    @foreach($scenarios as $scenario)
                                        <option value="{{ $scenario->id }}" 
                                            {{ (collect(old('scenarios', $group->scenarios->pluck('id')))->contains($scenario->id)) ? 'selected' : '' }}>
                                            {{ $scenario->title }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('scenarios')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>
                </div>

                <div class="card-footer">
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save"></i> Guardar Cambios
                    </button>
                    <a href="{{ route('groups.show', $group->id) }}" class="btn btn-secondary">
                        <i class="fas fa-times"></i> Cancelar
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>
@stop

@section('css')
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    <link href="https://cdn.jsdelivr.net/npm/select2-bootstrap4-theme@1.0.0/dist/select2-bootstrap4.min.css" rel="stylesheet" />
    <style>
        .select2-container--bootstrap4 .select2-selection--multiple {
            min-height: 38px;
        }
    </style>
@stop

@section('js')
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    <script>
        $(document).ready(function() {
            $('.select2').select2({
                theme: 'bootstrap4',
                width: '100%',
                language: {
                    noResults: function() {
                        return "No se encontraron resultados";
                    }
                }
            });
        });
    </script>
@stop