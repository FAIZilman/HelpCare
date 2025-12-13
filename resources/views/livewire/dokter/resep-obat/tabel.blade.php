<div x-data="{open: false}" class="overflow-x-auto">
    @if(count($reseps) > 0)
    <table class="min-w-full divide-y divide-gray-200 ">
        <thead class="bg-gray-50">
            <tr>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                    No Antrian
                </th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                    Nama Obat</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                    Jumlah Obat</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                    Tanggal Expired</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                    Status Obat</th>
                <th class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">
                    Aksi</th>
            </tr>
        </thead>
        <tbody class="bg-white divide-y divide-gray-200">
            @foreach ($reseps as $resep)
            <tr class="hover:bg-gray-50 ">
                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                    {{ str_pad($resep->nomor_antrian, 3, '0', STR_PAD_LEFT) }}
                </td>
                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                    {{ $resep->medicine_name }}
                </td>
                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                    {{ $resep->quantity }}
                </td>
                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                    {{ $resep->expiration_date }}
                </td>
                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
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

                </td>
                <td class="px-6 py-4" x-data="{openTable : false}">
                    <div @click="openTable = !openTable"
                        class="cursor-pointer hover:bg-gray-100 p-2 rounded-full transition-all inline-block">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                            stroke="currentColor" class="size-6">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M6.75 12a.75.75 0 1 1-1.5 0 .75.75 0 0 1 1.5 0ZM12.75 12a.75.75 0 1 1-1.5 0 .75.75 0 0 1 1.5 0ZM18.75 12a.75.75 0 1 1-1.5 0 .75.75 0 0 1 1.5 0Z" />
                        </svg>
                    </div>
                    <div x-show="openTable" @click.outside="openTable = false" x-transition.opacity
                        class="absolute right-10 mt-2 w-48 bg-gray-50 border border-gray-200 rounded-lg shadow-lg py-2">
                        @php
                        $encryptedId = Crypt::encrypt($resep->id);
                        @endphp
                        <a href="{{ route('dokter.resepObat.show', ['id' => $encryptedId]) }}"
                            class="block px-4 py-2 text-sm text-black hover:bg-gray-200 rounded transition-all">
                            Detail
                        </a>
                        <a href="{{ route('dokter.resepObat.edit', ['id' => $encryptedId]) }}"
                            class="block px-4 py-2 text-sm text-black hover:bg-gray-200 rounded transition-all">
                            Edit
                        </a>

                        <a @click="open = true; itemToDelete = {{ $resep->id }}"
                            class="cursor-pointer block px-4 py-2 text-sm text-red-500 hover:bg-red-500/30 rounded transition-all">
                            Delete
                        </a>
                    </div>
                </td>
            </tr>
            @endforeach

        </tbody>
    </table>
    @else
    <div class="p-6 text-center text-gray-500">
        Belum ada data resep yang tercatat.
    </div>
    @endif
    <div x-show="open" x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0"
        x-transition:enter-end="opacity-100" x-transition:leave="ease-in duration-200"
        x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0"
        class="fixed inset-0 z-50 overflow-y-auto bg-gray-900/40 bg-opacity-75 flex items-center justify-center sm:items-center p-4">

        <div x-show="open" @click.outside="open = false" x-transition:enter="ease-out duration-300"
            x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
            x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100" x-transition:leave="ease-in duration-200"
            x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100"
            x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
            class="relative w-full max-w-lg bg-white rounded-xl shadow-2xl p-6 sm:p-8 transform transition-all">

            <div class="">

                <div class="mt-3 sm:mt-0 sm:ml-4">
                    <div class="flex items-center gap-x-4">
                        <div
                            class="mx-auto flex-shrink-0 flex items-center justify-center h-12 w-12 rounded-full bg-red-100 sm:mx-0 sm:h-10 sm:w-10">
                            <svg class="h-6 w-6 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.398 16c-.77 1.333.192 3 1.732 3z" />
                            </svg>
                        </div>
                        <h3 class="text-xl leading-6 font-bold text-gray-900" id="modal-title">
                            Konfirmasi Penghapusan
                        </h3>
                    </div>

                    <div class="mt-2 text-center">
                        <p class="text-sm text-gray-500">
                            Apakah Anda yakin ingin menghapusnya?
                        </p>
                    </div>
                </div>
            </div>

            <div class="mt-6 sm:flex sm:flex-row-reverse sm:mt-4 gap-x-5">
                <button @click="open = false" type="button"
                    class="mt-3 w-full inline-flex justify-center rounded-lg border border-gray-300 shadow-sm px-4 py-2 bg-white text-base font-medium text-gray-700 hover:bg-gray-50 sm:mt-0 sm:w-auto sm:text-sm transition duration-150">
                    Batal
                </button>
                <button @click="$wire.delete(itemToDelete); open = false" type="button"
                    class="mt-3 w-full inline-flex justify-center rounded-lg border border-gray-300 shadow-sm px-4 py-2 bg-red-500/50 text-base font-medium text-red-500 hover:bg-red-600/50 sm:mt-0 sm:w-auto sm:text-sm transition duration-150">
                    Ya, Hapus
                </button>
            </div>
        </div>
    </div>
</div>