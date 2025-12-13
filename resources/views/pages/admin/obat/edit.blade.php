<x-app-layout>
    <x-slot:navigation>
        {{-- @include('layouts.navigation') --}}
        <x-navigation-layout>
            <img fetchpriority="high" src="./../../../img/logo/logo.webp" alt="" class="w-32 md:w-32 lg:w-36">
        </x-navigation-layout>
    </x-slot:navigation>
    <x-mycomp.breadcrumbs>
        <li>
            <div class="flex items-center space-x-1.5">
                <a href="{{ route('admin.obat') }}"
                    class="inline-flex items-center text-sm font-medium text-body hover:text-fg-brand">
                    <svg class="w-3.5 h-3.5 rtl:rotate-180 text-body me-1.5" aria-hidden="true"
                        xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" viewBox="0 0 24 24">
                        <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="m9 5 7 7-7 7" />
                    </svg>
                    <span class="inline-flex items-center text-sm font-medium text-body-subtle">Obat</span>
                </a>
            </div>
        </li>
        <li aria-current="page">
            <div class="flex items-center space-x-1.5">
                <svg class="w-3.5 h-3.5 rtl:rotate-180 text-body" aria-hidden="true" xmlns="http://www.w3.org/2000/svg"
                    width="24" height="24" fill="none" viewBox="0 0 24 24">
                    <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="m9 5 7 7-7 7" />
                </svg>
                <span class="inline-flex items-center text-sm font-medium text-body-subtle">Edit</span>
            </div>
        </li>
    </x-mycomp.breadcrumbs>

    <x-mycomp.heading3>Halaman Edit Obat</x-mycomp.heading3>

    {{--
    <x-livewire:admin.obat.form-edit /> --}}

    <livewire:admin.obat.form-edit :id="$id" />



</x-app-layout>