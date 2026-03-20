<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) ?: 'en' }}" dir="ltr"
    x-data="tallstackui_darkTheme({ dark: localStorage.getItem('trorkol-theme') !== 'light' })"
    x-init="$watch('darkTheme', (val) => localStorage.setItem('trorkol-theme', val ? 'dark' : 'light'))"
    x-bind:class="{
        'dark bg-gray-900': darkTheme,
        'bg-gray-50': !darkTheme
    }">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="description" content="Genealogy Application - Manage your family tree and discover your ancestry.">

    <title>{{ config('app.name', 'Genealogy') }} @yield('title')</title>

    <!-- favicon -->
    <link rel="icon" type="image/png" href="{{ asset('img/favicon/favicon-16x16.png') }}" sizes="16x16">
    <link rel="icon" type="image/png" href="{{ asset('img/favicon/favicon-32x32.png') }}" sizes="32x32">
    <link rel="icon" type="image/png" href="{{ asset('img/favicon/favicon-96x96.png') }}" sizes="96x96">

    <!-- fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Hanuman:wght@400;700&family=Koulen&display=swap" rel="stylesheet">

    <!-- scripts -->
    <tallstackui:script />
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <!-- styles -->
    @livewireStyles
    @filamentStyles
    @stack('styles')
</head>

<body class="font-sans antialiased text-gray-900 dark:text-gray-100 selection:bg-primary-default selection:text-white theme-transition">
    <!-- Background Design -->
    <div class="fixed inset-0 z-[-1] pointer-events-none transition-colors duration-500 bg-gray-50 dark:bg-gray-900">
        <!-- Subtle gradient orb top right -->
        <div class="absolute top-[-10%] right-[-5%] w-[40vw] h-[40vw] rounded-full bg-primary-default/20 dark:bg-primary-default/10 blur-[120px]"></div>
        <!-- Subtle gradient orb bottom left -->
        <div class="absolute bottom-[-10%] left-[-5%] w-[50vw] h-[50vw] rounded-full bg-accent-default/20 dark:bg-accent-default/10 blur-[140px]"></div>
    </div>

    <div class="min-h-screen relative flex flex-col">
        <!-- notifications -->
        <x-ts-toast />

        <!-- offcanvas menu -->
        @include('layouts.partials.offcanvas')

        <!-- header -->
        @include('layouts.partials.header')

        <!-- main content -->
        <main class="flex-grow w-full max-w-7xl mx-auto py-8 sm:px-6 lg:px-8">
            {{ $slot }}
        </main>

        <!-- footer -->
        @include('layouts.partials.footer')
    </div>

    <!-- scripts -->
    @livewireScripts
    @filamentScripts
    @stack('scripts')
</body>

</html>
