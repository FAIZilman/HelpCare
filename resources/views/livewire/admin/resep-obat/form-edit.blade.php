<div class="w-full md:inset-0 h-[calc(100%-1rem)] max-h-full bg-[#272729] grid grid-cols-1 lg:grid-cols-2 gap-x-5">

    <div class="relative  w-full max-w-lg max-h-full">
        <!-- Modal content -->
        <div class="relative bg-white border border-slate-200 rounded-xl shadow-md p-6 lg:p-7">
            <!-- Modal header -->
            <div class="flex items-start justify-between mb-4 md:mb-5 ">
                <div>
                    <h6 class="text-lg font-semibold text-heading">Edit Data Resep Obat</h6>
                    <p class="text-sm text-[#b2b2b4] my-1">Lengkapi dan Isilah Detail Data Resep Obat
                    </p>
                </div>
            </div>
            <form method="post" wire:submit.prevent="update">
                <div class="space-y-3">
                    <x-mycomp.dokter.input wire:model.live="medicine_name" label="Medicine Name" error="medicine_name"
                        type="text" placeholder="Masukkan Medicine Name" />
                    <x-mycomp.dokter.textarea wire:model.live="instructions" label="Instruksi" error="instructions"
                        type="text" placeholder="Masukkan Instruksi" />
                    <x-mycomp.dokter.input wire:model.live="quantity" label="Jumlah Obat" error="quantity" type="number"
                        placeholder="Masukkan Jumlah Obat" />
                    <x-mycomp.dokter.input wire:model.live="dosis" label="Dosis Obat" error="dosis" type="text"
                        placeholder="Masukkan Dosis Obat" />
                    <x-mycomp.dokter.input wire:model.live="expiration_date" label="Tanggal Expire"
                        error="expiration_date" type="date" placeholder="Masukkan Tanggal Expire" />
                    <x-mycomp.dokter.button wire:click.prevent="update" name="Update Data" />
                </div>
        </div>
        </form>
    </div>
    <div
        class="max-w-lg bg-white rounded-2xl shadow-xl overflow-hidden p-6 lg:p-7 transform hover:shadow-2xl transition duration-500 border border-blue-100 h-fit">

        <div class="flex items-center justify-between mb-6 pb-4 border-b border-gray-200">
            <h2 class="text-xl font-semibold text-gray-800 tracking-wide">
                🩺 Detail Antrian Konsultasi
            </h2>
            <svg class="w-6 h-6 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                xmlns="http://www.w3.org/2000/svg">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
            </svg>
        </div>

        <div class="text-center mb-8 p-4 bg-blue-50 rounded-lg border border-blue-200">
            <p class="text-sm font-medium text-blue-600 mb-1">Nomor Antrian Anda</p>
            <p class="text-6xl font-extrabold text-blue-800 leading-none">
                {{ str_pad($resep->nomor_antrian, 3, '0', STR_PAD_LEFT) }}
            </p>
        </div>

        <div class="mb-8 space-y-4 pt-4 border-t border-gray-100">

            <div class="flex justify-between items-center text-sm">
                <span class="font-bold text-gray-700 w-1/3 flex-shrink-0">
                    Dokter
                </span>
                <span class="text-right font-semibold text-gray-900 w-2/3 truncate">
                    Dr. {{ auth()->user()->name }}, Sp.PD
                </span>
            </div>

            <div class="flex justify-between items-center text-sm">
                <span class="font-bold text-gray-700 w-1/3 flex-shrink-0">
                    Tanggal Dibuat
                </span>
                <span class="text-right text-gray-600 w-2/3">
                    [{{ $resep->created_at->format('d F Y') }}]
                </span>
            </div>

        </div>

        <div class="pt-4 border-t border-gray-200">
            <div class="flex justify-between items-center">
                <span class="text-sm font-bold text-gray-700">Status Saat Ini:</span>

                @if ($resep->status == 'processed')
                <x-mycomp.alert-info message="{{ $resep->status }}" textColor="text-green-500"
                    bgColor="bg-green-800/20" />
                @elseif($resep->status == 'pending')
                <x-mycomp.alert-info message="{{ $resep->status }}" textColor="text-yellow-800"
                    bgColor="bg-yellow-500/30" />
                @else
                <x-mycomp.alert-info message="{{ $resep->status }}" textColor="text-red-500" bgColor="bg-red-600/30" />
                @endif
            </div>
        </div>

        <button
            class="w-full mt-6 bg-blue-600 hover:bg-blue-700 text-white font-medium py-2 rounded-lg text-base transition duration-300 shadow-md hover:shadow-lg">
            Lihat Estimasi Waktu Tunggu
        </button>
    </div>
</div>