<!-- Desktop Navbar -->
<nav class="navbar-desktop hidden lg:block fixed w-full top-0 z-50 bg-transparent transition-all duration-300 navbar-default" id="navbar">
    <div class="container mx-auto px-4">
        <div class="flex items-center justify-between py-2">

            <!-- Logo (tanpa hover) -->
            <a href="{{ route('home') }}"
                class="brand-link flex items-center gap-2 px-4 py-2 rounded-2xl font-bold text-dynamic
                        transition-all duration-[450ms] ease-in-out {{ request()->routeIs('home') ? 'text-white' : '' }}">
                <img src="{{ asset('assets/transparent-logoaj.png') }}" alt="Akademi Juara" class="w-10 h-10 object-contain">
                Akademi Juara
            </a>

            <!-- Menu -->
            <ul class="flex space-x-8">
                <li>
                    <a href="{{ route('home') }}"
                        class="nav-link px-4 py-2 rounded-2xl transition-all duration-[450ms] ease-in-out font-medium
                                {{ request()->routeIs('home')
                                    ? 'bg-primary text-white font-bold'
                                    : 'text-dynamic hover:bg-primary hover:text-white hover:scale-105' }}">
                        Home
                    </a>
                </li>
                <li>
                    <a href="{{ route('about') }}"
                        class="nav-link px-4 py-2 rounded-2xl transition-all duration-[450ms] ease-in-out font-medium
                                {{ request()->routeIs('about')
                                    ? 'bg-primary text-white font-bold'
                                    : 'text-dynamic hover:bg-primary hover:text-white hover:scale-105' }}">
                        About Us
                    </a>
                </li>
                <li>
                    <a href="{{ route('classes') }}"
                        class="nav-link px-4 py-2 rounded-2xl transition-all duration-[450ms] ease-in-out font-medium
                                {{ request()->routeIs('classes')
                                    ? 'bg-primary text-white font-bold'
                                    : 'text-dynamic hover:bg-primary hover:text-white hover:scale-105' }}">
                        Classes
                    </a>
                </li>
                <li>
                    <a href="{{ route('community') }}"
                        class="nav-link px-4 py-2 rounded-2xl transition-all duration-[450ms] ease-in-out font-medium
                                {{ request()->routeIs('community')
                                    ? 'bg-primary text-white font-bold'
                                    : 'text-dynamic hover:bg-primary hover:text-white hover:scale-105' }}">
                        Community
                    </a>
                </li>
        </div>
    </div>
</nav>






<!-- Mobile Navbar -->
<nav class="lg:hidden fixed w-full top-0 z-50 bg-transparent" id="mobile-navbar">
    <div class="container mx-auto px-3 sm:px-4">
        <div class="flex items-center justify-between py-2 sm:py-2">
            <button
                class="text-white p-1 hover:scale-110 transition-transform duration-300"
                onclick="toggleMobileMenu()"
                id="mobile-menu-btn"
            >
                <svg class="w-5 h-5 sm:w-6 sm:h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
                </svg>
            </button>

            <a href="{{ route('home') }}" class="flex items-center text-white text-sm sm:text-base font-bold">
                <img src="{{ asset('assets/transparent-logoaj.png') }}" alt="Akademi Juara" class="w-6 h-6 sm:w-7 sm:h-7 mr-1 sm:mr-2 object-contain">
                <span class="hidden min-[400px]:inline">AKADEMI JUARA</span>
                <span class="min-[400px]:hidden">AJ</span>
            </a>
        </div>
    </div>
</nav>

<!-- Mobile Menu Overlay -->
<div class="lg:hidden fixed inset-0 bg-gray-900 bg-opacity-95 z-40 transform -translate-x-full transition-transform duration-300" id="mobile-menu">
    <div class="flex flex-col h-full">
        <div class="flex items-center justify-between p-4 border-b border-gray-700">
            <h5 class="text-white text-lg font-bold">Menu</h5>
            <button
                class="text-white hover:scale-110 transition-transform duration-300"
                onclick="toggleMobileMenu()"
            >
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                </svg>
            </button>
        </div>

        <div class="flex-1 p-4">
            <ul class="space-y-4">
                <li>
                    <a href="{{ route('home') }}" class="block text-white py-3 px-4 rounded-lg hover:bg-primary transition-colors duration-300 {{ request()->routeIs('home') ? 'bg-primary font-bold' : '' }}">
                        Home
                    </a>
                </li>
                <li>
                    <a href="{{ route('about') }}" class="block text-white py-3 px-4 rounded-lg hover:bg-primary transition-colors duration-300 {{ request()->routeIs('about') ? 'bg-primary font-bold' : '' }}">
                        About Us
                    </a>
                </li>
                <li>
                    <a href="{{ route('classes') }}" class="block text-white py-3 px-4 rounded-lg hover:bg-primary transition-colors duration-300 {{ request()->routeIs('classes') ? 'bg-primary font-bold' : '' }}">
                        Classes
                    </a>
                </li>
                <li>
                    <a href="{{ route('community') }}" class="block text-white py-3 px-4 rounded-lg hover:bg-primary transition-colors duration-300 {{ request()->routeIs('community') ? 'bg-primary font-bold' : '' }}">
                        Community
                    </a>
                </li>
            </ul>
        </div>
    </div>
