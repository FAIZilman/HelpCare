<div class="min-h-screen bg-gray-50">

    <header class="sticky top-0 z-20 bg-white shadow-lg border-b border-gray-100">
        <div class="max-w-7xl mx-auto px-6 py-4">
            <h1 class="text-2xl font-semibold text-gray-800 tracking-wide">
                Mengedit Artikel
                <span class="text-gray-500 font-normal ml-2">— {{ $title }}</span>
            </h1>
        </div>
    </header>

    <form class="max-w-7xl mx-auto px-6 py-10 grid grid-cols-1 gap-10">

        <div class="lg:col-span-3 space-y-8">

            <div class="bg-white p-10 rounded-2xl shadow-2xl border border-gray-100">

                <div class="mb-8">
                    <label for="title"
                        class="block text-sm font-medium text-gray-500 mb-3 uppercase tracking-wider">Judul
                        Artikel</label>
                    <input type="text" id="title" name="title"
                        class="w-full text-4xl font-extralight border-b-2 border-gray-200 focus:border-indigo-500 focus:ring-0 transition duration-150 p-2 placeholder-gray-300"
                        placeholder="Ketik Judul Utama di Sini..." value="{{ $title }}">
                </div>

                <div>
                    <label for="content"
                        class="block text-sm font-medium text-gray-500 mb-3 uppercase tracking-wider">Isi
                        Konten</label>
                    <textarea id="content" name="content" rows="20"
                        class="w-full p-6 border border-gray-200 rounded-xl focus:border-indigo-500 focus:ring-indigo-500 transition duration-150 shadow-inner text-base font-serif"
                        placeholder="Mulai menulis konten artikel Anda di sini...">{{ $content }}</textarea>
                </div>
            </div>

            <div class="bg-white p-8 rounded-2xl shadow-xl border border-gray-100">
                <h3 class="text-xl font-semibold text-gray-800 mb-4 border-b pb-3">Visual Konten</h3>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 items-center"
                    @reset-input.window="$refs.photoinput.value = null" class=""
                    x-data="{ uploading: false, progress: 0 }" x-on:livewire-upload-start="uploading = true"
                    x-on:livewire-upload-finish="uploading = false" x-on:livewire-upload-cancel="uploading = false"
                    x-on:livewire-upload-error="uploading = false"
                    x-on:livewire-upload-progress="progress = $event.detail.progress">
                    <div>
                        <label label=" image" class="block mb-2.5 text-sm font-medium text-heading">Image</label>
                        <div class="flex items-center justify-center w-full">
                            <label for="dropzone-file"
                                class="flex flex-col items-center justify-center w-full h-64 bg-neutral-secondary-medium border border-dashed border-default-strong rounded-base cursor-pointer hover:bg-neutral-tertiary-medium">
                                <div class="flex flex-col items-center justify-center text-body pt-5 pb-6">
                                    <svg class="w-8 h-8 mb-4" aria-hidden="true" xmlns="http://www.w3.org/2000/svg"
                                        width="24" height="24" fill="none" viewBox="0 0 24 24">
                                        <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"
                                            stroke-width="2"
                                            d="M15 17h3a3 3 0 0 0 0-6h-.025a5.56 5.56 0 0 0 .025-.5A5.5 5.5 0 0 0 7.207 9.021C7.137 9.017 7.071 9 7 9a4 4 0 1 0 0 8h2.167M12 19v-9m0 0-2 2m2-2 2 2" />
                                    </svg>
                                    <p class="mb-2 text-sm"><span class="font-semibold">Click to upload</span>
                                        or
                                        drag and drop</p>
                                    <p class="text-xs">SVG, PNG, JPG or GIF (MAX. 800x400px)</p>
                                </div>
                                <input id="dropzone-file" type="file" class="hidden" wire:model="path_file"
                                    x-ref="photoinput" />
                            </label>
                        </div>

                    </div>
                    <div class=" flex justify-end">
                        @if ($path_file)
                        @if (!in_array($path_file->getClientOriginalExtension(), ['jpg',
                        'jpeg', 'png', 'gif', 'svg', 'webp']))
                        <p class="mt-2.5 text-xs text-red-500">Extension File tidak Valid</p>
                        @else
                        @error('path_file')
                        <p class="mt-2.5 text-xs text-red-500">{{ $message }}</p>
                        @enderror
                        @endif
                        @endif
                        <div class="mt-2">
                            <label label="image" class="block mb-2.5 text-sm font-medium text-heading">Preview
                                Image</label>
                            @if (!$path_file)
                            <img src="{{ asset('storage/'.$path_file_lama)  }}" alt="Gambar {{ $path_file }}"
                                class="w-48 h-auto rounded-lg border shadow-sm">
                            @endif
                            @if ($path_file && $path_file->isValid() &&
                            in_array($path_file->getClientOriginalExtension(), ['jpg',
                            'jpeg', 'png', 'gif', 'svg', 'webp']))
                            <div>
                                <img src="{{ $path_file->temporaryUrl() }}"
                                    class="w-48 h-auto rounded-lg border shadow-sm">
                            </div>
                            @endif
                            <div x-show=" uploading" class="my-2 gap-y-2">
                                <div :style="`width: ${progress}%`"
                                    class="h-full bg-green-500 rounded-full transition-all duration-300 ease-in-out">
                                    <div class="text-center text-white font-bold text-sm leading-3"
                                        x-text="progress + '%'"></div> <!-- Teks Persentase -->
                                </div>
                                <button type="button" wire:click="$cancelUpload('path_file')">Cancel
                                    Upload</button>
                            </div>
                        </div>
                    </div>
                </div>



            </div>

            <aside class=" lg:col-span-1 space-y-6 lg:sticky lg:top-24 lg:h-fit">

                <div class="bg-white p-6 rounded-2xl shadow-xl border border-gray-100">
                    <h3 class="text-xl font-semibold text-gray-800 mb-4 border-b pb-3">Pengaturan
                        Publikasi
                    </h3>

                    <div class="space-y-4 text-sm">
                        {{-- <div>
                            <label for="status" class="block font-medium text-gray-700 mb-1">Status
                                Konten</label>

                        </div> --}}

                        <x-mycomp.select-published wire:model="status" label="Status Article"
                            placeholder="Masukkan Status Article" error="status" />
                        <x-mycomp.select-kategori-article wire:model="kategori_artikel_id" label="Kategori Artikel"
                            placeholder="Masukkan Kategori Artikel" error="kategori_artikel_id" />
                        <div>
                            <label for="publish_date" class="block font-medium text-gray-700 mb-1">Jadwal
                                Publikasi</label>
                            <div class="cursor-not-allowed">

                                <input type="datetime-local" id="publish_date" name="publish_date"
                                    class="w-full border-gray-300 rounded-lg text-sm focus:border-indigo-500 focus:ring-indigo-500  pointer-events-none"
                                    value="2025-11-10T12:00">
                            </div>
                        </div>
                    </div>
                </div>

                <div class="bg-white p-6 rounded-2xl shadow-xl border border-gray-100">
                    <h3 class="text-xl font-semibold text-gray-800 mb-4 border-b pb-3">Detail &
                        Akses</h3>

                    <div class="space-y-4 text-sm">
                        <div>
                            <label for="author" class="block font-medium text-gray-700 mb-1">Penulis</label>
                            <select id="author" name="author"
                                class="w-full border-gray-300 rounded-lg text-sm focus:border-indigo-500 focus:ring-indigo-500 py-2.5 px-3">
                                <option value="admin">{{ auth()->user()->name }}</option>
                            </select>
                        </div>

                        <div class="pt-2 border-t mt-2">
                            <button type="button"
                                class="w-full py-2 border border-gray-300 text-gray-700 bg-white rounded-lg hover:bg-gray-100 transition text-sm font-medium">
                                <i class="fas fa-history mr-2"></i> Riwayat Versi
                            </button>
                        </div>
                    </div>
                </div>

                <div
                    class="py-6 border-t border-gray-300 mt-8 flex justify-end space-x-4 bg-white p-6 rounded-2xl shadow-2xl sticky bottom-0">

                    <button type="submit" name="action" value="draft"
                        class="px-6 py-3 text-base font-medium text-yellow-700 bg-white border border-yellow-800 rounded-lg hover:bg-yellow-500/30 transition duration-200 shadow-sm">
                        Simpan Draft
                    </button>

                    <button type="button"
                        class="px-6 py-3 text-base font-medium text-indigo-700 bg-indigo-500/20 rounded-lg hover:bg-indigo-700/20 transition duration-200 shadow-sm border border-indigo-500">
                        Pratinjau
                    </button>

                    <button type="submit" name="action" value="publish"
                        class="px-6 py-3 text-base font-medium text-white bg-green-500 rounded-lg hover:bg-green-700 transition duration-200 shadow-lg">
                        Publikasikan Sekarang
                    </button>
                </div>

            </aside>
    </form>

</div>