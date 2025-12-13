<aside x-data="{ openProfile: false }" wire:ignore id="top-bar-sidebar"
    :class="{ 'translate-x-0': openSidebar, '-translate-x-full': !openSidebar }"
    class="fixed top-3 left-0 z-[40] w-64 h-full transition-transform -translate-x-full sm:translate-x-0 bg-[#18181a] text-white duration-200"
    aria-label="Sidebar">
    <div
        class=" h-full px-4 py-5 overflow-y-auto bg-neutral-primary-soft border-e border-[#404042] border-default flex flex-col justify-between">
        <ul class="space-y-2 font-medium ">
            <li class="">
                <a href="#"
                    class=" flex items-center px-2 py-1.5 text-body rounded-base hover:bg-neutral-tertiary hover:text-fg-brand group">
                    <svg class="w-5 h-5 transition duration-75 group-hover:text-fg-brand" aria-hidden="true"
                        xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" viewBox="0 0 24 24">
                        <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M10 6.025A7.5 7.5 0 1 0 17.975 14H10V6.025Z" />
                        <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M13.5 3c-.169 0-.334.014-.5.025V11h7.975c.011-.166.025-.331.025-.5A7.5 7.5 0 0 0 13.5 3Z" />
                    </svg>
                    <span class="ms-3">Dashboard</span>
                </a>
            </li>
            <li class=" hover:bg-[#28282a] px-3 py-2 rounded-md transition-all">
                <a href="{{ route('dashboard') }}"
                    class="hover:ml-1 transition-all  flex items-center  text-body rounded-base hover:bg-neutral-tertiary hover:text-fg-brand group">
                    <svg class="w-5 h-5 transition duration-75 group-hover:text-fg-brand" aria-hidden="true"
                        xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" viewBox="0 0 24 24">
                        <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M10 6.025A7.5 7.5 0 1 0 17.975 14H10V6.025Z" />
                        <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M13.5 3c-.169 0-.334.014-.5.025V11h7.975c.011-.166.025-.331.025-.5A7.5 7.5 0 0 0 13.5 3Z" />
                    </svg>
                    <span class="flex-1 ms-3 whitespace-nowrap">Dashboard</span>
                </a>
            </li>
            <li class=" hover:bg-[#28282a] px-3 py-2 rounded-md transition-all">
                <a href="{{ route('admin.user') }}"
                    class="hover:ml-1 transition-all  flex items-center  text-body rounded-base hover:bg-neutral-tertiary hover:text-fg-brand group">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                        stroke="currentColor" class="size-6">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M15.75 6a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0ZM4.501 20.118a7.5 7.5 0 0 1 14.998 0A17.933 17.933 0 0 1 12 21.75c-2.676 0-5.216-.584-7.499-1.632Z" />
                    </svg>

                    <span class="flex-1 ms-3 whitespace-nowrap">User</span>
                    {{-- <span
                        class="bg-neutral-secondary-medium border border-default-medium text-heading text-xs font-medium px-1.5 py-0.5 rounded-sm">Pro</span>
                    --}}
                </a>
            </li>
            {{-- <li class=" hover:bg-[#28282a] px-3 py-2 rounded-md transition-all">
                <a href="{{ route('admin.dokter') }}"
                    class="hover:ml-1 transition-all  flex items-center  text-body rounded-base hover:bg-neutral-tertiary hover:text-fg-brand group">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                        stroke="currentColor" class="size-6">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M15.75 6a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0ZM4.501 20.118a7.5 7.5 0 0 1 14.998 0A17.933 17.933 0 0 1 12 21.75c-2.676 0-5.216-.584-7.499-1.632Z" />
                    </svg>

                    <span class="flex-1 ms-3 whitespace-nowrap">Dokter</span>
                </a>
            </li> --}}
            <li class=" hover:bg-[#28282a] px-3 py-2 rounded-md transition-all">
                <a href="{{ route('admin.obat') }}"
                    class="hover:ml-1 transition-all  flex items-center  text-body rounded-base hover:bg-neutral-tertiary hover:text-fg-brand group">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none"
                        stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                        class="lucide lucide-pill-icon lucide-pill">
                        <path d="m10.5 20.5 10-10a4.95 4.95 0 1 0-7-7l-10 10a4.95 4.95 0 1 0 7 7Z" />
                        <path d="m8.5 8.5 7 7" />
                    </svg>
                    <span class="flex-1 ms-3 whitespace-nowrap">Obat</span>
                </a>
            </li>
            <li class=" hover:bg-[#28282a] px-3 py-2 rounded-md transition-all">
                <a href="{{ route('admin.resepObat') }}"
                    class="hover:ml-1 transition-all  flex items-center  text-body rounded-base hover:bg-neutral-tertiary hover:text-fg-brand group">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none"
                        stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                        class="lucide lucide-file-pen-icon lucide-file-pen">
                        <path
                            d="M12.659 22H18a2 2 0 0 0 2-2V8a2.4 2.4 0 0 0-.706-1.706l-3.588-3.588A2.4 2.4 0 0 0 14 2H6a2 2 0 0 0-2 2v9.34" />
                        <path d="M14 2v5a1 1 0 0 0 1 1h5" />
                        <path
                            d="M10.378 12.622a1 1 0 0 1 3 3.003L8.36 20.637a2 2 0 0 1-.854.506l-2.867.837a.5.5 0 0 1-.62-.62l.836-2.869a2 2 0 0 1 .506-.853z" />
                    </svg>
                    <span class="flex-1 ms-3 whitespace-nowrap">Resep Obat</span>
                </a>
            </li>
            {{-- <li class=" hover:bg-[#28282a] px-3 py-2 rounded-md transition-all">
                <a href="{{ route('admin.requestResepObat') }}"
                    class="hover:ml-1 transition-all  flex items-center  text-body rounded-base hover:bg-neutral-tertiary hover:text-fg-brand group">
                    <svg class="shrink-0 w-5 h-5 transition duration-75 group-hover:text-fg-brand" aria-hidden="true"
                        xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" viewBox="0 0 24 24">
                        <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M15 5v14M9 5v14M4 5h16a1 1 0 0 1 1 1v12a1 1 0 0 1-1 1H4a1 1 0 0 1-1-1V6a1 1 0 0 1 1-1Z" />
                    </svg>
                    <span class="flex-1 ms-3 whitespace-nowrap">Permintaan Resep Obat</span>
                </a>
            </li> --}}
        </ul>
        <div class="p-3 border-t border-gray-700 flex items-center space-x-3 cursor-pointer"
            @click="openProfile = !openProfile">
            <img class="w-10 h-10 rounded-full border-2 border-gray-600" src="https://i.pravatar.cc/100"
                alt="Profile Picture">
            <div>
                <p class="font-semibold text-white">{{ auth()->user()->name }}</p>
                <p class="text-sm text-gray-400">Admin</p>
            </div>
        </div>

        {{-- Modal Logout --}}
        <div x-show="openProfile" @click.outside="openProfile = false" x-transition.opacity wire:ignore
            class="absolute left-48 bottom-16 w-48 bg-[#202022] border border-gray-700 rounded-lg shadow-lg py-2 z-50">
            <a href="#" class="block px-4 py-2 text-sm text-gray-200 hover:bg-[#2a2a2c] rounded transition-all">
                Settings
            </a>

            <a href="/profile" class="block px-4 py-2 text-sm text-gray-200 hover:bg-[#2a2a2c] rounded transition-all">
                Profile
            </a>

            <a href="{{ route('logout.allUser') }}" class="w-full h-full inline-flex">
                <div class="w-full text-left px-4 py-2 text-sm text-red-400 hover:bg-red-500/20 rounded transition-all">
                    Logout
                </div>
            </a>
        </div>
    </div>

</aside>