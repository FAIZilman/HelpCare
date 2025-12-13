<div x-data="{ open: false }" @click.outside="open = false" class="relative ml-3">
    <button @click="open = !open" type="button"
        class="p-1 rounded-full text-gray-400 dark:text-gray-300 hover:text-gray-500 dark:hover:text-white focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 dark:focus:ring-offset-gray-800"
        aria-expanded="false" aria-haspopup="true">
        <span class="sr-only">Lihat notifikasi</span>
        <svg class="h-6 w-6" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9" />
        </svg>
        <span
            class="absolute top-0 right-0 inline-flex items-center justify-center px-2 py-1 text-xs font-bold leading-none text-red-100 transform translate-x-1/2 -translate-y-1/2 bg-red-600 rounded-full">
            {{ count($combines) }}
        </span>
    </button>

    <div>

        <div x-show="open" x-transition:enter="transition ease-out duration-100"
            x-transition:enter-start="transform opacity-0 scale-95"
            x-transition:enter-end="transform opacity-100 scale-100" x-transition:leave="transition ease-in duration-75"
            x-transition:leave-start="transform opacity-100 scale-100"
            x-transition:leave-end="transform opacity-0 scale-95"
            class="origin-top-right absolute right-0 mt-2 w-80 rounded-md shadow-lg py-1 dark:bg-gray-700 ring-1 ring-opacity-5 ring-white dark:ring-opacity-10 focus:outline-none z-50 overflow-y-auto h-48"
            role="menu" aria-orientation="vertical" aria-labelledby="user-menu">
            <div class="px-4 py-2 text-sm font-semibold text-gray-200 border-b border-gray-600">
                Notifikasi ({{ count($combines) }} Baru)
            </div>

            @foreach ($combines as $combine)

            @if ($combine->nama_obat)
            <a href="{{ route('admin.obat.show', ['id' => $combine->id]) }}"
                class="block px-4 py-3 border-b border-gray-600 text-sm  text-gray-200  hover:bg-gray-600 bg-indigo-50 dark:bg-gray-600/50">
                @if ($combine->nama_obat)
                <p class="font-medium text-blue-500">
                    Obat {{ $combine->nama_obat }} <span class="bg-yellow-500/20 text-yellow-200 p-0.5"> menipis,</span>
                    tersisa <span>{{
                        $combine->stok_obat }}</span>
                </p>
                @else
                <p class="font-medium text-blue-400">
                    Resep Obat {{ $combine->medicine_name }},
                    <div class="flex gap-x-3 items-center">
                        status :
                        @if ($combine->status == 'pending')
                        <x-mycomp.alert-info message="pending" textColor="text-yellow-200" bgColor="bg-yellow-500/30" />
                        @endif
                    </div>
                </p>
                @endif
                {{-- @dd($combine); --}}
                <p class="text-xs text-gray-400 mt-1">2 seconds ago</p>
            </a>
            @else
            <a href="{{ route('admin.resepObat.show', ['id' => $combine->id]) }}"
                class="block px-4 py-3 border-b border-gray-600 text-sm  text-gray-200  hover:bg-gray-600 bg-indigo-50 dark:bg-gray-600/50">
                @if ($combine->nama_obat)
                <p class="font-medium text-blue-500">
                    Obat {{ $combine->nama_obat }} <span class="bg-yellow-500/20 text-yellow-200 p-0.5"> menipis,</span>
                    tersisa <span class="text-red-500">{{
                        $combine->stok_obat }}</span>
                </p>
                @else
                <p class="font-medium text-blue-400">
                    Resep Obat {{ $combine->medicine_name }},
                    <div class="flex gap-x-3 items-center">
                        status :
                        @if ($combine->status == 'pending')
                        <x-mycomp.alert-info message="pending" textColor="text-yellow-200" bgColor="bg-yellow-500/30" />
                        @endif
                    </div>
                </p>
                @endif
                <p class="text-xs text-gray-400 mt-1">{{ $combine->created_at->diffForHumans() }}</p>
            </a>
            @endif
            @endforeach


            <div class="border-t border-gray-600">
                <a href="{{ route('admin.allNotifications') }}"
                    class="block px-4 py-2 text-sm text-indigo-400 hover:bg-gray-600 text-center">
                    Lihat Semua
                </a>
            </div>
        </div>
    </div>

</div>