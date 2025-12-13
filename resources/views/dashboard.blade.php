<x-app-layout>

    <x-slot:navigation>
        {{-- @include('layouts.navigation') --}}
        <x-navigation-layout>
            <img fetchpriority="high" src="img/logo/logo.webp" alt="" class="w-32 md:w-32 lg:w-36">
        </x-navigation-layout>
    </x-slot:navigation>

    <div class="p-6 bg-[#272729] text-slate-200 min-h-screen">

        <!-- Header -->
        <header class="mb-8 space-y-2">
            <h1 class="text-3xl font-extrabold text-slate-50">Dashboard Operasional</h1>
            <p class="text-slate-400 text-sm">
                Data Real-time: {{ now()->format('D, d F Y') }}
            </p>
        </header>

        <!-- GRID UTAMA -->
        <div class="space-y-6">

            <!-- METRIC CARDS -->
            <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-4">

                <!-- Card 1 -->
                <div class="bg-[#18181a] p-6 rounded-xl border-t-4 border-blue-500 shadow-md">
                    <p class="text-sm text-slate-400 mb-1">Total Stok Obat</p>
                    <p class="text-4xl font-extrabold text-white">{{ $countStokObat }}</p>
                    <span class="text-green-400 text-xs font-semibold">↑ 1% Inventaris</span>
                </div>

                <!-- Card 2 -->
                <div class="bg-[#18181a] p-6 rounded-xl border-t-4 border-orange-500 shadow-md">
                    <p class="text-sm text-slate-400 mb-1">Resep Menunggu Proses</p>
                    <p class="text-4xl font-extrabold text-white">{{ $countResep }}</p>
                    <span class="text-red-400 text-xs font-semibold">3 Kritis</span>
                </div>

                <!-- Card 3 -->
                <div class="bg-[#18181a] p-6 rounded-xl border-t-4 border-green-500 shadow-md">
                    <p class="text-sm text-slate-400 mb-1">Pasien Baru (30 Hari)</p>
                    <p class="text-4xl font-extrabold text-white">+{{ $countUser }}</p>
                    <span class="text-green-400 text-xs font-semibold">Total: {{ $users }}</span>
                </div>

                <!-- Card 4 -->
                <div class="bg-[#18181a] p-6 rounded-xl border-t-4 border-red-500 shadow-md">
                    <p class="text-sm text-slate-400 mb-1">Obat Stok Kritis</p>
                    <p class="text-4xl font-extrabold text-white">{{ $countStokObatKritis }}</p>
                    <span class="text-red-400 text-xs font-semibold">Aksi Cepat!</span>
                </div>
            </div>

            <!-- STOK KRITIS -->
            <div class="bg-[#18181a] p-6 rounded-xl border border-red-500">
                <h3 class="text-xl font-bold text-white mb-4">🚨 Stok Obat Kritis</h3>

                <div class="space-y-3">
                    @foreach ($obats as $obat)
                    <div
                        class="bg-[#272729] p-4 rounded-lg border-l-4 border-red-500 flex justify-between items-center">
                        <div>
                            <p class="font-semibold text-white">{{ $obat->nama_obat }}</p>
                            <span
                                class="text-xl font-bold @if($obat->stok_obat < 20) text-yellow-400 @elseif($obat->stok_obat == 0) text-red-400 @endif">{{
                                $obat->stok_obat }} Unit.</span>
                        </div>
                        <button class="bg-red-500 text-white px-3 py-1 text-xs rounded-md">Pesan</button>
                    </div>
                    @endforeach
                </div>

                <button
                    class="w-full bg-blue-600 hover:bg-blue-700 text-white py-3 rounded-md font-semibold mt-4 text-sm">
                    Lihat Semua Peringatan
                </button>
            </div>

            <!-- TABEL -->
            <div class="bg-[#18181a] p-8 rounded-xl border border-[#272729]">
                <h3 class="text-2xl font-bold text-white mb-6">📝 Aktivitas Resep Terbaru</h3>

                <div class="overflow-x-auto">

                    <table class="w-full border-collapse min-w-[700px]">
                        <!-- min-w adjusted for better visibility -->
                        <thead class="bg-[#272729]/50">
                            <tr class="text-slate-300 text-xs tracking-wider uppercase">
                                <th class="py-3 px-4 text-left font-medium">No Antrian</th>
                                <th class="py-3 px-4 text-left font-medium">Dokter</th>
                                <th class="py-3 px-4 text-left font-medium">Nama Resep</th>
                                <th class="py-3 px-4 text-left font-medium">Waktu</th>
                                <th class="py-3 px-4 text-left font-medium">Status</th>
                                <th class="py-3 px-4 text-left font-medium">Aksi</th>
                            </tr>
                        </thead>

                        <tbody class="divide-y divide-[#272729]">

                            <!-- Data Row 1: Selesai (Completed) -->
                            @foreach ($reseps as $resep)
                            <tr class="text-sm text-slate-300 hover:bg-[#272729]/70 transition">
                                <td class="p-[1.5rem]">{{ str_pad($resep->nomor_antrian, 3, '0', STR_PAD_LEFT) }}</td>
                                <td class="p-[1.5rem] font-semibold text-white">{{ $resep->dokter->name }}</td>
                                <td class="p-[1.5rem] text-slate-400">{{ $resep->medicine_name }}</td>
                                <td class="p-[1.5rem] text-slate-400">{{ $resep->created_at->diffForHumans() }}</td>
                                <td class="p-[1.5rem]">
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
                                <td class="p-[1.5rem] py-[1.5rem]">
                                    <button
                                        class="bg-blue-600 hover:bg-blue-700 text-white p-3 py-1 text-xs font-medium rounded-md transition">Detail</button>
                                </td>
                            </tr>
                            @endforeach

                        </tbody>
                    </table>

                </div>
            </div>

        </div>
    </div>

    @livewire('admin.obat.show-notif')
    @livewire('dokter.notif.show-notif-resep')

</x-app-layout>