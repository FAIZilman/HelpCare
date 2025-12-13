<x-app-layout-user title="Tentang Kami Meditech">
    <x-navbar-layout>
        <x-slot:logoDekstop>
            <img fetchpriority="high" src="img/logo/logo.webp" alt="" class="w-40 md:w-48 lg:w-52 ">
        </x-slot:logoDekstop>
        <x-slot:imgBanner>
            <img src="data/download-app-banner.webp" alt="">
        </x-slot:imgBanner>
    </x-navbar-layout>

    <main class="py-12 sm:py-20 lg:py-28">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">

            <div class="text-center mb-12 sm:mb-16">
                <h1 class="text-base font-semibold text-blue-600 uppercase tracking-wider">
                    Mengenal Misi Kami
                </h1>
                <h2 class="mt-2 text-3xl font-extrabold text-gray-900 sm:text-4xl lg:text-5xl font-heading">
                    Meditech Team
                </h2>
                <p class="mt-4 max-w-2xl mx-auto text-lg text-gray-500">
                    Didirikan pada tahun 2025, kami berdedikasi untuk menciptakan perubahan kesehatan yang positif dan
                    berkelanjutan.
                </p>
            </div>

            <div class="lg:flex lg:space-x-12 mb-16">

                <div class="lg:w-2/3 bg-white p-6 sm:p-8 rounded-xl shadow-lg border-t-4 border-blue-600 mb-8 lg:mb-0">
                    <h3 class="text-2xl font-bold text-gray-900 mb-4 font-heading">
                        Filosofi Kami: Kesehatan untuk Semua
                    </h3>
                    <p class="text-gray-700 leading-relaxed mb-4">
                        [Nama Organisasi] adalah sebuah [jenis entitas, cth: yayasan nirlaba/pusat riset medis] yang
                        fokus pada [bidang fokus, cth: pencegahan penyakit kronis dan pemberdayaan komunitas rentan].
                        Kami beroperasi dengan keyakinan bahwa **kesehatan yang optimal adalah hak fundamental**, bukan
                        kemewahan.
                    </p>
                    <p class="text-gray-700 leading-relaxed italic border-l-4 border-blue-400 pl-4 py-1">
                        "Kami mengadopsi pendekatan **holistik** dan **berbasis bukti** dalam setiap program, memastikan
                        bahwa solusi kami relevan, efektif, dan dapat diakses oleh mereka yang paling membutuhkan."
                    </p>
                </div>

                <div class="lg:w-1/3 p-6 bg-blue-50 rounded-xl shadow-md">
                    <h4 class="text-xl font-bold text-gray-900 mb-4 border-b border-blue-200 pb-2">
                        Nilai-Nilai Utama
                    </h4>
                    <ul class="space-y-3 text-gray-700">
                        <li class="flex items-center">
                            <span class="w-2 h-2 bg-blue-600 rounded-full mr-3"></span> Integritas & Transparansi
                        </li>
                        <li class="flex items-center">
                            <span class="w-2 h-2 bg-blue-600 rounded-full mr-3"></span> Empati & Kepedulian
                        </li>
                        <li class="flex items-center">
                            <span class="w-2 h-2 bg-blue-600 rounded-full mr-3"></span> Inovasi & Keunggulan
                        </li>
                        <li class="flex items-center">
                            <span class="w-2 h-2 bg-blue-600 rounded-full mr-3"></span> Kolaborasi Kuat
                        </li>
                    </ul>
                </div>
            </div>

            <div class="bg-blue-600 rounded-xl p-8 sm:p-10 shadow-2xl mb-16">
                <h3 class="text-3xl font-bold text-white text-center mb-8 font-heading">
                    Pencapaian Kunci
                </h3>
                <dl class="grid grid-cols-2 sm:grid-cols-3 gap-8">

                    <div class="flex flex-col items-center text-center">
                        <dd class="text-4xl sm:text-5xl font-extrabold text-blue-200">
                            [20K]+
                        </dd>
                        <dt class="mt-1 sm:mt-2 text-sm sm:text-lg leading-snug font-medium text-white">
                            Individu Terlayani
                        </dt>
                    </div>

                    <div class="flex flex-col items-center text-center">
                        <dd class="text-4xl sm:text-5xl font-extrabold text-blue-200">
                            [45]+
                        </dd>
                        <dt class="mt-1 sm:mt-2 text-sm sm:text-lg leading-snug font-medium text-white">
                            Program Komunitas Aktif
                        </dt>
                    </div>

                    <div class="flex flex-col items-center text-center col-span-2 sm:col-span-1">
                        <dd class="text-4xl sm:text-5xl font-extrabold text-blue-200">
                            [8]+
                        </dd>
                        <dt class="mt-1 sm:mt-2 text-sm sm:text-lg leading-snug font-medium text-white">
                            Tahun Dedikasi
                        </dt>
                    </div>
                </dl>
            </div>

            <div class="text-center p-6 bg-white shadow-xl rounded-xl border-t-4 border-blue-500">
                <p class="text-xl font-bold text-gray-900 mb-4 font-heading">
                    Mari Berkolaborasi untuk Dampak yang Lebih Besar
                </p>
                <a href="https://wa.me/081241073089?text=Halo Kak, Saya ingin bergabung ke komunitas anda dan membuat kontribusi yang nyata."
                    class="inline-flex items-center justify-center px-6 py-3 border border-transparent text-base font-medium rounded-full shadow-md text-white bg-blue-600 hover:bg-blue-700 transition duration-300">
                    Hubungi Tim Kami
                </a>
            </div>

        </div>
    </main>

    <x-footer-user-layout>
        <x-slot:imgLogo>
            <img src="./../../img/logo/logo.webp" alt="" class="w-[200px]">
        </x-slot:imgLogo>
    </x-footer-user-layout>
</x-app-layout-user>