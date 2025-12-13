<x-app-layout-user title="Article Kesehatan HelpCare">
    <x-navbar-layout>
        <x-slot:logoDekstop>
            <img fetchpriority="high" src="./../../img/logo/logo.webp" alt="" class="w-40 md:w-48 lg:w-52 ">
        </x-slot:logoDekstop>
        <x-slot:imgBanner>
            <img src="data/download-app-banner.webp" alt="">
        </x-slot:imgBanner>
    </x-navbar-layout>



    {{-- article --}}
    <nav class="flex px-5 lg:px-14 mb-4" aria-label="Breadcrumb">
        <ol class="inline-flex items-center space-x-1 md:space-x-2 rtl:space-x-reverse">
            <li class="inline-flex items-center">
                <a href="/"
                    class="inline-flex items-center text-sm font-medium text-body hover:text-fg-brand text-blue-600">
                    Home
                </a>
            </li>
            <li class="inline-flex items-center">
                <span href="{{ route('all.artikel') }}"
                    class="inline-flex items-center text-sm font-medium text-body hover:text-fg-brand text-blue-600">
                    <svg class="w-3.5 h-3.5 rtl:rotate-180 text-body" aria-hidden="true"
                        xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" viewBox="0 0 24 24">
                        <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="m9 5 7 7-7 7" />
                    </svg>
                    Article
                </span>
            </li>
        </ol>
    </nav>

    <div>
        <div class="px-5 lg:px-10">
            <div>
                <div>
                    <form>
                        <div class="w-full flex gap-3 lg:px-10 pt-10">
                            <input type="text" placeholder="Cari artikel"
                                class="w-full px-4 py-2 border border-slate-300 rounded-md outline-blue-600"
                                name="search" autocomplete="off">
                            <button class="flex px-4 py-2 bg-[#007AFF] font-semibold text-slate-50 rounded-md">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                    stroke-width="1.5" stroke="currentColor" class="size-6 mr-3">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z" />
                                </svg>
                                Search</button>
                        </div>
                    </form>
                </div>

                <div class="flex justify-between lg:px-10 mt-10">
                    <h3 class="text-slate-800 font-medium text-xl md:text-2xl">Topik Terkini</h3>
                    <a href="" class="text-red-600 font-medium text-sm md:text-lg">Lihat semua</a>
                </div>
            </div>
        </div>
    </div>


    <div class="px-5 lg:px-20 mt-10">
        <div>
            <div>
                <h3 class="text-slate-800 font-medium text-xl md:text-2xl">Artikel Terpopuler</h3>
            </div>

            <div class="grid lg:grid-cols-[60%_40%] ">
                <a href="">
                    <img fetchpriority="high" src="{{ asset('storage/'.$artikelPopuler->path_file) }}" alt=""
                        class="w-full h-[300px] md:h-[400px] object-cover rounded-xl">
                </a>
                <div class="px-5 lg:px-10 space-y-3 mt-10 lg:mt-0">
                    @foreach ($artikelSide as $artikel)
                    <div class="flex gap-3">
                        <img src="{{ asset('storage/'.$artikel->path_file) }}" alt=""
                            class="w-[110px] object-cover rounded-lg">
                        <div class="space-y-2">
                            <h3 class="text-slate-800 font-medium space-y-[-5px] leading-4">{{ $artikel->title }}</h3>
                            <div class="grid">
                                <a href=""
                                    class="text-blue-600 bg-blue-100 px-2 py-0.5 rounded-lg font-medium text-xs">{{
                                    $artikel->KategoriArtikel->nama_kategori }}</a>
                                <p class="text-slate-400 font-medium text-xs bottom-0">Publish : {{
                                    $artikel->published_at }}</p>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>



    {{-- Artikel Terbaru --}}
    <div class="px-5 lg:px-20 mt-10">
        <div>
            <div>
                <h3 class="text-slate-800 font-medium text-xl md:text-2xl">Artikel Terbaru</h3>
            </div>
        </div>
        @if(count($artikels) != 0)
        <div class="grid sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-3 xl:grid-cols-4 gap-3">
            @foreach ($artikels as $artikel)
            <a href="{{ route('show.detail.artikel', ['slug' => $artikel->slug]) }}"
                class="border pb-5 rounded-lg border-slate-300 mt-5">
                <img loading="lazy" src="{{ asset('storage/'.$artikel->path_file) }}" alt=""
                    class="w-full h-[200px] object-cover">
                <div class="pt-3 border px-5 border-y-0">
                    <h3 class="font-medium  leading-4 pb-2">{{ $artikel->title }}</h3>
                    <span href="{{ route('artikel.kategori', ['slug' => $artikel->KategoriArtikel->slug_kategori]) }}"
                        class="px-2 py-0.5 rounded-md bg-blue-100 text-blue-500 text-xs">
                        {{ $artikel->KategoriArtikel->nama_kategori }}</span>
                    <p class="text-xs line-clamp-2 mt-2">{{ Str::limit($artikel->content, 180) }}</p>
                </div>
            </a>
            @endforeach
        </div>
        @else
        <div class="flex justify-center mt-14 font-semibold text-2xl text-slate-500">
            Artikel {{ request('search') }} Not Found
        </div>
        @endif
        <div class="my-3">
            {{ $artikels->links() }}
        </div>
    </div>

    {{-- <div class="flex justify-center mt-5"> --}}
        {{-- <a href="#" --}} {{--
            class="px-8 py-2 rounded-md border-2 border-blue-500 text-blue-600 hover:border-blue-800 hover:text-blue-800 duration-300 font-semibold">Selanjutnya</a>
        --}}
        {{-- </div> --}}

    <x-footer-user-layout>
        <x-slot:imgLogo>
            <img src="./../../img/logo/logo.webp" alt="" class="w-[200px]">
        </x-slot:imgLogo>
    </x-footer-user-layout>


</x-app-layout-user>