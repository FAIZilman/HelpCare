<x-app-layout title="Admin | Halaman Permintaan Obat">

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
                <span class="inline-flex items-center text-sm font-medium text-body-subtle">Permintaan Resep Obat</span>
            </div>
        </li>
    </x-mycomp.breadcrumbs>

    <x-mycomp.heading3>Halaman Permintaan Resep Obat</x-mycomp.heading3>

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
                @livewire('admin.request-resep-obat.tambah')

                <x-mycomp.button-download />
            </div>
        </div>

        <div class="shadow-md sm:rounded-lg overflow-auto">
            <table class="w-full text-sm text-left rtl:text-right text-gray-500 dark:text-gray-400 "
                x-on:refresh-table.window="window.location.reload()">
                <thead class="text-xs text-[#18181a] bg-gray-50 dark:bg-[#18181a] dark:text-gray-400 sticky ">
                    <tr class="border-b border-[#474749]">
                        <th scope="col" class="px-6 py-3">
                            Keluhan
                        </th>
                        <th scope="col" class="px-6 py-3">
                            Alasan Permintaan
                        </th>
                        <th scope="col" class="px-6 py-3">
                            Catatan Dokter
                        </th>
                        <th scope="col" class="px-6 py-3">
                            Status
                        </th>
                        <th scope="col" class="px-6 py-3">
                            Waktu Permintaan
                        </th>
                        <th scope="col" class="px-6 py-3">
                        </th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($requestResepObats as $requestResepObat)
                    <tr wire:key="item-{{ $requestResepObat->id }}"
                        class="dark:bg-[#18181a] border-b dark:border-[#474749]">
                        <th scope="row" class="px-6 py-4 font-medium text-[#18181a] whitespace-nowrap dark:text-white">
                            {{ $requestResepObat->keluhan }}
                        </th>
                        <td scope="row" class="px-6 py-4 font-medium text-[#18181a] whitespace-nowrap dark:text-white">
                            {{ Str::limit($requestResepObat->alasan_permintaan, 15) }}
                        </td>
                        <td class="px-6 py-4">
                            {{-- {{ $requestResepObat->catatan_dokter ? 'Tidak Ada Catatan Dokter' }} --}}
                            @if ($requestResepObat->catatan_dokter == null)
                            {{ 'Tidak ada Catatan Dokter' }}
                            @else
                            {{ Str::limit($requestResepObat->catatan_dokter, 10) }}
                            @endif
                        </td>
                        <td class="px-6 py-4">
                            @if ($requestResepObat->status == 'disetujui')
                            <x-mycomp.alert-info message="DiSetujui" textColor="text-green-200"
                                bgColor="bg-green-800/20" />
                            @elseif($requestResepObat->status == 'menunggu')
                            <x-mycomp.alert-info message="Menunggu" textColor="text-yellow-200"
                                bgColor="bg-yellow-500/30" />
                            @else
                            <x-mycomp.alert-info message="DiTolak" textColor="text-red-200" bgColor="bg-red-600/30" />
                            @endif
                        </td>
                        <td class="px-6 py-4">
                            {{ $requestResepObat->created_at->diffForHumans() }}
                        </td>
                        <td class="px-6 py-4" x-data="{openTable: false}">
                            <div class="">
                                <div @click="openTable = !openTable"
                                    class="cursor-pointer hover:bg-[#3f3f48] p-2 rounded-full transition-all inline-block">
                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                        stroke-width="1.5" stroke="currentColor" class="size-6">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M6.75 12a.75.75 0 1 1-1.5 0 .75.75 0 0 1 1.5 0ZM12.75 12a.75.75 0 1 1-1.5 0 .75.75 0 0 1 1.5 0ZM18.75 12a.75.75 0 1 1-1.5 0 .75.75 0 0 1 1.5 0Z" />
                                    </svg>
                                </div>
                                <div x-show="openTable" @click.outside="openTable = false" x-transition.opacity
                                    class="absolute right-10 mt-2 w-48 bg-[#202022] border border-gray-700 rounded-lg shadow-lg py-2">
                                    <a href="{{ route('admin.requestResepObat.show', ['id' => $requestResepObat->id]) }}"
                                        class="block px-4 py-2 text-sm text-gray-200 hover:bg-[#2a2a2c] rounded transition-all">
                                        Detail
                                    </a>
                                    <a href="{{ route('admin.requestResepObat.edit', ['id' => $requestResepObat->id]) }}"
                                        wire:click="edit($id)"
                                        class="block px-4 py-2 text-sm text-gray-200 hover:bg-[#2a2a2c] rounded transition-all">
                                        Edit
                                    </a>
                                    <a
                                        class="block px-4 py-2 text-sm text-gray-200 hover:bg-[#2a2a2c] rounded transition-all">
                                        Delete
                                    </a>
                                </div>
                            </div>

                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div class="mt-4">
            {{ $requestResepObats->links() }}
        </div>


</x-app-layout>