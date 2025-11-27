<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>{{ config('app.name', 'Laravel') }}</title>

        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="antialiased bg-gray-50 dark:bg-gray-900">
        
        <nav class="bg-white dark:bg-gray-800 shadow-sm">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex justify-between items-center h-16">
                    <a href="{{ url('/') }}" class="flex-shrink-0 font-extrabold text-2xl text-blue-600 dark:text-blue-400">
                        {{ config('app.name', 'Aplicación') }}
                    </a>

                    <div>
                        @if (Route::has('login'))
                            <div class="space-x-4">
                                @auth
                                    <a href="{{ url('/dashboard') }}" class="text-sm text-gray-700 dark:text-gray-300 hover:text-blue-600 font-semibold transition">Dashboard</a>
                                @else
                                    <a href="{{ route('login') }}" class="text-sm text-gray-700 dark:text-gray-300 hover:text-blue-600 font-semibold transition">Iniciar Sesión</a>

                                    @if (Route::has('register'))
                                        <a href="{{ route('register') }}" class="ml-4 px-4 py-2 text-sm font-semibold text-white bg-blue-600 rounded-lg hover:bg-blue-700 transition shadow-md">
                                            Registrarse
                                        </a>
                                    @endif
                                @endauth
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </nav>
        <header class="py-20 lg:py-32">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
                
                <h1 class="text-4xl sm:text-5xl lg:text-7xl font-extrabold tracking-tight text-gray-900 dark:text-white mb-6">
                    <span class="block">Gestión de Personas</span>
                    <span class="block text-blue-600 dark:text-blue-400 mt-2">Construida con Laravel y Livewire</span>
                </h1>
                
                <p class="mt-4 max-w-3xl mx-auto text-xl text-gray-600 dark:text-gray-400">
                    La plataforma ideal para administrar registros de personas con una interfaz moderna, rápida y segura.
                </p>
                
                <div class="mt-10 flex flex-col sm:flex-row justify-center items-center gap-4">
                    @auth
                        <a href="{{ url('/dashboard') }}" class="px-8 py-3 text-lg font-medium text-white bg-green-500 border border-transparent rounded-lg hover:bg-green-600 shadow-xl transition duration-300">
                            Ir al Dashboard
                        </a>
                    @else
                        <a href="{{ route('register') }}" class="px-8 py-3 text-lg font-medium text-white bg-blue-600 border border-transparent rounded-lg hover:bg-blue-700 shadow-xl transition duration-300 transform hover:scale-105">
                            Comenzar Ahora →
                        </a>
                        <a href="#team" class="px-8 py-3 text-lg font-medium text-blue-600 bg-white border border-blue-600 rounded-lg hover:bg-blue-50 hover:text-blue-700 shadow-md transition duration-300">
                            Conocer al Equipo
                        </a>
                    @endauth
                </div>
            </div>
        </header>
        <section id="team" class="py-16 bg-white dark:bg-gray-800">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <h2 class="text-3xl font-extrabold text-gray-900 dark:text-white text-center mb-12">
                    Desarrollado por el Equipo
                </h2>
                <div class="max-w-md mx-auto p-6 bg-gray-100 dark:bg-gray-700 rounded-lg shadow-xl">
                    <ul class="space-y-4">
                        <li class="flex items-center text-gray-900 dark:text-white text-lg">
                            <span class="font-medium mr-3 text-blue-600 dark:text-blue-400">👤</span> 
                            **Jorge Alberto Bustamante Galarza**
                        </li>
                        <li class="flex items-center text-gray-900 dark:text-white text-lg">
                            <span class="font-medium mr-3 text-blue-600 dark:text-blue-400">👤</span> 
                            **Sheyla Yerlin Perez Terrazas**
                        </li>
                        <li class="flex items-center text-gray-900 dark:text-white text-lg">
                            <span class="font-medium mr-3 text-blue-600 dark:text-blue-400">👤</span> 
                            **Jeremias Martinez Pinto**
                        </li>
                    </ul>
                </div>
            </div>
        </section>
        <footer class="py-6 bg-gray-800 dark:bg-gray-900 text-center text-gray-400">
            © {{ date('Y') }} {{ config('app.name', 'Aplicación') }}. Desarrollado con Laravel y Jetstream.
        </footer>
        </body>
</html>