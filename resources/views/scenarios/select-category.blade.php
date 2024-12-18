@extends('adminlte::public')

@section('title', 'Seleccionar Categoría')

@section('content_header')
    <h1><strong>Desa</strong>Trainer</h1>
@stop

@section('content')

<!-- Sección de introducción -->
<div class="card mb-4">
    <div class="card-body">
        <h4 class="text-success"><i class="fas fa-info-circle"></i> Acerca de DesaTrainer</h4>
        <p>DesaTrainer es una plataforma educativa diseñada para el entrenamiento en el uso de desfibriladores externos semiautomáticos (DESA) y primeros auxilios. A través de escenarios simulados, los usuarios pueden:</p>
        
        <div class="row mt-4">
            <div class="col-md-6">
                <ul class="list-unstyled">
                    <li><i class="fas fa-check-circle text-success mr-2"></i> Practicar situaciones de emergencia realistas</li>
                    <li><i class="fas fa-check-circle text-success mr-2"></i> Aprender el manejo correcto de desfibriladores</li>
                    <li><i class="fas fa-check-circle text-success mr-2"></i> Desarrollar habilidades en primeros auxilios</li>
                </ul>
            </div>
            <div class="col-md-6">
                <ul class="list-unstyled">
                    <li><i class="fas fa-check-circle text-success mr-2"></i> Familiarizarse con protocolos de emergencia</li>
                    <li><i class="fas fa-check-circle text-success mr-2"></i> Mejorar la toma de decisiones bajo presión</li>
                    <li><i class="fas fa-check-circle text-success mr-2"></i> Ganar confianza en situaciones críticas</li>
                </ul>
            </div>
        </div>
    </div>
</div>

<!-- Formulario de selección de categoría -->
<div class="mb-4">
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
