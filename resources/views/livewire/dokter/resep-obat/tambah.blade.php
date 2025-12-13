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
        class=" overflow-x-hidden fixed top-0 right-0 left-0 bottom-0 inset-0 z-50 w-full md:inset-0 h-[calc(100%-1rem)] max-h-full bg-[#18181a]/50 flex justify-center items-center">
        <div class="relative p-4 w-full max-w-lg max-h-full" @click.outside="openModalTambah = false">
            <!-- Modal content -->
            <div class="relative bg-white border border-[#505050] rounded-base shadow-sm p-4 md:p-6">
                <!-- Modal header -->
                <div class="flex items-start justify-between mb-4 md:mb-5 ">
                    <div>
                        <h6 class="text-lg font-semibold text-heading">Tambah Data Resep Obat</h6>
                        <p class="text-sm text-[#b2b2b4] my-1">Lengkapi dan Isilah Detail Data Resep Obat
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
                        <x-mycomp.dokter.input wire:model.live="medicine_name" label="Medicine Name"
                            error="medicine_name" type="text" placeholder="Masukkan Medicine Name" />
                        <x-mycomp.dokter.textarea wire:model.live="instructions" label="Instruksi" error="instructions"
                            type="text" placeholder="Masukkan Instruksi" />
                        <x-mycomp.dokter.input wire:model.live="quantity" label="Jumlah Obat" error="quantity"
                            type="number" placeholder="Masukkan Jumlah Obat" />
                        <x-mycomp.dokter.input wire:model.live="dosis" label="Dosis Obat" error="dosis" type="text"
                            placeholder="Masukkan Dosis Obat" />
                        <x-mycomp.dokter.input wire:model.live="expiration_date" label="Tanggal Expire"
                            error="expiration_date" type="date" placeholder="Masukkan Tanggal Expire" />
                        <x-mycomp.dokter.button wire:click.prevent="save" name="Tambah Data" />
                    </div>
            </div>
            </form>
        </div>
    </div>

</div>

</div>