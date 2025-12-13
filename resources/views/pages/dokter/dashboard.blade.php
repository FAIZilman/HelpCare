<x-app-layout-dokter title="Dashboard Dokter">
    <!-- Greeting -->
    <div class="mb-8">
        <h1 class="text-3xl font-bold text-gray-900">Halo, Dokter {{ auth()->user()->name }}👋</h1>
        <p class="text-gray-500">Semoga harimu menyenangkan! Yuk bantu pasien hari ini 😊</p>
    </div>

    <!-- Statistik Cards ala Halodoc -->
    <div class="grid md:grid-cols-1 lg:grid-cols-3 gap-6">

        <!-- Card 1 -->
        <div
            class="p-5 rounded-2xl shadow-[0_8px_30px_rgba(14,165,233,0.08)] border border-cyan-200/30 bg-gradient-to-br from-white/70 to-cyan-50/60 backdrop-blur-xl hover:shadow-[0_12px_40px_rgba(14,165,233,0.22)] transition-all duration-300 cursor-pointer group">

            <div class="flex justify-between items-center">
                <p class="text-gray-600 text-sm font-medium group-hover:text-cyan-700 transition">
                    Pasien Hari Ini
                </p>
                <span
                    class="bg-gradient-to-tr from-cyan-100 to-cyan-200 text-cyan-600 w-12 h-12 flex items-center justify-center rounded-xl text-xl shadow-inner border border-cyan-300/20 group-hover:scale-110 transition">
                    👥
                </span>
            </div>

            <h2
                class="mt-5 text-3xl font-black bg-clip-text text-transparent bg-gradient-to-r from-cyan-600 to-blue-500 drop-shadow-sm">
                {{ $pasiens }}
            </h2>
        </div>

        <!-- Card 2 -->
        <div
            class="p-5 rounded-2xl shadow-[0_8px_30px_rgba(34,197,94,0.08)] border border-green-200/30 bg-gradient-to-br from-white/70 to-green-50/60 backdrop-blur-xl hover:shadow-[0_12px_40px_rgba(34,197,94,0.22)] transition-all duration-300 cursor-pointer group">

            <div class="flex justify-between items-center">
                <p class="text-gray-600 text-sm font-medium group-hover:text-green-700 transition">
                    Konsultasi Aktif
                </p>
                <span
                    class="bg-gradient-to-tr from-green-100 to-green-200 text-green-600 w-12 h-12 flex items-center justify-center rounded-xl text-xl shadow-inner border border-green-300/20 group-hover:scale-110 transition">
                    💬
                </span>
            </div>

            <h2
                class="mt-5 text-3xl font-black bg-clip-text text-transparent bg-gradient-to-r from-green-600 to-emerald-500 drop-shadow-sm">
                {{ $message_users_aktif }}
            </h2>
        </div>

        <!-- Card 3 -->
        <div
            class="p-5 rounded-2xl shadow-[0_8px_30px_rgba(239,68,68,0.08)] border border-red-200/30 bg-gradient-to-br from-white/70 to-red-50/60 backdrop-blur-xl hover:shadow-[0_12px_40px_rgba(239,68,68,0.22)] transition-all duration-300 cursor-pointer group">

            <div class="flex justify-between items-center">
                <p class="text-gray-600 text-sm font-medium group-hover:text-red-700 transition">
                    Resep Dibuat
                </p>
                <span
                    class="bg-gradient-to-tr from-red-100 to-red-200 text-red-600 w-12 h-12 flex items-center justify-center rounded-xl text-xl shadow-inner border border-red-300/20 group-hover:scale-110 transition">
                    💊
                </span>
            </div>

            <h2
                class="mt-5 text-3xl font-black bg-clip-text text-transparent bg-gradient-to-r from-red-600 to-rose-500 drop-shadow-sm">
                {{ $resep_dibuats }}
            </h2>
        </div>

    </div>


    <!-- Jadwal Konsultasi ala Halodoc -->
    <div class="mt-10 bg-white rounded-2xl shadow-sm border border-gray-100 p-6">

        <div class="flex items-center justify-between mb-4">
            <h3 class="text-xl font-bold text-gray-900 flex items-center gap-2">📌 Jadwal Konsultasi Hari Ini</h3>
            <button
                class="px-4 py-2 bg-blue-500 hover:bg-blue-600 text-white rounded-xl text-sm font-medium transition-all">
                + Tambah Jadwal
            </button>
        </div>

        <table class="w-full text-left">
            <thead>
                <tr class="border-b text-gray-500 text-sm">
                    <th class="py-3">Pasien</th>
                    <th class="py-3">Keluhan</th>
                    <th class="py-3">Waktu</th>
                    <th class="py-3 text-center">Aksi</th>
                </tr>
            </thead>

            <tbody class="text-gray-700 font-medium text-sm">

                <tr class="border-b hover:bg-gray-50 transition">
                    <td class="py-4 flex items-center gap-3">
                        <img src="https://i.pravatar.cc/40" class="w-10 h-10 rounded-xl">
                        Andi Saputra
                    </td>
                    <td class="py-4">Demam & Batuk</td>
                    <td class="py-4 font-semibold">09:00</td>
                    <td class="py-4 text-center">
                        <button
                            class="px-3 py-1 bg-blue-500 hover:bg-blue-600 text-white rounded-lg text-xs transition-all">
                            Periksa
                        </button>
                    </td>
                </tr>

                <tr class="border-b hover:bg-gray-50 transition">
                    <td class="py-4 flex items-center gap-3">
                        <img src="https://i.pravatar.cc/41" class="w-10 h-10 rounded-xl">
                        Siti Rahma
                    </td>
                    <td class="py-4">Migrain</td>
                    <td class="py-4 font-semibold">11:00</td>
                    <td class="py-4 text-center">
                        <button class="px-3 py-1 bg-blue-500 hover:bg-blue-600 text-white rounded-lg text-xs">
                            Periksa
                        </button>
                    </td>
                </tr>

                <tr class="hover:bg-gray-50 transition">
                    <td class="py-4 flex items-center gap-3">
                        <img src="https://i.pravatar.cc/42" class="w-10 h-10 rounded-xl">
                        Rudi Hartono
                    </td>
                    <td class="py-4">Sesak Nafas</td>
                    <td class="py-4 font-semibold">14:30</td>
                    <td class="py-4 text-center">
                        <button class="px-3 py-1 bg-blue-500 hover:bg-blue-600 text-white rounded-lg text-xs">
                            Periksa
                        </button>
                    </td>
                </tr>

            </tbody>
        </table>
    </div>

</x-app-layout-dokter>