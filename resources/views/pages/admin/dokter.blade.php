<x-app-layout title="Halaman Dokter Admin">

    <x-slot:navigation>
        {{-- @include('layouts.navigation') --}}
        <x-navigation-layout>
            <img fetchpriority="high" src="./../../img/logo/logo.webp" alt="" class="w-32 md:w-32 lg:w-36">
        </x-navigation-layout>
    </x-slot:navigation>
    <x-mycomp.breadcrumbs>
        <li aria-current="page">
            <div class="flex items-center space-x-1.5">
                <svg class="w-3.5 h-3.5 rtl:rotate-180 text-body" aria-hidden="true" xmlns="http://www.w3.org/2000/svg"
                    width="24" height="24" fill="none" viewBox="0 0 24 24">
                    <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="m9 5 7 7-7 7" />
                </svg>
                <span class="inline-flex items-center text-sm font-medium text-body-subtle">Dokter</span>
            </div>
        </li>
    </x-mycomp.breadcrumbs>

    <x-mycomp.heading3>Halaman Dokter</x-mycomp.heading3>

    <div>
        <div class="flex items-center justify-between">
            <div class="text-white my-2">
                <div class=" shadow-xs rounded-base -space-x-0.5 flex gap-x-2 relative" x-data="{openCategory: false}">
                    <button id="dropdown-button" @click="openCategory = !openCategory" type="button"
                        class="inline-flex items-center shrink-0 z-10 text-body bg-[#303032] box-border hover:bg-neutral-tertiary-medium hover:text-heading font-medium leading-5 rounded-s-base text-sm px-4 py-2.5 outline-none ring-0 border border-[#404042] rounded-md">
                        <svg class="w-4 h-4 me-1.5" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24"
                            height="24" fill="none" viewBox="0 0 24 24">
                            <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M9.143 4H4.857A.857.857 0 0 0 4 4.857v4.286c0 .473.384.857.857.857h4.286A.857.857 0 0 0 10 9.143V4.857A.857.857 0 0 0 9.143 4Zm10 0h-4.286a.857.857 0 0 0-.857.857v4.286c0 .473.384.857.857.857h4.286A.857.857 0 0 0 20 9.143V4.857A.857.857 0 0 0 19.143 4Zm-10 10H4.857a.857.857 0 0 0-.857.857v4.286c0 .473.384.857.857.857h4.286a.857.857 0 0 0 .857-.857v-4.286A.857.857 0 0 0 9.143 14Zm10 0h-4.286a.857.857 0 0 0-.857.857v4.286c0 .473.384.857.857.857h4.286a.857.857 0 0 0 .857-.857v-4.286a.857.857 0 0 0-.857-.857Z" />
                        </svg>
                        All categories
                        <svg class="w-4 h-4 ms-1.5" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24"
                            height="24" fill="none" viewBox="0 0 24 24">
                            <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="m19 9-7 7-7-7" />
                        </svg>
                    </button>
                    <div id="dropdown" x-show="openCategory" @click.outside="openCategory = false" x-transition.opacity
                        class="z-10  bg-[#303032] rounded-md border border-[#28282a] rounded-base shadow-lg w-44 absolute top-full mt-2">
                        <ul class="p-2 text-sm text-body font-medium" aria-labelledby="dropdown-button">
                            <li>
                                <a href="#"
                                    class="block p-2 hover:bg-[#3f3f48] hover:text-heading rounded-md">Shopping</a>
                            </li>
                        </ul>
                    </div>
                    <div class="flex">
                        <form class="max-w-md mx-auto">
                            <div class="relative">
                                <div class="absolute inset-y-0 start-0 flex items-center ps-3 pointer-events-none">
                                    <svg class="w-4 h-4 text-body" aria-hidden="true" xmlns="http://www.w3.org/2000/svg"
                                        width="24" height="24" fill="none" viewBox="0 0 24 24">
                                        <path stroke="currentColor" stroke-linecap="round" stroke-width="2"
                                            d="m21 21-3.5-3.5M17 10a7 7 0 1 1-14 0 7 7 0 0 1 14 0Z" />
                                    </svg>
                                </div>
                                <input type="text" id="search"
                                    class="bg-[#28282a] rounded-md block w-full p-3 ps-9 bg-neutral-secondary-medium  text-heading text-sm rounded-base shadow-xs placeholder:text-body border border-[#474749] focus:border-slate-600 focus:outline-none focus:ring-0"
                                    placeholder="Search" required />
                                <button type="button"
                                    class="bg-[#28282a] absolute end-1.5 bottom-1.5 text-white bg-brand hover:bg-brand-strong box-border border border-transparent focus:ring-0 shadow-xs font-medium leading-5 rounded text-xs px-3 py-1.5 focus:outline-none">Search</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
            <div class="text-white flex gap-x-2">
                @livewire('admin.dokter.tambah')

                @livewire('admin.user.export-excel')
            </div>
        </div>

        @livewire('admin.dokter.tabel')

        @livewire('admin.obat.show-notif')
        @livewire('dokter.notif.show-notif-resep')
</x-app-layout>