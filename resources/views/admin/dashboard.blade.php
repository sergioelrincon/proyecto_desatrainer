@extends('adminlte::page')

@section('title', 'Admin Dashboard')

@section('content_header')
    <h1>Admin Dashboard</h1>
@endsection

@section('content')

    <div class="row">
        <div class="col-md-6">
            <div class="small-box bg-info">
                <div class="inner">
                    <h3>Simulación</h3>
                    <p>Ejecuta la simulación de nuestros escenarios</p>
                </div>
                <div class="icon">
                    <i class="fas fa-heartbeat fa-2x"></i>
                </div>
                <a href="{{ route('scenarios.play-list') }}" class="small-box-footer">
                    Ver más <i class="fas fa-arrow-circle-right"></i>
                </a>
            </div>
        </div>

@endsection