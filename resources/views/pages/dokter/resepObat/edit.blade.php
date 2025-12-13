<x-app-layout-dokter title="Dokter | Halaman Edit Resep Obat">

    <h1 class="text-3xl font-bold text-gray-800 mb-6">Edit Resep Obat</h1>
    <div class=" min-h-screen p-3">
        <div class="">
            @livewire('dokter.resep-obat.form-edit', ['id' => $id])

        </div>
    </div>

</x-app-layout-dokter>