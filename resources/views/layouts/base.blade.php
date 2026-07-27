<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'KBIT Business')</title>

    @vite('resources/css/app.css')
</head>

<body class="min-h-screen bg-[#f5f8ff] antialiased text-[#0a1f4d]">

<x-sidebar/>

<div class="md:ml-62 min-h-screen relative transition-all duration-300">
    @yield('container')
</div>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</body>
</html>
