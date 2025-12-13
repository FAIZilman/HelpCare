<x-app-layout-user title="HelpCare | Article">


    <x-navbar-layout>
        <x-slot:logoDekstop>
            <img fetchpriority="high" src="./../../img/logo/logo.webp" alt="" class="w-40 md:w-48 lg:w-52 ">
        </x-slot:logoDekstop>
        <x-slot:imgBanner>
            <img src="data/download-app-banner.webp" alt="">
        </x-slot:imgBanner>
    </x-navbar-layout>

    <nav class="flex px-5 lg:px-14 mb-4" aria-label="Breadcrumb">
        <ol class="inline-flex items-center space-x-1 md:space-x-2 rtl:space-x-reverse">
            <li class="inline-flex items-center">
                <a href="/"
                    class="inline-flex items-center text-sm font-medium text-body hover:text-fg-brand text-blue-600">
                    Home
                </a>
            </li>
            <li class="inline-flex items-center">
                <a href="{{ route('all.artikel') }}"
                    class="inline-flex items-center text-sm font-medium text-body hover:text-fg-brand text-blue-600">
                    <svg class="w-3.5 h-3.5 rtl:rotate-180 text-body" aria-hidden="true"
                        xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" viewBox="0 0 24 24">
                        <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="m9 5 7 7-7 7" />
                    </svg>
                    Article
                </a>
            </li>
            <li class="inline-flex items-center">
                <span class="inline-flex items-center text-sm font-medium text-body hover:text-fg-brand text-slate-700">
                    <svg class="w-3.5 h-3.5 rtl:rotate-180 text-body" aria-hidden="true"
                        xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" viewBox="0 0 24 24">
                        <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="m9 5 7 7-7 7" />
                    </svg>
                    {{ $artikel->title }}
                </span>
            </li>
        </ol>
    </nav>



    <div>
        <div class="grid lg:grid-cols-[60%_40%] gap-5 px-5 lg:px-14">
            <div class="space-y-5">
                <div>
                    <h1 class="text-3xl font-semibold text-slate-700">{{ $artikel->title }}</h1>
                </div>
                <div class="flex gap-3">
                    <a href="" class="text-blue-600 bg-blue-100 text-xs md:text-sm px-3 py-0.5 rounded-lg">heat
                        stroke</a>
                    <a href="" class="text-blue-600 bg-blue-100 text-xs md:text-sm px-3 py-0.5 rounded-lg">hidup
                        sehat</a>
                    <p class="text-xs md:text-sm">{{ $artikel->created_at->DiffForHumans() }}</p>
                </div>
                <div>
                    <img src="{{asset('storage/'.$artikel->path_file) }}" alt="Gambar {{ $artikel->title }}"
                        class="w-full object-cover mt-5">
                </div>
                <div>

                    <div class="space-y-3 text-body leading-relaxed">
                        {{ $artikel->content }}
                    </div>
                </div>

            </div>

            <div class="pl-5 pr-10">
                <div class="mt-10">
                    <div class="flex justify-between">
                        <h3 class="text-slate-600 font-medium text-lg">Topik terkini</h3>
                        <a href="" class="text-red-600 font-medium pr-12">Lihat Semua</a>
                    </div>
                    <div>
                        <div class="flex flex-wrap gap-3 mt-5">
                            <a href="" class="border border-slate-400 text-sm px-3 py-1 rounded-lg">heat
                                stroke</a>
                            <a href="" class="border border-slate-400 text-sm px-3 py-1 rounded-lg">hidup
                                sehat</a>
                            <a href="" class="border border-slate-400 text-sm px-3 py-1 rounded-lg">hidup
                                sehat</a>
                            <a href="" class="border border-slate-400 text-sm px-3 py-1 rounded-lg">hidup
                                sehat</a>
                            <a href="" class="border border-slate-400 text-sm px-3 py-1 rounded-lg">hidup
                                sehat</a>
                            <a href="" class="border border-slate-400 text-sm px-3 py-1 rounded-lg">hidup
                                sehat</a>
                        </div>
                        <div class="mt-10 space-y-3">
                            <h3 class="font-medium text-slate-900 text-xl pb-3">Article terkini</h3>
                            @foreach( $artikelTerkinis as $artikelTerkini)
                            <a href="{{ route('show.detail.artikel', ['slug' => $artikelTerkini->slug]) }}"
                                class="flex gap-3 items-start">
                                <img src="{{ asset('storage/'.$artikelTerkini->path_file) }}"
                                    alt="Gambar {{ Str::limit($artikelTerkini->title, 2) }}"
                                    class="w-[130px] rounded-lg text-xs">
                                <div class="space-y-2">
                                    <p class="font-medium text-slate-800 leading-4">{{ $artikelTerkini->title }}</p>
                                    <div class="flex items-baseline">
                                        <span class="text-xs text-blue-500 bg-blue-100 px-2 py-0.5 rounded-md">{{
                                            $artikelTerkini->KategoriArtikel->nama_kategori }}</span>
                                        <p class="text-xs px-2 py-0.5 rounded-md text-slate-600">{{
                                            $artikelTerkini->published_at }}</p>
                                    </div>
                                </div>
                            </a>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>


    <x-footer-user-layout>
        <x-slot:imgLogo>
            <img src="./../../img/logo/logo.webp" alt="" class="w-[200px]">
        </x-slot:imgLogo>
    </x-footer-user-layout>

</x-app-layout-user>