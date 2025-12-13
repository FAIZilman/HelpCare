@props(['title'])
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>{{ $title ?? 'MediTech | Layanan Kesehatan' }}</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="icon" type="image/png" href="./img/icon/icon.webp">
    <link rel="icon" type="image/png" href="./../../img/icon/icon.webp">

    {{--
    <link rel="preload" href="img/logo/logo.webp" as="image"> --}}
    {{--
    <link rel="preload" href="img/user/doctor.webp" as="image"> --}}
    <script type="text/javascript" src="https://app.sandbox.midtrans.com/snap/snap.js"
        data-client-key="{{ env('MIDTRANS_CLIENT_KEY') }}"></script>


    <link
        href="https://fonts.googleapis.com/css2?family=Inter:ital,opsz,wght@0,14..32,100..900;1,14..32,100..900&display=swap"
        rel="stylesheet">
    <style>
        /* Hilangkan scrollbar di semua browser */
        .hide-scrollbar::-webkit-scrollbar {
            display: none;
            /* Chrome, Safari, Opera */
        }

        .hide-scrollbar {
            -ms-overflow-style: none;
            /* IE dan Edge */
            scrollbar-width: none;
            /* Firefox */
        }
    </style>

    <!-- Styles / Scripts -->
    {{-- @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot'))) --}}
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles
</head>

<body class="inter overflow-x-hidden">


    <div class="mt-32">
        {{ $slot }}
    </div>



    <script>
        // togle menu
    // const menu = document.getElementById('menu');
    // const drop = document.getElementById('drop');
    // menu.addEventListener('click', () => {
    //     drop.classList.toggle('hidden');
    // })



    // gamti gambar
    // const slider = document.getElementById("slider");
    // const slides = slider.children;
    // const total = slides.length;

    // let index = 0;

    // function nextSlide() {
    //     index = (index + 1) % total;
    //     slider.style.transform = `translateX(-${index * 100}%)`;
    // }

    // setInterval(nextSlide, 3000);

    function sliderObat() {
    return {
        images: ["1", "2", "3", "4", "5", "6"],
        container: null,

        init() {
            this.container = this.$refs.container;
        },

        scrollLeft() {
            this.container.scrollBy({
                left: -this.container.offsetWidth / 2, // scroll setengah container
                behavior: 'smooth'
            });
        },

        scrollRight() {
            this.container.scrollBy({
                left: this.container.offsetWidth / 2,
                behavior: 'smooth'
            });
        }
    }
}

    function slider() {
    return {
        intervalid: null,
        current: 0,
        slideWidth: 0,
        images: [
            "data/68537_5-6-2025_22-32-9.webp",
            "data/649009_16-4-2025_15-23-55.webp",
            "data/68537_5-6-2025_22-32-9.webp",
            "data/649009_16-4-2025_15-23-55.webp",
            "data/68537_5-6-2025_22-32-9.webp",
            "data/649009_16-4-2025_15-23-55.webp",
            "data/68537_5-6-2025_22-32-9.webp",
            "data/649009_16-4-2025_15-23-55.webp"
        ],

        init(){
            this.start()
        },

        start() {
            // Ambil width slide asli setelah render
            this.$nextTick(() => {
                const firstSlide = document.querySelector("#slider img");
                this.slideWidth = firstSlide.offsetWidth + 228; // 128 = gap-32
            });

            if(this.intervalid) {
                clearInterval(this.intervalid)
            }

            // Auto-slide setiap 2.5 detik
            this.intervalid = setInterval(() => {
                this.current = (this.current + 1) % this.images.length;
            }, 2500);
        },
           next() {
            this.current = (this.current + 1) % this.images.length;
            // clearInterval(this.intervalid);
        },
        
        prev() {
            this.current = (this.current - 1 + this.images.length) % this.images.length;
            // clearInterval(this.intervalid);
        },
    }
}
    </script>
    @livewireScripts
</body>

</html>