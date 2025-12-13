<form wire:submit.prevent="bayar" method="post">
    @csrf

    @php
    $subTotal = 0;
    foreach ($items as $item) {
    $subTotal += $item->harga_obat * $qty;
    }
    @endphp
    <div class="container mx-auto p-4 sm:p-6 lg:p-8" x-data="paymentSummary({
        subtotal: {{ $subTotal }},
        shipping: 15000
    })" x-init="
        $watch('total', value => {
            $wire.set('total', value);
        })
    ">
        <h1 class="text-3xl font-bold text-gray-800 mb-6">Proses Pembayaran</h1>

        <div class="flex flex-col lg:flex-row gap-8">

            {{-- @livewire('user.pembayaran.pembayaran') --}}
            <div class="lg:w-2/3">

                <div class="bg-white p-6 rounded-lg shadow-md mb-6">
                    <h2 class="text-xl font-semibold text-gray-800 mb-4 border-b pb-2">📦 Alamat Pengiriman</h2>
                    {{-- <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label for="nama" class="block text-sm font-medium text-gray-700 mb-1">Nama
                                Lengkap</label>
                            <input type="text" id="nama"
                                class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500"
                                placeholder="Masukkan nama Anda">
                        </div>
                        <div>
                            <label for="email" class="block text-sm font-medium text-gray-700 mb-1">Email</label>
                            <input type="email" id="email"
                                class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500"
                                placeholder="Masukkan email Anda">
                        </div>
                    </div> --}}
                    <div class="mt-4">
                        <x-mycomp.dokter.textarea label="Alamat Lengkap" wire:model="alamat" error="alamat"
                            placeholder="Jalan, Nomor Rumah, RT/RW, Kelurahan">
                        </x-mycomp.dokter.textarea>
                    </div>
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mt-4">
                        <div>
                            <label for="provinsi" class="block text-sm font-medium text-gray-700 mb-1">Provinsi</label>
                            <select id="provinsi" wire:model="provinsi"
                                class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500">
                                <option>Pilih Provinsi...</option>
                                <option>Sultra</option>
                                <option>Sulbar</option>
                            </select>
                            @error('provinsi')
                            <p class="mt-2.5 text-xs text-red-500">{{ $message }}</p>
                            @enderror
                        </div>
                        <div>
                            <label for="kota"
                                class="block text-sm font-medium text-gray-700 mb-1">Kota/Kabupaten</label>
                            <select id="kota" wire:model="kota"
                                class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500">
                                <option>Pilih Kota...</option>
                                <option>Kendari</option>
                                <option>Bau - Bau</option>
                            </select>
                            @error('kota')
                            <p class="mt-2.5 text-xs text-red-500">{{ $message }}</p>
                            @enderror
                        </div>
                        <div>
                            <label for="kodepos" class="block text-sm font-medium text-gray-700 mb-1">Kode
                                Pos</label>
                            <input type="text" id="kodepos" wire:model="kodepos"
                                class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500"
                                placeholder="Kode Pos">
                            @error('kodepos')
                            <p class="mt-2.5 text-xs text-red-500">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>
                </div>

                <div class="bg-white p-6 rounded-xl shadow-shopee border border-gray-100">
                    <div class="flex items-center text-xl font-bold text-gray-800 mb-4 border-b border-dashed pb-3">
                        <span class="text-primary mr-2 text-2xl font-extrabold">2</span> Pilihan Pengiriman
                    </div>
                    <div class="space-y-3">
                        <label
                            class="flex items-center space-x-4 p-4 border-2 border-primary bg-primary-light rounded-lg cursor-pointer transition duration-150">
                            <input type="radio" name="shipping-method" value="regular" wire:model="pengiriman" checked
                                @change="updateShipping('regular')"
                                class="form-radio text-primary h-5 w-5 border-primary">
                            <div class="flex-1">
                                <span class="text-lg font-bold text-gray-900">Reguler</span>
                                <p class="text-sm text-gray-600">Estimasi Tiba: 3-5 Hari</p>
                            </div>
                            <span class="text-lg font-bold text-primary">Rp 15.000</span>
                        </label>
                        <label
                            class="flex items-center space-x-4 p-4 border border-gray-200 rounded-lg cursor-pointer hover:bg-gray-50 transition duration-150">
                            <input type="radio" name="shipping-method" wire:model="pengiriman" value="express"
                                @change="updateShipping('express')"
                                class="form-radio text-primary h-5 w-5 border-gray-300">
                            <div class="flex-1">
                                <span class="text-lg font-medium text-gray-800">Ekspres</span>
                                <p class="text-sm text-gray-500">Estimasi Tiba: 1-2 Hari</p>
                            </div>
                            <span class="text-lg font-medium text-gray-800">Rp 25.000</span>
                        </label>
                    </div>
                </div>
                {{--
                <div class="bg-white p-6 rounded-lg shadow-md">
                    <h2 class="text-xl font-semibold text-gray-800 mb-4 border-b pb-2">💳 Metode Pembayaran</h2>
                    <div class="space-y-4">
                        <label
                            class="flex items-center space-x-3 p-3 border border-gray-200 rounded-lg cursor-pointer hover:bg-indigo-50 transition duration-150">
                            <input type="radio" name="payment-method" value="bank" checked
                                class="form-radio text-indigo-600 h-4 w-4">
                            <span class="text-gray-700 font-medium">Transfer Bank (BCA/Mandiri)</span>
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 ml-auto text-gray-400" fill="none"
                                viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M3 10h18M7 15h1m4 0h1m-9 5h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                            </svg>
                        </label>
                        <label
                            class="flex items-center space-x-3 p-3 border border-gray-200 rounded-lg cursor-pointer hover:bg-indigo-50 transition duration-150">
                            <input type="radio" name="payment-method" value="ewallet"
                                class="form-radio text-indigo-600 h-4 w-4">
                            <span class="text-gray-700 font-medium">E-Wallet (GoPay/OVO)</span>
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 ml-auto text-gray-400" fill="none"
                                viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8a1 1 0 00-1 1v2a1 1 0 001 1h4a1 1 0 001-1v-2a1 1 0 00-1-1h-4z" />
                            </svg>
                        </label>
                        <label
                            class="flex items-center space-x-3 p-3 border border-gray-200 rounded-lg cursor-pointer hover:bg-indigo-50 transition duration-150">
                            <input type="radio" name="payment-method" value="card"
                                class="form-radio text-indigo-600 h-4 w-4">
                            <span class="text-gray-700 font-medium">Kartu Kredit/Debit</span>
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 ml-auto text-gray-400" fill="none"
                                viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M3 10h18M7 15h1m4 0h1m-9 5h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                            </svg>
                        </label>
                    </div>
                </div> --}}

            </div>



            <div class="lg:w-1/3">
                <div class="bg-white p-6 rounded-lg shadow-md sticky top-28">
                    <h2 class="text-xl font-semibold text-gray-800 mb-4 border-b pb-2">📋 Ringkasan Pesanan</h2>

                    <div class="space-y-3 mb-4">
                        @foreach ($items as $item)
                        <div class="flex justify-between items-center text-sm">
                            <span class="text-gray-600">{{ $item->nama_obat }} (x{{
                                $qty
                                }})</span>
                            <span class="font-medium text-gray-800">Rp {{
                                Number::format($item->harga_obat,
                                locale:
                                'id') }}</span>
                        </div>
                        @endforeach
                        {{-- <div class="flex justify-between items-center text-sm">
                            <span class="text-gray-600">Celana Jeans Slim Fit (x1)</span>
                            <span class="font-medium text-gray-800">Rp 300.000</span>
                        </div> --}}
                    </div>

                    <div class="border-t pt-4 space-y-2">
                        <div class="flex justify-between text-sm text-gray-700">
                            <span>Subtotal</span>
                            <span class="font-medium">Rp {{ Number::format($subTotal, locale:'id') }}</span>
                        </div>
                        <div class="flex justify-between text-sm text-gray-700">
                            <span>Biaya Pengiriman</span>
                            <span class="font-medium">Rp <span x-text="shipping.toLocaleString()"></span></span>
                        </div>
                        {{-- <div class="flex justify-between text-sm text-green-600">
                            <span>Diskon Kode PROMO10</span>
                            <span class="font-medium">-Rp 45.000</span>
                        </div> --}}
                    </div>

                    <div class="border-t border-dashed mt-4 pt-4 flex justify-between items-center">
                        <span class="text-lg font-semibold text-gray-800">Total Pembayaran</span>
                        <span class="text-xl font-bold text-blue-600">Rp <span
                                x-text="total.toLocaleString()"></span></span>
                    </div>

                    <button wire:click.prevent="bayar" id="pay-button"
                        class="w-full mt-6 text-white py-3 rounded-lg font-semibold bg-blue-600 hover:bg-blue-700 transition duration-200 flex justify-center items-center">
                        <svg wire:loading wire:target="bayar" aria-hidden="true"
                            class="w-6 h-6 text-slate-400 animate-spin fill-blue-900 me-2" viewBox="0 0 100 101"
                            fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path
                                d="M100 50.5908C100 78.2051 77.6142 100.591 50 100.591C22.3858 100.591 0 78.2051 0 50.5908C0 22.9766 22.3858 0.59082 50 0.59082C77.6142 0.59082 100 22.9766 100 50.5908ZM9.08144 50.5908C9.08144 73.1895 27.4013 91.5094 50 91.5094C72.5987 91.5094 90.9186 73.1895 90.9186 50.5908C90.9186 27.9921 72.5987 9.67226 50 9.67226C27.4013 9.67226 9.08144 27.9921 9.08144 50.5908Z"
                                fill="currentColor" />
                            <path
                                d="M93.9676 39.0409C96.393 38.4038 97.8624 35.9116 97.0079 33.5539C95.2932 28.8227 92.871 24.3692 89.8167 20.348C85.8452 15.1192 80.8826 10.7238 75.2124 7.41289C69.5422 4.10194 63.2754 1.94025 56.7698 1.05124C51.7666 0.367541 46.6976 0.446843 41.7345 1.27873C39.2613 1.69328 37.813 4.19778 38.4501 6.62326C39.0873 9.04874 41.5694 10.4717 44.0505 10.1071C47.8511 9.54855 51.7191 9.52689 55.5402 10.0491C60.8642 10.7766 65.9928 12.5457 70.6331 15.2552C75.2735 17.9648 79.3347 21.5619 82.5849 25.841C84.9175 28.9121 86.7997 32.2913 88.1811 35.8758C89.083 38.2158 91.5421 39.6781 93.9676 39.0409Z"
                                fill="currentFill" />
                        </svg>
                        Lakukan Pembayaran
                    </button>

                    <p class="text-xs text-center text-gray-500 mt-3">Dengan mengklik "Lakukan Pembayaran", Anda
                        menyetujui Syarat & Ketentuan kami.</p>
                </div>
                <div x-effect="$wire.set('total', total)"></div>
            </div>

        </div>
    </div>

</form>
<script>
    //     Livewire.on('snapPayment', (data) => {
//     snap.pay(data.token, {
//         onSuccess: function(result) {
//             console.log('Pembayaran sukses:', result);
//         },
//         onPending: function(result) {
//             console.log('Menunggu pembayaran:', result);
//         },
//         onError: function(result) {
//             console.error('Error pembayaran:', result);
//         }
//     });
// });

 document.addEventListener('livewire:init', () => {
        Livewire.on('midtrans:token', (data) => {
            snap.pay(data.token, {
                onSuccess: function(result){
                    Livewire.dispatch('payment-success', { result});
                },
                onPending: function(result){
                    Livewire.dispatch('payment-pending', { result});
                },
                onError: function(result){
                    Livewire.dispatch('payment-error', { result});
                }
            });
        });
    });
</script>