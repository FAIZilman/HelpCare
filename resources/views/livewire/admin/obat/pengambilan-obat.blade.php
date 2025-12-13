<div x-data="drugModal()" x-init="init()" class="flex justify-center">

    <button @click="isModalOpen = true"
        class="px-4 py-2.5 border border-[#18181a] text-white text-sm font-semibold rounded-xl shadow-lg hover:bg-[#272729] transition-all transform hover:scale-105">
        Ambil Obat
    </button>

    <div x-show="isModalOpen" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0"
        x-transition:enter-end="opacity-100" x-transition:leave="transition ease-in duration-200"
        x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0"
        class="fixed inset-0 z-50 bg-gray-900 bg-opacity-75 flex items-center justify-center overflow-y-auto "
        style="display: none;">

        <div @click.outside="isModalOpen = false" x-transition:enter="transition ease-out duration-300 transform"
            x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
            x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100"
            x-transition:leave="transition ease-in duration-200 transform"
            x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100"
            x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
            class="w-full max-w-lg bg-white rounded-2xl shadow-2xl p-6 relative space-y-6 max-h-[90vh] overflow-y-auto">

            <div class="flex justify-between items-start border-b pb-4 ">
                <h3 class="text-2xl font-extrabold text-gray-900">
                    Form Pengambilan Obat
                </h3>
                <button @click="isModalOpen = false" class="text-gray-400 hover:text-gray-600 transition">
                    <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
            <div>
                <label for="modal-drug-select" class="block text-sm font-medium text-gray-700 mb-1">Pilih
                    Nama Obat:</label>
                <select id="modal-drug-select" x-model="selectedDrug" @change="updateDetails()"
                    class="block w-full py-3 px-4 border-2 border-gray-300 text-black rounded-xl focus:ring-blue-500 focus:border-blue-500 transition shadow-sm">
                    <template x-for="drug in availableDrugs" :key="drug.name">
                        <option :value="drug.name" x-text="drug.name"></option>
                    </template>
                </select>
            </div>

            <div x-show="Object.keys(currentDetails).length > 0" x-cloak class="space-y-5">

                <div class="p-4 rounded-xl border-2 border-blue-200 bg-blue-50 space-y-3">
                    <p class="font-bold text-lg text-blue-500 border-b border-blue-200 pb-2">Detail
                        Obat: <span x-text="currentDetails.name"></span></p>

                    <div class="grid grid-cols-2 gap-4">

                        <div class="space-y-1">
                            <p class="font-semibold text-gray-600 text-xs uppercase">Stok Obat</p>
                            <p class="text-3xl font-extrabold"
                                :class="{'text-red-600': currentDetails.stock <= 10, 'text-green-600': currentDetails.stock > 10}"
                                x-text="currentDetails.stock + ' unit'"></p>
                        </div>

                        <div class="space-y-1">
                            <p class="font-semibold text-gray-600 text-xs uppercase">Harga Satuan</p>
                            <p class="text-2xl font-extrabold text-blue-600">
                                Rp <span x-text="currentDetails.price.toLocaleString('id-ID')"></span>
                            </p>
                        </div>
                    </div>

                    <div class="border-t border-blue-200 pt-3 mt-3">
                        <p class="font-semibold text-gray-600 text-sm mb-1">Deskripsi Obat:</p>
                        <p class="italic text-gray-500 text-sm" x-text="currentDetails.description"></p>
                    </div>
                </div>

                <div class="space-y-2">
                    <label for="modal-units-input" class="block text-sm font-medium text-gray-700">Jumlah
                        Unit Diambil:</label>

                    <div class="flex items-center space-x-3">
                        <input type="number" id="modal-units-input" x-model.number="unitsToTake" wire:model.live="stok"
                            min="1" :max="currentDetails.stock" @input="validateInput()"
                            class="text-black w-24 py-3 px-2 border-2 border-blue-400 rounded-xl text-xl text-center font-bold focus:ring-blue-500 focus:border-blue-500 shadow-inner"
                            :disabled="currentDetails.stock === 0">

                        <div class="flex-1 p-3 rounded-xl border border-green-400 bg-green-50">
                            <p class="text-xs font-semibold text-green-800 uppercase">Total Biaya</p>
                            <p class="text-2xl font-extrabold text-green-900">
                                Rp <span x-text="(unitsToTake * currentDetails.price).toLocaleString('id-ID')"></span>
                            </p>
                        </div>
                    </div>

                    <p x-show="unitsToTake > currentDetails.stock"
                        class="text-sm font-medium text-red-600 flex items-center mt-1">
                        <svg class="w-4 h-4 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                        </svg>
                        Jumlah melebihi stok tersedia.
                    </p>
                </div>

                <button @click="confirmTakeDrug(); $wire.updateStok(currentDetails.id)"
                    :disabled="currentDetails.stock === 0 || unitsToTake < 1 || unitsToTake > currentDetails.stock"
                    class="w-full mt-6 py-3 border border-transparent text-lg font-extrabold rounded-xl shadow-md transition duration-200 flex items-center justify-center gap-x-2"
                    :class="{
                            'bg-blue-600 text-white hover:bg-blue-700': currentDetails.stock > 0 && unitsToTake >= 1 && unitsToTake <= currentDetails.stock,
                            'bg-gray-300 text-gray-600 cursor-not-allowed': currentDetails.stock === 0 || unitsToTake < 1 || unitsToTake > currentDetails.stock
                        }">
                    <div wire:loading class="flex items-center justify-center">
                        <div class="w-6 h-6 border-4 border-gray-300 border-t-transparent rounded-full animate-spin">
                        </div>
                    </div>

                    <span x-text="getButtonText()"></span>
                </button>

            </div>

        </div>
    </div>
    <script>
        function drugModal() {
            return {
                isModalOpen: false, 
                availableDrugs: @js($obats),
                
                selectedDrug: '',
                currentDetails: {},
                unitsToTake: 1, 

                updateDetails() {
                    const foundDrug = this.availableDrugs.find(drug => drug.name === this.selectedDrug);
                    if (foundDrug) {
                        this.currentDetails = foundDrug;
                        this.unitsToTake = foundDrug.stock > 0 ? 1 : 0; 
                    }
                },

                validateInput() {
                    if (this.unitsToTake < 1) {
                        this.unitsToTake = 1;
                    } 
                },

                confirmTakeDrug() {

                    const remainingStock = this.currentDetails.stock - this.unitsToTake;
                    
                    const drugIndex = this.availableDrugs.findIndex(drug => drug.name === this.currentDetails.name);
                    if (drugIndex > -1) {
                        this.availableDrugs[drugIndex].stock = remainingStock;
                        this.currentDetails.stock = remainingStock;
                    }
                    
                    this.isModalOpen = false; // Tutup Modal setelah sukses
                },
                
                getButtonText() {
                    if (this.currentDetails.stock === 0) return '❌ STOK OBAT HABIS';
                    if (this.unitsToTake < 1) return 'MASUKKAN JUMLAH PENGAMBILAN';
                    if (this.unitsToTake > this.currentDetails.stock) return `JUMLAH MELEBIHI STOK (${this.currentDetails.stock} UNIT)`;
                    return 'KONFIRMASI PENGAMBILAN';
                },

                init() {
                    this.selectedDrug = this.availableDrugs.length > 0 ? this.availableDrugs[0].name : '';
                    this.updateDetails();
                }
            }
        }
    </script>
</div>