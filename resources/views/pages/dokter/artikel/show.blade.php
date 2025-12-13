<x-app-layout-dokter title="">
    <div class="min-h-screen ">

        <header class="sticky top-0 z-20 bg-white shadow-lg border-b border-gray-100">
            <div class="max-w-7xl mx-auto px-6 py-4 flex justify-between items-center">
                <h1 class="text-2xl font-semibold text-gray-800 tracking-wide">
                    Detail Artikel: {{ $artikel->title }}
                </h1>
                <p class="text-sm text-gray-500">
                    ID Artikel: #{{ $artikel->id }}
                </p>
            </div>
        </header>

        <div class="max-w-7xl mx-auto px-6 py-10 grid grid-cols-1 lg:grid-cols-4 gap-10">

            <div class="lg:col-span-3 space-y-8">

                <div class="bg-white p-10 rounded-2xl shadow-xl border border-gray-100">

                    <h2 class="text-4xl font-light text-gray-900 mb-6 leading-snug tracking-wide">
                        {{ $artikel->title }}
                    </h2>

                    <div class="flex items-center space-x-4 mb-8 text-sm">
                        @if ($artikel->status == "published")
                        <span
                            class="font-medium text-green-700 bg-green-50 px-3 py-1 rounded-full border border-green-200 shadow-sm flex items-center gap-x-1">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                                stroke="currentColor" class="size-6 text-green-500">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                            </svg>
                            {{ $artikel->status }}
                        </span>
                        @else
                        <span
                            class="font-medium text-yellow-700 bg-yellow-50 px-3 py-1 rounded-full border border-yellow-200 shadow-sm flex items-center gap-x-1">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                                stroke="currentColor" class="size-6 text-yellow-500">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                            </svg>
                            {{ $artikel->status }}
                        </span>
                        @endif
                        <span class="text-gray-600">Kategori: <span class="font-semibold text-indigo-700">{{
                                $artikel->KategoriArtikel->nama_kategori }}</span></span>
                    </div>

                    <div class="prose max-w-none text-gray-700 leading-relaxed pt-6 border-t border-gray-100">
                        <p class="text-lg italic font-serif">
                            {{ $artikel->content }}
                        </p>
                    </div>
                </div>

                <div class="bg-white p-8 rounded-2xl shadow-xl border border-gray-100">
                    <h3 class="text-2xl font-semibold text-gray-800 mb-6 border-b pb-3">Aksi & Manajemen Status</h3>

                    <div class="grid grid-cols-1 md:grid-cols-4 gap-4">

                        <a href="#"
                            class="inline-flex justify-center items-center py-2 px-4 border border-transparent text-sm font-medium rounded-lg text-white bg-indigo-600 hover:bg-indigo-700 shadow-md transition duration-200 col-span-2">
                            <i class="fas fa-edit mr-2"></i> Edit Konten
                        </a>

                        @if ($artikel->status == 'published')
                        <button
                            class="inline-flex justify-center items-center py-2 px-4 border border-green-400 text-sm font-medium rounded-lg text-green-800 bg-green-50 hover:bg-green-100 transition duration-200">
                            <i class="fas fa-file-alt mr-2"></i> Ubah ke Published
                        </button>
                        @else
                        <button
                            class="inline-flex justify-center items-center py-2 px-4 border border-yellow-400 text-sm font-medium rounded-lg text-yellow-800 bg-yellow-50 hover:bg-yellow-100 transition duration-200">
                            <i class="fas fa-file-alt mr-2"></i> Ubah ke Draft
                        </button>
                        @endif

                        <button
                            class="inline-flex justify-center items-center py-2 px-4 border border-red-300 text-sm font-medium rounded-lg text-red-600 bg-white hover:bg-red-50 transition duration-200">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                                stroke="currentColor" class="size-6 text-red-500 mr-1">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="m14.74 9-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 0 1-2.244 2.077H8.084a2.25 2.25 0 0 1-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 0 0-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 0 1 3.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 0 0-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 0 0-7.5 0" />
                            </svg>
                            Hapus Konten
                        </button>

                    </div>

                    <p class="mt-4 text-sm text-gray-500 italic">
                        Karena status saat ini **Dipublikasikan**, tombol 'Publish' tidak ditampilkan. Gunakan tombol
                        'Ubah ke Draft' untuk menarik konten dari publik.
                    </p>
                </div>

                <div class="bg-white p-8 rounded-2xl shadow-xl border border-gray-100">
                    <h3 class="text-2xl font-semibold text-gray-800 mb-6 border-b pb-3">Timeline Konten</h3>

                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 text-center">
                        <div class="p-4 bg-gray-50 rounded-lg">
                            <dt class="text-sm text-gray-500 uppercase tracking-widest">Dibuat Pada</dt>
                            <dd class="text-xl font-bold text-gray-800 mt-1">{{ $artikel->created_at }}</dd>
                        </div>
                        <div class="p-4 bg-green-50 rounded-lg border-2 border-green-200">
                            <dt class="text-sm text-green-600 uppercase tracking-widest">Dipublikasikan</dt>
                            <dd class="text-xl font-bold text-green-800 mt-1">{{ $artikel->published_at }}</dd>
                        </div>
                        <div class="p-4 bg-gray-50 rounded-lg">
                            <dt class="text-sm text-gray-500 uppercase tracking-widest">Update Terakhir</dt>
                            <dd class="text-xl font-bold text-gray-800 mt-1">{{ $artikel->updated_at }}</dd>
                        </div>
                    </div>
                </div>

            </div>

            <aside class="lg:col-span-1 space-y-6 lg:sticky lg:top-24 lg:h-fit">

                <div class="bg-white p-6 rounded-2xl shadow-xl border border-gray-100">
                    <h3 class="text-xl font-semibold text-gray-800 mb-4 border-b pb-3">Ringkasan Penulis</h3>

                    <dl class="space-y-4 text-sm">
                        <div class="flex justify-between items-center pb-2 border-b border-gray-100">
                            <dt class="font-medium text-gray-600">Penulis:</dt>
                            <dd class="text-gray-900 font-medium">{{ auth()->user()->name }}</dd>
                        </div>

                        <div class="flex justify-between items-center pb-2 border-b border-gray-100">
                            <dt class="font-medium text-gray-600">Kategori:</dt>
                            <dd class="text-indigo-700 font-semibold">{{ $artikel->KategoriArtikel->nama_kategori }}
                            </dd>
                        </div>

                        <div class="flex justify-between items-center">
                            <dt class="font-medium text-gray-600">Versi:</dt>
                            <dd class="text-gray-900 font-medium">v1.3</dd>
                        </div>

                        <div class="flex justify-between items-center">
                            <dt class="font-medium text-gray-600">Status SEO:</dt>
                            <dd class="text-green-600 font-medium">Optimal</dd>
                        </div>
                    </dl>
                </div>

                <div class="bg-white p-6 rounded-2xl shadow-xl border border-gray-100">
                    <h3 class="text-xl font-semibold text-gray-800 mb-4 border-b pb-3">Aksi Lanjutan</h3>
                    <a href="{{ route('show.detail.artikel', ['slug' => $artikel->slug]) }}"
                        class="w-full py-2.5 border border-gray-300 text-gray-700 bg-white rounded-lg hover:bg-gray-100 transition text-sm font-medium inline-block text-center shadow-sm">
                        <i class="fas fa-file-export mr-2"></i> Lihat DiPublik
                    </a>
                </div>

            </aside>
        </div>

    </div>
</x-app-layout-dokter>