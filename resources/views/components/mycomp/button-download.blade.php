<div class="relative group" {{ $attributes }}>
    <button id="dropdown-button" @click="openModalTambah = !openModalTambah" type="button"
        class="inline-flex items-center shrink-0 text-body bg-[#303032] box-border hover:bg-neutral-tertiary-medium hover:text-heading font-medium leading-5 rounded-s-base text-sm px-2.5 py-2 outline-none ring-0 border border-[#404042] rounded-md">
        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"
            class="size-6">
            <path stroke-linecap="round" stroke-linejoin="round"
                d="M3 16.5v2.25A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75V16.5M16.5 12 12 16.5m0 0L7.5 12m4.5 4.5V3" />
        </svg>
    </button>
    <div class="absolute left-1/2 -translate-x-1/2 -top-12
                opacity-0 group-hover:opacity-100
                transition-all duration-200
                bg-[#18181a] border border-[#3f3f47] text-white text-xs px-3.5 py-2 rounded shadow-lg
                pointer-events-none text-nowrap">
        Download Data
        <!-- Panah -->
        <div class="absolute left-1/2 top-full -translate-x-1/2 
                    border-8 border-transparent border-t-gray-900"></div>
    </div>
</div>