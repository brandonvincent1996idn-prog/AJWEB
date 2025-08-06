@extends('layouts.app')

@section('content')
<!-- Hero Section -->
<section class="section-hero relative h-96 overflow-hidden">
    <!-- Layer 1: Background Gradient -->
    {{-- <div class="absolute inset-0 bg-gradient-to-r from-[#d1eaec] to-[#17272d] z-0"></div> --}}

    <div class="container-hero absolute inset-0 flex items-center justify-center" style="background: linear-gradient(to right, #70faff, #008fc0);">
        <!-- Background Image Layer -->
        <div class="container-hero-img absolute inset-0 bg-no-repeat bg-center bg-contain opacity-100 z-10 pointer-events-none"
            style="background-image: url('{{ asset('assets/bgimg.png') }}'); background-size: cover; background-position: center;">
        </div>
        <!-- Foreground Title/Text Layer -->
        <div class="title-text absolute inset-0 flex flex-col items-center justify-center z-30 px-4">
            <div class="title text-center text-white animate-fade-in-up">
                <h1 class="text-4xl md:text-6xl  mb-4 tracking-[0.05em] text-white text-center" style="font-family: 'poppins'; font-weight: 700;">
                    AKADEMI JUARA STAFF
                </h1>
                <p style="font-family: 'Open Sans', sans-serif; font-weight: 700;" class="text-lg md:text-xl animate-slide-in-right">
                    A place for learners and ready to help you broaden your knowledge
                </p>
            </div>
        </div>
    </div>
</section>

<!-- About Section -->
<section class="py-12">
    <div class="container mx-auto px-4 text-center">
        <h3 class="text-2xl text-primary mb-6 animate-fade-in">
            Tak kenal maka tak sayang ~ <span class="text-gray-600">Love comes from knowing</span>
        </h3>

        <hr class="w-3/4 mx-auto border-gray-300 mb-8">

        <h5 class="text-xl font-semibold my-6 italic">What is Akademi Juara?</h5>

        <p class="italic px-4 md:px-16 lg:px-32 text-gray-700 leading-relaxed text-lg mb-8">
            Akademi Juara is an educational community designed for students in Indonesia to cultivate their talents and potential across various fields.
            Starting in June 2024, Akademi Juara has been collaborating with several local schools and international partnerships.
            It features live mentorship classes led by champions in their respective areas.
            Join Akademi Juara as we prepare for a brilliant future!
        </p>

        <hr class="w-3/4 mx-auto border-gray-300">
    </div>
</section>

