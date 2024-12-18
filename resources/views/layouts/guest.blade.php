<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Laravel') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

        <!-- Font Awesome -->
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body>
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
                </div>
            </div>
        </nav>

        <!-- Page Content -->
        <div class="font-sans text-gray-900 antialiased">
            {{ $slot }}
        </div>

        <!-- Footer -->
        <footer class="bg-white shadow mt-auto">
            <div class="max-w-7xl mx-auto py-4 px-4 sm:px-6 lg:px-8">
                <div class="flex justify-between items-center">
                    <div>
                        <strong>Copyright &copy; {{ date('Y') }} 
                            <a href="{{ url('/') }}" class="text-green-600 hover:text-green-800">DesaTrainer</a>.
                        </strong> 
                        Todos los derechos reservados.
                    </div>
                    <div class="text-sm text-gray-500">
                        Version 1.0
                    </div>
                </div>
            </div>
        </footer>
    </body>
</html>