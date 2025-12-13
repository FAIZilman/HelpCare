<x-app-layout-dokter title="Dokter | Halaman Resep Obat">
    <div class="max-w-2xl mx-auto bg-white rounded-2xl shadow-2xl overflow-hidden p-7 lg:p-8 border border-gray-100">

        <div class="flex items-center justify-between mb-6 pb-4 border-b border-gray-200">
            <h2 class="text-xl font-bold text-gray-800 tracking-wide">
                Detail Konsultasi & Resep Obat
            </h2>
            <span class="text-sm text-gray-500">ID</span>
        </div>

        <div class="mb-8 p-5 bg-blue-50 rounded-xl border border-blue-200">
            <div class="flex justify-between items-start mb-4">
                <div>
                    <p class="text-sm font-medium text-blue-600">Nomor Antrian</p>
                    <p class="text-4xl font-extrabold text-blue-800 leading-none">
                        {{ str_pad($resep->nomor_antrian, 3, '0', STR_PAD_LEFT) }}
                    </p>
                </div>

                <div class="text-right">
                    <p class="text-sm font-medium text-gray-500 mb-1">Status Antrian</p>
                    @if ($resep->status == 'processed')
                    <x-mycomp.alert-info message="{{ $resep->status }}" textColor="text-green-500"
                        bgColor="bg-green-800/20" />
                    @elseif($resep->status == 'pending')
                    <x-mycomp.alert-info message="{{ $resep->status }}" textColor="text-yellow-800"
                        bgColor="bg-yellow-500/30" />
                    @else
                    <x-mycomp.alert-info message="{{ $resep->status }}" textColor="text-red-500"
                        bgColor="bg-red-600/30" />
                    @endif
                </div>
            </div>

            <div class="space-y-2 text-sm pt-4 border-t border-blue-200">
                <div class="flex justify-between">
                    <span class="font-semibold text-gray-700">Dokter Konsultasi:</span>
                    <span class="text-gray-900 font-medium">Dr. {{ auth()->user()->name }}, Sp.PD</span>
                </div>
                <div class="flex justify-between">
                    <span class="font-semibold text-gray-700">Tanggal Dibuat: </span>
                    <span class="text-gray-600">{{ $resep->created_at->format('d F Y')
                        }}</span>
                </div>
            </div>
        </div>

        <div class="pt-2">
            <h4 class="text-lg font-bold text-gray-800 mb-4 flex items-center">
                💊 Detail Resep Obat
            </h4>

            <div class="space-y-6">
                <div class="p-4 bg-gray-50 rounded-lg border border-gray-200">
                    <p class="text-base font-extrabold text-red-600 mb-2 truncate">
                        {{ $resep->medicine_name }}
                    </p>

                    <div class="grid grid-cols-2 gap-x-4 gap-y-2 text-sm">

                        <div class="col-span-1">
                            <span class="font-medium text-gray-500">Jumlah Obat:</span>
                            <span class="font-bold text-gray-900"> {{ $resep->quantity }}</span>
                        </div>
                        <div class="col-span-1">
                            <span class="font-medium text-gray-500">Dosis:</span>
                            <span class="font-bold text-gray-900"> {{ $resep->dosis }}</span>
                        </div>

                        <div class="col-span-2">
                            <span class="font-medium text-gray-500">Kadaluarsa:</span>
                            <span class="font-bold text-green-600"> {{ date('d F Y',strtotime($resep->expiration_date))
                                }}</span>
                        </div>

                        <div class="col-span-2 mt-2 pt-2 border-t border-gray-300">
                            <span class="font-medium text-gray-600">Instruksi Dokter:</span>
                            <p class="italic text-gray-700 mt-1">
                                "{{ $resep->instructions }}"
                            </p>
                        </div>
                    </div>
                </div>

            </div>

        </div>

        <div class="pt-6 mt-6 border-t border-gray-200">
            <a href="{{ route('dokter.resepObat.pdf', ['id' => Crypt::encrypt($resep->id)]) }}"
                class="text-center inline-block w-full bg-indigo-600 hover:bg-indigo-700 text-white font-medium py-2.5 rounded-lg text-base transition duration-300 shadow-md">
                Cetak Resep
            </a>
        </div>
    </div>
</x-app-layout-dokter>