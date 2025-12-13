<div x-data="{showHamburger: false}">
    <div
        class="flex justify-between items-center px-10 py-3 lg:py-4 border-b-[1px] border-slate-300 fixed top-0 z-50 w-full bg-white/90 backdrop-blur-sm">
        <div id="menu" class="flex items-center gap-x-3 lg:gap-10">
            <svg @click="showHamburger = !showHamburger" xmlns="http://www.w3.org/2000/svg" fill="none"
                viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"
                class="size-6 items-center fill-slate-300 lg:hidden cursor-pointer">
                <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5" />
            </svg>
            {{ $logoDekstop }}
            <div class="hidden lg:flex justify-between items-center text-sm ">
                <a href="{{ route('index') }}"
                    class="text-gray-700 font-semibold px-5 py-3 hover:text-blue-600">Beranda</a>
                <div x-data="{ open:false, isDesktop: window.innerWidth >= 1024 }"
                    @resize.window="isDesktop = window.innerWidth >= 1024" class="relative group">
                    <!-- Trigger -->
                    <button @click="if(!isDesktop) open = !open" @mouseenter="if(isDesktop) open = true"
                        @mouseleave="if(isDesktop) open = false"
                        class="px-5 py-3 flex items-center gap-1 font-semibold text-gray-700 group-hover:text-blue-600">
                        Layanan
                        <svg class="w-4 h-4 mt-0.5 transition-all group-hover:rotate-180" fill="none" stroke-width="2"
                            stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7" />
                        </svg>
                    </button>

                    <!-- Dropdown -->
                    <div x-show="open" x-transition @click.away="open = false" @mouseenter="if(isDesktop) open = true"
                        @mouseleave="if(isDesktop) open = false" class="absolute left-0 top-full mt-1 w-[360px] lg:w-[480px] 
               bg-white border border-gray-200 shadow-xl rounded-xl p-5 z-50">
                        <h3 class="text-lg font-bold text-gray-800 mb-4">Layanan Kesehatan</h3>

                        <div class="space-y-3">

                            <!-- Menu 1 -->
                            <a href="{{ route('chat-app') }}" class="block p-4 rounded-lg hover:bg-gray-50 transition">
                                <p class="text-base font-semibold text-gray-900">Chat Dokter</p>
                                <p class="text-sm text-gray-500 mt-1">
                                    Konsultasi langsung dengan dokter melalui chat.
                                </p>
                            </a>

                            <!-- Menu 2 -->
                            <a href="{{ route('all.artikel') }}"
                                class="block p-4 rounded-lg hover:bg-gray-50 transition">
                                <p class="text-base font-semibold text-gray-900">Artikel Kesehatan</p>
                                <p class="text-sm text-gray-500 mt-1">
                                    Baca informasi kesehatan yang terpercaya dan mudah dipahami.
                                </p>
                            </a>

                            <!-- Menu 3 -->
                            <a href="{{ route('obat') }}" class="block p-4 rounded-lg hover:bg-gray-50 transition">
                                <p class="text-base font-semibold text-gray-900">Obat & Produk</p>
                                <p class="text-sm text-gray-500 mt-1">
                                    Temukan obat, vitamin, dan produk kesehatan lainnya.
                                </p>
                            </a>

                        </div>
                    </div>
                </div>
                <div x-data="{ open:false, isDesktop: window.innerWidth >= 1024 }"
                    @resize.window="isDesktop = window.innerWidth >= 1024" class="relative group">
                    <!-- Trigger -->
                    <button @click="if(!isDesktop) open = !open" @mouseenter="if(isDesktop) open = true"
                        @mouseleave="if(isDesktop) open = false"
                        class="px-5 py-3 flex items-center gap-1 font-semibold text-gray-700 group-hover:text-blue-600 ">
                        Tentang Kami
                        <svg class="w-4 h-4 mt-0.5 transition-all group-hover:rotate-180" fill="none" stroke-width="2"
                            stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7" />
                        </svg>
                    </button>

                    <!-- Dropdown -->
                    <div x-show="open" x-transition @click.away="open = false" @mouseenter="if(isDesktop) open = true"
                        @mouseleave="if(isDesktop) open = false" class="absolute left-0 top-full mt-1 w-[360px] lg:w-[480px] 
               bg-white border border-gray-200 shadow-xl rounded-xl p-5 z-50">
                        <h3 class="text-lg font-bold text-gray-800 mb-4">Informasi MediTech</h3>

                        <div class="space-y-3">

                            <!-- Menu 1 -->
                            <a href="{{ route('about') }}" class="block p-4 rounded-lg hover:bg-gray-50 transition">
                                <p class="text-base font-semibold text-gray-900">Tentang Kami</p>
                                <p class="text-sm text-gray-500 mt-1">
                                    Menjelajahi identitas dan dedikasi kami dalam dunia kesehatan digital.
                                </p>
                            </a>

                            <!-- Menu 2 -->
                            <a href="{{ route('faq') }}" class="block p-4 rounded-lg hover:bg-gray-50 transition">
                                <p class="text-base font-semibold text-gray-900">FAQ & Questions</p>
                                <p class="text-sm text-gray-500 mt-1">
                                    Penjelasan tentang arah, tujuan, dan komitmen kami ke depan.
                                </p>
                            </a>

                            <!-- Menu 3 -->
                            <a href="{{ route('syarat&ketentuan') }}"
                                class="block p-4 rounded-lg hover:bg-gray-50 transition">
                                <p class="text-base font-semibold text-gray-900">Syarat & Ketentuan</p>
                                <p class="text-sm text-gray-500 mt-1">
                                    Ketentuan resmi yang mengatur hak dan kewajiban pengguna.
                                </p>
                            </a>

                        </div>
                    </div>
                </div>

            </div>
        </div>
        <div x-data="{open: false}">
            @if (Route::has('login'))
            <nav class="hidden sm:flex items-center justify-end gap-4">
                @auth

                @livewire('user.cart.shopping-cart', ['userId' => auth()->user()->id])
                @if (auth()->user()->role == 'admin')
                <a href="{{ route('dashboard') }}"
                    class="text-sm px-3 py-2 bg-[#007AFF] font-semibold text-slate-50 rounded-md">
                    Dashboard
                </a>
                @elseif(auth()->user()->role == 'dokter')
                <a href="{{ route('dashboard.dokter') }}"
                    class="text-sm px-3 py-2 bg-[#007AFF] font-semibold text-slate-50 rounded-md">
                    Dashboard
                </a>
                @endif
                @if (auth()->user()->role == 'user')
                <div class="flex items-center gap-2.5">
                    @if (auth()->user()->path_file)
                    <img @click="open = !open" class="w-10 h-10 rounded-full"
                        src="/docs/images/people/profile-picture-5.jpg" alt="">
                    @else
                    <div class="relative">
                        <div @click="open = !open" class="cursor-pointer flex items-center gap-x-2">
                            <div
                                class="w-10 h-10 rounded-full bg-cyan-400/20 text-blue-800 flex justify-center items-center">
                                {{ substr(auth()->user()->name, 0, 1) }}
                            </div>
                            <div class="font-medium text-heading">
                                <div>{{ auth()->user()->name }}</div>
                            </div>
                        </div>
                        <div x-show="open" @click.outside="open = false" x-transition
                            class="fixed mt-2 right-4 bg-white border border-default-medium rounded-base shadow-lg w-44">
                            <div class="px-4 py-3 border-b border-default-medium text-sm text-heading">
                                <div class="font-medium">{{ auth()->user()->name }}</div>
                                <div class="truncate">{{ auth()->user()->email }}</div>
                            </div>
                            <ul class="p-2 text-sm text-body font-medium" aria-labelledby="avatarButton">
                                <li>
                                    <a href="#"
                                        class="block w-full p-2 hover:bg-neutral-tertiary-medium hover:text-heading rounded-md">Settings</a>
                                </li>
                                <li>
                                    <a href="{{ route('transaksi.all') }}"
                                        class="block w-full p-2 hover:bg-neutral-tertiary-medium hover:text-heading rounded-md">Transaksi</a>
                                </li>
                                <li>
                                    <a href="{{ route('logout.allUser') }}"
                                        class="block w-full p-2 text-red-400 hover:bg-red-500/20 rounded-md">Sign
                                        out</a>
                                </li>
                            </ul>
                        </div>

                    </div>
                    @endif
                </div>
                @endif


                @else
                <a href="{{ route('login') }}"
                    class="text-sm px-3 py-2 bg-[#007AFF] font-semibold text-slate-50 rounded-md">
                    Log in
                </a>

                @if (Route::has('register'))
                <a href="{{ route('register') }}"
                    class="text-sm px-3 py-2 bg-[#007AFF] font-semibold text-slate-50 rounded-md">
                    Register
                </a>
                @endif
                @endauth
            </nav>
            @endif
            <div x-show="open" x-transition id="userDropdown"
                class="z-10 hidden bg-neutral-primary-medium border border-default-medium rounded-base shadow-lg w-44">
                <div class="px-4 py-3 border-b border-default-medium text-sm text-heading">
                    <div class="font-medium">Bonnie Green</div>
                    <div class="truncate">name@flowbite.com</div>
                </div>
                <ul class="p-2 text-sm text-body font-medium" aria-labelledby="avatarButton">
                    <li>
                        <a href="#"
                            class="block w-full p-2 hover:bg-neutral-tertiary-medium hover:text-heading rounded-md">Settings</a>
                    </li>
                    <li>
                        <a href="#"
                            class="block w-full p-2 hover:bg-neutral-tertiary-medium hover:text-heading rounded-md">Earnings</a>
                    </li>
                    <li class="bg-red-500 hover:bg-red-500/30">
                        <a href="#" class="block w-full p-2  text-fg-danger rounded-md">Sign
                            out</a>
                    </li>
                </ul>
            </div>
        </div>
    </div>
    <div x-show="showHamburger" @click.outside="showHamburger = false" x-transition id="drop" class="fixed px-10 z-50 pb-6 gap-10 w-full max-h-[100vw]
           border-r-2 border-red-700 top-16 bg-white">
        <div class="">
            <div>
                {{ $imgBanner }}
            </div>
            <div class="mt-5">
                <h3 class="font-medium text-slate-600 ">Kamus Kesehatan</h3>
                <h3 class="font-medium text-slate-600 mt-3">Perawatan khusus</h3>
                <h3 class="font-medium text-slate-600 mt-3">Cek kesehatan mandiri</h3>
            </div>
        </div>
        <hr class="border-1 border-slate-300 mt-4">
        <div class="">
            <p class="font-medium text-slate-600 mt-3">Kamus kesehatan</p>
            <p class="font-medium text-slate-600 mt-3">Artikel</p>
            <p class="font-medium text-slate-600 mt-3">Promo hari ini</p>
            <p class="font-medium text-slate-600 mt-3">Pusat bantuan</p>
        </div>
    </div>
</div>