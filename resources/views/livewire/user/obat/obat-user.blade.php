<div>
    <form wire:submit.prevent="search" class="relative" x-data="{openCategory : false}">
        <div class="flex shadow-xs rounded-base -space-x-0.5">
            <label for="search" class="block mb-2.5 text-sm font-medium text-heading sr-only ">Your
                Email</label>
            <button type="button" @click="openCategory = !openCategory"
                class="inline-flex items-center shrink-0 z-10 text-body bg-neutral-secondary-medium box-border border border-default-medium hover:bg-neutral-tertiary-medium hover:text-heading focus:ring-4 focus:ring-neutral-tertiary font-medium leading-5 rounded-s-base text-sm px-4 py-2.5 focus:outline-none">
                <svg class="w-4 h-4 me-1.5" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                    fill="none" viewBox="0 0 24 24">
                    <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M9.143 4H4.857A.857.857 0 0 0 4 4.857v4.286c0 .473.384.857.857.857h4.286A.857.857 0 0 0 10 9.143V4.857A.857.857 0 0 0 9.143 4Zm10 0h-4.286a.857.857 0 0 0-.857.857v4.286c0 .473.384.857.857.857h4.286A.857.857 0 0 0 20 9.143V4.857A.857.857 0 0 0 19.143 4Zm-10 10H4.857a.857.857 0 0 0-.857.857v4.286c0 .473.384.857.857.857h4.286a.857.857 0 0 0 .857-.857v-4.286A.857.857 0 0 0 9.143 14Zm10 0h-4.286a.857.857 0 0 0-.857.857v4.286c0 .473.384.857.857.857h4.286a.857.857 0 0 0 .857-.857v-4.286a.857.857 0 0 0-.857-.857Z" />
                </svg>
                Category
                <svg class="w-4 h-4 ms-1.5" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                    fill="none" viewBox="0 0 24 24">
                    <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="m19 9-7 7-7-7" />
                </svg>
            </button>
            <div x-show="openCategory" x-transition
                class="absolute top-full z-10 bg-neutral-primary-medium border border-default-medium rounded-base shadow-lg w-44">
                <ul class="p-2 text-sm text-body font-medium" aria-labelledby="dropdown-button">
                    @foreach ($kategoriobats as $kategoriobat)
                    <li>
                        <a href="" class="block p-2 hover:bg-neutral-tertiary-medium hover:text-heading rounded-md">{{
                            $kategoriobat->nama_kategori }}</a>
                    </li>
                    @endforeach
                </ul>
            </div>
            <input wire:model.debounce.300ms="query" type="search" id="search" id="input-group-1"
                class="px-3 py-2.5 bg-neutral-secondary-medium border border-default-medium text-heading text-sm focus:ring-brand focus:border-brand block w-full placeholder:text-body"
                placeholder="Search for products">
            <button type="button"
                class="inline-flex items-center text-white  bg-blue-500 hover:bg-blue-600 box-border border border-transparent focus:ring-4 focus:ring-brand-medium shadow-xs font-medium leading-5 rounded-e-base text-sm px-4 py-2.5 focus:outline-none transition-all">
                <svg class="w-4 h-4 me-1.5" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                    fill="none" viewBox="0 0 24 24">
                    <path stroke="currentColor" stroke-linecap="round" stroke-width="2"
                        d="m21 21-3.5-3.5M17 10a7 7 0 1 1-14 0 7 7 0 0 1 14 0Z" />
                </svg>
                Search
            </button>
        </div>
    </form>

    <div class="grid md:grid-cols-3 lg:grid-cols-4 mt-10 gap-y-8 gap-x-4">
        @foreach ($obats as $obat)
        <a href="{{ route('obat.detail', ['slug' => $obat->slug]) }}"
            class="w-full flex flex-col bg-white border border-gray-200 rounded-xl shadow-md hover:shadow-lg transition-all duration-300 transform hover:-translate-y-1 group">

            <div class="relative w-full h-40 flex items-center justify-center bg-gray-50 border-b border-gray-100 p-2">
                <img src="{{ asset('storage/'.$obat->path_obat) }}" alt="{{ $obat->nama_obat }}"
                    class="w-auto max-w-[130px] max-h-[150px] object-contain transition-transform duration-300 group-hover:scale-105">
            </div>

            <div class="p-4 flex flex-col flex-grow justify-between">

                <p class="text-base font-semibold text-gray-800 line-clamp-2 mb-1 leading-tight min-h-[40px]">
                    {{ $obat->nama_obat }}
                </p>

                <div class="mt-2">
                    <p class="text-xs text-gray-500 font-medium uppercase tracking-wider">Per Strip</p>
                    <p class="text-xl font-extrabold text-blue-600 mt-0.5">
                        Rp {{ Number::format($obat->harga_obat, locale:'id') }}
                    </p>
                </div>

            </div>

            <div class="px-4 pb-4 pt-1">
                <button type="button"
                    class="w-full bg-blue-500 text-white font-bold py-2 rounded-lg hover:bg-blue-600 transition duration-150 focus:outline-none focus:ring-4 focus:ring-blue-300">
                    Cek Detail
                </button>
            </div>

        </a>
        @endforeach
    </div>


</div>