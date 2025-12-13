<x-app-layout-user>
    <style>
        .content-section p {
            font-size: 1rem;
            margin-bottom: 1rem;
            line-height: 1.7;
            color: #374151;
        }

        html {
            scroll-behavior: smooth;
        }

        .content-target {
            scroll-margin-top: 120px;
            /* scroll-margin-top: 2rem; */
            min-height: 40vh;
            /* memberi ruang agar bisa dideteksi */
        }


        /* Highlight sidebar aktif */
        .toc-link.active {
            font-weight: 600;
            color: #106db9;
            border-left: 4px solid #106db9;
            padding-left: 0.75rem !important;
        }
    </style>

    <x-navbar-layout>
        <x-slot:logoDekstop>
            <img fetchpriority="high" src="img/logo/logo.webp" alt="" class="w-40 md:w-48 lg:w-52 ">
        </x-slot:logoDekstop>
        <x-slot:imgBanner>
            <img src="data/download-app-banner.webp" alt="">
        </x-slot:imgBanner>
    </x-navbar-layout>

    <!-- Header -->
    <header class="bg-white shadow-sm sticky top-0 z-10">
        {{-- <div class="max-w-7xl mx-auto py-4 px-4">
            <h1 class="text-xl font-bold text-gray-800">
                <a href="/" class="text-blue-600 hover:text-blue-800">[Nama Perusahaan Anda]</a>
            </h1>
        </div> --}}
    </header>

    <main class="max-w-7xl mx-auto py-12 px-4">

        <div class="mb-10">
            <h2 class="text-4xl font-extrabold text-gray-900">Syarat dan Ketentuan Layanan</h2>
            <p class="mt-2 text-base text-gray-500">
                Berlaku mulai: <span class="font-medium text-blue-600">8 Desember 2025</span>
            </p>
        </div>

        <div class="flex flex-col lg:flex-row gap-10">

            <!-- Sidebar -->
            <nav class="lg:w-1/4">
                <div class="sticky top-20 p-4 bg-white rounded-lg shadow-md border border-gray-100">
                    <h3 class="text-lg font-bold text-gray-800 mb-3 border-b pb-2">Daftar Isi</h3>

                    <ul class="space-y-2 text-sm text-gray-600">
                        <li><a href="#penerimaan" class="toc-link block py-1.5 px-2 hover:bg-gray-50">1. Penerimaan
                                Ketentuan</a></li>
                        <li><a href="#penggunaan" class="toc-link block py-1.5 px-2 hover:bg-gray-50">2. Penggunaan
                                Layanan</a></li>
                        <li><a href="#kewajiban" class="toc-link block py-1.5 px-2 hover:bg-gray-50">3. Kewajiban
                                Pengguna</a></li>
                        <li><a href="#pembatasan" class="toc-link block py-1.5 px-2 hover:bg-gray-50">4. Pembatasan
                                Tanggung Jawab</a></li>
                        <li><a href="#perubahan" class="toc-link block py-1.5 px-2 hover:bg-gray-50">5. Perubahan
                                Ketentuan</a></li>
                        <li><a href="#kontak" class="toc-link block py-1.5 px-2 hover:bg-gray-50">6. Kontak Kami</a>
                        </li>
                    </ul>
                </div>
            </nav>

            <!-- Konten -->
            <div class="lg:w-3/4 bg-white shadow-xl rounded-lg p-8 content-section border border-gray-100">

                <!-- 1 -->
                <section id="penerimaan" class="mb-12 content-target">
                    <h3 class="text-2xl font-bold text-blue-600 mb-4 border-b pb-2">1. Penerimaan Ketentuan</h3>
                    <p>Dengan menggunakan layanan ini, Anda menyatakan bahwa Anda telah membaca dan menyetujui semua
                        ketentuan ini.</p>
                    <p>Jika tidak setuju, Anda tidak diperbolehkan mengakses layanan ini.</p>
                </section>

                <!-- 2 -->
                <section id="penggunaan" class="mb-12 content-target">
                    <h3 class="text-2xl font-bold text-blue-600 mb-4 border-b pb-2">2. Penggunaan Layanan</h3>
                    <p>Layanan hanya boleh digunakan untuk tujuan yang sah sesuai hukum yang berlaku.</p>
                </section>

                <!-- 3 -->
                <section id="kewajiban" class="mb-12 content-target">
                    <h3 class="text-2xl font-bold text-blue-600 mb-4 border-b pb-2">3. Kewajiban Pengguna</h3>
                    <p>Pengguna wajib menjaga informasi akun dan mematuhi aturan layanan.</p>
                </section>

                <!-- 4 -->
                <section id="pembatasan" class="mb-12 content-target">
                    <h3 class="text-2xl font-bold text-blue-600 mb-4 border-b pb-2">4. Pembatasan Tanggung Jawab</h3>
                    <p>Kami tidak bertanggung jawab atas kerugian akibat penyalahgunaan layanan.</p>
                </section>

                <!-- 5 -->
                <section id="perubahan" class="mb-12 content-target">
                    <h3 class="text-2xl font-bold text-blue-600 mb-4 border-b pb-2">5. Perubahan Ketentuan</h3>
                    <p>Kami dapat mengubah ketentuan ini sewaktu-waktu tanpa pemberitahuan sebelumnya.</p>
                </section>

                <!-- 6 -->
                <section id="kontak" class="content-target">
                    <h3 class="text-2xl font-bold text-blue-600 mb-4 border-b pb-2">6. Kontak Kami</h3>
                    <p>Hubungi kami jika ada pertanyaan mengenai kebijakan ini.</p>
                </section>

            </div>
        </div>

    </main>
    <x-footer-user-layout>
        <x-slot:imgLogo>
            <img src="./../../img/logo/logo.webp" alt="" class="w-[200px]">
        </x-slot:imgLogo>
    </x-footer-user-layout>
    <!-- Script Highlight Aktif -->
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const sections = document.querySelectorAll('.content-target');
            const navLinks = document.querySelectorAll('.toc-link');

            const observer = new IntersectionObserver((entries) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        navLinks.forEach(link => link.classList.remove('active'));

                        const id = entry.target.getAttribute('id');
                        const activeLink = document.querySelector(`.toc-link[href="#${id}"]`);

                        if (activeLink) {
                            activeLink.classList.add('active');
                        }
                    }
                });
            }, { rootMargin: '0px 0px -70% 0px', threshold: 0 });

            sections.forEach(section => observer.observe(section));
        });
    </script>

</x-app-layout-user>