<!-- Team Section -->
<section class="py-16 team-section-animated">
    <div class="container mx-auto px-6 text-center">
        <h2 class="text-4xl font-bold text-blue-900 mb-8 animate-fade-in-up">
        Kenalan dengan Tim Kami
        </h2>
        <p class="text-gray-600 mb-12 max-w-2xl mx-auto animate-fade-in">
        Akademi Juara memiliki tim profesional yang siap membimbing kamu mencapai impian.
        </p>

    <!-- Board of Director -->
    <h3 class="text-2xl font-semibold text-white mb-4 text-center">Board of Director</h3>

    <!-- Container Scroll: dibatasi ke 3 card -->
    <div
    class="mx-auto overflow-x-auto whitespace-nowrap scrollbar-hide cursor-grab active:cursor-grabbing relative group w-[832px]"

    >
    <div
        class="flex justify-center gap-6 px-4  hover:pause-animation"

    >

    <!-- Card 1 -->
    <a href="https://www.instagram.com/akademi.juara">
        <div class="team-card w-64 shrink-0 bg-gradient-to-br from-white via-blue-50 to-purple-100 rounded-3xl shadow-md hover:shadow-xl transition-all duration-500 p-6 group relative">
            <div class="absolute -top-2 -left-2 z-10 bg-gradient-to-r from-blue-500 to-purple-500 text-white text-xs px-3 py-1 rounded-full shadow-sm font-semibold">
                CEO & Founder
            </div>

            <div class="relative w-32 h-32 mx-auto mb-4">
            <img src="assets/1.png" alt="CEO" class="rounded-full w-full h-full object-cover border-4 border-white shadow-md group-hover:scale-105 transition-transform duration-500">
            <div class="absolute inset-0 rounded-full bg-gradient-to-t from-blue-500/20 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-500"></div>
            </div>
            <h3 class="text-lg font-bold text-gray-800 text-center mb-1 group-hover:text-blue-700 transition-colors duration-300">Rafi Pramana Putra</h3>
            <p class="text-sm text-gray-600 text-center mb-2">Founder & COO</p>
            <p class="text-xs text-gray-600 text-center">Pemimpin visioner Akademi Juara yang membawa arah dan inovasi.</p>
            <div class="absolute bottom-0 left-0 w-full h-1 bg-gradient-to-r from-blue-400 to-purple-400 scale-x-0 group-hover:scale-x-100 transition-transform duration-500 origin-left rounded-bl-3xl rounded-br-3xl"></div>
        </div>
    </a>

    <!-- Card 2 -->
    <a href="https://example.com/about2">
        <div class="team-card w-64 shrink-0 bg-gradient-to-br from-white via-blue-50 to-purple-100 rounded-3xl shadow-md hover:shadow-xl transition-all duration-500 p-6 group relative">
            <div class="absolute top-3 left-2 z-50 bg-gradient-to-r from-purple-500 to-indigo-500 text-white text-xs px-3 py-1 rounded-full shadow-sm font-semibold">
            CEO
            </div>
            <div class="relative w-32 h-32 mx-auto mb-4">
            <img src="assets/2.png" alt="CEO" class="rounded-full w-full h-full object-cover border-4 border-white shadow-md group-hover:scale-105 transition-transform duration-500">
            <div class="absolute inset-0 rounded-full bg-gradient-to-t from-purple-500/20 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-500"></div>
            </div>
            <h3 class="text-lg font-bold text-gray-800 text-center mb-1 group-hover:text-purple-700 transition-colors duration-300">Nama CEO</h3>
            <p class="text-sm text-gray-600 text-center mb-2">CEO</p>
            <p class="text-xs text-gray-600 text-center">Pemimpin strategis dengan visi global dan semangat inovatif.</p>
            <div class="absolute bottom-0 left-0 w-full h-1 bg-gradient-to-r from-purple-400 to-indigo-400 scale-x-0 group-hover:scale-x-100 transition-transform duration-500 origin-left rounded-bl-3xl rounded-br-3xl"></div>
        </div>
        </a>

    <!-- Card 3 -->
    <a href="https://example.com/about3">
        <div class="team-card w-64 shrink-0 bg-gradient-to-br from-white via-blue-50 to-purple-100 rounded-3xl shadow-md hover:shadow-xl transition-all duration-500 p-6 group relative">
            <div class="absolute top-3 left-2 z-50 bg-gradient-to-r from-indigo-500 to-blue-500 text-white text-xs px-3 py-1 rounded-full shadow-sm font-semibold">
            Secretary
            </div>
            <div class="relative w-32 h-32 mx-auto mb-4">
            <img src="assets/3.png" alt="Secretary" class="rounded-full w-full h-full object-cover border-4 border-white shadow-md group-hover:scale-105 transition-transform duration-500">
            <div class="absolute inset-0 rounded-full bg-gradient-to-t from-indigo-500/20 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-500"></div>
            </div>
            <h3 class="text-lg font-bold text-gray-800 text-center mb-1 group-hover:text-indigo-700 transition-colors duration-300">Nama Sekretaris</h3>
            <p class="text-sm text-gray-600 text-center mb-2">Secretary</p>
            <p class="text-xs text-gray-600 text-center">Mendukung jalannya organisasi dengan detail dan dedikasi tinggi.</p>
            <div class="absolute bottom-0 left-0 w-full h-1 bg-gradient-to-r from-indigo-400 to-blue-400 scale-x-0 group-hover:scale-x-100 transition-transform duration-500 origin-left rounded-bl-3xl rounded-br-3xl"></div>
        </div>
        </a>

    </div>
</div>



    <!-- Education and Tech Department -->
    <div class="mt-12 mb-6">
    <h3 class="text-2xl font-semibold text-white mb-4">Education and Tech Department</h3>
    </div>
<div
    id="team-scroll"
    class="overflow-x-auto whitespace-nowrap scrollbar-hide cursor-grab active:cursor-grabbing relative group"
    onmousedown="this.classList.add('manual-scroll-mode')"
    onmouseup="this.classList.remove('manual-scroll-mode')"
