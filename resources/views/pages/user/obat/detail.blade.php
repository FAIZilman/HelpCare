<x-app-layout-user>
    <x-navbar-layout>
        <x-slot:logoDekstop>
            <img fetchpriority="high" src="./../../img/logo/logo.webp" alt="" class="w-40 md:w-48 lg:w-52 ">
        </x-slot:logoDekstop>
        <x-slot:imgBanner>
            <img src="data/download-app-banner.webp" alt="">
        </x-slot:imgBanner>
    </x-navbar-layout>

    <!-- Container -->
    <div class="max-w-6xl mx-auto p-4" x-data="counter({ max :{{ $obat->stok_obat }}})">
        @php
        $encryptedId = Crypt::encrypt($obat->id);
        @endphp
        <!-- Layout -->

        <form action="{{ route('addToCart', ['slug' => $obat->slug]) }}" method="post">
            @csrf
            <div class="grid grid-cols-1 md:grid-cols-2 gap-8 bg-white p-6 rounded-xl shadow">

                <!-- Gambar Obat -->
                <div>
                    <img fetchpriority="high" src="{{ asset('storage/'. $obat->path_obat) }}"
                        alt="{{ $obat->nama_obat }}" class="rounded-lg shadow-md w-full">
                </div>

                <!-- Detail Obat -->
                <div>
                    <h1 class="text-3xl font-bold mb-2">{{ $obat->nama_obat }}</h1>
                    <div class="flex items-center gap-2 mb-4">
                        <span class="text-yellow-500 text-xl">★ 4.9</span>
                        <span class="text-gray-600 text-sm">(120 ulasan)</span>
                    </div>

                    <p class="text-3xl font-semibold text-blue-600 mb-4">Rp {{ Number::format($obat->harga_obat,
                        locale:'id') }}</p>

                    {{-- @livewire('components.mycomp.counter', ['idObat' => $obat->id]) --}}
                    <div>
                        <label for="quantity-input" class="block mb-2.5 text-sm font-medium text-heading">Pilih
                            Jumlah:</label>
                        <div class="relative flex items-center max-w-[9rem] shadow-xs rounded-base">
                            <button type="button" @click="decrement"
                                class="text-body bg-neutral-secondary-medium box-border border border-default-medium hover:bg-neutral-tertiary-medium hover:text-heading focus:ring-4 focus:ring-neutral-tertiary font-medium leading-5 rounded-s-base text-sm px-3 focus:outline-none h-10">
                                <svg class="w-4 h-4 text-heading" aria-hidden="true" xmlns="http://www.w3.org/2000/svg"
                                    width="24" height="24" fill="none" viewBox="0 0 24 24">
                                    <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"
                                        stroke-width="2" d="M5 12h14" />
                                </svg>
                            </button>
                            <input type="text" @input="validate" x-model="count" min="1" max="{{ $obat->stok_obat }}"
                                class="border border-slate-300 outline-none ring-0 h-10 placeholder:text-heading text-center w-full py-2.5 placeholder:text-body focus:outline-none focus:ring-0" />
                            <input type="hidden" name="jumlah_obat" x-model="count">
                            <button type="button" @click="increment"
                                class="text-body bg-neutral-secondary-medium box-border border border-default-medium hover:bg-neutral-tertiary-medium hover:text-heading focus:ring-4 focus:ring-neutral-tertiary font-medium leading-5 rounded-e-base text-sm px-3 focus:outline-none h-10">
                                <svg class="w-4 h-4 text-heading" aria-hidden="true" xmlns="http://www.w3.org/2000/svg"
                                    width="24" height="24" fill="none" viewBox="0 0 24 24">
                                    <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"
                                        stroke-width="2" d="M5 12h14m-7 7V5" />
                                </svg>
                            </button>
                        </div>
                        <p id="helper-text-explanation" class="mt-2.5 text-sm text-body shrink-0">
                            Stok Tersedia {{ $obat->stok_obat }}</p>
                    </div>

                    <!-- Deskripsi Singkat -->
                    <p class="text-gray-700 mb-6">
                        {{ $obat->description_obat }}
                    </p>

                    {{-- --}}

                    <!-- Tombol -->
                    <div class="flex items-center gap-4">

                        <a :href="'{{ route('pembayaran', ['obatId' => $encryptedId]) }}' + '&qty=' + count"
                            class="bg-blue-600 text-white px-5 py-2 rounded-lg hover:bg-blue-700 transition">
                            Beli Sekarang
                        </a>

                        <button class="bg-yellow-500 text-white px-5 py-2 rounded-lg hover:bg-yellow-600 transition">
                            + Keranjang
                        </button>
                    </div>
                </div>

            </div>
        </form>

        <!-- Info Tambahan + tabs -->
        <div class="bg-white mt-6 rounded-xl shadow" x-data="{activeTabs: 'tab1'}">

            <!-- Tabs -->
            <div class="flex border-b relative">
                <button @click="activeTabs = 'tab1'" :class="activeTabs === 'tab1' ? 'text-blue-600' : ''"
                    class="px-6 py-3 font-semibold hover:text-blue-600  ">
                    Detail Produk
                </button>
                <button @click="activeTabs = 'tab2'" :class="activeTabs === 'tab2' ? 'text-blue-600': ''"
                    class="px-6 py-3 font-semibold hover:text-blue-600 ">
                    Panduan
                </button>
                <button @click="activeTabs = 'tab3'" :class="activeTabs === 'tab3' ? 'text-blue-600': ''"
                    class="px-6 py-3 font-semibold hover:text-blue-600 ">
                    Info Penting
                </button>
                <span class="absolute bottom-0 h-[3px] bg-blue-600 transition-all duration-300" :style="{
                width: 
                    activeTabs === 'tab1' ? '145px' :
                    activeTabs === 'tab2' ? '120px' : 
                    '115px',
                transform: 
                    activeTabs === 'tab1' ? 'translateX(0px)' :
                    activeTabs === 'tab2' ? 'translateX(150px)' :
                    'translateX(280px)'
            }"></span>
            </div>

            <!-- Isi Tab -->
            <div x-show="activeTabs === 'tab1'" x-transition:enter="transition ease-out duration-300"
                x-transition:enter-start="opacity-0 translate-y-2" x-transition:enter-end="opacity-100 translate-y-0"
                x-transition:leave="transition ease-in duration-300"
                x-transition:leave-start="opacity-100 translate-y-0" x-transition:leave-end="opacity-0 translate-y-2"
                class="p-6 ">

                <h2 class="text-xl font-semibold mb-3">Deskripsi Produk</h2>
                <p class="text-gray-700 mb-6">
                    {{ $obat->description_obat }}
                </p>

                <h3 class="font-semibold">Komposisi</h3>
                <p class="text-gray-700 mb-4">{{ $obat->kandungan_zat_aktif }}</p>

                <h3 class="font-semibold">Indikasi Sakit :</h3>
                <p class="text-gray-700 mb-4">
                    {{ $obat->indikasi_sakit }}
                </p>

                <h3 class="font-semibold">Perhatian</h3>
                <p class="text-gray-700 mb-4">
                    Hindari Merokok dan Hindari konsumsi alkohol. Harap Menerapkan Pola Hidup Sehat
                </p>

            </div>
            <div x-show="activeTabs === 'tab2'" x-transition:enter="transition ease-out duration-300"
                x-transition:enter-start="opacity-0 translate-y-2" x-transition:enter-end="opacity-100 translate-y-0"
                x-transition:leave="transition ease-in duration-200"
                x-transition:leave-start="opacity-100 translate-y-0" x-transition:leave-end="opacity-0 translate-y-2"
                class="p-6 ">

                <h3 class="font-semibold">Indikasi Sakit :</h3>
                <p class="text-gray-700 mb-4">
                    {{ $obat->indikasi_sakit }}
                </p>
                <h3 class="font-semibold">Kapan Diminum :</h3>
                <p class="text-gray-700 mb-4">
                    minum obat setelah Makan
                </p>
            </div>
            <div x-show="activeTabs === 'tab3'" x-transition:enter="transition ease-out duration-300"
                x-transition:enter-start="opacity-0 translate-y-2" x-transition:enter-end="opacity-100 translate-y-0"
                x-transition:leave="transition ease-in duration-200"
                x-transition:leave-start="opacity-100 translate-y-0" x-transition:leave-end="opacity-0 translate-y-2"
                class="p-6 ">
                <h3 class="font-semibold">Aturan Pakai</h3>
                <p class="text-gray-700 mb-4">
                    Dewasa: 1 tablet, 3–4 kali sehari setelah makan.
                </p>

                <h3 class="font-semibold">Perhatian</h3>
                <p class="text-gray-700 mb-4">
                    Tidak dianjurkan untuk penderita gangguan hati berat. Hindari konsumsi alkohol.
                </p>

            </div>

        </div>
        {{-- <div class="mt-8 bg-white p-6 rounded-xl shadow">
            <h2 class="text-xl font-semibold mb-4">Informasi Obat</h2>

            <div class="mb-4">
                <h3 class="font-bold">Komposisi</h3>
                <p class="text-gray-700">Paracetamol 500 mg per tablet.</p>
            </div>

            <div class="mb-4">
                <h3 class="font-bold">Aturan Pakai</h3>
                <p class="text-gray-700">Dewasa: 1 tablet, 3-4 kali sehari setelah makan.</p>
            </div>

            <div>
                <h3 class="font-bold">Perhatian</h3>
                <p class="text-gray-700">
                    Jangan digunakan bersama alkohol. Tidak dianjurkan untuk penderita gangguan hati berat.
                </p>
            </div>

        </div> --}}

        {{-- Rekomendasi Obat --}}
        <div class="mt-20 relative px-5 lg:px-7 md:px-10" x-data="sliderObat()">
            <div class="flex justify-between w-full items-end my-2">
                <h3 class="text-2xl font-semibold text-slate-800">Rekomendasi Lainnya</h3>
                <h3 class="text-md font-semibold text-blue-500">Lebih Banyak</h3>
            </div>
            <div class="relative my-2">
                <div class="flex gap-2">
                    <a href="#"
                        class="border border-slate-400 py-2 px-2 rounded-lg flex gap-1 place-items-center hover:bg-blue-500/30 group transition-all">
                        <img src="data/cokObat.webp" alt="" class="w-5 md:w-7">
                        <span class="text-sm md:text-[15px] group-hover:text-blue-500">Vitamin & Suplemen</span>
                    </a>
                    <a href="#"
                        class="border border-slate-400 py-2 px-2 rounded-lg flex gap-1 place-items-center hover:bg-blue-500/30 group transition-all">
                        <img src="" alt="" class="w-5 md:w-7">
                        <span class="text-sm md:text-[15px] group-hover:text-blue-500">Kecantikan & Perawatan
                            Diri</span>
                    </a>
                    <a href="#"
                        class="border border-slate-400 py-2 px-2 rounded-lg flex gap-1 place-items-center hover:bg-blue-500/30 group transition-all">
                        <span class="text-sm md:text-[15px] group-hover:text-blue-500">Lihat Semua Category Obat</span>
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                            stroke="currentColor" class="size-6 text-blue-600">
                            <path stroke-linecap="round" stroke-linejoin="round" d="m8.25 4.5 7.5 7.5-7.5 7.5" />
                        </svg>
                    </a>
                </div>
                <div class="grid sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 mt-10 gap-y-8 gap-x-4">
                    @foreach ($obats as $obat)
                    <a href="{{ route('obat.detail', ['slug' => $obat->slug]) }}"
                        class="w-full flex flex-col bg-white border border-gray-200 rounded-xl shadow-md hover:shadow-lg transition-all duration-300 transform hover:-translate-y-1 group">

                        <div
                            class="relative w-full h-40 flex items-center justify-center bg-gray-50 border-b border-gray-100 p-2">
                            <img loading="lazy" src="{{ asset('storage/'. $obat->path_obat) }}"
                                alt="{{ $obat->nama_obat }}"
                                class="w-auto max-w-[130px] max-h-[150px] object-contain transition-transform duration-300 group-hover:scale-105">
                        </div>

                        <div class="p-4 flex flex-col flex-grow justify-between">

                            <p
                                class="text-base font-semibold text-gray-800 line-clamp-2 mb-1 leading-tight min-h-[40px]">
                                {{ $obat->nama_obat }}
                            </p>

                            <div class="mt-2">
                                <p class="text-xs text-gray-500 font-medium uppercase tracking-wider">Per Strip</p>
                                <p class="text-xl font-extrabold text-blue-600 mt-0.5">
                                    Rp {{ Number::format($obat->harga_obat, locale:'id') }}
                                </p>
                            </div>

                        </div>

                        <div class="px-4 pb-4 pt-1">
                            <button type="button"
                                class="w-full bg-blue-500 text-white font-bold py-2 rounded-lg hover:bg-blue-600 transition duration-150 focus:outline-none focus:ring-4 focus:ring-blue-300">
                                Cek Detail
                            </button>
                        </div>

                    </a>
                    @endforeach
                </div>
            </div>
        </div>
    </div>

    <x-footer-user-layout>
        <x-slot:imgLogo>
            <img src="./../../img/logo/logo.webp" alt="" class="w-[200px]">
        </x-slot:imgLogo>
    </x-footer-user-layout>

    <script>
        function counter({max}){
                return {
                    count: 1,
                    max: max,
                    increment () {
                        if(this.count < this.max) this.count++
                    },
                    decrement(){
                        if(this.count > 1){
                            this.count--
                        }
                    },
                     validate() {
          let value = Number(this.count);

            // Jika bukan angka → reset ke 1
            if (isNaN(value)) {
                this.count = 1;
                return;
            }

            // BATASI LANGSUNG
            if (value < 1) this.count = 1;
            if (value > this.max) this.count = this.max;
        }
                }

            }
    </script>



</x-app-layout-user>