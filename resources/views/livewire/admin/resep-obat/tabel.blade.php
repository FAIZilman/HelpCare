<div x-data="{ open: false, itemToDelete: '' }">

    <div class="shadow-md sm:rounded-lg overflow-auto">
        <table class="w-full text-sm text-left rtl:text-right text-gray-500 dark:text-gray-400 "
            x-on:refresh-table.window="window.location.reload()">
            <thead class="text-xs text-[#18181a] bg-gray-50 dark:bg-[#18181a] dark:text-gray-400 sticky ">
                <tr class="border-b border-[#474749]">
                    <th scope="col" class="px-6 py-3">
                        {{-- <input type="checkbox" wire:model.live="multipleCheck" wire:click="toggleMultipleCheck" />
                        --}}
                        {{-- <input type="hidden" wire:model.live="selected" x-model="selected"> --}}
                    </th>
                    <th scope="col" class="px-6 py-3">
                        No Antrian
                    </th>
                    <th scope="col" class="px-6 py-3">
                        Nama Resep Obat
                    </th>
                    <th scope="col" class="px-6 py-3">
                        Jumlah Obat
                    </th>
                    <th scope="col" class="px-6 py-3">
                        Tanggal Expired
                    </th>
                    <th scope="col" class="px-6 py-3">
                        Status Obat
                    </th>
                    <th scope="col" class="px-6 py-3">
                    </th>
                </tr>
            </thead>
            <tbody>
                @foreach ($reseps as $resep)
                <tr wire:key="item-{{ $resep->id }}" class="dark:bg-[#18181a] border-b dark:border-[#474749]">
                    <td class="px-6 py-4">
                        {{-- <input type="checkbox" wire:model.debounce="checked" value="data2" wire:key="key1" />
                        --}}
                    </td>
                    <th scope="row" class="px-6 py-4 font-medium text-[#18181a] whitespace-nowrap dark:text-white">
                        {{ str_pad($resep->nomor_antrian, 3, '0', STR_PAD_LEFT) }}
                    </th>
                    <td class="px-6 py-4">
                        {{ $resep->medicine_name }}
                    </td>
                    <td class="px-6 py-4">
                        {{ $resep->quantity }}
                    </td>
                    <td class="px-6 py-4">
                        {{ $resep->expiration_date }}
                    </td>
                    <td class="px-6 py-4">
                        @if ($resep->status == 'processed')
                        <x-mycomp.alert-info message="{{ $resep->status }}" textColor="text-green-300"
                            bgColor="bg-green-800/20" />
                        @elseif($resep->status == 'pending')
                        <x-mycomp.alert-info message="{{ $resep->status }}" textColor="text-yellow-200"
                            bgColor="bg-yellow-500/30" />
                        @else
                        <x-mycomp.alert-info message="{{ $resep->status }}" textColor="text-red-300"
                            bgColor="bg-red-600/30" />
                        @endif
                    </td>
                    <td class="px-6 py-4" x-data="{openTable: false}">
                        <div class="">
                            <div @click="openTable = !openTable"
                                class="cursor-pointer hover:bg-[#3f3f48] p-2 rounded-full transition-all inline-block">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                    stroke-width="1.5" stroke="currentColor" class="size-6">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M6.75 12a.75.75 0 1 1-1.5 0 .75.75 0 0 1 1.5 0ZM12.75 12a.75.75 0 1 1-1.5 0 .75.75 0 0 1 1.5 0ZM18.75 12a.75.75 0 1 1-1.5 0 .75.75 0 0 1 1.5 0Z" />
                                </svg>
                            </div>
                            <div x-show="openTable" @click.outside="openTable = false" x-transition.opacity
                                class="absolute right-10 mt-2 w-48 bg-[#202022] border border-gray-700 rounded-lg shadow-lg py-2">
                                <a href="{{ route('admin.resepObat.show', ['id' => $resep->id]) }}"
                                    class="block px-4 py-2 text-sm text-gray-200 hover:bg-[#2a2a2c] rounded transition-all">
                                    Detail
                                </a>
                                <a href="{{ route('admin.resepObat.edit', ['id' => $resep->id]) }}"
                                    class="block px-4 py-2 text-sm text-gray-200 hover:bg-[#2a2a2c] rounded transition-all">
                                    Edit
                                </a>

                                <a @click="open = true; itemToDelete = {{ $resep->id }}"
                                    class="cursor-pointer block px-4 py-2 text-sm text-red-500 hover:bg-red-500/30 rounded transition-all">
                                    Delete
                                </a>
                            </div>
                        </div>

                    </td>
                </tr>

                @endforeach
            </tbody>
        </table>
    </div>
    <div class="mt-4">
        {{ $reseps->links() }}
    </div>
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