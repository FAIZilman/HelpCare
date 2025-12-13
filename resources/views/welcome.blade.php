<x-app-layout-user>

    <x-navbar-layout>
        <x-slot:logoDekstop>
            <img fetchpriority="high" src="img/logo/logo.webp" alt="" class="w-40 md:w-48 lg:w-52 ">
        </x-slot:logoDekstop>
        <x-slot:imgBanner>
            {{-- <img src="data/download-app-banner.webp" alt=""> --}}
        </x-slot:imgBanner>
    </x-navbar-layout>

    <div class="px-12 mb-10 w-full">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 items-center justify-between">
            <!-- left content -->
            <section>
                <h1 class="text-6xl font-extrabold text-slate-900 leading-tight">We are<br />Here for you</h1>
                <p class="text-blue-400 font-semibold mt-4 text-2xl">Make your Appointment</p>
                <p class="mt-6 text-gray-500 max-w-lg">Lorem ipsum dolor sit amet, consectetuer adipiscing elit, sed
                    diam nonummy nibh euismod tincidunt ut laoreet dolore</p>

                <div class="mt-8 flex items-center gap-4">
                    <a href="{{ route('chat-app') }}"
                        class="px-8 py-3 rounded-full border-2 border-blue-600 text-blue-600 font-medium transition-all">Chat
                        Dokter</a>
                    <a href="{{ route('all.artikel') }}"
                        class="px-6 py-3 rounded-full bg-blue-500 hover:bg-blue-600 text-white font-medium shadow transition-all">Baca
                        Artikel</a>
                </div>


            </section>

            <!-- right content (modern doctor protection shield) -->
            <aside class="flex justify-center lg:justify-end relative">
                <div class="relative w-[420px] h-[480px]">
                    <!-- glow aura -->
                    <div
                        class="absolute inset-0 blur-3xl opacity-40 bg-gradient-to-br from-blue-200 via-brandGreen to-blue-500 rounded-[40px]">
                    </div>

                    <!-- modern shield wrapper -->
                    <div
                        class="relative w-full h-full rounded-[50px] p-4 bg-gradient-to-b from-white to-slate-50 shadow-2xl border border-white/50">

                        <!-- shield outline -->
                        <div class="absolute inset-0 rounded-[50px] border-4 border-white/60 pointer-events-none"></div>

                        <!-- doctor photo -->
                        <div class="relative overflow-hidden rounded-[40px] w-full h-full shadow-xl">
                            <img fetchpriority="high" src="img/user/doctor.webp" class="w-full h-full object-cover"
                                alt="Doctor Image" />
                        </div>

                        <!-- floating protection badge -->
                        <div
                            class="absolute -bottom-6 left-1/2 -translate-x-1/2 w-28 h-28 rounded-3xl bg-blue-500 shadow-xl flex items-center justify-center border-4 border-white
     transition-all duration-300 hover:scale-110 hover:shadow-2xl hover:border-brandLightBlue hover:ring-8 hover:ring-brandLightBlue/40 hover:bg-blue-500/90">
                            <svg class="w-14 h-14 text-white" fill="none" stroke="currentColor" stroke-width="2"
                                viewBox="0 0 24 24">
                                <path d="M12 3l7 4v5c0 5-3.5 9-7 9s-7-4-7-9V7l7-4z" />
                                <path d="M10 12h4m-2-2v4" />
                            </svg>
                        </div>

                    </div>
                </div>
            </aside>

        </div>

        <!-- small services row for smaller screens -->
        <div class="gap-y-5 flex flex-col md:flex-row justify-center my-20">
            <div
                class="bg-emerald-300/90 py-4 px-4 lg:py-6 lg:px-12 flex items-center gap-4 rounded-full md:rounded-none md:rounded-l-full">
                <div class="w-10 h-10 rounded-full bg-white/30 flex items-center justify-center">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                        stroke="currentColor" class="size-6">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M12 6.042A8.967 8.967 0 0 0 6 3.75c-1.052 0-2.062.18-3 .512v14.25A8.987 8.987 0 0 1 6 18c2.305 0 4.408.867 6 2.292m0-14.25a8.966 8.966 0 0 1 6-2.292c1.052 0 2.062.18 3 .512v14.25A8.987 8.987 0 0 0 18 18a8.967 8.967 0 0 0-6 2.292m0-14.25v14.25" />
                    </svg>

                </div>
                <div class="">
                    <div class="font-semibold">Baca Artikel</div>
                    <div class="text-sm text-gray-700">Lorem ipsum dolor sit</div>
                </div>
            </div>
            <div class=" bg-yellow-400 py-4 px-4 lg:py-6 lg:px-12 flex items-center gap-4 md:rounded-none rounded-full">
                <div class="w-10 h-10 rounded-full bg-white/30 flex items-center justify-center">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                        stroke="currentColor" class="size-6">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M20.25 8.511c.884.284 1.5 1.128 1.5 2.097v4.286c0 1.136-.847 2.1-1.98 2.193-.34.027-.68.052-1.02.072v3.091l-3-3c-1.354 0-2.694-.055-4.02-.163a2.115 2.115 0 0 1-.825-.242m9.345-8.334a2.126 2.126 0 0 0-.476-.095 48.64 48.64 0 0 0-8.048 0c-1.131.094-1.976 1.057-1.976 2.192v4.286c0 .837.46 1.58 1.155 1.951m9.345-8.334V6.637c0-1.621-1.152-3.026-2.76-3.235A48.455 48.455 0 0 0 11.25 3c-2.115 0-4.198.137-6.24.402-1.608.209-2.76 1.614-2.76 3.235v6.226c0 1.621 1.152 3.026 2.76 3.235.577.075 1.157.14 1.74.194V21l4.155-4.155" />
                    </svg>

                </div>
                <div>
                    <div class="font-semibold">Chat Dokter</div>
                    <div class="text-sm text-gray-700">Lorem ipsum dolor sit</div>
                </div>
            </div>
            <div
                class=" bg-sky-400 py-4 px-4 lg:py-6 lg:px-12 flex items-center gap-4 md:rounded-none md:rounded-r-full rounded-full">
                <div class="w-10 h-10 rounded-full bg-white/30 flex items-center justify-center">
                    <svg class="w-6 h-6 text-gray-800 " aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24"
                        height="24" fill="none" viewBox="0 0 24 24">
                        <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M9 8h6m-6 4h6m-6 4h6M6 3v18l2-2 2 2 2-2 2 2 2-2 2 2V3l-2 2-2-2-2 2-2-2-2 2-2-2Z" />
                    </svg>

                </div>
                <div>
                    <div class="font-semibold">Resep Obat</div>
                    <div class="text-sm text-gray-700">Lorem ipsum dolor sit</div>
                </div>
            </div>
        </div>
    </div>


    <!-- SLIDER Gambar -->

    <div x-data="slider()" x-init="init()" class="relative w-full h-[250px] overflow-hidden  px-10">

        <!-- SLIDES CONTAINER -->
        <div class="flex gap-32 transition-all duration-700"
            :style="`transform: translateX(-${current * slideWidth}px)`" id="slider">

            <template x-if="images.length">
                <img loading="lazy" :src="images[images.length-1]" class="w-full h-[280px] object-cover rounded-lg">
            </template>

            <template x-for="(img, index) in images" :key="index">
                <img loading="lazy" :src="img" class="w-full object-cover h-[280px] rounded-lg" />
            </template>

            <template x-if="images.length">
                <img loading="lazy" :src="images[images.length - 1]" class="w-full h-[280px] object-cover rounded-lg">
            </template>

        </div>
        <!-- BUTTON PREV -->
        <button @click="prev()"
            class="absolute top-1/2 left-5 -translate-y-1/2 bg-white/70 px-3 py-2 rounded-full shadow cursor-pointer">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                stroke="currentColor" class="size-6">
                <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 19.5 8.25 12l7.5-7.5" />
            </svg>

        </button>

        <!-- BUTTON NEXT -->
        <button @click="next()"
            class="absolute top-1/2 right-5 -translate-y-1/2 bg-white/70 px-3 py-2 rounded-full shadow cursor-pointer">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                stroke="currentColor" class="size-6">
                <path stroke-linecap="round" stroke-linejoin="round" d="m8.25 4.5 7.5 7.5-7.5 7.5" />
            </svg>

        </button>

    </div>


    {{-- solusi kesehatan --}}


    {{-- promo dan penawaran hari ini --}}
    {{-- <div class="px-5">
        <div class="mt-14 md:mt-28 pb-3">
            <h2 class="text-[22px] lg:text-[25px] font-medium text-slate-800">Promo & Penawaran Hari Ini</h2>
        </div>
        <div class="flex gap-5 overflow-x-hidden whitespace-nowrap">
            <img src="data/554684_7-11-2025_14-8-35.webp" alt="" class="w-[380px] rounded-lg inline-block">
            <img src="data/554684_7-11-2025_14-8-35.webp" alt="" class="w-[380px] rounded-lg inline-block">
            <img src="data/554684_7-11-2025_14-8-35.webp" alt="" class="w-[380px] rounded-lg inline-block">
            <img src="data/554684_7-11-2025_14-8-35.webp" alt="" class="w-[380px] rounded-lg inline-block">
            <img src="data/554684_7-11-2025_14-8-35.webp" alt="" class="w-[380px] rounded-lg inline-block">
            <img src="data/554684_7-11-2025_14-8-35.webp" alt="" class="w-[380px] rounded-lg inline-block">
            <img src="data/554684_7-11-2025_14-8-35.webp" alt="" class="w-[380px] rounded-lg inline-block">
        </div>
    </div> --}}

    <div class="bg-white md:bg-blue-500/10 px-5">
        <div class="w-full lg:w-[70%] gap-5 lg:gap-20 mt-10 lg:mt-36 mx-auto grid md:grid-cols-2 relative pt-10">
            <div class="place-content-center w-full">
                <h3 class="text-[21px] lg:text-[25px] font-medium text-slate-800">Di Awasi Oleh Board Of
                    Medical</h3>
                <h3 class="text-[21px] md:text-[23px]  lg:text-[25px] font-medium text-slate-800 mt-[-8px]">Excellence
                </h3>
                <p class="text-sm lg:text-base text-slate-600">Lorem ipsum dolor sit amet consectetur voluptatibus
                    explicabo placeat illum amet saepe harum? In distinctio sequi voluptatum sed architecto? Nobis!</p>
            </div>
            <div class="place-items-center">
                {{-- <div class=""></div> --}}
                <img loading="lazy" src="data/health-committee-banner.png" alt="" class=" w-[400px]">
            </div>
        </div>
    </div>

    {{-- dapatkan dukungan --}}
    {{-- <div>
        <div class="px-5 lg:px-10 grid md:grid-cols-2 lg:grid-cols-[30%_70%] gap-10 mt-10 md:mt-28">
            <div>
                <h3 class="text-[22px] lg:text-[25px] font-medium text-slate-800">Dapatkan Dukungan untuk</h3>
                <h3 class="text-[22px] lg:text-[25px] font-medium text-slate-800 mt-[-6px]">Berbagi Kebutuhan</h3>
                <p class="text-slate-600 text-sm lg:text-base">Dari penaganan penyakit krinis hingga perawatan anabul,
                    semua ada di sini</p>
            </div>
            <div class="grid grid-cols-3 md:grid-cols-4 lg:grid-cols-6 gap-6 lg:pr-20">
                <div class="w-16">
                    <img loading="lazy" src="data/skin-health.webp" alt="" class="w-full">
                    <p class="text-center text-slate-800">Kesehatan Kulit</p>
                </div>
                <div class="w-16">
                    <img loading="lazy" src="data/skin-health.webp" alt="" class="w-full">
                    <p class="text-center text-slate-800">Kesehatan Kulit</p>
                </div>
                <div class="w-16">
                    <img loading="lazy" src="data/skin-health.webp" alt="" class="w-full">
                    <p class="text-center text-slate-800">Kesehatan Kulit</p>
                </div>
                <div class="w-16">
                    <img loading="lazy" src="data/skin-health.webp" alt="" class="w-full">
                    <p class="text-center text-slate-800">Kesehatan Kulit</p>
                </div>
                <div class="w-16">
                    <img loading="lazy" src="data/skin-health.webp" alt="" class="w-full">
                    <p class="text-center text-slate-800">Kesehatan Kulit</p>
                </div>
                <div class="w-16">
                    <img loading="lazy" src="data/skin-health.webp" alt="" class="w-full">
                    <p class="text-center text-slate-800">Kesehatan Kulit</p>
                </div>
                <div class="w-16">
                    <img loading="lazy" src="data/skin-health.webp" alt="" class="w-full">
                    <p class="text-center text-slate-800">Kesehatan Kulit</p>
                </div>
                <div class="w-16">
                    <img loading="lazy" src="data/skin-health.webp" alt="" class="w-full">
                    <p class="text-center text-slate-800">Kesehatan Kulit</p>
                </div>
            </div>
        </div>
    </div> --}}

    {{-- konsultasi --}}
    <div>
        <div class="px-5 lg:px-10 mt-10 lg:mt-24">
            <h3 class="text-[21px] md:text-[25px] text-slate-800 font-medium">Konsultasi Spesialis Tepercaya</h3>
            <div class="grid grid-cols-2 md:grid-cols-3 gap-4 mt-10">
                <div class="ror flex border border-slate-300 rounded-lg p-3 justify-between">
                    <div class="flex place-content-center place-items-center gap-3">
                        <img loading="lazy" src="data/mata.webp" alt="" class="w-10 md:w-12">
                        <p class="font-medium tex">Sp. Mata</p>
                    </div>
                    <div class="place-content-center hidden md:block">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                            stroke="currentColor" class="size-6 text-blue-600">
                            <path stroke-linecap="round" stroke-linejoin="round" d="m8.25 4.5 7.5 7.5-7.5 7.5" />
                        </svg>

                    </div>
                </div>
                <div class="ror flex border border-slate-300 rounded-lg p-3 justify-between">
                    <div class="flex place-content-center place-items-center gap-3">
                        <img loading="lazy" src="data/mata.webp" alt="" class="w-10 md:w-12">
                        <p class="font-medium tex">Sp. Mata</p>
                    </div>
                    <div class="place-content-center hidden md:block">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                            stroke="currentColor" class="size-6 text-blue-600">
                            <path stroke-linecap="round" stroke-linejoin="round" d="m8.25 4.5 7.5 7.5-7.5 7.5" />
                        </svg>

                    </div>
                </div>
                <div class="ror flex border border-slate-300 rounded-lg p-3 justify-between">
                    <div class="flex place-content-center place-items-center gap-3">
                        <img loading="lazy" src="data/mata.webp" alt="" class="w-10 md:w-12">
                        <p class="font-medium tex">Sp. Mata</p>
                    </div>
                    <div class="place-content-center hidden md:block">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                            stroke="currentColor" class="size-6 text-blue-600">
                            <path stroke-linecap="round" stroke-linejoin="round" d="m8.25 4.5 7.5 7.5-7.5 7.5" />
                        </svg>

                    </div>
                </div>
                <div class="ror flex border border-slate-300 rounded-lg p-3 justify-between">
                    <div class="flex place-content-center place-items-center gap-3">
                        <img loading="lazy" src="data/mata.webp" alt="" class="w-10 md:w-12">
                        <p class="font-medium tex">Sp. Mata</p>
                    </div>
                    <div class="place-content-center hidden md:block">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                            stroke="currentColor" class="size-6 text-blue-600">
                            <path stroke-linecap="round" stroke-linejoin="round" d="m8.25 4.5 7.5 7.5-7.5 7.5" />
                        </svg>

                    </div>
                </div>
                <div class="ror flex border border-slate-300 rounded-lg p-3 justify-between">
                    <div class="flex place-content-center place-items-center gap-3">
                        <img loading="lazy" src="data/mata.webp" alt="" class="w-10 md:w-12">
                        <p class="font-medium tex">Sp. Mata</p>
                    </div>
                    <div class="place-content-center hidden md:block">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                            stroke="currentColor" class="size-6 text-blue-600">
                            <path stroke-linecap="round" stroke-linejoin="round" d="m8.25 4.5 7.5 7.5-7.5 7.5" />
                        </svg>

                    </div>
                </div>
                <div class="ror flex border border-slate-300 rounded-lg p-3 justify-between">
                    <div class="flex place-content-center place-items-center gap-3">
                        <img loading="lazy" src="data/mata.webp" alt="" class="w-10 md:w-12">
                        <p class="font-medium tex">Sp. Mata</p>
                    </div>
                    <div class="place-content-center hidden md:block">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                            stroke="currentColor" class="size-6 text-blue-600">
                            <path stroke-linecap="round" stroke-linejoin="round" d="m8.25 4.5 7.5 7.5-7.5 7.5" />
                        </svg>

                    </div>
                </div>
            </div>
            <div class="flex mt-5">
                <h3 class="text-base font-medium text-blue-500">Lihat Semua Spesialis</h3>
                <div class=" place-content-center ml-2">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                        stroke="currentColor" class="size-5 text-blue-600">
                        <path stroke-linecap="round" stroke-linejoin="round" d="m8.25 4.5 7.5 7.5-7.5 7.5" />
                    </svg>
                </div>
            </div>
        </div>
    </div>


    {{-- beli obat --}}
    <div class="mt-20 px-5 lg:px-10 relative" x-data="sliderObat()">
        <div class="grid lg:grid-cols-[30%_70%] gap-5 ">
            <div>
                <h3 class="text-2xl font-semibold text-slate-800">Beli Obat & Suplemen</h3>
                <h3 class="text-2xl font-semibold text-slate-800">Kesehatan</h3>
            </div>
        </div>
        <div class="relative">
            <div class="flex gap-2">
                <div class="border border-slate-400 py-2 px-2 rounded-lg flex gap-1 place-items-center">
                    <img loading="lazy" src="data/cokObat.webp" alt="" class="w-5 md:w-7">
                    <a href="#" class="text-sm md:text-[15px]">Vitamin & Suplemen</a>
                </div>
                <div class="border border-slate-400 py-2 px-2 rounded-lg gap-2 place-items-center hidden lg:flex">
                    <img loading="lazy" src="data/cokObat.webp" alt="" class="w-7">
                    <a href="#" class="lg:text-[15px]">Kecantikan & Perawatan Diri</a>
                </div>
                <div class="border border-slate-400 py-2 px-2 rounded-lg gap-2 place-items-center hidden lg:flex">
                    <img loading="lazy" src="data/cokObat.webp" alt="" class="w-7">
                    <a href="#" class=" text-[15px]">Vitamin & Suplemen</a>
                </div>

                <div class="flex place-items-center border border-slate-400 py-1 px-2  rounded-lg ">
                    <a href="#" class="text-[15px]">Lihat Semua Category Obat</a>

                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                        stroke="currentColor" class="size-6 text-blue-600">
                        <path stroke-linecap="round" stroke-linejoin="round" d="m8.25 4.5 7.5 7.5-7.5 7.5" />
                    </svg>

                </div>
            </div>
            <div x-ref="container"
                class="relative mt-5 flex whitespace-nowrap gap-5 overflow-x-auto snap-x snap-mandatory scroll-smooth  hide-scrollbar -webkit-overflow-scrolling: touch"
                style="scroll-behavior: smooth; -webkit-overflow-scrolling: touch;">
                @foreach ($obats as $obat)
                <div class=" snap-start flex-shrink-0 inline-block w-[230px]">
                    <a href="{{ route('obat.detail', ['slug' => $obat->slug]) }}"
                        class="w-full flex flex-col bg-white border border-gray-200 rounded-xl shadow-md hover:shadow-lg transition-all duration-300 transform hover:-translate-y-1 group flex-wrap whitespace-normal">

                        <div
                            class="relative w-full h-40 flex items-center justify-center bg-gray-50 border-b border-gray-100 p-2">
                            <img loading="lazy" src="{{ asset('storage/'.$obat->path_obat) }}"
                                alt="{{ $obat->nama_obat }}"
                                class="w-auto max-w-[130px] max-h-[150px] object-contain transition-transform duration-300 group-hover:scale-105">
                        </div>

                        <div class="p-4 flex flex-col flex-grow justify-between">

                            <p
                                class="text-base font-semibold text-gray-800 line-clamp-2 mb-1 leading-tight min-h-[40px]">
                                {{ $obat->nama_obat }}
                            </p>

                            <div class="mt-2">
                                <p class="text-xs text-gray-500 font-medium uppercase tracking-wider">Per Unit / Strip
                                </p>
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
                </div>
                @endforeach

            </div>

        </div>
        <!-- BUTTON LEFT -->
        <button @click="scrollLeft()"
            class="absolute top-1/2 left-2 -translate-y-1/2 bg-white/70 px-3 py-2 rounded-full shadow z-10">←</button>

        <!-- BUTTON RIGHT -->
        <button @click="scrollRight()"
            class="absolute top-1/2 right-2 -translate-y-1/2 bg-white/70 px-3 py-2 rounded-full shadow z-10">→</button>
    </div>

    {{-- kamu kesehatan --}}
    {{-- <div>
        <svg class="w-full" viewBox="0 0 1440 320">
            <path fill="#f3eef7"
                d="M0,96L60,128C120,160,240,224,360,224C480,224,600,160,720,160C840,160,960,224,1080,234.7C1200,245,1320,203,1380,181.3L1440,160V320H0Z">
            </path>
        </svg>
        <div
            class="mt-[-50px] px-5 lg:px-10 grid lg:grid-cols-[30%_70%] gap-5 lg:gap-20 bg-[#f3eef7] pb-10 overflow-x-hidden">
            <div>
                <h3 class="text-2xl lg:text-3xl font-medium text-slate-800">Telusuri Kamus Kesehatan</h3>
                <p class="text-slate-600 mt-2 text-sm lg:text-base">Pusat edukasi untuk berbagai topik kesehatan.</p>
            </div>
            <div class="">
                <div class="flex flex-wrap gap-3 w-[95%] lg:w-[75%]">
                    <div class="rounded-2xl border border-slate-400 py-1 px-4">
                        <p class="text-slate-600 text-center text-sm lg:text-base">Diabetes</p>
                    </div>
                    <div class="rounded-2xl border border-slate-400 py-1 px-4">
                        <p class="text-slate-600 text-center text-sm lg:text-base">Diabetes</p>
                    </div>
                    <div class="rounded-2xl border border-slate-400 py-1 px-4">
                        <p class="text-slate-600 text-center text-sm lg:text-base">Diabetes</p>
                    </div>
                    <div class="rounded-2xl border border-slate-400 py-1 px-4">
                        <p class="text-slate-600 text-center text-sm lg:text-base">Diabetes</p>
                    </div>
                    <div class="rounded-2xl border border-slate-400 py-1 px-4">
                        <p class="text-slate-600 text-center text-sm lg:text-base">Diabetes</p>
                    </div>
                    <div class="rounded-2xl border border-slate-400 py-1 px-4">
                        <p class="text-slate-600 text-center text-sm lg:text-base">Diabetes</p>
                    </div>
                    <div class="rounded-2xl border border-slate-400 py-1 px-4">
                        <p class="text-slate-600 text-center text-sm lg:text-base">Diabetes</p>
                    </div>
                    <div class="rounded-2xl border border-slate-400 py-1 px-4">
                        <p class="text-slate-600 text-center text-sm lg:text-base">Diabetes</p>
                    </div>
                    <div class="flex place-items-center ml-3">
                        <a href="#" class="text-blue-600 text-center font-medium">Lihat Semua Topik</a>
                        <div class="place-content-center ml-3">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                                stroke="currentColor" class="size-4 text-blue-600">
                                <path stroke-linecap="round" stroke-linejoin="round" d="m8.25 4.5 7.5 7.5-7.5 7.5" />
                            </svg>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div> --}}

    <div class="mt-10">
        <svg class="w-full text-red-600 fill-blue-800" viewBox="0 0 1440 320">
            <path fill="#f3eef7"
                d="M0,96L60,128C120,160,240,224,360,224C480,224,600,160,720,160C840,160,960,224,1080,234.7C1200,245,1320,203,1380,181.3L1440,160V320H0Z">
            </path>
        </svg>
        <div
            class="mt-[-20px] lg:mt-[-100px] bg-[#f7f4fa] grid md:grid-cols-[30%_70%] lg:grid-cols-[30%_70%]  px-5 lg:px-10 overflow-x-hidden">
            <div class="">
                <h3 class="font-medium text-2xl lg:text-3xl text-slate-800 mt-3 pb-3">Solusi kesehatan di Tanganmu</h3>
            </div>
            <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-5 md:gap-y-8 gap-x-5">
                <a href="#">
                    <div class="cok px-3 pb-2 flex border border-[#cfb6dc] gap-3 rounded-lg">
                        <div class="place-content-center">
                            <img src="data/chat-doctor-v2.webp" alt="" class="w-11">
                        </div>
                        <div class="">
                            <p class="font-medium text-slate-900 mt-3">Chet dengan dokter</p>
                            <p class="text-slate-600 text-sm">Lebih dari 50 spesialis tersedia 24 jam</p>
                        </div>
                        <div class="place-content-center">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                                stroke="currentColor" class="size-6 text-blue-600">
                                <path stroke-linecap="round" stroke-linejoin="round" d="m8.25 4.5 7.5 7.5-7.5 7.5" />
                            </svg>
                        </div>
                    </div>
                </a>
                <a href="#">
                    <div class="cok px-3 pb-2 flex border border-[#cfb6dc] gap-3 rounded-lg">
                        <div class="place-content-center">
                            <img src="data/chat-doctor-v2.webp" alt="" class="w-11">
                        </div>
                        <div class="">
                            <p class="font-medium text-slate-900 mt-3">Chet dengan dokter</p>
                            <p class="text-slate-600 text-sm">Lebih dari 50 spesialis tersedia 24 jam</p>
                        </div>
                        <div class="place-content-center">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                                stroke="currentColor" class="size-6 text-blue-600">
                                <path stroke-linecap="round" stroke-linejoin="round" d="m8.25 4.5 7.5 7.5-7.5 7.5" />
                            </svg>
                        </div>
                    </div>
                </a>
                <a href="#">
                    <div class="cok px-3 pb-2 flex border border-[#cfb6dc] gap-3 rounded-lg">
                        <div class="place-content-center">
                            <img src="data/chat-doctor-v2.webp" alt="" class="w-11">
                        </div>
                        <div class="">
                            <p class="font-medium text-slate-900 mt-3">Chet dengan dokter</p>
                            <p class="text-slate-600 text-sm">Lebih dari 50 spesialis tersedia 24 jam</p>
                        </div>
                        <div class="place-content-center">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                                stroke="currentColor" class="size-6 text-blue-600">
                                <path stroke-linecap="round" stroke-linejoin="round" d="m8.25 4.5 7.5 7.5-7.5 7.5" />
                            </svg>
                        </div>
                    </div>
                </a>
                <a href="#">
                    <div class="cok px-3 pb-2 flex border border-[#cfb6dc] gap-3 rounded-lg">
                        <div class="place-content-center">
                            <img src="data/chat-doctor-v2.webp" alt="" class="w-11">
                        </div>
                        <div class="">
                            <p class="font-medium text-slate-900 mt-3">Chet dengan dokter</p>
                            <p class="text-slate-600 text-sm">Lebih dari 50 spesialis tersedia 24 jam</p>
                        </div>
                        <div class="place-content-center">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                                stroke="currentColor" class="size-6 text-blue-600">
                                <path stroke-linecap="round" stroke-linejoin="round" d="m8.25 4.5 7.5 7.5-7.5 7.5" />
                            </svg>
                        </div>
                    </div>
                </a>
                <a href="#">
                    <div class="cok px-3 pb-2 flex border border-[#cfb6dc] gap-3 rounded-lg">
                        <div class="place-content-center">
                            <img src="data/chat-doctor-v2.webp" alt="" class="w-11">
                        </div>
                        <div class="">
                            <p class="font-medium text-slate-900 mt-3">Chet dengan dokter</p>
                            <p class="text-slate-600 text-sm">Lebih dari 50 spesialis tersedia 24 jam</p>
                        </div>
                        <div class="place-content-center">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                                stroke="currentColor" class="size-6 text-blue-600">
                                <path stroke-linecap="round" stroke-linejoin="round" d="m8.25 4.5 7.5 7.5-7.5 7.5" />
                            </svg>
                        </div>
                    </div>
                </a>
                <a href="#">
                    <div class="cok px-3 pb-2 flex border border-[#cfb6dc] gap-3 rounded-lg">
                        <div class="place-content-center">
                            <img src="data/chat-doctor-v2.webp" alt="" class="w-11">
                        </div>
                        <div class="">
                            <p class="font-medium text-slate-900 mt-3">Chet dengan dokter</p>
                            <p class="text-slate-600 text-sm">Lebih dari 50 spesialis tersedia 24 jam</p>
                        </div>
                        <div class="place-content-center">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                                stroke="currentColor" class="size-6 text-blue-600">
                                <path stroke-linecap="round" stroke-linejoin="round" d="m8.25 4.5 7.5 7.5-7.5 7.5" />
                            </svg>
                        </div>
                    </div>
                </a>
            </div>
        </div>
    </div>

    {{-- baca artikel --}}
    <div class="mt-20 px-5 lg:px-10">
        <div class="">
            <h3 class="font-medium text-2xl text-slate-800">Baca Artikel Kesehatan Terkini</h3>
            <p class="text-slate-600">Info dan tips kesehatan ditinjau oleh dokter.</p>
        </div>
        <div class="flex mt-5 gap-3 place-items-center">
            <button class="p-2 border border-slate-400 rounded-lg">Terbaru</button>
            <button class="p-2 border border-slate-400 rounded-lg">Populer</button>
            <a href="#" class="font-medium text-blue-600 flex ">Lihat Semua Article</a>
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                stroke="currentColor" class="size-4 text-blue-600 stroke-2">
                <path stroke-linecap="round" stroke-linejoin="round" d="m8.25 4.5 7.5 7.5-7.5 7.5" />
            </svg>
        </div>
        <div class="grid md:grid-cols-2 mt-10 gap-5">
            @foreach ($artikels as $artikel)
            <a href="{{ route('show.detail.artikel', ['slug' => $artikel->slug]) }}" class=" flex gap-3">
                <img loading="lazy" src="{{ asset('storage/'. $artikel->path_file ) }}" alt=""
                    class="w-[100px] h-[100px] md:w-[130px] md:h-[130px] object-cover rounded-lg">
                <div class="place-content-center">
                    <h3 class="font-medium text-slate-800">{{ $artikel->title }}</h3>
                    <span class="py-1 px-2 bg-blue-100 text-blue-600 text-xs rounded-lg inline-block">{{
                        $artikel->KategoriArtikel->nama_kategori }}</span>
                    <p class="text-slate-600 text-sm">{{ Str::limit($artikel->content, 50) }}</p>
                </div>
            </a>
            @endforeach
        </div>
    </div>

    {{-- Dapatkan dukungan --}}
    {{-- <div>
        <div class="px-5 lg:px-10 grid md:grid-cols-2 lg:grid-cols-[30%_70%] gap-10 mt-10 lg:mt-28">
            <div>
                <h3 class="text-[22px] lg:text-[25px] font-medium text-slate-800">Cek Kesehatan Mandiri</h3>
                <p class="text-slate-600">Dari penaganan penyakit krinis hingga perawatan anabul, semua ada di sini</p>
            </div>
            <div class="grid grid-cols-3 lg:grid-cols-6 gap-6 lg:pr-20">
                <div class="w-16">
                    <img src="data/skin-health.webp" alt="" class="w-full">
                    <p class="text-center text-slate-800">Kesehatan Kulit</p>
                </div>
                <div class="w-16">
                    <img src="data/skin-health.webp" alt="" class="w-full">
                    <p class="text-center text-slate-800">Kesehatan Kulit</p>
                </div>
                <div class="w-16">
                    <img src="data/skin-health.webp" alt="" class="w-full">
                    <p class="text-center text-slate-800">Kesehatan Kulit</p>
                </div>
                <div class="w-16">
                    <img src="data/skin-health.webp" alt="" class="w-full">
                    <p class="text-center text-slate-800">Kesehatan Kulit</p>
                </div>
                <div class="w-16">
                    <img src="data/skin-health.webp" alt="" class="w-full">
                    <p class="text-center text-slate-800">Kesehatan Kulit</p>
                </div>
                <div class="w-16">
                    <img src="data/skin-health.webp" alt="" class="w-full">
                    <p class="text-center text-slate-800">Kesehatan Kulit</p>
                </div>
                <div class="w-16">
                    <img src="data/skin-health.webp" alt="" class="w-full">
                    <p class="text-center text-slate-800">Kesehatan Kulit</p>
                </div>
                <div class="w-16">
                    <img src="data/skin-health.webp" alt="" class="w-full">
                    <p class="text-center text-slate-800">Kesehatan Kulit</p>
                </div>
            </div>
        </div>
    </div> --}}

    <x-footer-user-layout>
        <x-slot:imgLogo>
            <img src="img/logo/logo.webp" alt="" class="w-[200px]">
        </x-slot:imgLogo>
    </x-footer-user-layout>
</x-app-layout-user>