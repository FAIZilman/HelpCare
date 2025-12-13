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
                        <h6 class="text-lg font-semibold text-heading">Tambah Data Dokter</h6>
                        <p class="text-sm text-[#b2b2b4] my-1">Lengkapi dan Isilah Detail Data Dokter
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
                    @csrf
                    <div class="space-y-3">
                        <x-mycomp.input wire:model.live="name" label="Nama Dokter" error="name" type="text"
                            placeholder="Masukkan Nama Dokter" />
                        <x-mycomp.input wire:model.live="email" label="Email Dokter" error="email" type="text"
                            placeholder="Masukkan Email Dokter" />
                        <div x-data="{show: false}">
                            <label label="password"
                                class="block mb-2.5 text-sm font-medium text-heading">Password</label>
                            <div class="relative">
                                <input id="password"
                                    class="bg-[#3c3c3c] border  text-heading text-sm rounded-md focus:ring-0 focus:outline-none focus:border-gray-500 block w-full px-3 py-2.5 shadow-xs placeholder:text-body border-[#505050] @error('password') border-red-500 @enderror"
                                    wire:model.live="password" placeholder="Masukkan Password Anda"
                                    :type="show ? 'text' : 'password'" id="password" />
                                @error('password')
                                <p class="mt-2.5 text-xs text-red-500">{{ $message }}</p>
                                @enderror
                                <button type="button" @click="show = !show"
                                    class="absolute right-3 top-1/2 -translate-y-1/2 text-gray-500">
                                    <span x-show="!show"><svg xmlns="http://www.w3.org/2000/svg" fill="none"
                                            viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6">
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                d="M2.036 12.322a1.012 1.012 0 0 1 0-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178Z" />
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                d="M15 12a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
                                        </svg>
                                    </span>
                                    <span x-show="show"><svg xmlns="http://www.w3.org/2000/svg" fill="none"
                                            viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6">
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                d="M3.98 8.223A10.477 10.477 0 0 0 1.934 12C3.226 16.338 7.244 19.5 12 19.5c.993 0 1.953-.138 2.863-.395M6.228 6.228A10.451 10.451 0 0 1 12 4.5c4.756 0 8.773 3.162 10.065 7.498a10.522 10.522 0 0 1-4.293 5.774M6.228 6.228 3 3m3.228 3.228 3.65 3.65m7.894 7.894L21 21m-3.228-3.228-3.65-3.65m0 0a3 3 0 1 0-4.243-4.243m4.242 4.242L9.88 9.88" />
                                        </svg>
                                    </span>
                                </button>
                            </div>
                        </div>
                        <x-mycomp.input wire:model.live="password_confirm" label="Konfirmasi Password"
                            error="password_confirm" type="text" placeholder="Masukkan Konfirmasi Password" />
                        <x-mycomp.button wire:click.prevent="save" name="Tambah Data" />
                    </div>
                </form>
            </div>
        </div>

    </div>

</div>