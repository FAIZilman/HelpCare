<x-app-layout title="Halaman Detail Obat">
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

    <div
        class="overflow-x-hidden w-full md:inset-0 h-[calc(100%-1rem)] max-h-full grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Modal content -->
        <div class="relative bg-[#28282a] border border-[#505050] rounded-base shadow-sm p-4 md:p-6 text-white">
            <!-- Modal header -->
            <div class="flex items-start justify-between mb-4 md:mb-5 ">
                <div>
                    <h6 class="text-lg font-semibold text-heading">Form Edit Data</h6>
                    <p class="text-sm text-[#b2b2b4] my-1">Lengkapi dan Isilah Detail Data Obah
                    </p>
                </div>
            </div>
        </div>
        <div class="relative p-4 w-full max-w-lg max-h-full">
            {{-- <div
                class="relative bg-[#28282a] border border-[#505050] rounded-base shadow-sm p-4 md:p-6 text-white">
                <h2 class="text-xl font-semibold text-white mb-4">Data Obat</h2>
                <div class="space-y-3 text-gray-300">
                    <div>
                        <span class="font-semibold text-white">Count : {{ $countObat }}</span>
                    </div>
                    <div>
                        <span class="font-semibold text-white">Stok:</span>
                    </div>
                    <div>
                        <span class="font-semibold text-white">Harga:</span>
                    </div>
                    <div>
                        <span class="font-semibold text-white">Kategori:</span>
                    </div>
                    <div>
                        <span class="font-semibold text-white">Deskripsi:</span>
                    </div>
                </div>

                <div class="mt-6">
                    <h3 class="text-white font-semibold mb-2">Rekomendasi / Obat Terkait</h3>
                    <ul class="space-y-1 text-gray-400">
                    </ul>
                </div>
            </div> --}}
        </div>
    </div>




</x-app-layout>