@extends('adminlte::page')

@section('title', 'Seleccionar Categoría')

@section('content_header')
<h1>Seleccionar Categoría de Escenarios</h1>
@stop

@section('content')

<!-- Formulario de selección de categoría -->
<div class="mb-4">
    <h3>Por favor, seleccione una categoría para continuar:</h3>
    <br>
    <div class="row">
        @foreach($categories as $category)
        <div class="col-md-6 mb-4">
            <div class="small-box 
                @if($category->name == 'DesaTrainers') bg-success 
                @elseif($category->name = "Primeros Auxilios") bg-info
                @else bg-primary @endif">
            
            <div class="inner">
                <h3>{{ $category->name }}</h3>
                <p>{{ Str::limit($category->description, 400) }}</p>
            </div>
            <div class="icon">
                @if($category->name == 'DesaTrainers')
                <i class="fas fa-heartbeat fa-2x"></i>
                @else
                <i class="fas fa-medkit fa-2"></i> <!-- Cruz para primeros auxilios -->
                @endif
            </div>
            <a href="{{ route('scenarios.play-list', ['category_id' => $category->id]) }}" class="small-box-footer">
                Ver Escenarios <i class="fas fa-arrow-circle-right"></i>
            </a>
        </div>
    </div>
    @endforeach
</div>
</div>
@stop
