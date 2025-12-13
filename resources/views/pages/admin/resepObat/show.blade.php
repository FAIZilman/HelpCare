<x-app-layout title="MediTech | Detail Resep">
    <x-slot:navigation>
        {{-- @include('layouts.navigation') --}}
        <x-navigation-layout>
            <img fetchpriority="high" src="./../../../img/logo/logo.webp" alt="" class="w-32 md:w-32 lg:w-36">
        </x-navigation-layout>
    </x-slot:navigation>
    <div x-data="{open: false, openFail: false, itemToDelete: null}"
        class="max-w-2xl mx-auto bg-white rounded-2xl shadow-2xl overflow-hidden p-7 lg:p-8 border border-gray-100">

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
                        bgColor="bg-green-500/20" />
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

        <div class="pt-6 mt-6 border-t border-gray-200 space-y-4">
            <button @click="open = true; itemToDelete = {{ $resep->id }}"
                class="text-center inline-block w-full bg-green-600 hover:bg-green-700 text-white font-medium py-2.5 rounded-lg text-base transition duration-300 shadow-md">
                Tandai Resep Sudah Di Proses
            </button>
            <button @click="openFail = true; itemToDelete = {{ $resep->id }}"
                class="text-center inline-block w-full bg-red-600 hover:bg-red-700 text-white font-medium py-2.5 rounded-lg text-base transition duration-300 shadow-md">
                Tandai Resep Sudah Gagal Di Proses
            </button>
            <a href="{{ route('admin.resepObat.pdf', ['id' => Crypt::encrypt($resep->id)]) }}"
                class="text-center inline-block w-full bg-blue-600 hover:bg-blue-700 text-white font-medium py-2.5 rounded-lg text-base transition duration-300 shadow-md">
                Cetak Resep
            </a>
        </div>
        <div x-show="open" x-transition.opacity.duration.300ms
            class="fixed inset-0 z-50 flex items-center justify-center bg-black/40 backdrop-blur-sm p-4">

            <div @click.outside="open = false" x-transition.scale.origin-center.duration.300ms
                class="relative w-full max-w-md rounded-2xl bg-white/90 backdrop-blur-sm border border-white/30 shadow-2xl p-7">

                <!-- Header -->
                <div class="flex items-center gap-4">
                    <div class="h-12 w-12 flex items-center justify-center rounded-full bg-green-100 shadow-inner">
                        <svg class="h-7 w-7 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                        </svg>
                    </div>
                    <h2 class="text-xl font-semibold text-gray-900">
                        Tandai Resep Selesai
                    </h2>
                </div>

                <!-- Description -->
                <p class="mt-4 text-gray-600 text-sm leading-relaxed">
                    Apakah Anda yakin ingin menandai resep ini sebagai <span
                        class="font-semibold text-green-700">selesai</span>?
                    Tindakan ini tidak dapat dibatalkan.
                </p>

                <!-- Buttons -->
                <div class="mt-8 flex flex-col sm:flex-row-reverse gap-3">
                    <!-- Confirm -->
                    <form action="{{ route('admin.resepObat.tandai_selesai', ['id' => $resep->id]) }}" method="post">
                        @csrf
                        <button @click=open=false" class="inline-flex justify-center w-full sm:w-auto px-5 py-2.5 rounded-xl 
                       bg-green-600 hover:bg-green-700 text-white font-medium shadow-lg shadow-green-200 
                       transition-all duration-200 active:scale-95">
                            Ya, Tandai Selesai
                        </button>
                    </form>


                    <!-- Cancel -->
                    <button @click="open = false" class="inline-flex justify-center w-full sm:w-auto px-5 py-2.5 rounded-xl 
                       bg-white border border-gray-300 text-gray-700 font-medium shadow-sm 
                       hover:bg-gray-50 transition-all duration-200 active:scale-95">
                        Batal
                    </button>
                </div>

            </div>
        </div>
        <div x-show="openFail" x-transition.opacity.duration.300ms
            class="fixed inset-0 z-50 flex items-center justify-center bg-black/40 backdrop-blur-sm p-4">

            <div @click.outside="openFail = false" x-transition.scale.origin-center.duration.300ms
                class="relative w-full max-w-md rounded-2xl bg-white/90 backdrop-blur-sm border border-white/30 shadow-2xl p-7">

                <!-- Header -->
                <div class="flex items-center gap-4">
                    <div class="h-12 w-12 flex items-center justify-center rounded-full bg-red-100 shadow-inner">
                        <svg class="h-7 w-7 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                        </svg>
                    </div>
                    <h2 class="text-xl font-semibold text-gray-900">
                        Tandai Resep Selesai
                    </h2>
                </div>

                <!-- Description -->
                <p class="mt-4 text-gray-600 text-sm leading-relaxed">
                    Apakah Anda yakin ingin menandai resep ini sebagai <span
                        class="font-semibold text-red-700">gagal</span>?
                    Tindakan ini tidak dapat dibatalkan.
                </p>

                <!-- Buttons -->
                <div class="mt-8 flex flex-col sm:flex-row-reverse gap-3">
                    <!-- Confirm -->
                    <form action="{{ route('admin.resepObat.tandai_gagal', ['id' => $resep->id]) }}" method="post">
                        @csrf
                        <button @click=openFail=false" class="inline-flex justify-center w-full sm:w-auto px-5 py-2.5 rounded-xl 
                       bg-red-600 hover:bg-red-700 text-white font-medium shadow-lg shadow-red-200 
                       transition-all duration-200 active:scale-95">
                            Ya, Tandai gagal
                        </button>
                    </form>


                    <!-- Cancel -->
                    <button @click="openFail = false" class="inline-flex justify-center w-full sm:w-auto px-5 py-2.5 rounded-xl 
                       bg-white border border-gray-300 text-gray-700 font-medium shadow-sm 
                       hover:bg-gray-50 transition-all duration-200 active:scale-95">
                        Batal
                    </button>
                </div>

            </div>
        </div>
    </div>
</x-app-layout>