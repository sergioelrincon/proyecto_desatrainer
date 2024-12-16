@extends('adminlte::page')

@section('title', 'Escenarios Disponibles')

@section('content_header')
    <h1>Escenarios Disponibles</h1>
@stop

@section('content')

<!-- Si hay escenarios para la categoría seleccionada -->
@if($scenarios->isNotEmpty())
    <div class="row">
        @foreach($scenarios as $scenario)
        <div class="col-md-4 mb-4">
            <div class="card h-100">
                @if($scenario->desaTrainer)
                    <div class="ribbon-wrapper">
                        <div class="ribbon bg-success">
                            DESA
                        </div>
                    </div>
                @endif
                <div class="card-body">
                    <h5 class="card-title">{{ $scenario->title }}</h5>
                    <p class="card-text">{{ Str::limit($scenario->description, 100) }}</p>
                    
                    <div class="mt-3">
                        <small class="text-muted">
                            <i class="fas fa-layer-group"></i> 
                            Categoría: {{ $scenario->category->name }}
                        </small>
                    </div>
                    
                    <div class="mt-2">
                        <small class="text-muted">
                            <i class="fas fa-list"></i> 
                            {{ $scenario->instructions->count() }} instrucciones
                        </small>
                    </div>

                    @if($scenario->desaTrainer)
                        <div class="mt-2">
                            <small class="text-muted">
                                <i class="fas fa-heartbeat"></i> 
                                DESA: {{ $scenario->desaTrainer->name }}
                                @if($scenario->desaTrainer && $scenario->desaTrainer->image)
                                <img src="{{ asset('storage/' . $scenario->desaTrainer->image) }}" alt="{{ $scenario->desaTrainer->name }}" class="img-fluid" style="max-width: 100px;">
                                @else
                                <span class="badge badge-secondary">No asignado</span>
                                @endif
                            </small>
                        </div>
                    @endif
                </div>
                <div class="card-footer bg-transparent">
                    <a href="{{ route('scenarios.play', $scenario) }}" 
                       class="btn btn-success btn-block">
                        <i class="fas fa-play"></i> Iniciar Escenario
                    </a>
                </div>
            </div>
        </div>
        @endforeach
    </div>

@else
    <div class="alert alert-info">
        <i class="fas fa-info-circle"></i> No hay escenarios disponibles para esta categoría.
    </div>
@endif

@stop
