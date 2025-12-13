<x-app-layout-user title="Article Kesehatan HelpCare">


    <x-navbar-layout>
        <x-slot:logoDekstop>
            <img fetchpriority="high" src="img/logo/logo.webp" alt="" class="w-40 md:w-48 lg:w-52 ">
        </x-slot:logoDekstop>
        <x-slot:imgBanner>
            <img src="data/download-app-banner.webp" alt="">
        </x-slot:imgBanner>
    </x-navbar-layout>



    {{-- article --}}
    <div>
        <div class="mt-20 lg:mt-28 px-5 lg:px-10">
            <div>
                <div class="">
                    <a href="#" class="text-sm text-red-500">Home <span class="font-semibold ml-2 mr-2">></span>
                    </a><span class="text-sm text-slate-600">Artikel</span>
                </div>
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
            <a href="" class="border pb-5 rounded-lg border-slate-300 mt-5">
                <img src="{{ $artikel->path_file }}" alt="" class="w-full h-[200px] object-cover">
                <div class="pt-3 border px-5 border-y-0">
                    <h3 class="font-medium text-red-600 leading-4 pb-2">{{ $artikel->title }}</h3>
                    <a href="{{ route('artikel.kategori', ['kategori' => $artikel->KategoriArtikel->slug_kategori]) }}"
                        class="px-2 py-0.5 rounded-md bg-blue-100 text-blue-500 text-xs">
                        {{ $artikel->KategoriArtikel->nama_kategori }}</a>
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



    {{-- fluter --}}
    <div class=" overflow-x-hidden">
        <svg class="w-full" viewBox="0 0 1440 320">
            <path fill="#feebf1"
                d="M0,96L60,128C120,160,240,224,360,224C480,224,600,160,720,160C840,160,960,224,1080,234.7C1200,245,1320,203,1380,181.3L1440,160V320H0Z">
            </path>
        </svg>
        <div class="grid lg:grid-cols-[30%_70%] px-5 lg:px-10 gap-20 mt-[-50px] overflow-x-hidden bg-[#feebf1] pb-20">
            <div>
                <img src="data/halodoc-logo.webp" alt="" class="w-[200px]">
                <img src="data/download-app-banner.webp" alt="w-[20px] h-[20px] size-6">
                <div class="mt-5">
                    <p>help@halodoc.com</p>
                    <p>08xx-xxxx-xxxx</p>
                </div>
            </div>
            <div class="overflow-x-hidden">
                <div class="grid grid-cols-3">
                    <div>
                        <h3 class="text-red-600">Bantuan & Panduan</h3>
                        <p class="text-slate-700 text-[14px] md:text-lg font-normal">Pusat bantuan</p>
                        <p class="text-slate-700 text-[14px] md:text-lg font-normal">Pusat bantuan</p>
                        <p class="text-slate-700 text-[14px] md:text-lg font-normal">Pusat bantuan</p>
                    </div>
                    <div>
                        <h3 class="text-red-600">Bantuan & Panduan</h3>
                        <p class="text-slate-700 text-[14px] md:text-lg font-normal">Pusat bantuan</p>
                        <p class="text-slate-700 text-[14px] md:text-lg font-normal">Pusat bantuan</p>
                        <p class="text-slate-700 text-[14px] md:text-lg font-normal">Pusat bantuan</p>
                        <p class="text-slate-700 text-[14px] md:text-lg font-normal">Pusat bantuan</p>
                        <p class="text-slate-700 text-[14px] md:text-lg font-normal">Pusat bantuan</p>
                        <p class="text-slate-700 text-[14px] md:text-lg font-normal">Pusat bantuan</p>
                        <p class="text-slate-700 text-[14px] md:text-lg font-normal">Pusat bantuan</p>
                        <p class="text-slate-700 text-[14px] md:text-lg font-normal">Pusat bantuan</p>
                    </div>
                    <div>
                        <h3 class="text-red-600">Bantuan & Panduan</h3>
                        <p class="text-slate-700 text-[14px] md:text-lg font-normal">Pusat bantuan</p>
                        <p class="text-slate-700 text-[14px] md:text-lg font-normal">Pusat bantuan</p>
                        <p class="text-slate-700 text-[14px] md:text-lg font-normal">Pusat bantuan</p>
                        <p class="text-slate-700 text-[14px] md:text-lg font-normal">Pusat bantuan</p>
                        <p class="text-slate-700 text-[14px] md:text-lg font-normal">Pusat bantuan</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

</x-app-layout-user>