</div>

@push('scripts')
<style>
/* ===== NAVBAR DEFAULT (awal halaman, transparan) ===== */
.navbar-default {
    background-color: transparent;
    transition: background-color 0.3s ease;
}

.navbar-default .text-dynamic {
    color: black;
    transition: color 0.3s ease, background-color 0.3s ease, transform 0.3s ease;
}

/* Hover link yang tidak aktif saat navbar masih default */
.navbar-default .text-dynamic:hover:not(.bg-primary) {
    color: white !important;
    background-color: rgba(0, 0, 0, 0.3);
    transform: scale(1.05);
}

/* ===== NAVBAR SCROLLED (setelah discroll) ===== */
.navbar-scrolled {
    background-color: rgb(31, 34, 35) !important;
    transition: background-color 0.3s ease;
}

.navbar-scrolled .text-dynamic {
    color: white;
}

/* Hover link yang tidak aktif saat navbar-scrolled */
.navbar-scrolled .text-dynamic:hover:not(.bg-primary) {
    background-color: rgba(255, 255, 255, 0.1);
    color: white;
    transform: scale(1.05);
}

/* ===== LINK ACTIVE (umum) ===== */
.navbar-default .bg-primary,
.navbar-scrolled .bg-primary {
    background-color: #10697c !important; /* ganti sesuai warna utama */
    font-weight: bold;
    color: white !important;
}

/* ===== HOVER TRANSISI SEMUA LINK ===== */
.navbar-default .nav-link:hover,
.navbar-scrolled .nav-link:hover {
    color: white;
    transition: color 0.3s ease, transform 0.3s ease;
}

/* ===== MOBILE NAVBAR ===== */
#mobile-navbar {
    transition: background-color 0.3s ease;
}

#mobile-navbar.bg-transparent a {
    color: black;
}

#mobile-navbar.bg-black a {
    color: white;
}

/* Mobile: transisi warna teks */
#mobile-navbar a {
    transition: color 0.3s ease, background-color 0.3s ease;
}

/* Link aktif di mobile menu */
#mobile-menu a.bg-primary {
    background-color: #10697c !important;
    font-weight: bold;
    color: white !important;
}

/* Hover di mobile menu */
#mobile-menu a:hover:not(.bg-primary) {
    background-color: #10697c;
    color: white;
}

/* Mobile menu animasi */
#mobile-menu {
    transition: transform 0.3s ease;
}

</style>

<script>

// Fungsi untuk toggle menu mobile
function toggleMobileMenu() {
    const menu = document.getElementById('mobile-menu');
    menu.classList.toggle('-translate-x-full');
}

// Fungsi untuk menangani scroll dan mengubah tampilan navbar
window.addEventListener("scroll", function () {
    const navbar = document.getElementById("navbar");
    const mobileNavbar = document.getElementById("mobile-navbar");

    if (window.scrollY > 50) {
        navbar.classList.add("navbar-scrolled");
        navbar.classList.remove("navbar-default");

        if (mobileNavbar) {
            mobileNavbar.classList.remove("bg-transparent");
            mobileNavbar.classList.add("bg-black");
        }
    } else {
        navbar.classList.add("navbar-default");
        navbar.classList.remove("navbar-scrolled");

        if (mobileNavbar) {
            mobileNavbar.classList.remove("bg-black");
            mobileNavbar.classList.add("bg-transparent");
        }
    }
});

// (Opsional) Menutup menu mobile setelah klik link
document.addEventListener("DOMContentLoaded", function () {
    const links = document.querySelectorAll("#mobile-menu a");
    const menu = document.getElementById("mobile-menu");

    links.forEach(function (link) {
        link.addEventListener("click", function () {
            menu.classList.add("-translate-x-full");
        });
    });
});


</script>
@endpush
