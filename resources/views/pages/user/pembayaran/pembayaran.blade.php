<x-app-layout-user title="Halaman Penbayaran HelpCare">

    <x-navbar-layout>
        <x-slot:logoDekstop>
            <img fetchpriority="high" src="img/logo/logo.webp" alt="" class="w-40 md:w-48 lg:w-52 ">
        </x-slot:logoDekstop>
        <x-slot:imgBanner>
            <img src="data/download-app-banner.webp" alt="">
        </x-slot:imgBanner>
    </x-navbar-layout>

    {{-- @dd($items); --}}
    @livewire('user.pembayaran.pembayaran', ['id' => $id, 'items' => $items])

    <x-footer-user-layout>
        <x-slot:imgLogo>
            <img src="./../../img/logo/logo.webp" alt="" class="w-[200px]">
        </x-slot:imgLogo>
    </x-footer-user-layout>
    <script>
        function paymentSummary({ subtotal, shipping }) {
        return {
            subtotal: subtotal,
            shipping: shipping,
            method: 'regular',

            updateShipping(value) {
                this.method = value;
                this.shipping = value === 'regular' ? 15000 : 25000;
            },

            get total() {
                return this.subtotal + this.shipping;
            }
        }
    }

    </script>


</x-app-layout-user>