@props(['title'])
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ $title ?? 'Laravel' }}</title>

    <!-- Fonts -->
    {{--
    <link rel="preconnect" href="https://fonts.bunny.net"> --}}
    {{--
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" /> --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Inter:ital,opsz,wght@0,14..32,100..900;1,14..32,100..900&display=swap"
        rel="stylesheet">
    <link rel="icon" type="image/png" href="./img/icon/icon.webp">
    <link rel="icon" type="image/png" href="./../../img/icon/icon.webp">
    <link rel="icon" type="image/png" href="./../img/icon/icon.webp">

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <!-- Scripts -->
    @notifyCss
    @livewireStyles
</head>

<body class="inter overflow-x-hidden" x-data="{ openSidebar: false }">

    <div class="min-h-screen bg-[#272729]">
        @include('layouts.aside')
        {{ $navigation }}
        <!-- Page Content -->
        <main class="">
            <div class="p-4 sm:ml-64 mt-14">
                {{ $slot }}
            </div>
        </main>
    </div>
    @livewireScripts


    <x-notify::notify />
    {{-- @livewireScriptConfig --}}

    {{-- <script src="/vendor/livewire/livewire.js" data-csrf="{{ csrf_token() }}" defer></script> --}}
    {{-- <script src="/vendor/livewire/alpine.js" defer></script> --}}

    {{-- <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script> --}}
</body>


</html>