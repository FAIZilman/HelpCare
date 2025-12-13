<div class="bg-[#18181a] p-8 transition-colors duration-300">

    <div class="max-w-6xl mx-auto space-y-10">

        <header class="border-b-4 border-blue-500 pb-4 mb-6 flex justify-between items-end">
            <h1 class="text-2xl font-extrabold text-gray-100 flex items-center">
                <svg class="w-10 h-10 mr-3 text-red-500" xmlns="http://www.w3.org/2000/svg" fill="none"
                    viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round"
                        d="M14.857 17.082a23.848 23.848 0 0 0 5.498-2.586c1.27-1.042 1.543-2.81 1.011-4.205a22.25 22.25 0 0 0-4.01-10.499C17.062 2.66 14.9 2 12 2s-5.062.66-8.356 3.292a22.25 22.25 0 0 0-4.01 10.499c-.532 1.395-.259 3.163 1.01 4.205a23.848 23.848 0 0 0 5.498 2.586C7.038 22.613 9.4 23 12 23s4.962-.387 7.082-1.09z" />
                </svg>
                Pusat Notifikasi Sistem
            </h1>
            <p class="text-lg font-semibold text-gray-400">Total Notifikasi:
                <span class="text-red-500">{{ $countNotif }}</span>
            </p>
        </header>

        <section class="notification-card bg-[#272729] p-6 rounded-xl shadow-lg border border-blue-700/50">
            <div class="flex items-center mb-4 border-b border-gray-700 pb-3">
                <svg class="w-6 h-6 mr-2 text-red-400" xmlns="http://www.w3.org/2000/svg" fill="none"
                    viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round"
                        d="M20.25 7.5l-.625 10.584A2.25 2.25 0 0 1 17.34 20.25H6.66a2.25 2.25 0 0 1-2.285-2.166L3.75 7.5m6 3h.008v.008h-.008v-.008zm-2.25 4.5h.008v.008h-.008V15zm4.5 0h.008v.008h-.008V15zm-2.25 4.5h.008v.008h-.008V19.5z" />
                </svg>
                <h2 class="text-xl font-bold text-gray-100">
                    Notifikasi Obat (<span>{{ count($obats) }}</span>)
                </h2>
            </div>

            @if (count($obats) == 0)
            <p class="text-green-400 italic">✅ Semua stok obat aman. Tidak ada notifikasi
                saat ini.</p>
            @endif

            <div class="overflow-x-auto">
                <table class="min-w-full divide-y bg-blue-900/30">
                    <thead class="bg-blue-900/30">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-blue-400 uppercase tracking-wider">
                                Nama Obat</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-blue-400 uppercase tracking-wider">
                                Stok Saat Ini</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-blue-400 uppercase tracking-wider">
                                Status</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-blue-400 uppercase tracking-wider">
                                Aksi Cepat</th>
                        </tr>
                    </thead>
                    <tbody class="bg-gray-800 divide-y divide-blue-700/50">
                        @foreach ($obats as $obat)
                        <tr class="hover:bg-blue-900/50">
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-200">{{
                                $obat->nama_obat }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-gray-200">{{ $obat->stok_obat }}</td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <x-mycomp.alert-info message="Menipis" textColor="text-yellow-200"
                                    bgColor="bg-yellow-500/30" />
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                <button @click="procureDrug(drug.name)"
                                    class="text-indigo-400 hover:text-indigo-200 font-medium">
                                    Pesan Ulang
                                </button>
                            </td>
                        </tr>
                        @endforeach

                        </template>
                    </tbody>
                </table>
            </div>
        </section>

        <section class="notification-card bg-[#272729] p-6 rounded-xl shadow-lg border border-blue-700/50">
            <div class="flex items-center mb-4 border-b border-gray-700 pb-3">
                <svg class="w-6 h-6 mr-2 text-blue-400" xmlns="http://www.w3.org/2000/svg" fill="none"
                    viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round"
                        d="M19.5 14.25v-2.625A1.125 1.125 0 0 0 18 10.5h-1.375a.375.375 0 0 1-.375-.375V9a.75.75 0 0 0-.75-.75h-1.5a.75.75 0 0 0-.75.75v.563c0 .167-.17.29-.328.24l-3.219-1.319a.75.75 0 0 0-.82-.045l-3.66 2.89a1.5 1.5 0 0 0-.41.97V15a2.25 2.25 0 0 0 2.25 2.25h12.25a.75.75 0 0 0 .75-.75v-2.25h-4.5" />
                </svg>
                <h2 class="text-xl font-bold text-gray-100">
                    Notifikasi Resep (<span>{{ count($reseps) }}</span>)
                </h2>
            </div>

            <p x-show="criticalPrescriptions.length === 0" class="text-green-400 italic">✅ Semua resep telah diproses.
                Tidak ada notifikasi saat ini.</p>

            <div class="overflow-x-auto">
                <table class="min-w-full divide-y bg-blue-900/30">
                    <thead class="bg-blue-900/30">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-blue-400 uppercase tracking-wider">
                                ID Resep</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-blue-400 uppercase tracking-wider">
                                Dokter</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-blue-400 uppercase tracking-wider">
                                Jumlah</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-blue-400 uppercase tracking-wider">
                                Waktu Dibuat</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-blue-400 uppercase tracking-wider">
                                Status </th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-blue-400 uppercase tracking-wider">
                                Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="bg-gray-800 divide-y divide-blue-700/50">
                        @foreach ($reseps as $resep)
                        <tr class="hover:bg-blue-900/50">
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-200">{{
                                str_pad($resep->nomor_antrian, 3, '0', STR_PAD_LEFT) }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-400">
                                Dr. {{ $resep->dokter->name }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-400">
                                {{ $resep->quantity }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-400">
                                {{ $resep->created_at->diffForHumans() }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                @if ($resep->status == 'processed')
                                <x-mycomp.alert-info message="{{ $resep->status }}" textColor="text-green-500"
                                    bgColor="bg-green-800/20" />
                                @elseif($resep->status == 'pending')
                                <x-mycomp.alert-info message="{{ $resep->status }}" textColor="text-yellow-200"
                                    bgColor="bg-yellow-500/30" />
                                @else
                                <x-mycomp.alert-info message="{{ $resep->status }}" textColor="text-red-500"
                                    bgColor="bg-red-600/30" />
                                @endif
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                <button @click="processResep(resep.id)"
                                    class="text-indigo-400 hover:text-indigo-200 font-medium">
                                    Lihat/Proses
                                </button>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </section>

    </div>
</div>