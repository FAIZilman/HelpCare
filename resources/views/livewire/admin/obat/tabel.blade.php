<div>

    <div class="flex items-center justify-between flex-wrap lg:flex-nowrap gap-y-2 mb-2 ">
        <div class="text-white my-2 w-full">
            <div class=" shadow-xs rounded-base -space-x-0.5 flex gap-x-2 relative" x-data="{openCategory: false}">
                <button id="dropdown-button" @click="openCategory = !openCategory" type="button"
                    class="inline-flex items-center shrink-0 z-10 text-body bg-[#303032] box-border hover:bg-neutral-tertiary-medium hover:text-heading font-medium leading-5 rounded-s-base text-sm px-4 py-2.5 outline-none ring-0 border border-[#404042] rounded-md">
                    <svg class="w-4 h-4 me-1.5" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24"
                        height="24" fill="none" viewBox="0 0 24 24">
                        <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M9.143 4H4.857A.857.857 0 0 0 4 4.857v4.286c0 .473.384.857.857.857h4.286A.857.857 0 0 0 10 9.143V4.857A.857.857 0 0 0 9.143 4Zm10 0h-4.286a.857.857 0 0 0-.857.857v4.286c0 .473.384.857.857.857h4.286A.857.857 0 0 0 20 9.143V4.857A.857.857 0 0 0 19.143 4Zm-10 10H4.857a.857.857 0 0 0-.857.857v4.286c0 .473.384.857.857.857h4.286a.857.857 0 0 0 .857-.857v-4.286A.857.857 0 0 0 9.143 14Zm10 0h-4.286a.857.857 0 0 0-.857.857v4.286c0 .473.384.857.857.857h4.286a.857.857 0 0 0 .857-.857v-4.286a.857.857 0 0 0-.857-.857Z" />
                    </svg>
                    All categories
                    <svg class="w-4 h-4 ms-1.5" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24"
                        height="24" fill="none" viewBox="0 0 24 24">
                        <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="m19 9-7 7-7-7" />
                    </svg>
                </button>
                <div id="dropdown" x-show="openCategory" @click.outside="openCategory = false" x-transition.opacity
                    class="z-10  bg-[#303032] rounded-md border border-[#28282a] rounded-base shadow-lg w-44 absolute top-full mt-2">
                    <ul class="p-2 text-sm text-body font-medium" aria-labelledby="dropdown-button">
                        <li>
                            <a href="#" class="block p-2 hover:bg-[#3f3f48] hover:text-heading rounded-md">Shopping</a>
                        </li>
                    </ul>
                </div>
                <div class="flex">
                    <form wire:submit.prevent="search" class="max-w-md mx-auto">
                        <div class="relative">
                            <div class="absolute inset-y-0 start-0 flex items-center ps-3 pointer-events-none">
                                <svg class="w-4 h-4 text-body" aria-hidden="true" xmlns="http://www.w3.org/2000/svg"
                                    width="24" height="24" fill="none" viewBox="0 0 24 24">
                                    <path stroke="currentColor" stroke-linecap="round" stroke-width="2"
                                        d="m21 21-3.5-3.5M17 10a7 7 0 1 1-14 0 7 7 0 0 1 14 0Z" />
                                </svg>
                            </div>
                            <input type="text" id="search" wire:model.live="search"
                                class="bg-[#28282a] rounded-md block w-full p-3 ps-9 bg-neutral-secondary-medium  text-heading text-sm rounded-base shadow-xs placeholder:text-body border border-[#474749] focus:border-slate-600 focus:outline-none focus:ring-0"
                                placeholder="Search" required />
                            <button wire:click.prevent="search" type="button"
                                class="bg-[#28282a] absolute end-1.5 bottom-1.5 text-white bg-brand hover:bg-brand-strong box-border border border-transparent focus:ring-0 shadow-xs font-medium leading-5 rounded text-xs px-3 py-1.5 focus:outline-none">Search</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        <div class="text-white flex gap-x-2 justify-end w-full">

            @livewire('admin.obat.pengambilan-obat')
            @livewire('admin.obat.tambah')

            @livewire('admin.obat.export-excel')
        </div>
    </div>

    <div x-data="{open:false}">
        <div class="shadow-md sm:rounded-lg overflow-auto">
            <table class="w-full text-sm text-left rtl:text-right text-gray-500 dark:text-gray-400 "
                x-on:refresh-table.window="window.location.reload()">
                <thead class="text-xs text-[#18181a] bg-gray-50 dark:bg-[#18181a] dark:text-gray-400 sticky ">
                    <tr class="border-b border-[#474749]">
                        <th scope="col" class="px-6 py-3">
                            {{-- <input type="checkbox" wire:model.live="multipleCheck"
                                wire:click="toggleMultipleCheck" />
                            --}}
                            {{-- <input type="hidden" wire:model.live="selected" x-model="selected"> --}}
                        </th>
                        <th scope="col" class="px-6 py-3">
                            Gambar
                        </th>
                        <th scope="col" class="px-6 py-3">
                            Nama Obat
                        </th>
                        <th scope="col" class="px-6 py-3">
                            Stok Obat
                        </th>
                        <th scope="col" class="px-6 py-3">
                            Harga Obat
                        </th>
                        <th scope="col" class="px-6 py-3">
                            Status
                        </th>
                        <th scope="col" class="px-6 py-3">
                            Tanggal Expire
                        </th>
                        <th scope="col" class="px-6 py-3">
                        </th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($obats as $obat)
                    <tr wire:key="item-{{ $obat->id }}" class="dark:bg-[#18181a] border-b dark:border-[#474749]">
                        <td class="px-6 py-4">
                            {{-- <input type="checkbox" wire:model.debounce="checked" value="data2" wire:key="key1" />
                            --}}
                        </td>
                        <th scope="row"
                            class="px-3 py-1.5 font-medium text-[#18181a] whitespace-nowrap dark:text-white">
                            <img src="{{ asset('storage/'.$obat->path_obat)  }}" alt="Gambar {{ $obat->nama_obat }}"
                                class="w-20">
                            {{-- Halo --}}
                        </th>
                        <th scope="row" class="px-6 py-4 font-medium text-[#18181a] whitespace-nowrap dark:text-white">
                            {{ $obat->nama_obat }}
                        </th>
                        <td class="px-6 py-4">
                            {{ $obat->stok_obat }}
                        </td>
                        <td class="px-6 py-4">
                            {{ Number::format($obat->harga_obat, locale:'id') }}
                        </td>
                        <td class="px-6 py-4">
                            @if ($obat->stok_obat == 0)
                            <x-mycomp.alert-info message="Habis" textColor="text-red-200" bgColor="bg-red-600/30" />
                            @elseif($obat->stok_obat
                            < 20) <x-mycomp.alert-info message="Menipis" textColor="text-yellow-200"
                                bgColor="bg-yellow-500/30" />
                            @else
                            <x-mycomp.alert-info message="Tersedia" textColor="text-green-200"
                                bgColor="bg-green-800/20" />
                            @endif
                        </td>
                        <td class="px-6 py-4">
                            {{ $obat->tanggal_expired->format('d F Y') }}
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
                                    <a href="{{ route('admin.obat.show', ['id' => $obat->id]) }}"
                                        class="block px-4 py-2 text-sm text-gray-200 hover:bg-[#2a2a2c] rounded transition-all">
                                        Detail
                                    </a>
                                    <a href="{{ route('admin.obat.edit', ['id' => $obat->id]) }}"
                                        class="block px-4 py-2 text-sm text-gray-200 hover:bg-[#2a2a2c] rounded transition-all">
                                        Edit
                                    </a>
                                    <a @click="open = true; itemToDelete = {{ $obat->id }}"
                                        class="hover:bg-[#2a2a2c] cursor-pointer block px-4 py-2 text-sm text-red-500 hover:bg-red-500/30 rounded transition-all">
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
            {{ $obats->links() }}
        </div>
        <div x-show="open" x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0"
            x-transition:enter-end="opacity-100" x-transition:leave="ease-in duration-200"
            x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0"
            class="fixed inset-0 z-50 overflow-y-auto bg-gray-900/40 bg-opacity-75 flex items-center justify-center sm:items-center p-4">

            <div @click.outside="open = false" x-transition:enter="ease-out duration-300"
                x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
                x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100"
                x-transition:leave="ease-in duration-200"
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

</div>