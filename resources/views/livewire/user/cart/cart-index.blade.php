<div>
    @if (count($cartItems) > 0)

    <div x-data="checkboxes(
        {items: {{ $cartItems->map(fn($i) => [
            'id' => $i->id,
            'name' => $i->obat->nama_obat
        ])->values()->toJson() }}}
    )">
        <div>

            <div class="bg-white shadow-sm sticky top-0 z-10 hidden md:block">
                <div class="container mx-auto max-w-7xl px-4 py-4">
                    <h1 class="text-xl font-semibold text-gray-800">Keranjang Saya</h1>
                </div>
            </div>

            <div class="container mx-auto max-w-7xl px-0 md:px-4 py-4">

                <div class="bg-blue-100 border-l-4 border-blue-500 text-blue-700 p-4 mb-4 mx-4 md:mx-0" role="alert">
                    <p class="font-bold">Info:</p>
                    <p class="text-sm">Produk pre-order akan dikirim terpisah dari produk ready stock.</p>
                </div>

                <div class="grid grid-cols-1 gap-4">
                    @php
                    $total = 0;
                    @endphp
                    @foreach ($cartItems as $cartItem)
                    @php
                    $total += $cartItem->obat->harga_obat * $cartItem->jumlah_obat;
                    @endphp
                    <div class="bg-white border border-gray-100 shadow-sm rounded-xl mb-4">
                        <div class="flex p-4 gap-4">

                            <!-- Checkbox -->
                            <input type="checkbox" value="{{$cartItem->id}}" x-model="selected"
                                class="h-5 w-5 mt-2 text-blue-600 border-gray-300 rounded focus:ring-blue-500">

                            <!-- Product Image -->
                            <img fetchpriority="high" src="{{ asset('storage/'.$cartItem->obat->path_obat) }}"
                                alt="{{ $cartItem->obat->nama_obat }}"
                                class="h-20 w-20 rounded-lg object-cover border border-gray-200">

                            <!-- Detail -->
                            <div class="flex flex-col flex-grow gap-3">

                                <!-- Product Name -->
                                <div>
                                    <p class="text-sm font-semibold text-gray-900 leading-tight">
                                        {{ $cartItem->obat->nama_obat }}
                                    </p>
                                    <p class="text-xs text-gray-500 mt-1">
                                        Varian: Merah • Size M
                                    </p>
                                </div>

                                <!-- Price + Counter + Remove -->
                                <div class="flex items-start justify-between mt-1">

                                    <!-- Price -->
                                    <div>
                                        <p class="text-sm text-gray-400 line-through">
                                            Rp 150.000
                                        </p>
                                        <p class="text-lg font-bold text-blue-600">
                                            Rp {{ Number::format($cartItem->obat->harga_obat, locale:'id') }}
                                        </p>
                                    </div>

                                    <!-- Right Section: Counter + Delete -->
                                    <div class="flex flex-col items-end gap-2">

                                        <!-- Counter -->
                                        <div class="flex items-center border border-gray-300 rounded-lg overflow-hidden shadow-sm"
                                            x-data="counter({ 
                            max : {{ $cartItem->obat->stok_obat }}, 
                            count: {{ $cartItem->jumlah_obat }} 
                        })">

                                            <!-- Minus -->
                                            <button type="button" @click="decrement"
                                                class="px-3 h-10 flex items-center justify-center hover:bg-gray-100 transition">
                                                <svg class="w-4 h-4 text-gray-600" fill="none" stroke="currentColor"
                                                    viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-width="2" d="M5 12h14" />
                                                </svg>
                                            </button>

                                            <!-- Input -->
                                            <input type="text" x-model="count" @input="validate" min="1"
                                                max="{{ $cartItem->obat->stok_obat }}"
                                                class="w-12 text-center text-sm border-x border-gray-200 outline-none h-10 bg-gray-50">

                                            <input type="hidden" name="jumlah_obat" x-model="count">

                                            <!-- Plus -->
                                            <button type="button" @click="increment"
                                                class="px-3 h-10 flex items-center justify-center hover:bg-gray-100 transition">
                                                <svg class="w-4 h-4 text-gray-600" fill="none" stroke="currentColor"
                                                    viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-width="2" d="M5 12h14m-7 7V5" />
                                                </svg>
                                            </button>
                                        </div>
                                        <div class="flex justify-between w-full items-center">

                                            <p class="text-xs text-gray-500">
                                                Stok: {{ $cartItem->obat->stok_obat }}
                                            </p>

                                            <!-- Delete Icon -->
                                            <button wire:click.="removeCartItem({{ $cartItem->id }})"
                                                class="text-gray-400 hover:text-red-500 transition p-2 rounded-full hover:bg-red-50">
                                                <svg class="w-5 h-5" fill="none" stroke="currentColor"
                                                    viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                        stroke-width="2"
                                                        d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                                </svg>
                                            </button>
                                        </div>


                                    </div>

                                </div>

                            </div>

                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>

        <div class="fixed bottom-0 left-0 w-full bg-white border-t border-gray-200 shadow-xl z-20">
            <div class="container mx-auto max-w-7xl flex items-center justify-between h-16 px-4">

                <div class="flex items-center space-x-4">
                    <input type="checkbox" x-ref="master" :checked="allSelected" @click="toggleAll()"
                        class="h-5 w-5 rounded border-gray-300 text-blue-500 focus:ring-blue-500 checked:bg-blue-500">
                    <span class="text-sm font-medium text-gray-800 hidden md:inline">Pilih Semua (<span
                            x-text="selected.length"></span> / <span x-text="items.length"></span>)</span>

                    <button class="text-gray-500 hover:text-red-500 text-sm font-medium flex items-center">
                        <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                            xmlns="http://www.w3.org/2000/svg">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16">
                            </path>
                        </svg>
                        Hapus
                    </button>
                </div>

                <div class="flex items-center space-x-4">
                    <div class="text-right">
                        <p class="text-sm text-gray-600">Total (<span x-text="items.length"></span>) Produk:</p>
                        <p class="text-xl font-bold text-blue-500">Rp {{ Number::format($total, locale:'id') }}</p>
                    </div>

                    <button
                        class="bg-blue-500 text-white font-semibold py-3 px-8 rounded-sm shadow-md hover:bg-blue-600 transition duration-150">
                        Checkout
                    </button>
                </div>
            </div>
        </div>

        <!-- Script Alpine -->
        <script>
            function checkboxes({ items }) {
    return {
        items: items,    // data dari database
        selected: [],    // array id terpilih

        // reactive — jika semua checkbox terpilih
        get allSelected() {
            return this.selected.length === this.items.length && this.items.length > 0;
        },

        toggleAll() {
            if (this.allSelected) {
                this.selected = [];
            } else {
                this.selected = this.items.map(i => i.id);
            }
        },

        init() {
            this.$watch('selected', (value) => {
                const m = this.$refs.master;
                if (!m) return;
                m.indeterminate = (value.length > 0 && value.length < this.items.length);
            });
        }
    }
}
        </script>



        <script>
            function counter({max, count}){
                return {
                    count: count,
                    max: max,
                    increment () {
                        if(this.count < this.max) this.count++
                    },
                    decrement(){
                        if(this.count > 1){
                            this.count--
                        }
                    },
                     validate() {
          let value = Number(this.count);

            // Jika bukan angka → reset ke 1
            if (isNaN(value)) {
                this.count = 1;
                return;
            }

            // BATASI LANGSUNG
            if (value < 1) this.count = 1;
            if (value > this.max) this.count = this.max;
        }
                }

            }
        </script>
    </div>
    @else
    <div class="text-2xl font-bold text-center">
        Data Cart Tidak Ada
    </div>
    @endif

</div>