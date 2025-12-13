<div class="group relative" x-data="{openModalTambah: false}">

    <button id="dropdown-button" @click="openModalTambah = !openModalTambah" type="button"
        class="peer inline-flex items-center shrink-0 z-10 text-body bg-[#303032] box-border hover:bg-neutral-tertiary-medium hover:text-heading font-medium leading-5 rounded-s-base text-sm px-2.5 py-2 outline-none ring-0 border border-[#404042] rounded-md">
        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"
            class="size-6">
            <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
        </svg>
    </button>
    <div class="absolute left-1/2 -translate-x-1/2 -top-12
                opacity-0 group-hover:opacity-100
                transition-all duration-200
                bg-[#18181a] border border-[#3f3f47] text-white text-xs px-3.5 py-2 rounded shadow-lg
                pointer-events-none text-nowrap">
        Tambah Data
        <!-- Panah -->
        <div class="absolute left-1/2 top-full -translate-x-1/2 
                    border-8 border-transparent border-t-gray-900"></div>
    </div>
    <div x-show="openModalTambah" x-transition.opacity
        class=" overflow-y-auto overflow-x-hidden fixed top-0 right-0 left-0 z-50 w-full md:inset-0 h-[calc(100%-1rem)] max-h-full bg-[#18181a]/50 flex justify-center items-center">
        <div class="relative p-4 w-full max-w-lg max-h-full" @click.outside="openModalTambah = false">
            <!-- Modal content -->
            <div class="relative bg-[#28282a] border border-[#505050] rounded-base shadow-sm p-4 md:p-6">
                <!-- Modal header -->
                <div class="flex items-start justify-between mb-4 md:mb-5 ">
                    <div>
                        <h6 class="text-lg font-semibold text-heading">Tambah Data Obat</h6>
                        <p class="text-sm text-[#b2b2b4] my-1">Lengkapi dan Isilah Detail Data Obat
                        </p>
                    </div>
                    <button type="button" @click="openModalTambah = false"
                        class="text-body bg-transparent hover:bg-neutral-tertiary hover:text-heading rounded-base text-sm w-9 h-9 ms-auto inline-flex justify-center items-center"
                        data-modal-hide="default-modal">
                        <svg class="w-5 h-5" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24"
                            height="24" fill="none" viewBox="0 0 24 24">
                            <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M6 18 17.94 6M18 18 6.06 6" />
                        </svg>
                        <span class="sr-only">Close modal</span>
                    </button>
                </div>
                <form method="post" wire:submit.prevent="save">
                    <div class="space-y-3">
                        <x-mycomp.input wire:model.live="nama_obat" label="Nama Obat" error="nama_obat" type="text"
                            placeholder="Masukkan Nama Obat" />
                        <x-mycomp.input wire:model.live="stok_obat" label="Stok Obat" error="stok_obat" type="number"
                            placeholder="Masukkan Stok Obat" />
                        <x-mycomp.input wire:model.live="harga_obat" label="Harga Obat" error="harga_obat" type="text"
                            x-on:input="() => {
                                        let numeric = $event.target.value.replace(/[^0-9]/g, '');
                                        const numberFormat = new Intl.NumberFormat('id-ID');
                                        const formatted = numberFormat.format(numeric);
                                        $event.target.value = formatted;
                                    }" placeholder="Masukkan Harga Obat" />
                        <x-mycomp.input wire:model.live="tanggal_expired" label="Tanggal Expired"
                            error="tanggal_expired" type="date" placeholder="Masukkan Tanggal Expired" />
                        <x-mycomp.textarea wire:model.live="description_obat" label="Description Obat"
                            error="description_obat" type="date" placeholder="Masukkan Description Obat" />
                        <x-mycomp.textarea wire:model.live="indikasi_sakit" label="Indikasi Sakit"
                            error="indikasi_sakit" type="text" placeholder="Masukkan Indikasi Sakit" />
                        <x-mycomp.textarea wire:model.live="kandungan_zat_aktif" label="Kandungan Zat Aktif"
                            error="kandungan_zat_aktif" type="text" placeholder="Masukkan Kandungan Zat Aktif" />
                        <x-mycomp.textarea wire:model.live="dosis" label="Dosis Umum" error="dosis" type="text"
                            placeholder="Masukkan Dosis Umum" />
                        <x-mycomp.textarea wire:model.live="produksi" label="Asal Produksi" error="produksi" type="text"
                            placeholder="Masukkan Asal Produksi" />
                        <x-mycomp.select-obat-kategori wire:model="id_kategori" label="Nama Kategori"
                            error="id_kategori" />
                        <div class="" x-data="{ uploading: false, progress: 0 }"
                            x-on:livewire-upload-start="uploading = true"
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
                                        <p class="mb-2 text-sm"><span class="font-semibold">Click to upload</span> or
                                            drag and drop</p>
                                        <p class="text-xs">SVG, PNG, JPG or GIF (MAX. 800x400px)</p>
                                    </div>
                                    <input id="dropzone-file" type="file" class="hidden" wire:model="path_obat" />
                                </label>
                            </div>
                            @error('path_obat')
                            <p class="mt-2.5 text-xs text-red-500">{{ $message }}</p>
                            @enderror
                            <div class="mt-2">
                                <label label="image" class="block mb-2.5 text-sm font-medium text-heading">Preview
                                    Image</label>
                                @if ($path_obat && $path_obat->isValid() &&
                                in_array($path_obat->getClientOriginalExtension(), ['jpg',
                                'jpeg', 'png', 'gif', 'svg', 'webp']))
                                <div>
                                    <img src="{{ $path_obat->temporaryUrl() }}" class="w-20">
                                </div>
                                @endif

                                <div x-show="uploading">
                                    <div :style="`width: ${progress}%`"
                                        class="h-full bg-green-500 rounded-full transition-all duration-300 ease-in-out">
                                        <div class="text-center text-white font-bold text-sm leading-3"
                                            x-text="progress + '%'"></div> <!-- Teks Persentase -->
                                    </div>

                                </div>
                            </div>
                        </div>

                        <x-mycomp.button wire:click.prevent="save" name="Tambah Data" />
                    </div>
                </form>
            </div>
        </div>

    </div>

</div>