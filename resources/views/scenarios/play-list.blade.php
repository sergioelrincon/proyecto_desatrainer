@extends('adminlte::public')

@section('title', 'Escenarios Disponibles')

@section('content_header')
<div class="row mb-2">
    <div class="col-sm-6">
        <h1>Escenarios Disponibles</h1>
    </div>
    <div class="col-sm-6">
        <div class="float-sm-right">
            <a href="{{ route('scenarios.play-list') }}">
                <x-button type="button">
                    <i class="fas fa-arrow-left mr-1"></i> Volver
                </x-button>
            </a>
        </div>
    </div>
</div>
@stop

@section('content')
    <livewire:scenarios-list :categoryId="request('category_id')" />
@stop