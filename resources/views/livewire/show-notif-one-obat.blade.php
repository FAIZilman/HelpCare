<div>
    <div>

        <div wire:key="" x-data="{ show: false, obat: {
        } }" x-show="show" x-on:show-resep-one-obat.window="
    obat = $event.detail;
    show = true;
    setTimeout(() => show = false, 8000);
" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 translate-y-2"
            x-transition:enter-end="opacity-100 translate-y-0" x-transition:leave="transition ease-in duration-400"
            x-transition:leave-start="opacity-100 translate-y-0" x-transition:leave-end="opacity-0 -translate-y-2"
            class="animate-slide-in fixed bottom-6 right-6 w-full max-w-sm bg-gray-800 rounded-lg shadow-xl pointer-events-auto ring-1 ring-white ring-opacity-10 z-50"
            role="alert">
            <div class="p-4">
                <div class="flex items-start">

                    <div class="flex-shrink-0 mr-3 text-amber-400">
                        <svg class="h-6 w-6" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                            stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                        </svg>
                    </div>

                    <div class="ml-1 flex-1">
                        <h3 class="text-lg font-bold text-amber-400 mb-1">
                            Obat
                            <span x-text="obat.nama_obat ?? ''"></span>
                        </h3>
                        <p class="text-sm text-gray-300">
                            Stok Obat : <span x-text="obat.stok_obat ?? ''"></span>
                        </p>

                        <ul class="mt-2 text-xs text-gray-400 space-y-1">
                            <li>
                                <span class="font-semibold">Status Obat : Menipis</span>
                            </li>
                            <li>
                                <span class="font-semibold">Harga: <span
                                        x-text="obat.harga_obat.toLocaleString('id-ID') ?? ''"></span></span>
                            </li>
                        </ul>

                        <div class="mt-4 flex space-x-3">
                            <button @click="pesanSekarang()"
                                class="inline-flex items-center px-3 py-2 border border-transparent text-sm font-medium rounded-md shadow-sm text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 dark:focus:ring-offset-gray-800">
                                Tambah Obat
                            </button>
                            <a :href="`{{ route('admin.resepObat.show', ['id' => '_ID_']) }}`.replace('_ID_', obat.id)"
                                class="inline-flex items-center px-3 py-2 border border-gray-600 text-sm font-medium rounded-md text-gray-300 hover:bg-gray-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-gray-500 dark:focus:ring-offset-gray-800">
                                Lihat Detail
                            </a>
                        </div>

                    </div>

                    <div class="ml-4 flex-shrink-0 -mt-1 -mr-1">
                        <button @click="show = false"
                            class="inline-flex p-1 rounded-md text-gray-400 hover:text-white hover:bg-gray-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 dark:focus:ring-offset-gray-800">
                            <span class="sr-only">Tutup Notifikasi</span>
                            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M6 18L18 6M6 6l12 12" />
                            </svg>
                        </button>
                    </div>
                </div>
                <div class="absolute bottom-0 left-0 h-1 bg-yellow-500 progress-bar"></div>
            </div>
        </div>
    </div>
    <style>
        @keyframes slideIn {
            from {
                opacity: 0;
                transform: translateX(20px);
            }

            to {
                opacity: 1;
                transform: translateX(0);
            }
        }

        .animate-slide-in {
            animation: slideIn 0.4s ease-out;
        }

        /* ANIMASI PROGRESS BAR */
        .progress-bar {
            animation: runProgress 8s linear forwards;
        }

        @keyframes runProgress {
            from {
                width: 100%;
            }

            to {
                width: 0%;
            }
        }
    </style>
    <script>
        document.addEventListener('DOMContentLoaded', function () {

        if (!window.Echo) {
            console.error("Echo belum siap!");
        }

        window.Echo.channel('obat-channel')
            .listen('ObatCreated', (data) => {
                // console.log("Obat diterima:", data);
                if (data.obat.stok_obat <= 20) {
                    window.dispatchEvent(new CustomEvent('show-resep-one-obat', {
                        detail: data.obat
                    }));
                }
            });
       });
    </script>
</div>