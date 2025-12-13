<div>
    <!-- Modal content -->
    <!-- Modal header -->
    {{-- <div
        class="overflow-x-hidden w-full md:inset-0 h-[calc(100%-1rem)] max-h-full grid grid-cols-1 lg:grid-cols-2 gap-6">
        <div class="relative p-4 w-full max-w-lg max-h-full">
            <div class="relative bg-[#28282a] border border-[#505050] rounded-base shadow-sm p-4 md:p-6 text-white">
                <div class="flex items-start justify-between mb-4 md:mb-5 ">
                    <div>
                        <h6 class="text-lg font-semibold text-heading">Form Edit Data</h6>
                        <p class="text-sm text-[#b2b2b4] my-1">Lengkapi dan Isilah Detail Data Obah
                        </p>
                    </div>
                </div>
                <form method="post" wire:submit="update({{ $user->id }})">
                    <div class="space-y-3">
                        <x-mycomp.input wire:model.live="name" label="Nama User" error="name" type="text"
                            value="{{ $user->name }}" placeholder="Masukkan Nama User" />
                        <x-mycomp.input wire:model.live="email" label="Email User" error="email" type="text"
                            value="{{ $user->email }}" placeholder="Masukkan Email User" />
                        <x-mycomp.select-role-user wire:model.live="role" label="Role User" error="role" />
                        <x-mycomp.button wire:click.prevent=" update({{ $user->id }})" name="Update Data" />
                    </div>
                </form>
            </div>
        </div>
        <div class="relative p-4 w-full max-w-lg max-h-full">
            <div class="relative bg-[#28282a] border border-[#505050] rounded-base shadow-sm p-4 md:p-6 text-white">
                <h2 class="text-xl font-semibold text-white mb-4">Data Obat</h2>
                <div class="space-y-3 text-gray-300">
                    <div>
                        <span class="font-semibold text-white">Count : {{ $countUser }}</span>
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
    </div> --}}

    <div class="min-h-screen  p-4 sm:p-8">
        <div class="">
            <form method="POST" class="space-y-8" wire:submit="update({{ $user->id }})">

                <div class=" p-6 rounded-xl shadow-2xl border-t-4 border-blue-600 bg-[#303134]">
                    <h3 class="text-xl font-semibold text-gray-100 mb-4">Informasi Identitas</h3>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 text-gray-50">

                        <x-mycomp.input wire:model.live="name" label="Nama User" error="name" type="text"
                            value="{{ $user->name }}" placeholder="Masukkan Nama User" />
                        <x-mycomp.input wire:model.live="email" label="Email User" error="email" type="text"
                            value="{{ $user->email }}" placeholder="Masukkan Email User" />
                    </div>
                </div>
                <div class="bg-[#303134] p-6 rounded-xl shadow-xl border-t-4 border-blue-600">
                    <h3 class="text-xl font-semibold text-blue-400 mb-4">Kontrol Admin & Akses</h3>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                        <x-mycomp.select-role-user wire:model.live="role" label="Role User" error="role" />

                        <div>
                            <label for="waktu_masuk" class="block text-sm font-medium text-gray-300 mb-1">Waktu
                                Bergabung (Read Only)</label>
                            <input type="text" id="waktu_masuk" name="waktu_masuk" value="12 Desember 2023, 10:00 WIB"
                                readonly
                                class="w-full bg-gray-700 border border-gray-600 text-gray-400 p-3 rounded-lg cursor-not-allowed">
                            <p class="text-xs text-gray-500 mt-1">Ini adalah data historis, tidak dapat diubah oleh
                                Admin.</p>
                        </div>
                    </div>

                    <div class="mt-6 border-t border-gray-700 pt-4">
                        <button type="button"
                            class="bg-yellow-500 hover:bg-yellow-700 text-gray-900 font-semibold py-3 px-4 rounded-lg transition duration-200">
                            🔒 Reset Password Pengguna
                        </button>
                        <p class="text-xs text-gray-400 mt-2">Tombol untuk mengirimkan link pemulihan kata sandi.</p>
                    </div>
                </div>
        </div>

        <div class="flex justify-end space-x-4 pt-4">
            <a href="/admin/users/detail/USER-10045"
                class="bg-gray-700 hover:bg-gray-600 text-gray-100 font-semibold py-3 px-6 rounded-lg transition duration-200">
                Batal
            </a>
            <x-mycomp.button wire:click.prevent=" update({{ $user->id }})" name="Update Data" />
        </div>
    </div>



    </form>

</div>
</div>
</div>