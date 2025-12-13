<x-app-layout-dokter title="Dokter | Halaman Resep Obat">

    <div class=" min-h-screen p-4">

        <div class="max-w-7xl mx-auto">

            <h1 class="text-3xl font-bold text-gray-800 mb-6">Daftar Resep Obat</h1>

            <div class="mb-4 flex justify-end">
                @livewire('dokter.resep-obat.tambah')
            </div>

            <div class="bg-white shadow-xl rounded-xl">

                @livewire('dokter.resep-obat.tabel',['id' => auth()->user()->id])


            </div>



        </div>

    </div>
</x-app-layout-dokter>