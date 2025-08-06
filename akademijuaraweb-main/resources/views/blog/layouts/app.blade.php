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

    <!-- Blog Navigation -->
    <nav class="glass-effect sticky top-0 z-40 border-b border-white/20">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-16">
                <!-- Logo -->
                <div class="flex items-center">
                    <a href="{{ route('home') }}" class="flex items-center space-x-3 hover:scale-105 transition-transform duration-300">
                        <img src="{{ asset('assets/blue-trans-aj.png') }}" alt="Akademi Juara" class="w-10 h-10 object-contain">
                        <div>
                            <span class="text-xl font-bold text-slate-800">Akademi Juara</span>
                            <div class="text-xs text-slate-600">Blog & Stories</div>
                        </div>
                    </a>
                </div>

                <!-- Navigation Links -->
                <div class="hidden md:flex items-center">
                    <a href="{{ route('home') }}" class="group relative inline-flex items-center gap-2 px-6 py-2.5 bg-gradient-to-r from-cyan-500 to-indigo-600 text-white font-semibold rounded-full shadow-lg hover:shadow-xl hover:scale-105 transition-all duration-300 overflow-hidden">
                        <span class="absolute inset-0 bg-gradient-to-r from-indigo-600 to-cyan-500 opacity-0 group-hover:opacity-100 transition-opacity duration-300"></span>
                        <svg class="w-4 h-4 relative z-10 group-hover:-translate-x-0.5 transition-transform duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path>
                        </svg>
                        <span class="relative z-10">Go to Homepage</span>
                    </a>
                </div>

                <!-- Mobile Menu Button -->
                <div class="md:hidden">
                    <button id="mobile-menu-btn" class="text-slate-700 hover:text-indigo-600 transition-colors duration-300">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
                        </svg>
                    </button>
                </div>
            </div>
        </div>

        <!-- Mobile Menu -->
        <div id="mobile-menu" class="md:hidden hidden bg-white/90 backdrop-blur-md border-t border-white/20">
            <div class="px-4 py-3">
                <a href="{{ route('home') }}" class="group inline-flex items-center gap-2 px-4 py-2 bg-gradient-to-r from-cyan-500 to-indigo-600 text-white font-semibold rounded-full shadow-lg hover:shadow-xl hover:scale-105 transition-all duration-300 w-full justify-center">
                    <svg class="w-4 h-4 group-hover:-translate-x-0.5 transition-transform duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path>
                    </svg>
                    <span>Go to Homepage</span>
                </a>
            </div>
        </div>
    </nav>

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
