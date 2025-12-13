<x-app-layout-user title="Tentang Kami Meditech">

    <x-navbar-layout>
        <x-slot:logoDekstop>
            <img fetchpriority="high" src="./../../img/logo/logo.webp" alt="" class="w-40 md:w-48 lg:w-52 ">
        </x-slot:logoDekstop>
        <x-slot:imgBanner>
            <img src="data/download-app-banner.webp" alt="">
        </x-slot:imgBanner>
    </x-navbar-layout>
    <main class="mt-2">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">

            <div class="text-center mb-16">
                <p class="text-base font-medium text-blue-600 uppercase tracking-widest">
                    Pusat Informasi
                </p>
                <h1 class="mt-2 text-4xl font-bold text-gray-900 sm:text-5xl lg:text-5xl leading-tight">
                    Pertanyaan yang Sering Diajukan (FAQ)
                </h1>
                <p class="mt-4 text-lg text-gray-600">
                    Temukan jawaban yang valid dan terpercaya mengenai layanan dan prosedur medis kami.
                </p>
            </div>


            <div class="space-y-6">

                <!-- ==== UMUM ==== -->
                <h2 id="umum" class="text-3xl font-bold text-blue-700 border-b border-gray-200 pb-2 mb-4">
                    Umum & Administratif
                </h2>

                <!-- ACC 1 -->
                <div x-data="{ open: false }" class="bg-white rounded-xl shadow-lg border border-gray-200">
                    <button @click="open = !open"
                        class="w-full text-left p-5 flex justify-between items-center hover:bg-gray-50 transition duration-150">
                        <span class="text-xl font-semibold text-gray-900">Apakah [Nama Organisasi] menerima asuransi
                            kesehatan swasta?</span>
                        <svg class="w-6 h-6 text-blue-600 transition-transform duration-300"
                            :class="open ? 'rotate-180' : 'rotate-0'" fill="none" stroke="currentColor"
                            viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7">
                            </path>
                        </svg>
                    </button>

                    <div x-show="open" x-collapse class="p-5 pt-0 text-gray-600">
                        <p class="border-t border-gray-200 pt-4">
                            Ya, kami bekerja sama dengan berbagai penyedia asuransi swasta terkemuka. Silakan hubungi
                            tim administrasi kami atau cek daftar asuransi di halaman Pembayaran.
                        </p>
                    </div>
                </div>

                <!-- ACC 2 -->
                <div x-data="{ open: false }" class="bg-white rounded-xl shadow-lg border border-gray-200">
                    <button @click="open = !open"
                        class="w-full text-left p-5 flex justify-between items-center hover:bg-gray-50 transition duration-150">
                        <span class="text-xl font-semibold text-gray-900">Bagaimana cara menjadwalkan pertemuan
                            pertama?</span>
                        <svg class="w-6 h-6 text-blue-600 transition-transform duration-300"
                            :class="open ? 'rotate-180' : 'rotate-0'" fill="none" stroke="currentColor"
                            viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7">
                            </path>
                        </svg>
                    </button>
                    <div x-show="open" x-collapse class="p-5 pt-0 text-gray-600">
                        <p class="border-t border-gray-200 pt-4">
                            Anda dapat menjadwalkan janji temu melalui aplikasi, website, atau call center kami.
                        </p>
                    </div>
                </div>

                <!-- ==== KLINIS ==== -->
                <h2 id="klinis" class="text-3xl font-bold text-blue-700 border-b border-gray-200 pt-8 pb-2 mb-4">
                    Prosedur Klinis
                </h2>

                <!-- ACC 3 -->
                <div x-data="{ open: false }" class="bg-white rounded-xl shadow-lg border border-gray-200">
                    <button @click="open = !open"
                        class="w-full text-left p-5 flex justify-between items-center hover:bg-gray-50 transition duration-150">
                        <span class="text-xl font-semibold text-gray-900">Apa yang harus saya siapkan sebelum melakukan
                            tes laboratorium?</span>
                        <svg class="w-6 h-6 text-blue-600 transition-transform duration-300"
                            :class="open ? 'rotate-180' : 'rotate-0'" fill="none" stroke="currentColor"
                            viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7">
                            </path>
                        </svg>
                    </button>
                    <div x-show="open" x-collapse class="p-5 pt-0 text-gray-600">
                        <p class="border-t border-gray-200 pt-4">
                            Persiapan tergantung jenis tes. Untuk tes darah umum, biasanya puasa 8–10 jam.
                        </p>
                    </div>
                </div>

                <!-- ==== TEKNOLOGI ==== -->
                <h2 id="teknologi" class="text-3xl font-bold text-blue-700 border-b border-gray-200 pt-8 pb-2 mb-4">
                    Telemedisin & Aplikasi
                </h2>

                <!-- ACC 4 -->
                <div x-data="{ open: false }" class="bg-white rounded-xl shadow-lg border border-gray-200">
                    <button @click="open = !open"
                        class="w-full text-left p-5 flex justify-between items-center hover:bg-gray-50 transition duration-150">
                        <span class="text-xl font-semibold text-gray-900">Apakah telemedisin aman dan rahasia?</span>
                        <svg class="w-6 h-6 text-blue-600 transition-transform duration-300"
                            :class="open ? 'rotate-180' : 'rotate-0'" fill="none" stroke="currentColor"
                            viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7">
                            </path>
                        </svg>
                    </button>

                    <div x-show="open" x-collapse class="p-5 pt-0 text-gray-600">
                        <p class="border-t border-gray-200 pt-4">
                            Ya, platform kami aman menggunakan enkripsi end-to-end dan sesuai regulasi privasi.
                        </p>
                    </div>
                </div>

            </div>

            <div class="mt-16 text-center p-8 bg-blue-50 rounded-xl border-t-4 border-blue-600">
                <h4 class="text-2xl font-bold text-gray-900 mb-4">Tidak menemukan jawaban Anda?</h4>
                <p class="text-lg text-gray-700 mb-6">
                    Tim dukungan klinis kami siap membantu.
                </p>
                <a href="#"
                    class="inline-flex items-center justify-center px-8 py-3 border-2 border-blue-600 text-base font-semibold rounded-full shadow-lg text-white bg-blue-600 hover:bg-blue-700 transition duration-300 transform hover:scale-105">
                    Hubungi Dukungan Langsung
                </a>
            </div>

        </div>
    </main>
</x-app-layout-user>