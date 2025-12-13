<x-app-layout-user>
    <x-navbar-layout>
        <x-slot:logoDekstop>
            <img fetchpriority="high" src="./../../img/logo/logo.webp" alt="" class="w-40 md:w-48 lg:w-52 ">
        </x-slot:logoDekstop>
        <x-slot:imgBanner>
            <img src="data/download-app-banner.webp" alt="">
        </x-slot:imgBanner>
    </x-navbar-layout>



    <!-- This is an example component -->
    <div class="container mx-auto shadow-lg rounded-lg">
        <!-- headaer -->
        <div class="px-5 py-5 flex justify-between items-center bg-white border-b-2">
            <div class="font-semibold text-2xl">GoingChat</div>

            <div
                class="h-12 w-12 p-2 bg-yellow-500 rounded-full text-white font-semibold flex items-center justify-center">
                RA
            </div>
        </div>
        <!-- end header -->
        <!-- Chatting -->
        <div class="flex flex-row justify-between bg-white">
            <!-- chat list -->
            <div class="flex flex-col w-2/5 border-r-2 overflow-y-auto">
                <!-- search compt -->
                <div class="border-b-2 py-4 px-2">
                    <input type="text" placeholder="search chatting"
                        class="py-2 px-2 border-2 border-gray-200 rounded-2xl w-full" />
                </div>
                <!-- end search compt -->
                <!-- user list -->
                @foreach ($users as $user)
                <a href="{{ route('chatting', ['id' => $user->id]) }}"
                    class="flex flex-row py-4 px-2 items-center hover:border-l-4 hover:border-blue-400 relative transition-all">
                    <div class="w-1/4">
                        {{-- <img src="https://source.unsplash.com/L2cxSuKWbpo/600x600"
                            class="object-cover h-12 w-12 rounded-full" alt="" /> --}}
                        <div
                            class="inline-flex items-center justify-center w-10 h-10 rounded-full bg-sky-200/40 font-medium border border-blue-500 text-blue-600">
                            {{ getInitials($user->name) }}
                        </div>
                    </div>
                    <div class="w-full">
                        <div class="text-lg font-semibold">{{ $user->name }}</div>
                        {{-- <span class="text-gray-500">Lusi : Thanks Everyone</span> --}}
                    </div>
                    <span
                        class="{{ $user->unread_messages_count > 0 ? 'absolute top-0 right-0 bg-red-600 rounded-full w-8 h-8 flex justify-center items-center' : ''}}">
                        {{ $user->unread_messages_count > 0 ? $user->unread_messages_count : null}}
                    </span>
                </a>
                @endforeach
                <!-- end user list -->
            </div>
            <div class="flex-grow flex items-center justify-center p-6 overflow-y-auto bg-gray-50">

                <div class="text-center max-w-sm p-6 bg-white rounded-xl shadow-md border border-gray-200">
                    <svg class="w-16 h-16 mx-auto mb-4 text-blue-400" fill="none" stroke="currentColor"
                        viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                            d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 4v-4z">
                        </path>
                    </svg>

                    <h3 class="text-xl font-bold text-gray-800 mb-2">Mulai Percakapan Baru</h3>

                    <p class="text-gray-500 mb-4">
                        Belum ada pesan dalam riwayat obrolan ini. Kirimkan pesan pertama Anda untuk
                        memulai
                        chat.
                    </p>

                    <p class="text-sm text-blue-500 font-medium">
                        Mulai Chat Dengan Pilih Dokter nya
                    </p>
                </div>

            </div>
            <!-- end chat list -->
            <!-- message -->
            {{-- @livewire() --}}
        </div>
    </div>

    <x-footer-user-layout>
        <x-slot:imgLogo>
            <img src="./../../img/logo/logo.webp" alt="" class="w-[200px]">
        </x-slot:imgLogo>
    </x-footer-user-layout>

</x-app-layout-user>