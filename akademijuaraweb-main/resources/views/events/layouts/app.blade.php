<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Blog - Akademi Juara')</title>

    <!-- Meta Tags -->
    <meta name="description" content="@yield('description', 'Discover inspiring stories, educational insights, and community updates from Akademi Juara')">
    <meta name="keywords" content="akademi juara, blog, education, success stories, learning tips">

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">

    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>

    <!-- Custom CSS -->
    <style>
        /* Akademi Juara Color Palette */
        :root {
            --color-primary: #70faff;      /* Biru Muda */
            --color-secondary: #008fc0;    /* Biru */
            --color-accent: #255467;       /* Biru Gelap */
            --color-purple: #6366f1;       /* Ungu */
            --color-dark-purple: #4338ca;  /* Ungu Gelap */
            --color-gradient-1: linear-gradient(135deg, #70faff 0%, #6366f1 50%, #255467 100%);
            --color-gradient-2: linear-gradient(45deg, #008fc0 0%, #70faff 50%, #ffffff 100%);
            --color-gradient-3: linear-gradient(180deg, #255467 0%, #6366f1 50%, #70faff 100%);
        }

        /* Blog Filter Styles */
        .blog-filter {
            position: relative;
            padding: 12px 24px;
            font-weight: 600;
            border-radius: 9999px;
            border: none;
            cursor: pointer;
            overflow: hidden;
            transition: all 0.3s ease;
            color: #475569;
            text-decoration: none;
            background: rgba(226, 232, 240, 0.8);
        }

        .blog-filter:hover {
            transform: scale(1.05);
            box-shadow: 0 10px 25px rgba(112, 250, 255, 0.3);
        }

        .blog-filter:hover span {
            color: white;
        }

        .blog-filter:hover .hover-bg {
            opacity: 1;
            transform: scale(1);
        }

        .blog-filter .hover-bg {
            position: absolute;
            inset: 0;
            border-radius: 9999px;
            background: linear-gradient(135deg, #70faff 0%, #6366f1 50%, #255467 100%);
            opacity: 0;
            transform: scale(0.8);
            transition: all 0.3s ease;
        }

        .blog-filter.active {
            background: linear-gradient(135deg, #70faff 0%, #6366f1 50%, #255467 100%);
            color: white;
            box-shadow: 0 10px 25px rgba(112, 250, 255, 0.4);
        }

        .blog-filter.active span {
            color: white;
        }

        * {
            font-family: 'Inter', sans-serif;
        }

        body {
            background: linear-gradient(135deg, #f8fafc 0%, #e2e8f0 25%, #cbd5e1 50%, #94a3b8 75%, #64748b 100%);
            min-height: 100vh;
        }

        /* Floating Particles Animation */
        .particles-bg {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            pointer-events: none;
            z-index: 1;
        }

        .particle {
            position: absolute;
            border-radius: 50%;
            opacity: 0.1;
            animation: float 20s infinite ease-in-out;
        }

        @keyframes float {
            0%, 100% { transform: translateY(0px) rotate(0deg); }
            25% { transform: translateY(-100px) rotate(90deg); }
            50% { transform: translateY(-50px) rotate(180deg); }
            75% { transform: translateY(-150px) rotate(270deg); }
        }

        /* Glass Effect */
        .glass-effect {
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.2);
            box-shadow: 0 8px 32px 0 rgba(31, 38, 135, 0.37);
        }

        /* Earth Education Animation */
        .earth-education {
            width: 300px;
            height: 300px;
            border-radius: 50%;
            background: conic-gradient(from 0deg, #70faff, #6366f1, #008fc0, #255467, #70faff);
            animation: rotate 30s linear infinite;
            position: relative;
            filter: drop-shadow(0 20px 40px rgba(112, 250, 255, 0.3));
        }

        .earth-education::before {
            content: '';
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            width: 280px;
            height: 280px;
            border-radius: 50%;
            background: radial-gradient(circle at 30% 30%, #70faff, #6366f1, #255467);
            box-shadow: inset 0 0 50px rgba(0, 0, 0, 0.3);
        }

        .earth-education::after {
            content: '🎓';
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            font-size: 4rem;
            z-index: 10;
            animation: pulse 3s ease-in-out infinite;
        }

        @keyframes rotate {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }

        @keyframes pulse {
            0%, 100% { transform: translate(-50%, -50%) scale(1); }
            50% { transform: translate(-50%, -50%) scale(1.1); }
        }

        /* Scroll to top button */
        .scroll-to-top {
            position: fixed;
            bottom: 2rem;
            right: 2rem;
            z-index: 50;
            opacity: 0;
            visibility: hidden;
            transition: all 0.3s ease;
        }

        .scroll-to-top.visible {
            opacity: 1;
            visibility: visible;
        }

        /* Custom Scrollbar */
        ::-webkit-scrollbar {
            width: 8px;
        }

        ::-webkit-scrollbar-track {
            background: #f1f5f9;
        }

        ::-webkit-scrollbar-thumb {
            background: linear-gradient(135deg, #70faff, #6366f1);
            border-radius: 4px;
        }

        ::-webkit-scrollbar-thumb:hover {
            background: linear-gradient(135deg, #6366f1, #255467);
        }
    </style>

    @stack('styles')
</head>
<body class="antialiased">
    <!-- Floating Particles Background -->
    <div class="particles-bg">
        <div class="particle bg-cyan-300" style="top: 10%; left: 10%; width: 4px; height: 4px; animation-delay: 0s;"></div>
        <div class="particle bg-indigo-400" style="top: 20%; left: 80%; width: 6px; height: 6px; animation-delay: 2s;"></div>
        <div class="particle bg-slate-400" style="top: 40%; left: 20%; width: 3px; height: 3px; animation-delay: 4s;"></div>
        <div class="particle bg-cyan-400" style="top: 60%; left: 70%; width: 5px; height: 5px; animation-delay: 6s;"></div>
        <div class="particle bg-indigo-300" style="top: 80%; left: 30%; width: 4px; height: 4px; animation-delay: 8s;"></div>
        <div class="particle bg-slate-300" style="top: 30%; left: 90%; width: 3px; height: 3px; animation-delay: 10s;"></div>
    </div>

    <!-- Blog Navigation --><!-- Desktop Navbar -->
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


    <!-- Main Content -->
    <main class="relative z-10">
        @yield('content')
    </main>

    <!-- Scroll to Top Button -->
    <button id="scroll-to-top" class="scroll-to-top bg-gradient-to-r from-cyan-300 to-indigo-600 text-white p-3 rounded-full shadow-lg hover:scale-110 hover:shadow-xl transition-all duration-300">
        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 10l7-7m0 0l7 7m-7-7v18"></path>
        </svg>
    </button>

    @include('partials.footer')

    <!-- Scripts -->
    <script>
        // Mobile menu toggle
        document.getElementById('mobile-menu-btn').addEventListener('click', function() {
            const mobileMenu = document.getElementById('mobile-menu');
            mobileMenu.classList.toggle('hidden');
        });

        // Scroll to top functionality
        const scrollToTopBtn = document.getElementById('scroll-to-top');

        window.addEventListener('scroll', function() {
            if (window.pageYOffset > 300) {
                scrollToTopBtn.classList.add('visible');
            } else {
                scrollToTopBtn.classList.remove('visible');
            }
        });

        scrollToTopBtn.addEventListener('click', function() {
            window.scrollTo({
                top: 0,
                behavior: 'smooth'
            });
        });

        // Smooth scroll for anchor links
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                const target = document.querySelector(this.getAttribute('href'));
                if (target) {
                    target.scrollIntoView({
                        behavior: 'smooth',
                        block: 'start'
                    });
                }
            });
        });
    </script>

    @stack('scripts')
</body>
</html>