>
        <div class="flex gap-6 px-4 animate-auto-scroll-slow hover:pause-animation"
            onmouseenter="this.classList.add('pause-animation')"
            onmouseleave="this.classList.remove('pause-animation')">

        <!-- Example Staff -->
        <!-- Card  -->
        <a href="https://www.instagram.com/akademi.juara">
        <div class="team-card w-64 shrink-0 bg-gradient-to-br from-white via-blue-50 to-purple-100 rounded-3xl shadow-md hover:shadow-xl transition-all duration-500 p-6 group relative">
            <div class="absolute top-3 left-2 z-50 bg-gradient-to-r from-blue-500 to-purple-500 text-white text-xs px-3 py-1 rounded-full shadow-sm font-semibold">
            Staff
            </div>
            <div class="relative w-32 h-32 mx-auto mb-4">
            <img src="assets/1.png" alt="CEO" class="rounded-full w-full h-full object-cover border-4 border-white shadow-md group-hover:scale-105 transition-transform duration-500">
            <div class="absolute inset-0 rounded-full bg-gradient-to-t from-blue-500/20 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-500"></div>
            </div>
            <h3 class="text-lg font-bold text-gray-800 text-center mb-1 group-hover:text-blue-700 transition-colors duration-300">reNO</h3>
            <p class="text-sm text-gray-600 text-center mb-2">ETD</p>
            <p class="text-xs text-gray-600 text-center">Pemimpin visioner Akademi Juara yang membawa arah dan inovasi.</p>
            <div class="absolute bottom-0 left-0 w-full h-1 bg-gradient-to-r from-blue-400 to-purple-400 scale-x-0 group-hover:scale-x-100 transition-transform duration-500 origin-left rounded-bl-3xl rounded-br-3xl"></div>
        </div>
        </a>
        <!-- Card  -->
        <a href="https://www.instagram.com/akademi.juara">
        <div class="team-card w-64 shrink-0 bg-gradient-to-br from-white via-blue-50 to-purple-100 rounded-3xl shadow-md hover:shadow-xl transition-all duration-500 p-6 group relative">
            <div class="absolute top-3 left-2 z-50 bg-gradient-to-r from-blue-500 to-purple-500 text-white text-xs px-3 py-1 rounded-full shadow-sm font-semibold">
            Staff
            </div>
            <div class="relative w-32 h-32 mx-auto mb-4">
            <img src="assets/1.png" alt="CEO" class="rounded-full w-full h-full object-cover border-4 border-white shadow-md group-hover:scale-105 transition-transform duration-500">
            <div class="absolute inset-0 rounded-full bg-gradient-to-t from-blue-500/20 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-500"></div>
            </div>
            <h3 class="text-lg font-bold text-gray-800 text-center mb-1 group-hover:text-blue-700 transition-colors duration-300">reNO</h3>
            <p class="text-sm text-gray-600 text-center mb-2">ETD</p>
            <p class="text-xs text-gray-600 text-center">Pemimpin visioner Akademi Juara yang membawa arah dan inovasi.</p>
            <div class="absolute bottom-0 left-0 w-full h-1 bg-gradient-to-r from-blue-400 to-purple-400 scale-x-0 group-hover:scale-x-100 transition-transform duration-500 origin-left rounded-bl-3xl rounded-br-3xl"></div>
        </div>
        </a>
        <!-- Card  -->
        <a href="https://www.instagram.com/akademi.juara">
        <div class="team-card w-64 shrink-0 bg-gradient-to-br from-white via-blue-50 to-purple-100 rounded-3xl shadow-md hover:shadow-xl transition-all duration-500 p-6 group relative">
            <div class="absolute top-3 left-2 z-50 bg-gradient-to-r from-blue-500 to-purple-500 text-white text-xs px-3 py-1 rounded-full shadow-sm font-semibold">
            Staff
            </div>
            <div class="relative w-32 h-32 mx-auto mb-4">
            <img src="assets/1.png" alt="CEO" class="rounded-full w-full h-full object-cover border-4 border-white shadow-md group-hover:scale-105 transition-transform duration-500">
            <div class="absolute inset-0 rounded-full bg-gradient-to-t from-blue-500/20 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-500"></div>
            </div>
            <h3 class="text-lg font-bold text-gray-800 text-center mb-1 group-hover:text-blue-700 transition-colors duration-300">reNO</h3>
            <p class="text-sm text-gray-600 text-center mb-2">ETD</p>
            <p class="text-xs text-gray-600 text-center">Pemimpin visioner Akademi Juara yang membawa arah dan inovasi.</p>
            <div class="absolute bottom-0 left-0 w-full h-1 bg-gradient-to-r from-blue-400 to-purple-400 scale-x-0 group-hover:scale-x-100 transition-transform duration-500 origin-left rounded-bl-3xl rounded-br-3xl"></div>
        </div>
        </a>
        <!-- Card  -->
        <a href="https://www.instagram.com/akademi.juara">
        <div class="team-card w-64 shrink-0 bg-gradient-to-br from-white via-blue-50 to-purple-100 rounded-3xl shadow-md hover:shadow-xl transition-all duration-500 p-6 group relative">
            <div class="absolute top-3 left-2 z-50 bg-gradient-to-r from-blue-500 to-purple-500 text-white text-xs px-3 py-1 rounded-full shadow-sm font-semibold">
            Staff
            </div>
            <div class="relative w-32 h-32 mx-auto mb-4">
            <img src="assets/1.png" alt="CEO" class="rounded-full w-full h-full object-cover border-4 border-white shadow-md group-hover:scale-105 transition-transform duration-500">
            <div class="absolute inset-0 rounded-full bg-gradient-to-t from-blue-500/20 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-500"></div>
            </div>
            <h3 class="text-lg font-bold text-gray-800 text-center mb-1 group-hover:text-blue-700 transition-colors duration-300">reNO</h3>
            <p class="text-sm text-gray-600 text-center mb-2">ETD</p>
            <p class="text-xs text-gray-600 text-center">Pemimpin visioner Akademi Juara yang membawa arah dan inovasi.</p>
            <div class="absolute bottom-0 left-0 w-full h-1 bg-gradient-to-r from-blue-400 to-purple-400 scale-x-0 group-hover:scale-x-100 transition-transform duration-500 origin-left rounded-bl-3xl rounded-br-3xl"></div>
        </div>
        </a>
        <!-- Card  -->
        <a href="https://www.instagram.com/akademi.juara">
        <div class="team-card w-64 shrink-0 bg-gradient-to-br from-white via-blue-50 to-purple-100 rounded-3xl shadow-md hover:shadow-xl transition-all duration-500 p-6 group relative">
            <div class="absolute top-3 left-2 z-50 bg-gradient-to-r from-blue-500 to-purple-500 text-white text-xs px-3 py-1 rounded-full shadow-sm font-semibold">
            Staff
            </div>
            <div class="relative w-32 h-32 mx-auto mb-4">
            <img src="assets/1.png" alt="CEO" class="rounded-full w-full h-full object-cover border-4 border-white shadow-md group-hover:scale-105 transition-transform duration-500">
            <div class="absolute inset-0 rounded-full bg-gradient-to-t from-blue-500/20 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-500"></div>
            </div>
            <h3 class="text-lg font-bold text-gray-800 text-center mb-1 group-hover:text-blue-700 transition-colors duration-300">reNO</h3>
            <p class="text-sm text-gray-600 text-center mb-2">ETD</p>
            <p class="text-xs text-gray-600 text-center">Pemimpin visioner Akademi Juara yang membawa arah dan inovasi.</p>
            <div class="absolute bottom-0 left-0 w-full h-1 bg-gradient-to-r from-blue-400 to-purple-400 scale-x-0 group-hover:scale-x-100 transition-transform duration-500 origin-left rounded-bl-3xl rounded-br-3xl"></div>
        </div>
        </a>
        <!-- Card  -->
        <a href="https://www.instagram.com/akademi.juara">
        <div class="team-card w-64 shrink-0 bg-gradient-to-br from-white via-blue-50 to-purple-100 rounded-3xl shadow-md hover:shadow-xl transition-all duration-500 p-6 group relative">
            <div class="absolute top-3 left-2 z-50 bg-gradient-to-r from-blue-500 to-purple-500 text-white text-xs px-3 py-1 rounded-full shadow-sm font-semibold">
            Staff
            </div>
            <div class="relative w-32 h-32 mx-auto mb-4">
            <img src="assets/1.png" alt="CEO" class="rounded-full w-full h-full object-cover border-4 border-white shadow-md group-hover:scale-105 transition-transform duration-500">
            <div class="absolute inset-0 rounded-full bg-gradient-to-t from-blue-500/20 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-500"></div>
            </div>
            <h3 class="text-lg font-bold text-gray-800 text-center mb-1 group-hover:text-blue-700 transition-colors duration-300">reNO</h3>
            <p class="text-sm text-gray-600 text-center mb-2">ETD</p>
            <p class="text-xs text-gray-600 text-center">Pemimpin visioner Akademi Juara yang membawa arah dan inovasi.</p>
            <div class="absolute bottom-0 left-0 w-full h-1 bg-gradient-to-r from-blue-400 to-purple-400 scale-x-0 group-hover:scale-x-100 transition-transform duration-500 origin-left rounded-bl-3xl rounded-br-3xl"></div>
        </div>
        </a>
        <!-- Card  -->
        <a href="https://www.instagram.com/akademi.juara">
        <div class="team-card w-64 shrink-0 bg-gradient-to-br from-white via-blue-50 to-purple-100 rounded-3xl shadow-md hover:shadow-xl transition-all duration-500 p-6 group relative">
            <div class="absolute top-3 left-2 z-50 bg-gradient-to-r from-blue-500 to-purple-500 text-white text-xs px-3 py-1 rounded-full shadow-sm font-semibold">
            Staff
            </div>
            <div class="relative w-32 h-32 mx-auto mb-4">
            <img src="assets/1.png" alt="CEO" class="rounded-full w-full h-full object-cover border-4 border-white shadow-md group-hover:scale-105 transition-transform duration-500">
            <div class="absolute inset-0 rounded-full bg-gradient-to-t from-blue-500/20 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-500"></div>
            </div>
            <h3 class="text-lg font-bold text-gray-800 text-center mb-1 group-hover:text-blue-700 transition-colors duration-300">BEF</h3>
            <p class="text-sm text-gray-600 text-center mb-2">ETD</p>
            <p class="text-xs text-gray-600 text-center">Pemimpin visioner Akademi Juara yang membawa arah dan inovasi.</p>
            <div class="absolute bottom-0 left-0 w-full h-1 bg-gradient-to-r from-blue-400 to-purple-400 scale-x-0 group-hover:scale-x-100 transition-transform duration-500 origin-left rounded-bl-3xl rounded-br-3xl"></div>
        </div>
        </a>
        <!-- Tambahkan  staff lainnya -->

        </div>
    </div>

    <!-- CFD Department -->
    <div class="mt-12 mb-6">
        <h3 class="text-2xl font-semibold text-white mb-4">Creative, Foreign & Youth Development (CFD)</h3>
    </div>
    <div
        id="team-scroll"
        class="overflow-x-auto whitespace-nowrap scrollbar-hide cursor-grab active:cursor-grabbing relative group"
        onmousedown="this.classList.add('manual-scroll-mode')"
        onmouseup="this.classList.remove('manual-scroll-mode')"
    >
        <div class="flex gap-6 px-4 animate-auto-scroll-slow hover:pause-animation"
            onmouseenter="this.classList.add('pause-animation')"
            onmouseleave="this.classList.remove('pause-animation')">

            <!-- Example Staff -->
        <!-- Card  -->
        <a href="https://www.instagram.com/akademi.juara">
        <div class="team-card w-64 shrink-0 bg-gradient-to-br from-white via-blue-50 to-purple-100 rounded-3xl shadow-md hover:shadow-xl transition-all duration-500 p-6 group relative">
            <div class="absolute top-3 left-2 z-50 bg-gradient-to-r from-blue-500 to-purple-500 text-white text-xs px-3 py-1 rounded-full shadow-sm font-semibold">
            Staff
            </div>
            <div class="relative w-32 h-32 mx-auto mb-4">
            <img src="assets/1.png" alt="CEO" class="rounded-full w-full h-full object-cover border-4 border-white shadow-md group-hover:scale-105 transition-transform duration-500">
            <div class="absolute inset-0 rounded-full bg-gradient-to-t from-blue-500/20 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-500"></div>
            </div>
            <h3 class="text-lg font-bold text-gray-800 text-center mb-1 group-hover:text-blue-700 transition-colors duration-300">Abp</h3>
            <p class="text-sm text-gray-600 text-center mb-2">CFD</p>
            <p class="text-xs text-gray-600 text-center">Pemimpin visioner Akademi Juara yang membawa arah dan inovasi.</p>
            <div class="absolute bottom-0 left-0 w-full h-1 bg-gradient-to-r from-blue-400 to-purple-400 scale-x-0 group-hover:scale-x-100 transition-transform duration-500 origin-left rounded-bl-3xl rounded-br-3xl"></div>
        </div>
        </a>
        <!-- Card  -->
        <a href="https://www.instagram.com/akademi.juara">
        <div class="team-card w-64 shrink-0 bg-gradient-to-br from-white via-blue-50 to-purple-100 rounded-3xl shadow-md hover:shadow-xl transition-all duration-500 p-6 group relative">
            <div class="absolute top-3 left-2 z-50 bg-gradient-to-r from-blue-500 to-purple-500 text-white text-xs px-3 py-1 rounded-full shadow-sm font-semibold">
            Staff
            </div>
            <div class="relative w-32 h-32 mx-auto mb-4">
            <img src="assets/1.png" alt="CEO" class="rounded-full w-full h-full object-cover border-4 border-white shadow-md group-hover:scale-105 transition-transform duration-500">
            <div class="absolute inset-0 rounded-full bg-gradient-to-t from-blue-500/20 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-500"></div>
            </div>
            <h3 class="text-lg font-bold text-gray-800 text-center mb-1 group-hover:text-blue-700 transition-colors duration-300">Abp</h3>
            <p class="text-sm text-gray-600 text-center mb-2">CFD</p>
            <p class="text-xs text-gray-600 text-center">Pemimpin visioner Akademi Juara yang membawa arah dan inovasi.</p>
            <div class="absolute bottom-0 left-0 w-full h-1 bg-gradient-to-r from-blue-400 to-purple-400 scale-x-0 group-hover:scale-x-100 transition-transform duration-500 origin-left rounded-bl-3xl rounded-br-3xl"></div>
        </div>
        </a>
        <!-- Card  -->
        <a href="https://www.instagram.com/akademi.juara">
        <div class="team-card w-64 shrink-0 bg-gradient-to-br from-white via-blue-50 to-purple-100 rounded-3xl shadow-md hover:shadow-xl transition-all duration-500 p-6 group relative">
            <div class="absolute top-3 left-2 z-50 bg-gradient-to-r from-blue-500 to-purple-500 text-white text-xs px-3 py-1 rounded-full shadow-sm font-semibold">
            Staff
            </div>
            <div class="relative w-32 h-32 mx-auto mb-4">
            <img src="assets/1.png" alt="CEO" class="rounded-full w-full h-full object-cover border-4 border-white shadow-md group-hover:scale-105 transition-transform duration-500">
            <div class="absolute inset-0 rounded-full bg-gradient-to-t from-blue-500/20 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-500"></div>
            </div>
            <h3 class="text-lg font-bold text-gray-800 text-center mb-1 group-hover:text-blue-700 transition-colors duration-300">Abp</h3>
            <p class="text-sm text-gray-600 text-center mb-2">CFD</p>
            <p class="text-xs text-gray-600 text-center">Pemimpin visioner Akademi Juara yang membawa arah dan inovasi.</p>
            <div class="absolute bottom-0 left-0 w-full h-1 bg-gradient-to-r from-blue-400 to-purple-400 scale-x-0 group-hover:scale-x-100 transition-transform duration-500 origin-left rounded-bl-3xl rounded-br-3xl"></div>
        </div>
        </a>
        <!-- Card  -->
        <a href="https://www.instagram.com/akademi.juara">
        <div class="team-card w-64 shrink-0 bg-gradient-to-br from-white via-blue-50 to-purple-100 rounded-3xl shadow-md hover:shadow-xl transition-all duration-500 p-6 group relative">
            <div class="absolute top-3 left-2 z-50 bg-gradient-to-r from-blue-500 to-purple-500 text-white text-xs px-3 py-1 rounded-full shadow-sm font-semibold">
            Staff
            </div>
            <div class="relative w-32 h-32 mx-auto mb-4">
            <img src="assets/1.png" alt="CEO" class="rounded-full w-full h-full object-cover border-4 border-white shadow-md group-hover:scale-105 transition-transform duration-500">
            <div class="absolute inset-0 rounded-full bg-gradient-to-t from-blue-500/20 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-500"></div>
            </div>
            <h3 class="text-lg font-bold text-gray-800 text-center mb-1 group-hover:text-blue-700 transition-colors duration-300">Abp</h3>
            <p class="text-sm text-gray-600 text-center mb-2">CFD</p>
            <p class="text-xs text-gray-600 text-center">Pemimpin visioner Akademi Juara yang membawa arah dan inovasi.</p>
            <div class="absolute bottom-0 left-0 w-full h-1 bg-gradient-to-r from-blue-400 to-purple-400 scale-x-0 group-hover:scale-x-100 transition-transform duration-500 origin-left rounded-bl-3xl rounded-br-3xl"></div>
        </div>
        </a>
        <!-- Card  -->
        <a href="https://www.instagram.com/akademi.juara">
        <div class="team-card w-64 shrink-0 bg-gradient-to-br from-white via-blue-50 to-purple-100 rounded-3xl shadow-md hover:shadow-xl transition-all duration-500 p-6 group relative">
            <div class="absolute top-3 left-2 z-50 bg-gradient-to-r from-blue-500 to-purple-500 text-white text-xs px-3 py-1 rounded-full shadow-sm font-semibold">
            Staff
            </div>
            <div class="relative w-32 h-32 mx-auto mb-4">
            <img src="assets/1.png" alt="CEO" class="rounded-full w-full h-full object-cover border-4 border-white shadow-md group-hover:scale-105 transition-transform duration-500">
            <div class="absolute inset-0 rounded-full bg-gradient-to-t from-blue-500/20 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-500"></div>
            </div>
            <h3 class="text-lg font-bold text-gray-800 text-center mb-1 group-hover:text-blue-700 transition-colors duration-300">Abp</h3>
            <p class="text-sm text-gray-600 text-center mb-2">CFD</p>
            <p class="text-xs text-gray-600 text-center">Pemimpin visioner Akademi Juara yang membawa arah dan inovasi.</p>
            <div class="absolute bottom-0 left-0 w-full h-1 bg-gradient-to-r from-blue-400 to-purple-400 scale-x-0 group-hover:scale-x-100 transition-transform duration-500 origin-left rounded-bl-3xl rounded-br-3xl"></div>
        </div>
        </a>
        <!-- Card  -->
        <a href="https://www.instagram.com/akademi.juara">
        <div class="team-card w-64 shrink-0 bg-gradient-to-br from-white via-blue-50 to-purple-100 rounded-3xl shadow-md hover:shadow-xl transition-all duration-500 p-6 group relative">
            <div class="absolute top-3 left-2 z-50 bg-gradient-to-r from-blue-500 to-purple-500 text-white text-xs px-3 py-1 rounded-full shadow-sm font-semibold">
            Staff
            </div>
            <div class="relative w-32 h-32 mx-auto mb-4">
            <img src="assets/1.png" alt="CEO" class="rounded-full w-full h-full object-cover border-4 border-white shadow-md group-hover:scale-105 transition-transform duration-500">
            <div class="absolute inset-0 rounded-full bg-gradient-to-t from-blue-500/20 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-500"></div>
            </div>
            <h3 class="text-lg font-bold text-gray-800 text-center mb-1 group-hover:text-blue-700 transition-colors duration-300">Abp</h3>
            <p class="text-sm text-gray-600 text-center mb-2">CFD</p>
            <p class="text-xs text-gray-600 text-center">Pemimpin visioner Akademi Juara yang membawa arah dan inovasi.</p>
            <div class="absolute bottom-0 left-0 w-full h-1 bg-gradient-to-r from-blue-400 to-purple-400 scale-x-0 group-hover:scale-x-100 transition-transform duration-500 origin-left rounded-bl-3xl rounded-br-3xl"></div>
        </div>
        </a>
        <!-- Card  -->
        <a href="https://www.instagram.com/akademi.juara">
        <div class="team-card w-64 shrink-0 bg-gradient-to-br from-white via-blue-50 to-purple-100 rounded-3xl shadow-md hover:shadow-xl transition-all duration-500 p-6 group relative">
            <div class="absolute top-3 left-2 z-50 bg-gradient-to-r from-blue-500 to-purple-500 text-white text-xs px-3 py-1 rounded-full shadow-sm font-semibold">
            Staff
            </div>
            <div class="relative w-32 h-32 mx-auto mb-4">
            <img src="assets/1.png" alt="CEO" class="rounded-full w-full h-full object-cover border-4 border-white shadow-md group-hover:scale-105 transition-transform duration-500">
            <div class="absolute inset-0 rounded-full bg-gradient-to-t from-blue-500/20 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-500"></div>
            </div>
            <h3 class="text-lg font-bold text-gray-800 text-center mb-1 group-hover:text-blue-700 transition-colors duration-300">Abp</h3>
            <p class="text-sm text-gray-600 text-center mb-2">CFD</p>
            <p class="text-xs text-gray-600 text-center">Pemimpin visioner Akademi Juara yang membawa arah dan inovasi.</p>
            <div class="absolute bottom-0 left-0 w-full h-1 bg-gradient-to-r from-blue-400 to-purple-400 scale-x-0 group-hover:scale-x-100 transition-transform duration-500 origin-left rounded-bl-3xl rounded-br-3xl"></div>
        </div>
        </a>
        <!-- Tambahkan  staff lainnya -->

        </div>
        </div>
    </div>
