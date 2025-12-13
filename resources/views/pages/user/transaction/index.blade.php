<x-app-layout-user title="MediTech | Show All Transaksi">

    <x-navbar-layout>
        <x-slot:logoDekstop>
            <img fetchpriority="high" src="./../../img/logo/logo.webp" alt="" class="w-40 md:w-48 lg:w-52 ">
        </x-slot:logoDekstop>
        <x-slot:imgBanner>
            <img src="data/download-app-banner.webp" alt="">
        </x-slot:imgBanner>
    </x-navbar-layout>

    {{-- @dd($items); --}}
    {{-- @livewire('user.transaction.index') --}}
    <div class="container mx-auto max-w-7xl p-4 sm:p-6 lg:p-8">

        <div class="bg-white p-6 rounded-lg shadow-md mb-6">
            <h1 class="text-2xl font-semibold text-gray-800 border-b pb-3 mb-3">
                <span class="text-blue-500 mr-2">⭐</span> Riwayat Pesanan Saya
            </h1>

            <div class="flex flex-wrap border-b border-gray-200 text-sm font-medium text-center text-gray-500">
                <button class="inline-block p-4 border-b-2 border-blue-500 text-blue-500 rounded-t-lg">
                    Semua (10)
                </button>
                <button
                    class="inline-block p-4 border-b-2 border-transparent hover:text-gray-600 hover:border-gray-300">
                    Belum Bayar (1)
                </button>
                <button
                    class="inline-block p-4 border-b-2 border-transparent hover:text-gray-600 hover:border-gray-300">
                    Dikirim (2)
                </button>
                <button
                    class="inline-block p-4 border-b-2 border-transparent hover:text-gray-600 hover:border-gray-300">
                    Selesai (7)
                </button>
                <button
                    class="inline-block p-4 border-b-2 border-transparent hover:text-gray-600 hover:border-gray-300">
                    Dibatalkan (0)
                </button>
            </div>
        </div>

        <div class="space-y-4">
            @foreach ($transactions as $transaction)

            <div class="bg-white rounded-lg shadow-md p-4">
                <div class="flex justify-between items-center border-b pb-3 mb-3">
                    <div class="text-sm text-gray-500">
                        ID Pesanan: <span class="font-medium text-gray-800">TRX-0012345678</span>
                    </div>
                    <span class="status-badge-success text-xs px-3 py-1 rounded-full font-bold">
                        {{ $transaction->transaction->status_pembayaran }}
                    </span>
                </div>

                <div class="flex items-center space-x-4 mb-3">
                    <div class="w-16 h-16 bg-gray-200 rounded-md flex-shrink-0">
                    </div>
                    <div class="flex-grow">
                        <p class="text-base font-medium text-gray-800 truncate">
                            {{ $transaction->obat->nama_obat }}
                        </p>
                        <p class="text-sm text-gray-500">
                            Tanggal: {{ $transaction->created_at }}
                        </p>
                    </div>
                    <div class="text-right flex-shrink-0">
                        <p class="text-sm text-gray-500">Total Pesanan</p>
                        <p class="text-lg font-bold text-blue-500">
                            Rp {{ Number::format($transaction->transaction->total_bayar, locale:'id') }}
                        </p>
                    </div>
                </div>

                <div class="flex justify-end pt-3 border-t border-dashed">
                    <button
                        class="text-blue-500 border border-blue-500 px-4 py-2 rounded-lg text-sm font-medium hover:bg-blue-50 transition duration-150"
                        onclick="window.location.href='detail_transaksi.html?id=TRX-0012345678'">
                        Lihat Detail
                    </button>
                </div>
            </div>
            @endforeach


        </div>

    </div>

    <x-footer-user-layout>
        <x-slot:imgLogo>
            <img src="./../../img/logo/logo.webp" alt="" class="w-[200px]">
        </x-slot:imgLogo>
    </x-footer-user-layout>
</x-app-layout-user>