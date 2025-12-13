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
                <span class="inline-flex items-center text-sm font-medium text-body-subtle">Detail</span>
            </div>
        </li>
    </x-mycomp.breadcrumbs>

    <x-mycomp.heading3>Halaman Detail Obat</x-mycomp.heading3>

    <div class="container mx-auto max-w-xl bg-white rounded-lg shadow-lg overflow-hidden">

        <div class="px-6 pt-6 pb-2 flex justify-between items-center border-b border-gray-200">
            <a href="javascript:history.back()"
                class="flex items-center text-text-medium hover:text-alodoc-primary transition duration-200">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                    xmlns="http://www.w3.org/2000/svg">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
                </svg>
                <span class="text-sm font-medium">Kembali</span>
            </a>
            <div class="space-x-3 text-gray-500">
                <button class="hover:text-alodoc-primary transition"><svg class="w-5 h-5" fill="none"
                        stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z">
                        </path>
                    </svg></button>
                <button class="hover:text-red-500 transition"><svg class="w-5 h-5" fill="none" stroke="currentColor"
                        viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16">
                        </path>
                    </svg></button>
            </div>
        </div>

        <div class="relative w-full h-48 bg-gray-200 flex items-center justify-center overflow-hidden">
            <img src="{{asset( 'storage/'.$obat->path_obat) }}" alt="Gambar Obat" class="object-cover w-full h-full">
            <div
                class="absolute bottom-2 right-2 bg-alodoc-primary text-white text-xs px-2 py-1 rounded-full opacity-90">
                Kualitas Tinggi
            </div>
        </div>

        <div class="px-6 py-4 border-b border-gray-200">
            <h1 class="text-3xl font-bold text-text-dark mb-2">{{ $obat->nama_obat }}</h1>
            <p class="text-alodoc-primary text-base font-medium mb-4">{{ $obat->kategoriobat->nama_kategori }}</p>

            <div class="grid grid-cols-2 sm:grid-cols-2 md:grid-cols-3 gap-4 text-center">
                <div class="col-span-1 p-2 rounded-md bg-alodoc-light">
                    <p class="text-sm text-text-medium">Harga Jual</p>
                    <p class="text-xl font-bold text-red-600">Rp {{ Number::format($obat->harga_obat ,locale:'id') }}
                    </p>
                    <span class="text-xs text-text-light">/ strip / unit</span>
                </div>
                <div class="col-span-1 p-2 rounded-md bg-alodoc-light">
                    <p class="text-sm text-text-medium">Stok Tersedia</p>
                    <p class="text-xl font-bold text-alodoc-primary">{{ $obat->stok_obat }}</p>
                    <span class="text-xs text-text-light">unit</span>
                </div>
                <div class="col-span-1 p-2 rounded-md bg-alodoc-light">
                    <p class="text-sm text-text-medium">Expired</p>
                    <p class="text-lg font-bold text-yellow-600">{{ $obat->tanggal_expired->format('d m Y') }}</p>
                    <span class="text-xs text-text-light">bulan/tahun</span>
                </div>
            </div>
        </div>

        <div class="px-6 py-5">
            <h2 class="text-lg font-semibold text-text-dark mb-4">Informasi Lengkap</h2>

            <div class="space-y-4">
                <div>
                    <p class="text-sm font-medium text-text-dark">Deskripsi Obat ({{ $obat->nama_obat }}):</p>
                    <p class="text-sm text-text-medium leading-relaxed mt-1">{{ $obat->description_obat }}</p>
                </div>
                <div>
                    <p class="text-sm font-medium text-text-dark">Indikasi Sakit:</p>
                    <p class="text-sm text-text-medium mt-1">{{ $obat->indikasi_sakit }}</p>
                </div>
                <div>
                    <p class="text-sm font-medium text-text-dark">Kandungan Zat Aktif :</p>
                    <p class="text-sm text-text-medium mt-1">{{ $obat->kandungan_zat_aktif }}</p>
                </div>
                <div>
                    <p class="text-sm font-medium text-text-dark">Dosis:</p>
                    <p class="text-sm text-text-medium mt-1">{{ $obat->dosis }}
                    </p>
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <p class="text-sm font-medium text-text-dark">Diproduksi Oleh :</p>
                        <p class="text-sm text-text-medium mt-1">{{ $obat->produksi }}</p>
                    </div>
                    <div>
                        <p class="text-sm font-medium text-text-dark">Tanggal Expired :</p>
                        <p class="text-sm text-text-medium mt-1">{{ $obat->tanggal_expired->format('d F Y') }}</p>
                    </div>
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <p class="text-sm font-medium text-text-dark">ID Kategori (id_kategori):</p>
                        <p class="text-sm text-text-medium mt-1">{{ $obat->kategoriobat->id }}</p>
                    </div>
                    <div>
                        <p class="text-sm font-medium text-text-dark">Slug (slug):</p>
                        <p class="text-sm text-text-medium break-words mt-1">{{ $obat->slug }}</p>
                    </div>
                </div>
            </div>
        </div>

    </div>




</x-app-layout>