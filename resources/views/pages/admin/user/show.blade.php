<x-app-layout title="Halaman Detail Obat">
    <x-slot:navigation>
        {{-- @include('layouts.navigation') --}}
        <x-navigation-layout>
            <img fetchpriority="high" src="./../../../img/logo/logo.webp" alt="" class="w-32 md:w-32 lg:w-36">
        </x-navigation-layout>
    </x-slot:navigation>
    <x-mycomp.breadcrumbs>
        <li>
            <div class="flex items-center space-x-1.5">
                <a href="{{ route('admin.obat') }}"
                    class="inline-flex items-center text-sm font-medium text-body hover:text-fg-brand">
                    <svg class="w-3.5 h-3.5 rtl:rotate-180 text-body me-1.5" aria-hidden="true"
                        xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" viewBox="0 0 24 24">
                        <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="m9 5 7 7-7 7" />
                    </svg>
                    <span class="inline-flex items-center text-sm font-medium text-body-subtle">Obat</span>
                </a>
            </div>
        </li>
        <li aria-current="page">
            <div class="flex items-center space-x-1.5">
                <svg class="w-3.5 h-3.5 rtl:rotate-180 text-body" aria-hidden="true" xmlns="http://www.w3.org/2000/svg"
                    width="24" height="24" fill="none" viewBox="0 0 24 24">
                    <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="m9 5 7 7-7 7" />
                </svg>
                <span class="inline-flex items-center text-sm font-medium text-body-subtle">Edit</span>
            </div>
        </li>
    </x-mycomp.breadcrumbs>

    <x-mycomp.heading3>Halaman Detail User</x-mycomp.heading3>

    {{-- <div --}} {{--
        class="overflow-x-hidden w-full md:inset-0 h-[calc(100%-1rem)] max-h-full grid grid-cols-1 lg:grid-cols-2 gap-6">
        --}}
        <!-- Modal content -->
        {{-- <div class="relative bg-[#28282a] border border-[#505050] rounded-base shadow-sm p-4 md:p-6 text-white">
            --}}
            <!-- Modal header -->
            {{-- <div class="flex items-start justify-between mb-4 md:mb-5 ">
                <div>
                    <h6 class="text-lg font-semibold text-heading">Show Data</h6>
                </div>
            </div>
            <div>
                <div class="space-y-3">
                    <div class="mt-2">
                    </div>
                </div>
            </div>
            </form> --}}
            {{--
        </div> --}}
        <div class="min-h-screen ">

            <div class="max-w-5xl mx-auto">

                {{-- <h2 class="text-3xl font-extrabold text-gray-100 mb-6">Detail Akun Pengguna: Joko Developer</h2>
                --}}

                <header class="bg-[#303032] p-6 rounded-xl shadow-xl flex items-center mb-8">
                    <div class="relative w-20 h-20 rounded-full border-4 border-blue-500 overflow-hidden mr-6">
                        <div class="w-full h-full bg-gray-600 flex items-center justify-center text-3xl text-gray-200">
                            {{ $initial }}
                        </div>
                    </div>
                    <div>
                        <h1 class="text-2xl font-bold text-gray-100">{{ $user->name }}</h1>
                        <p class="text-lg text-yellow-400 mt-1">Status Akun: Aktif</p>
                        <span
                            class="inline-block bg-blue-600 text-white text-sm px-3 py-1 rounded-full mt-2 font-medium">
                            Role Saat Ini: {{ $user->role }}
                        </span>
                    </div>
                </header>


                <div class="mb-4 bg-[#303032] p-6 rounded-xl shadow-xl">
                    <h4 class="text-base font-semibold text-gray-300">Riwayat Login</h4>
                    <p class="text-xs text-gray-500">Lihat 3 aktivitas login terakhir.</p>
                    <ul class="mt-2 text-xs space-y-1">
                        <li class="text-gray-400">09 Des, 05:58 | IP: 192.168.1.10 (Sukses)</li>
                        <li class="text-gray-400">08 Des, 14:30 | IP: 10.0.0.5 (Sukses)</li>
                        <li class="text-gray-400 text-yellow-500">07 Des, 09:15 | IP: 203.0.113.1 (Gagal -
                            Password Salah)</li>
                    </ul>
                </div>

                <main class="grid grid-cols-1 lg:grid-cols-3 gap-8 mb-8">

                    <section class="lg:col-span-2 bg-[#303032] p-6 rounded-xl shadow-lg">
                        <h3 class="text-xl font-semibold text-gray-100 border-b border-gray-700 pb-3 mb-4">ℹ️ Data
                            Pengguna</h3>

                        <div class="space-y-4 text-sm">
                            <div class="flex">
                                <dt class="w-1/3 text-gray-400">Name Pengguna</dt>
                                <dd class="w-2/3 text-gray-300 font-code">{{ $user->name }}</dd>
                            </div>
                            <div class="flex">
                                <dt class="w-1/3 text-gray-400">Email</dt>
                                <dd class="w-2/3 text-gray-300">{{ $user->email }}</dd>
                            </div>
                            <div class="flex">
                                <dt class="w-1/3 text-gray-400">Telepon</dt>
                                <dd class="w-2/3 text-gray-300">+62 812 XXXX 5678</dd>
                            </div>
                            <div class="flex">
                                <dt class="w-1/3 text-gray-400">Terakhir Login</dt>
                                <dd class="w-2/3 text-gray-300">09 Desember 2025, 05:58 WIB</dd>
                            </div>
                            <div class="flex">
                                <dt class="w-1/3 text-gray-400">Bergabung Sejak</dt>
                                <dd class="w-2/3 text-gray-300">{{ $user->created_at->diffForHumans() }}</dd>
                            </div>

                        </div>
                    </section>

                    <section
                        class="lg:col-span-1 bg-[#303032] p-6 rounded-xl shadow-lg h-fit border-l-4 border-blue-600">
                        <h3 class="text-xl font-semibold text-blue-400 border-b border-gray-700 pb-3 mb-4">🔑 Kontrol
                            Admin</h3>

                        <div class="space-y-3">

                            <x-mycomp.select-role-user wire:model.live="role" label="Role User" error="role" />
                            <div class="mb-4">
                                <button
                                    class="w-full bg-slate-100 hover:bg-slate-200 text-gray-800 font-medium py-2 rounded-lg transition duration-200">
                                    Ubah Role
                                </button>
                            </div>
                            <div class="mb-6">
                                <label class="block text-sm font-medium text-gray-300 mb-2">Status Akun</label>
                                <button
                                    class="w-full bg-red-700 hover:bg-red-800 text-white font-medium py-2 rounded-lg transition duration-200">
                                    🚨 Nonaktifkan Akun
                                </button>
                            </div>
                        </div>
            </div>
        </div>



        </section>
        </main>

    </div>
    </div>
    {{--
    </div> --}}




</x-app-layout>