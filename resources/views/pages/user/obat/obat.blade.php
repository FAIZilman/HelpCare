<x-app-layout-user title="Obat | HelpCare">
    <x-navbar-layout>
        <x-slot:logoDekstop>
            <img fetchpriority="high" src="./../../img/logo/logo.webp" alt="" class="w-40 md:w-48 lg:w-52 ">
        </x-slot:logoDekstop>
        <x-slot:imgBanner>
            <img src="data/download-app-banner.webp" alt="">
        </x-slot:imgBanner>
    </x-navbar-layout>

    <div class="mx-20">
        @livewire('user.obat.obat-user')
    </div>

    <x-footer-user-layout>
        <x-slot:imgLogo>
            <img src="./../../img/logo/logo.webp" alt="" class="w-[200px]">
        </x-slot:imgLogo>
    </x-footer-user-layout>
</x-app-layout-user>