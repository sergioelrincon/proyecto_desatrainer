@extends('adminlte::public')

@section('title', 'Simulación: ' . $scenario->title)

@section('content')
    <livewire:scenario-simulation :scenario="$scenario" />
@endsection