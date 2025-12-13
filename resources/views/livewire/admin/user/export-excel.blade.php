<div x-data="{openModal: false}">
    <x-mycomp.button-download @click="openModal = true" />
    <div x-show="openModal" x-transition.opacity class="fixed inset-0 bg-black bg-opacity-50 z-40"></div>
    <div x-show="openModal" x-transition class="fixed inset-0 flex items-center justify-center z-50">

        <div class="bg-[#18181a] rounded-xl shadow-lg w-80 p-5 relative" @click.outside="openModal = false">

            <!-- Tombol close -->
            <button @click="openModal = false" class="absolute top-2 right-2 text-white">
                ✕
            </button>

            <h2 class="text-lg font-semibold mb-4 ">Export Data</h2>
            <p class="text-sm mb-4 text-slate-200">Pilih rentang waktu untuk export data Excel:</p>

            <div class="space-y-2">
                <a href="{{ route('admin.user.exportExcel', ['range' => now()->subYear()]) }}"
                    class="block w-full px-3 py-2 bg-blue-500 text-white text-center rounded-lg hover:bg-blue-600 transition-all">
                    1 Tahun yang Lalu
                </a>

                <a href="{{ route('admin.user.exportExcel', ['range' => now()->subMonths(6)]) }}"
                    class="block w-full px-3 py-2 bg-blue-500 text-white text-center rounded-lg hover:bg-blue-600 transition-all">
                    6 Bulan yang Lalu
                </a>

                <a href="{{ route('admin.user.exportExcel', ['range' => now()->subMonth()]) }}"
                    class="block w-full px-3 py-2 bg-blue-500 text-white text-center rounded-lg hover:bg-blue-600 transition-all">
                    1 Bulan yang Lalu
                </a>

                <a href="{{ route('admin.user.exportExcel', ['range' => now()->subYears(5)]) }}"
                    class="block w-full px-3 py-2 bg-blue-500 text-white text-center rounded-lg hover:bg-blue-600 transition-all">
                    5 Tahun yang Lalu
                </a>

                <a href="{{ route('admin.user.exportExcel', ['range'=> 'all']) }}"
                    class="block w-full px-3 py-2 bg-green-600 text-white text-center rounded-lg hover:bg-green-700">
                    Semua Data
                </a>
            </div>

        </div>
    </div>
</div>