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

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <nav class="bg-blue-600 p-4 text-white flex justify-between">
<div>
<a href="{{ route('cursos.index') }}" class="mr-4">Cursos</a>
<a href="{{ route('personas.index') }}" class="mr-4">Personas</a>
<a href="{{ route('inscripciones.index') }}">Inscripciones</a>
</div>
<div>
@auth
<span>{{ auth()->user()->name }} ({{ auth()->user()->role }})</span>
<form action="{{ route('logout') }}" method="POST" class="inline">
@csrf
<button type="submit" class="ml-2 bg-red-500 px-3 py-1
rounded">Salir</button>
</form>
@endauth
</div>
</nav>
    <body class="font-sans antialiased">
        <div class="min-h-screen bg-gray-100">
            @include('layouts.navigation')

            <!-- Page Heading -->
            @isset($header)
                <header class="bg-white shadow">
                    <div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
                        {{ $header }}
                    </div>
                </header>
            @endisset

            <!-- Page Content -->
            <main>
                {{ $slot }}
            </main>
        </div>
    </body>
</html>
