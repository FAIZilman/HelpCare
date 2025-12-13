<div>
    <div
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
                {{-- @dd('adas'); --}}
                <form method="post" wire:submit="update({{ $requestResepObat->id }})">
                    <div class="space-y-3">
                        <x-mycomp.input wire:model.live="keluhan" label="Keluhan Anda" error="keluhan" type="text"
                            value="" placeholder="Masukkan Keluhan Anda Anda" />
                        <x-mycomp.input wire:model.live="alasan_permintaan" label="Alasan Permintaan"
                            error="alasan_permintaan" type="text" placeholder="Masukkan Alasan Permintaan Anda" />
                        <x-mycomp.input wire:model.live="catatan_dokter" label="Catatan Dokter" error="catatan_dokter"
                            type="text" placeholder="Masukkan Catatan Dokter" />
                        <x-mycomp.select-pasien wire:model="id_pasien" label="Nama Pasien" error="id_pasien" />
                        <x-mycomp.button wire:click.prevent=" update({{ $requestResepObat->id }})" name="Update Data" />
                    </div>
                </form>
            </div>
        </div>
        <div class="relative p-4 w-full max-w-lg max-h-full">
            <div class="relative bg-[#28282a] border border-[#505050] rounded-base shadow-sm p-4 md:p-6 text-white">
                <h2 class="text-xl font-semibold text-white mb-4">Data Obat</h2>
                <div class="space-y-3 text-gray-300">
                    <div>
                        {{-- <span class="font-semibold text-white">Count : {{ $countObat }}</span> --}}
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
    </div>
</div>