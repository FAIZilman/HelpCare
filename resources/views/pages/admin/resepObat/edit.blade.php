<x-app-layout>
    <x-slot:navigation>
        {{-- @include('layouts.navigation') --}}
        <x-navigation-layout>
            <img fetchpriority="high" src="./../../../img/logo/logo.webp" alt="" class="w-32 md:w-32 lg:w-36">
        </x-navigation-layout>
    </x-slot:navigation>
    <div class=" min-h-screen p-3">
        <div class="">
            @livewire('admin.resep-obat.form-edit', ['id' => $id])

        </div>
    </div>
</x-app-layout>