<div>
    <div class="container mx-auto max-w-4xl bg-white rounded-lg shadow-lg overflow-hidden p-6 sm:p-8">

        <header class="mb-6 pb-4 border-b border-gray-200 flex justify-between items-center">
            <div>
                <a href="detail_obat.html"
                    class="flex items-center text-text-medium hover:text-alodoc-primary text-sm mb-2 transition duration-200">
                    <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                        xmlns="http://www.w3.org/2000/svg">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7">
                        </path>
                    </svg>
                    Kembali ke Detail
                </a>
                <h1 class="text-2xl font-bold text-text-dark">Edit Data Obat: {{ $obat->nama_obat }}</h1>
            </div>
        </header>

        <form wire:submit.prevent="update({{ $obat->id }})" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="space-y-6 mb-8 border-b border-gray-100 pb-8">
                <h2 class="text-xl font-semibold text-alodoc-primary mb-4 flex items-center">
                    <span class="mr-2">📝</span> Informasi Dasar Produk
                </h2>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <x-mycomp.dokter.input label="Nama Obat" error="nama_obat" type="text"
                            value="{{ $obat->nama_obat }}" placeholder="Masukkan Nama Obat"
                            wire:model.live="nama_obat" />
                    </div>
                    <div class="-mt-1.5 text-black" style="color: black;">
                        <x-mycomp.select-obat-kategori label="Nama Kategori" error="id_kategori"
                            wire:model.live="id_kategori" id_kategori_edit="{{ $obat->id_kategori }}"
                            style="background-color: white; color: black; " />
                    </div>
                    <div class="md:col-span-2">
                        <label for="slug" class="block text-sm font-medium text-text-dark mb-1">Slug (URL)</label>
                        <input type="text" id="slug" name="slug" value="{{ $obat->slug }}"
                            class="p-2 border border-gray-300 rounded-md w-full bg-gray-50 italic text-sm text-text-medium"
                            disabled>
                        <p class="text-xs text-text-medium mt-1">Slug umumnya dibuat otomatis dari Nama Obat.</p>
                    </div>
                </div>
            </div>

            <div class="space-y-6 mb-8 border-b border-gray-100 pb-8">
                <h2 class="text-xl font-semibold text-alodoc-primary mb-4 flex items-center">
                    <span class="mr-2">💰</span> Stok dan Harga
                </h2>
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-6">
                    <div>
                        <x-mycomp.dokter.input label="Harga Obat" error="harga_obat" type="text"
                            value="{{ number_format($obat->harga_obat, 0, '', '.') }}" x-on:input="() => {
                                        let numeric = $event.target.value.replace(/[^0-9]/g, '');
                                        const numberFormat = new Intl.NumberFormat('id-ID');
                                        const formatted = numberFormat.format(numeric);
                                        $event.target.value = formatted;
                                    }" placeholder="Masukkan Harga Obat" wire:model.live="harga_obat" />
                    </div>
                    <div>
                        <x-mycomp.dokter.input label="Stok Obat" error="stok_obat" type="number"
                            placeholder="Masukkan Stok Obat" value="{{ $obat->stok_obat }}"
                            wire:model.live="stok_obat" />
                    </div>
                    <div>
                        <x-mycomp.dokter.input label="Tanggal Expired" error="tanggal_expired" type="date"
                            placeholder="Masukkan Tanggal Expired" value="{{ $obat->tanggal_expired->format('Y-m-d') }}"
                            wire:model.live="tanggal_expired" />
                    </div>
                </div>
            </div>

            <div class="space-y-6 mb-8 border-b border-gray-100 pb-8">
                <h2 class="text-xl font-semibold text-alodoc-primary mb-4 flex items-center">
                    <span class="mr-2">🔬</span> Deskripsi dan Dosis
                </h2>

                <div>
                    <x-mycomp.dokter.textarea wire:model.live="kandungan_zat_aktif" label="Kandungan Zat Aktif"
                        error="kandungan_zat_aktif" type="text" placeholder="Masukkan Kandungan Zat Aktif"
                        value="{{ $obat->kandungan_zat_aktif }}" />
                </div>
                <div>
                    <x-mycomp.dokter.input wire:model.live="dosis" label="Dosis Umum" error="dosis" type="text"
                        placeholder="Masukkan Dosis Umum" value="{{ $obat->dosis }}" />
                </div>

                <div>
                    <x-mycomp.dokter.textarea label="Deskripsi Obat" error="description_obat" type="text"
                        placeholder="Masukkan Desckripsi Obat" value="{{ $obat->description_obat }}"
                        wire:model.live="description_obat" />
                </div>
                <div>
                    <x-mycomp.dokter.textarea wire:model.live="indikasi_sakit" label="Indikasi Sakit"
                        error="indikasi_sakit" type="text" placeholder="Masukkan Indikasi Sakit"
                        value="{{ $obat->indikasi_sakit }}" />
                </div>
            </div>

            <div class="space-y-6 mb-8">
                <h2 class="text-xl font-semibold text-alodoc-primary mb-4 flex items-center">
                    <span class="mr-2">🏭</span> Legalitas & Gambar Produk
                </h2>

                <div class="grid grid-cols-1 gap-6">
                    <div>
                        <x-mycomp.dokter.input wire:model.live="produksi" label="Diproduksi Oleh" error="produksi"
                            type="text" placeholder="Masukkan DiProduksi Oleh" value="{{ $obat->produksi }}" />
                    </div>
                    <div>
                        <div @reset-input.window="$refs.photoinput.value = null" class=""
                            x-data="{ uploading: false, progress: 0 }" x-on:livewire-upload-start="uploading = true"
                            x-on:livewire-upload-finish="uploading = false"
                            x-on:livewire-upload-cancel="uploading = false"
                            x-on:livewire-upload-error="uploading = false"
                            x-on:livewire-upload-progress="progress = $event.detail.progress">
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
                                    <input id="dropzone-file" type="file" class="hidden" wire:model="path_obat"
                                        x-ref="photoinput" />
                                </label>
                            </div>
                            @if ($path_obat)

                            @if (!in_array($path_obat->getClientOriginalExtension(), ['jpg',
                            'jpeg', 'png', 'gif', 'svg', 'webp']))
                            <p class="mt-2.5 text-xs text-red-500">Error Versi Guee</p>
                            @else
                            @error('path_obat')
                            <p class="mt-2.5 text-xs text-red-500">{{ $message }}</p>
                            @enderror
                            @endif

                            @endif
                            <div class="mt-2">
                                <label label="image" class="block mb-2.5 text-sm font-medium text-heading">Preview
                                    Image</label>
                                @if (!$path_obat)
                                <img src="{{ asset('storage/'.$obat->path_obat)  }}" alt="Gambar {{ $obat->nama_obat }}"
                                    class="w-20">
                                @endif
                                @if ($path_obat && $path_obat->isValid() &&
                                in_array($path_obat->getClientOriginalExtension(), ['jpg',
                                'jpeg', 'png', 'gif', 'svg', 'webp']))
                                <div>
                                    <img src="{{ $path_obat->temporaryUrl() }}" class="w-20">
                                </div>
                                @endif
                                <div x-show=" uploading" class="my-2 gap-y-2">
                                    <div :style="`width: ${progress}%`"
                                        class="h-full bg-green-500 rounded-full transition-all duration-300 ease-in-out">
                                        <div class="text-center text-white font-bold text-sm leading-3"
                                            x-text="progress + '%'"></div> <!-- Teks Persentase -->
                                    </div>
                                    <button type="button" wire:click="$cancelUpload('path_obat')">Cancel
                                        Upload</button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="pt-6 border-t border-gray-200">
                <button type="submit" wire:click.prevent="update({{ $obat->id }})"
                    class="w-full sm:w-auto mt-3 text-text-medium px-6 py-2 rounded-lg border border-gray-300 hover:bg-blue-600 hover:text-white transition">
                    Simpan Perubahan
                </button>
            </div>

        </form>

    </div>
    {{-- <div
        class="overflow-x-hidden w-full md:inset-0 h-[calc(100%-1rem)] max-h-full grid grid-cols-1 lg:grid-cols-2 gap-6">
        <div class="relative p-4 w-full max-w-lg max-h-full">
            <!-- Modal content -->
            <div class="relative bg-[#28282a] border border-[#505050] rounded-base shadow-sm p-4 md:p-6 text-white">
                <!-- Modal header -->
                <div class="flex items-start justify-between mb-4 md:mb-5 ">
                    <div>
                        <h6 class="text-lg font-semibold text-heading">Form Edit Data</h6>
                        <p class="text-sm text-[#b2b2b4] my-1">Lengkapi dan Isilah Detail Data Obah
                        </p>
                    </div>
                </div>
                <form method="post" wire:submit="update({{ $obat->id }})">
                    <div class="space-y-3">
                        <x-mycomp.input label="Nama Obat" error="nama_obat" type="text" value="{{ $obat->nama_obat }}"
                            placeholder="Masukkan Nama Obat" wire:model.live="nama_obat" />
                        <x-mycomp.input label="Stok Obat" error="stok_obat" type="number"
                            placeholder="Masukkan Stok Obat" value="{{ $obat->stok_obat }}"
                            wire:model.live="stok_obat" />
                        <x-mycomp.input label="Harga Obat" error="harga_obat" type="text"
                            value="{{ number_format($obat->harga_obat, 0, '', '.') }}" x-on:input="() => {
                                        let numeric = $event.target.value.replace(/[^0-9]/g, '');
                                        const numberFormat = new Intl.NumberFormat('id-ID');
                                        const formatted = numberFormat.format(numeric);
                                        $event.target.value = formatted;
                                    }" placeholder="Masukkan Harga Obat" wire:model.live="harga_obat" />
                        <x-mycomp.input label="Tanggal Expired" error="tanggal_expired" type="date"
                            placeholder="Masukkan Tanggal Expired" value="{{ $obat->tanggal_expired->format('Y-m-d') }}"
                            wire:model.live="tanggal_expired" />
                        <x-mycomp.textarea label="Desckripsi Obat" error="description_obat" type="text"
                            placeholder="Masukkan Desckripsi Obat" value="{{ $obat->description_obat }}"
                            wire:model.live="description_obat" />
                        <x-mycomp.textarea wire:model.live="indikasi_sakit" label="Indikasi Sakit"
                            error="indikasi_sakit" type="text" placeholder="Masukkan Indikasi Sakit"
                            value="{{ $obat->indikasi_sakit }}" />
                        <x-mycomp.textarea wire:model.live="kandungan_zat_aktif" label="Kandungan Zat Aktif"
                            error="kandungan_zat_aktif" type="text" placeholder="Masukkan Kandungan Zat Aktif"
                            value="{{ $obat->kandungan_zat_aktif }}" />
                        <x-mycomp.textarea wire:model.live="dosis" label="Dosis Umum" error="dosis" type="text"
                            placeholder="Masukkan Dosis Umum" value="{{ $obat->dosis }}" />
                        <x-mycomp.textarea wire:model.live="produksi" label="Asal Produksi" error="produksi" type="text"
                            placeholder="Masukkan Asal Produksi" value="{{ $obat->produksi }}" />
                        <x-mycomp.select-obat-kategori label="Nama Kategori" error="id_kategori"
                            wire:model.live="id_kategori" id_kategori_edit="{{ $obat->id_kategori }}" />
                        <div @reset-input.window="$refs.photoinput.value = null" class=""
                            x-data="{ uploading: false, progress: 0 }" x-on:livewire-upload-start="uploading = true"
                            x-on:livewire-upload-finish="uploading = false"
                            x-on:livewire-upload-cancel="uploading = false"
                            x-on:livewire-upload-error="uploading = false"
                            x-on:livewire-upload-progress="progress = $event.detail.progress">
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
                                    <input id="dropzone-file" type="file" class="hidden" wire:model="path_obat"
                                        x-ref="photoinput" />
                                </label>
                            </div>
                            @if ($path_obat)

                            @if (!in_array($path_obat->getClientOriginalExtension(), ['jpg',
                            'jpeg', 'png', 'gif', 'svg']))
                            <p class="mt-2.5 text-xs text-red-500">Error Versi Guee</p>
                            @else
                            @error('path_obat')
                            <p class="mt-2.5 text-xs text-red-500">{{ $message }}</p>
                            @enderror
                            @endif

                            @endif
                            <div class="mt-2">
                                <label label="image" class="block mb-2.5 text-sm font-medium text-heading">Preview
                                    Image</label>
                                @if (!$path_obat)
                                <img src="{{ asset('storage/'.$obat->path_obat)  }}" alt="Gambar {{ $obat->nama_obat }}"
                                    class="w-20">
                                @endif
                                @if ($path_obat && $path_obat->isValid() &&
                                in_array($path_obat->getClientOriginalExtension(), ['jpg',
                                'jpeg', 'png', 'gif', 'svg']))
                                <div>
                                    <img src="{{ $path_obat->temporaryUrl() }}" class="w-20">
                                </div>
                                @endif
                                <div x-show=" uploading" class="my-2 gap-y-2">
                                    <div :style="`width: ${progress}%`"
                                        class="h-full bg-green-500 rounded-full transition-all duration-300 ease-in-out">
                                        <div class="text-center text-white font-bold text-sm leading-3"
                                            x-text="progress + '%'"></div> <!-- Teks Persentase -->
                                    </div>
                                    <button type="button" wire:click="$cancelUpload('path_obat')">Cancel
                                        Upload</button>
                                </div>
                            </div>
                        </div>
                        <x-mycomp.button wire:click.prevent=" update({{ $obat->id }})" name="Update Data" />
                    </div>
                </form>
            </div>
        </div>
        <div class="relative p-4 w-full max-w-lg max-h-full">
            <div class="relative bg-[#28282a] border border-[#505050] rounded-base shadow-sm p-4 md:p-6 text-white">
                <h2 class="text-xl font-semibold text-white mb-4">Data Obat</h2>
                <div class="space-y-3 text-gray-300">
                    <div>
                        <span class="font-semibold text-white">Count : {{ $countObat }}</span>
                    </div>
                    <div>
                        <span class="font-semibold text-white">Stok:</span>
                    </div>
                    <div>
                        <span class="font-semibold text-white">Harga:</span>
                    </div>
                    <div>
                        <span class="font-semibold text-white">Kategori:</span>
                    </div>
                    <div>
                        <span class="font-semibold text-white">Deskripsi:</span>
                    </div>
                </div>

                <div class="mt-6">
                    <h3 class="text-white font-semibold mb-2">Rekomendasi / Obat Terkait</h3>
                    <ul class="space-y-1 text-gray-400">
                    </ul>
                </div>
            </div>
        </div>
    </div> --}}
</div>