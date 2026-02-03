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
    <body class="font-sans antialiased">
        <div x-data="{ sidebarOpen: true }" class="min-h-screen bg-slate-950 text-slate-100">
            {{-- Navbar en haut --}}
            @include('layouts.navigation')

            {{-- Contenu + sidebar --}}
            <div class="relative">
                {{-- Sidebar fixe à gauche --}}
                @include('layouts.sidebar')

                {{-- Contenu principal décallé quand la sidebar est ouverte --}}
                <main
                    class="min-h-[calc(100vh-56px)] transition-all duration-300 ease-out"
                    :class="sidebarOpen ? 'md:ml-60' : 'md:ml-0'"
                >
                    {{ $slot }}
                </main>
            </div>
        </div>
    </body>
</html>
