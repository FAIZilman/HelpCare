@props(['idObat'])
<div>
    <label for="quantity-input" class="block mb-2.5 text-sm font-medium text-heading">Pilih
        Jumlah:</label>
    <div class="relative flex items-center max-w-[9rem] shadow-xs rounded-base">
        <button type="button" id="decrement-button" wire:click="decrement" data-input-counter-decrement="quantity-input"
            class="text-body bg-neutral-secondary-medium box-border border border-default-medium hover:bg-neutral-tertiary-medium hover:text-heading focus:ring-4 focus:ring-neutral-tertiary font-medium leading-5 rounded-s-base text-sm px-3 focus:outline-none h-10">
            <svg class="w-4 h-4 text-heading" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24"
                height="24" fill="none" viewBox="0 0 24 24">
                <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M5 12h14" />
            </svg>
        </button>
        <input type="number" wire:model.live="count"
            class="border border-slate-300 outline-none ring-0 h-10 placeholder:text-heading text-center w-full py-2.5 placeholder:text-body focus:outline-none focus:ring-0" />
        <button type="button" wire:click="increment"
            class="text-body bg-neutral-secondary-medium box-border border border-default-medium hover:bg-neutral-tertiary-medium hover:text-heading focus:ring-4 focus:ring-neutral-tertiary font-medium leading-5 rounded-e-base text-sm px-3 focus:outline-none h-10">
            <svg class="w-4 h-4 text-heading" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24"
                height="24" fill="none" viewBox="0 0 24 24">
                <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M5 12h14m-7 7V5" />
            </svg>
        </button>
    </div>
    <p id="helper-text-explanation" class="mt-2.5 text-sm text-body shrink-0">
        Stok Tersedia {{ $stok_obat }}</p>
</div>