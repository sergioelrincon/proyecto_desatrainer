@extends('adminlte::page')

@section('title', 'Editar Grupo')

@section('content_header')
<h1>Editar Grupo</h1>
@endsection

@section('content')
<div class="card">
    <div class="card-body">
        @if ($errors->any())
        <div class="alert alert-danger">
            <ul>
                @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
        @endif
        
        <form action="{{ route('groups.update', $group) }}" method="POST">
            @csrf
            @method('PUT')
            
            <div class="form-group">
                <label for="name">Nombre</label>
                <input type="text" name="name" class="form-control" value="{{ old('name', $group->name) }}" required>
            </div>
            
            <div class="form-group">
                <label for="description">Descripción</label>
                <textarea name="description" class="form-control" rows="3">{{ old('description', $group->description) }}</textarea>
            </div>
            
            <div class="form-group">
                <div class="custom-control custom-switch">
                    <input type="checkbox" class="custom-control-input" id="active" name="active" value="1" 
                    {{ old('active', $group->active) ? 'checked' : '' }}>
                    <label class="custom-control-label" for="active">Activo</label>
                </div>
            </div>
            
            {{-- Sección de asignación de usuarios al grupo --}}
            <div class="card mt-4">
                <div class="card-header">
                    <h3 class="card-title">Asignación de Usuarios al Grupo</h3>
                </div>
                <div class="card-body">
                    {{-- Administradores del Grupo --}}
                    <div class="form-group">
                        <label for="admin_users">Administradores del Grupo</label>
                        <select name="admins[]" 
                        id="admin_users" 
                        class="select2 form-control" 
                        multiple="multiple" 
                        data-placeholder="Selecciona los administradores del grupo"
                        {{ auth()->user()->hasRole('Profesor') ? 'disabled' : '' }}>
                        @foreach($teachers as $user)
                        <option value="{{ $user->id }}" 
                            {{ (collect(old('admins', $group->users()->wherePivot('is_admin', true)->pluck('users.id')))->contains($user->id)) ? 'selected' : '' }}>
                            {{ $user->name }} ({{ $user->email }})
                        </option>
                        @endforeach
                    </select>
                    @if(auth()->user()->hasRole('Profesor'))
                    {{-- Campo oculto para mantener los valores cuando el select está disabled --}}
                    @foreach($group->users()->wherePivot('is_admin', true)->pluck('users.id') as $adminId)
                    <input type="hidden" name="admins[]" value="{{ $adminId }}">
                    @endforeach
                    @endif
                    <small class="form-text text-muted">
                        Estos usuarios podrán gestionar el grupo y configurar los escenarios disponibles.
                    </small>
                </div>
                
                
                {{-- Miembros del Grupo --}}
                <div class="form-group">
                    <label for="member_users">Miembros del Grupo</label>
                    <select name="users[]" id="member_users" class="select2 form-control" multiple="multiple" 
                    data-placeholder="Selecciona los miembros del grupo">
                    @foreach($students as $user)
                    <option value="{{ $user->id }}" 
                        {{ (collect(old('users', $group->users()->wherePivot('is_admin', false)->pluck('users.id')))->contains($user->id)) ? 'selected' : '' }}>
                        {{ $user->name }} ({{ $user->email }})
                    </option>
                    @endforeach
                </select>
                <small class="form-text text-muted">
                    Estos usuarios podrán acceder a los escenarios habilitados para este grupo.
                </small>
            </div>
        </div>
    </div>
    
    {{-- Sección de escenarios --}}
    <div class="card mt-4">
        <div class="card-header">
            <h3 class="card-title">Escenarios Disponibles</h3>
        </div>
        <div class="card-body">
            <div class="form-group">
                <label for="scenarios">Escenarios</label>
                <select name="scenarios[]" id="scenarios" class="select2 form-control" multiple="multiple" 
                data-placeholder="Selecciona los escenarios">
                @foreach($scenarios as $scenario)
                <option value="{{ $scenario->id }}" 
                    {{ (collect(old('scenarios', $group->scenarios->pluck('id')))->contains($scenario->id)) ? 'selected' : '' }}>
                    {{ $scenario->title . ' / ' . $scenario->desaTrainer->name }}
                </option>
                @endforeach
            </select>
            <small class="form-text text-muted">
                Los escenarios seleccionados estarán disponibles para los miembros de este grupo.
            </small>
        </div>
    </div>
</div>

<div class="form-group mt-4">
    <button type="submit" class="btn btn-success">Actualizar Grupo</button>
    <a href="{{ route('groups.index') }}" class="btn btn-secondary">Cancelar</a>
</div>
</form>
</div>
</div>
@endsection

