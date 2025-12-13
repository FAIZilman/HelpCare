<x-app-layout-dokter title="Dokter | Halaman Article">

    <div class=" min-h-screen p-8">

        <div class="max-w-7xl mx-auto">

            <h1 class="text-3xl font-bold text-gray-800 mb-6">Daftar Article</h1>

            <div class="mb-4 flex justify-end">
                @livewire('dokter.article.tambah')
            </div>

            <div class="bg-white shadow-xl rounded-xl">

                @livewire('dokter.article.tabel',['id' => auth()->user()->id])


            </div>



        </div>

    </div>
</x-app-layout-dokter>