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
    <link rel="icon" type="image/png" href="./../../../img/icon/icon.webp">


    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @notifyCss
    @livewireStyles
</head>

<body class="inter overflow-x-hidden" x-data="{ openSidebar: true }">

    <div class="min-h-screen">
        @include('layoutDokters.aside')
        @include('layoutDokters.navigation')


        <!-- Page Content -->
        <main class="">
            <div class="p-4 sm:ml-64 mt-14">
                {{ $slot }}

            </div>
        </main>
    </div>

    <footer class=" border-t border-gray-200 mt-16 flex justify-end  ">
        <div class=" py-8 px-4 text-center text-sm text-gray-600  max-w-6xl">
            &copy; 2025 MediTech. Powered by Innovation.
        </div>
    </footer>

    <x-notify::notify />
    {{-- @livewireScriptConfig --}}
    {{-- <script src="/vendor/livewire/livewire.js" data-csrf="{{ csrf_token() }}" defer></script> --}}
    {{-- <script src="/vendor/livewire/alpine.js" defer></script> --}}
    @livewireScripts
    {{-- <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script> --}}
</body>

</html>