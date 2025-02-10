@extends('adminlte::master')

@section('adminlte_css')
@stack('css')
@yield('css')
@stop

@section('body')
<!-- Navbar -->

<nav class="bg-white shadow">
    <div class="container mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16">
            <div class="flex">
                <a href="{{ url('/') }}" class="flex items-center">
                    <i class="fas fa-heartbeat text-2xl text-green-500"></i>
                    <span class="ml-2 font-bold"><strong>Desa</strong></span>Trainer
                </a>
            </div>
            <div class="flex items-center">
                @auth
                <x-dropdown align="right" width="48">
                    <x-slot name="trigger">
                        <x-button type="button" class="inline-flex items-center">
                            <i class="fas fa-user mr-2"></i>
                            {{ Auth::user()->name }}
                            <i class="fas fa-angle-down ml-2"></i>
                        </x-button>
                    </x-slot>
                    
                    <x-slot name="content">
                        @if(!Auth::user()->hasRole('Alumno'))
                        <x-dropdown-link href="{{ route('dashboard') }}">
                            <i class="fas fa-tachometer-alt fa-fw mr-2"></i>
                            {{ __('Dashboard') }}
                        </x-dropdown-link>
                        @endif
                        
                        <!-- Authentication -->
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <x-dropdown-link href="{{ route('logout') }}"
                            onclick="event.preventDefault();
                                                this.closest('form').submit();">
                            <i class="fas fa-sign-out-alt fa-fw mr-2"></i>
                            {{ __('Cerrar sesión') }}
                        </x-dropdown-link>
                    </form>
                </x-slot>
            </x-dropdown>
            @else
            <div>
                <a href="{{ route('login') }}">
                    <x-button type="button">
                        {{ __('Acceder') }}
                    </x-button>
                </a>
            </div>
            @endauth
        </div>
    </div>
</div>
</nav>

<!-- Content Wrapper -->
<div class="content-wrapper" style="margin-left: 0;">
    <!-- Content Header -->
    @hasSection('content_header')
    <div class="content-header">
        <div class="container">
            <div class="row mb-2">
                <div class="col-sm-12">
                    <h1>@yield('content_header')</h1>
                </div>
            </div>
        </div>
    </div>
    @endif
    
    <!-- Main Content -->
    <div class="content">
        <div class="container">
            @yield('content')
        </div>
    </div>
</div>

<!-- Footer -->
<footer class="main-footer" style="margin-left: 0;">
    <div class="container">
        <div class="float-right d-none d-sm-inline">
            Version 1.0
        </div>
        <strong>Copyright &copy; {{ date('Y') }} <a href="{{ url('/') }}">DesaTrainer</a>.</strong> 
        Todos los derechos reservados.
    </div>
</footer>
@stop

@section('adminlte_js')
@stack('js')
@yield('js')
@stop