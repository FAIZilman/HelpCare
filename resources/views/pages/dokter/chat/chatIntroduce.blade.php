<x-app-layout-dokter title="MediTech | Chat User">
    <div class="w-full">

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
            <div class="flex flex-row justify-between bg-gray-50 h-96">
                <!-- chat list -->
                <div class="flex flex-col w-2/5 border-r-2">

                    <div class="border-b-2 py-4 px-2">
                        <input type="text" placeholder="search chatting"
                            class="py-2 px-2 border-2 border-gray-200 rounded-2xl w-full" />
                    </div>
                    <div class=" overflow-y-auto">
                        <!-- search compt -->
                        <!-- end search compt -->
                        <!-- user list -->
                        @php
                        $colors = ['bg-red-500/20', 'bg-blue-500/20', 'bg-pink-500/20', 'bg-teal-500/20',
                        'bg-red-500/20', 'bg-orange-500/20'];
                        @endphp
                        @foreach ($users as $user)
                        @php
                        $random = $colors[array_rand($colors)];
                        $initial = strtoupper(substr($user->name, 0, 2));
                        @endphp
                        <a href="{{ route('dokter.chatting', ['userId' => $user->id]) }}">
                            <div
                                class="flex flex-row py-4 px-2 items-center hover:border-l-4 hover:border-blue-400 transition-all">
                                <div class="w-1/4">
                                    <div wire:ignore>
                                        <div
                                            class="relative inline-flex items-center justify-center w-10 h-10 overflow-hidden rounded-full {{ $random }} border border-gray-70">
                                            <span class="font-medium text-body">{{ $initial }}</span>
                                        </div>
                                    </div>
                                </div>
                                <div class="w-full">
                                    <div class="text-lg font-semibold">{{ $user->name }}</div>
                                    <span class="text-gray-500">{{ $user->email }}</span>
                                </div>
                            </div>
                        </a>
                        @endforeach

                        <!-- end user list -->
                    </div>
                </div>

                {{-- @livewire() --}}
                <div class="px-5 w-full overflow-y-auto ">
                    <div id="chat-container" class="w-full">
                        <div class="w-full ">
                            <div class="flex-grow flex items-center justify-center p-6 overflow-y-auto ">

                                <div
                                    class="text-center max-w-sm p-6 bg-white rounded-xl shadow-md border border-gray-200">
                                    <svg class="w-16 h-16 mx-auto mb-4 text-indigo-400" fill="none"
                                        stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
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

                                    <p class="text-sm text-indigo-500 font-medium">
                                        Mulai Chat Dengan Pilih Dokter nya
                                    </p>
                                </div>

                            </div>
                        </div>
                    </div>

                    {{-- <div class="flex flex-col mt-5">
                        @foreach ($messages as $message)
                        @if($message->sender->id !== auth()->user()->id)
                        <div class="flex justify-start mb-4">
                            <img src="https://source.unsplash.com/vpOeXr5wmR4/600x600"
                                class="object-cover h-8 w-8 rounded-full" alt="" />
                            <div
                                class="ml-2 py-3 px-4 bg-gray-400 rounded-br-3xl rounded-tr-3xl rounded-tl-xl text-white">
                                {{ $message->message }}
                            </div>
                        </div>
                        @else
                        <div class="flex justify-end mb-4">
                            <div
                                class="ml-2 py-3 px-4 bg-blue-400 rounded-br-3xl rounded-tr-3xl rounded-tl-xl text-white">
                                {{ $message->message }}
                            </div>
                            <img src="https://source.unsplash.com/vpOeXr5wmR4/600x600"
                                class="object-cover h-8 w-8 rounded-full" alt="" />
                        </div>
                        @endif
                        @endforeach

                    </div> --}}

                    {{-- <form wire:submit.prevent="sendMessage"> --}}
                        {{-- <input class="w-full bg-gray-300 py-5 px-3 rounded-xl" wire:model="message" type="text"
                            --}} {{-- placeholder="type your message here..." /> --}}
                        {{-- </form> --}}
                </div>
            </div>
        </div>

    </div>
</x-app-layout-dokter>