</section>



@endsection

@push('styles')
<style>
@keyframes fade-in-up {
    from {
        opacity: 0;
        transform: translateY(30px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

@keyframes bounce-in {
    0% {
        opacity: 0;
        transform: scale(0.3);
    }
    50% {
        opacity: 1;
        transform: scale(1.05);
    }
    70% {
        transform: scale(0.9);
    }
    100% {
        opacity: 1;
        transform: scale(1);
    }
}

@keyframes slide-in-right {
    from {
        opacity: 0;
        transform: translateX(50px);
    }
    to {
        opacity: 1;
        transform: translateX(0);
    }
}

@keyframes fade-in {
    from {
        opacity: 0;
        transform: translateY(20px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

.animate-fade-in-up {
    animation: fade-in-up 1s ease-out;
}

.animate-bounce-in {
    animation: bounce-in 1.2s ease-out;
}

.animate-slide-in-right {
    animation: slide-in-right 1s ease-out 0.3s both;
}

.animate-fade-in {
    animation: fade-in 0.8s ease-out;
}

.scrollbar-thin::-webkit-scrollbar {
    height: 6px;
}

.scrollbar-thin::-webkit-scrollbar-track {
    background: #f1f1f1;
    border-radius: 3px;
}

.scrollbar-thumb-primary::-webkit-scrollbar-thumb {
    background: var(--color-primary);
    border-radius: 3px;
}

.scrollbar-thumb-primary::-webkit-scrollbar-thumb:hover {
    background: #034854;
}

/* Auto Scroll Animation */
@keyframes auto-scroll-slow {
    0% {
        transform: translateX(0);
    }
    100% {
        transform: translateX(-50%);
    }
}

.animate-auto-scroll-slow {
    animation: auto-scroll-slow 20s linear infinite;
}

.hover\:pause-animation:hover {
    animation-play-state: paused;
}

/* Enhanced Team Card Animations */
.team-card {
    perspective: 1000px;
}

.team-card:hover {
    transform-style: preserve-3d;
}

/* Fix label positioning */
.team-card .relative {
    overflow: visible !important;
}

/* Manual scroll styles */
.scroll-container {
    position: relative;
}

.scroll-container:hover .animate-auto-scroll-slow {
    animation-play-state: paused;
}

.scrollbar-hide {
  -ms-overflow-style: none;  /* IE and Edge */
  scrollbar-width: none;     /* Firefox */
}

.scrollbar-hide::-webkit-scrollbar {
  display: none;             /* Chrome, Safari */
}

/* Team Section Vertical Animated Background */
.team-section-animated {
    background: linear-gradient(180deg, #e4e8eb 0%, #8d9093 40%, #4a94a5 100%);
    background-size: 100% 200%;
    animation: gradientVertical 8s ease-in-out infinite;
}

@keyframes gradientVertical {
    0% {
        background-position: 0% 0%;
    }
    50% {
        background-position: 0% 100%;
    }
    100% {
        background-position: 0% 0%;
    }
}
</style>

<script>

document.addEventListener("DOMContentLoaded", function () {
    const scrollContainer = document.querySelector(".team-scroll");

    let isUserScrolling = false;

    // Deteksi scroll manual
    scrollContainer.addEventListener("scroll", () => {
        isUserScrolling = true;
    });

    // Fungsi untuk looping scroll
    function autoScrollLoop() {
        const scrollLeft = scrollContainer.scrollLeft;
        const maxScrollLeft = scrollContainer.scrollWidth - scrollContainer.clientWidth;

        // Jika sudah mencapai ujung kanan, kembalikan ke awal
        if (scrollLeft >= maxScrollLeft - 1) {
        scrollContainer.scrollTo({ left: 0, behavior: "smooth" });
        } else {
        scrollContainer.scrollBy({ left: 1, behavior: "smooth" });
        }
    }

    // Jalankan scroll otomatis tiap interval
    let scrollInterval = setInterval(autoScrollLoop, 10);

    // Reset scroll otomatis jika pengguna scroll secara manual
    scrollContainer.addEventListener("mouseover", () => {
        clearInterval(scrollInterval);
    });

    scrollContainer.addEventListener("mouseleave", () => {
        scrollInterval = setInterval(autoScrollLoop, 30);
    });
    });
</script>



@endpush
