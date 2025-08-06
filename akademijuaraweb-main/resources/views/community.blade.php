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
                <h1 class="text-4xl md:text-6xl  mb-4 tracking-[0.2em] text-white text-center" style="font-family: 'poppins'; font-weight: 700;">
                    AKADEMI JUARA
                </h1>
                <p style="font-family: 'Open Sans', sans-serif; font-weight: 700;" class="text-lg md:text-xl animate-slide-in-right">
                    A place for learners and ready to help you broaden your knowledge
                </p>
            </div>
        </div>
    </div>
</section>

<section class="py-16 bg-white">
    <div class="container mx-auto px-4">
        <div class="text-center mb-12">
            <h2 class="text-4xl font-bold text-gray-800 mb-6">Join Our Community</h2>
            <p class="text-xl text-gray-600 max-w-3xl mx-auto">Connect with fellow learners, share knowledge, and grow together in our vibrant community.</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            <!-- Feature 1 -->
            <div class="feature-card group text-center p-8 bg-gradient-to-br from-blue-50 to-blue-100 rounded-2xl hover:shadow-xl transition-all duration-300 transform hover:scale-105">
                <div class="w-16 h-16 bg-primary rounded-full flex items-center justify-center mx-auto mb-6 group-hover:scale-110 transition-transform duration-300">
                    <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path>
                    </svg>
                </div>
                <h3 class="text-xl font-bold text-gray-800 mb-4">Networking</h3>
                <p class="text-gray-600">Connect with like-minded individuals and build lasting professional relationships.</p>
            </div>

            <!-- Feature 2 -->
            <div class="feature-card group text-center p-8 bg-gradient-to-br from-green-50 to-green-100 rounded-2xl hover:shadow-xl transition-all duration-300 transform hover:scale-105">
                <div class="w-16 h-16 bg-green-600 rounded-full flex items-center justify-center mx-auto mb-6 group-hover:scale-110 transition-transform duration-300">
                    <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.746 0 3.332.477 4.5 1.253v13C20.832 18.477 19.246 18 17.5 18c-1.746 0-3.332.477-4.5 1.253"></path>
                    </svg>
                </div>
                <h3 class="text-xl font-bold text-gray-800 mb-4">Knowledge Sharing</h3>
                <p class="text-gray-600">Share experiences, learn from others, and contribute to collective growth.</p>
            </div>

            <!-- Feature 3 -->
            <div class="feature-card group text-center p-8 bg-gradient-to-br from-purple-50 to-purple-100 rounded-2xl hover:shadow-xl transition-all duration-300 transform hover:scale-105">
                <div class="w-16 h-16 bg-purple-600 rounded-full flex items-center justify-center mx-auto mb-6 group-hover:scale-110 transition-transform duration-300">
                    <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4M7.835 4.697a3.42 3.42 0 001.946-.806 3.42 3.42 0 014.438 0 3.42 3.42 0 001.946.806 3.42 3.42 0 013.138 3.138 3.42 3.42 0 00.806 1.946 3.42 3.42 0 010 4.438 3.42 3.42 0 00-.806 1.946 3.42 3.42 0 01-3.138 3.138 3.42 3.42 0 00-1.946.806 3.42 3.42 0 01-4.438 0 3.42 3.42 0 00-1.946-.806 3.42 3.42 0 01-3.138-3.138 3.42 3.42 0 00-.806-1.946 3.42 3.42 0 010-4.438 3.42 3.42 0 00.806-1.946 3.42 3.42 0 013.138-3.138z"></path>
                    </svg>
                </div>
                <h3 class="text-xl font-bold text-gray-800 mb-4">Achievements</h3>
                <p class="text-gray-600">Celebrate milestones, get recognition, and inspire others with your success.</p>
            </div>
        </div>

        <!-- CTA -->
        <div class="text-center mt-12">
            <a href="https://docs.google.com/forms/d/e/1FAIpQLSeKKNBrocPoDmrgwow483WLBBgkAQnyKqOUmOrLVLZ1AiDthg/viewform"
                class="inline-block bg-primary text-white px-8 py-4 rounded-full font-bold text-lg hover:bg-opacity-90 hover:scale-105 transition-all duration-300 shadow-lg hover:shadow-xl">
                JOIN OUR COMMUNITY NOW
            </a>
        </div>
    </div>
</section>

{{-- <!-- AJ Family Section -->
<section class="py-16 bg-white">
    <div class="container mx-auto px-4">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-12 items-center">
            <!-- Logo -->
            <div class="text-center mb-8 md:mb-0">
                <img src="{{ asset('assets/1.png') }}" alt="Logo AJ" class="max-w-full h-auto mx-auto hover:scale-105 transition-transform duration-300">
            </div>

            <!-- Text -->
            <div class="text-center md:text-left">
                <h2 class="text-4xl md:text-5xl font-bold text-primary mb-6 animate-slide-in-right">AJ BIG FAMILY</h2>
                <p class="text-xl text-gray-700 animate-fade-in-delayed">Explore our fascinating stories in our blog and be part of us!</p>
            </div>
        </div>
    </div>
</section> --}}

<!-- Events Section -->
<section class="py-20 bg-gradient-to-br from-indigo-900 via-blue-900 to-grey-900 relative overflow-hidden">
    <!-- Animated Background Elements -->
    <div class="absolute inset-0 overflow-hidden">
        <div class="absolute -top-4 -left-4 w-72 h-72 bg-purple-300 rounded-full mix-blend-multiply filter blur-xl opacity-20 animate-blob"></div>
        <div class="absolute -top-4 -right-4 w-72 h-72 bg-yellow-300 rounded-full mix-blend-multiply filter blur-xl opacity-20 animate-blob animation-delay-2000"></div>
        <div class="absolute -bottom-8 left-20 w-72 h-72 bg-pink-300 rounded-full mix-blend-multiply filter blur-xl opacity-20 animate-blob animation-delay-4000"></div>
    </div>

    <div class="container mx-auto px-4 relative z-10">
        <div class="text-center mb-16">
            <h2 class="text-5xl md:text-6xl font-bold text-white mb-6 animate-pulse-glow">
                <span class="bg-gradient-to-r from-yellow-400 via-pink-500 to-purple-600 bg-clip-text text-transparent">
                    EVENTS
                </span>
            </h2>
            <p class="text-xl text-gray-200 animate-fade-in-up">Discover Amazing Events & Join Our Community</p>
        </div>

        <!-- Events Grid -->
        <div class="overflow-hidden w-full">
            <div id="events-scroll" class="flex w-max animate-auto-scroll-fast hover:pause-animation gap-8 transition-all duration-300 cursor-grab active:cursor-grabbing" onmousedown="startEventDrag(event)" onmousemove="dragEvent(event)" onmouseup="endEventDrag()" onmouseleave="endEventDrag()">
            <!-- Event 1 -->
            <div class="event-card group flex-shrink-0 w-72">
                <div class="relative bg-white rounded-3xl shadow-2xl hover:shadow-purple-500/25 transition-all duration-500 transform hover:scale-105 hover:-rotate-2 overflow-hidden backdrop-blur-sm bg-opacity-95">
                    <div class="absolute inset-0 bg-gradient-to-br from-blue-400/20 to-purple-600/20 opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
                    <div class="relative overflow-hidden">
                        <img src="{{ asset('assets/2.png') }}" class="w-full h-48 object-cover group-hover:scale-125 transition-transform duration-700" alt="English Course">
                        <div class="absolute inset-0 bg-black bg-opacity-0 group-hover:bg-opacity-20 transition-all duration-300"></div>
                        <div class="absolute top-4 left-4 bg-blue-500 text-white px-3 py-1 rounded-full text-sm font-semibold transition-all duration-300">
                            Featured
                        </div>
                    </div>
                    <div class="p-6 text-center relative">
                        <h3 class="text-xl font-bold text-gray-800 mb-2 group-hover:text-blue-600 transition-colors duration-300">English Course</h3>
                        <p class="text-gray-600 text-sm mb-2">Private Class</p>
                        <p class="text-gray-500 text-sm mb-4">29 Agustus 2024</p>
                        <button class="bg-gradient-to-r from-yellow-400 to-orange-500 text-white px-6 py-3 rounded-full font-bold hover:from-yellow-500 hover:to-orange-600 hover:scale-110 hover:shadow-lg transition-all duration-300 transform hover:-translate-y-1">
                            Join Now
                        </button>
                    </div>
                </div>
            </div>

            <!-- Event 2 -->
            <div class="event-card group flex-shrink-0 w-72">
                <div class="relative bg-white rounded-3xl shadow-2xl hover:shadow-pink-500/25 transition-all duration-500 transform hover:scale-105 hover:rotate-2 overflow-hidden backdrop-blur-sm bg-opacity-95">
                    <div class="absolute inset-0 bg-gradient-to-br from-pink-400/20 to-red-600/20 opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
                    <div class="relative overflow-hidden">
                        <img src="{{ asset('assets/2.png') }}" class="w-full h-48 object-cover group-hover:scale-125 transition-transform duration-700" alt="KTI Writing">
                        <div class="absolute inset-0 bg-black bg-opacity-0 group-hover:bg-opacity-20 transition-all duration-300"></div>
                        <div class="absolute top-4 left-4 bg-pink-500 text-white px-3 py-1 rounded-full text-sm font-semibold transition-all duration-300">
                            Popular
                        </div>
                    </div>
                    <div class="p-6 text-center relative">
                        <h3 class="text-xl font-bold text-gray-800 mb-2 group-hover:text-pink-600 transition-colors duration-300">KTI Writing</h3>
                        <p class="text-gray-600 text-sm mb-2">Open Discussion</p>
                        <p class="text-gray-500 text-sm mb-4">29 Agustus 2024</p>
                        <button class="bg-gradient-to-r from-pink-400 to-purple-500 text-white px-6 py-3 rounded-full font-bold hover:from-pink-500 hover:to-purple-600 hover:scale-110 hover:shadow-lg transition-all duration-300 transform hover:-translate-y-1">
                            Join Now
                        </button>
                    </div>
                </div>
            </div>

            <!-- Event 3 -->
            <div class="event-card group flex-shrink-0 w-72">
                <div class="relative bg-white rounded-3xl shadow-2xl hover:shadow-green-500/25 transition-all duration-500 transform hover:scale-105 hover:-rotate-1 overflow-hidden backdrop-blur-sm bg-opacity-95">
                    <div class="absolute inset-0 bg-gradient-to-br from-green-400/20 to-teal-600/20 opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
                    <div class="relative overflow-hidden">
                        <img src="{{ asset('assets/2.png') }}" class="w-full h-48 object-cover group-hover:scale-125 transition-transform duration-700" alt="UTBK Class">
                        <div class="absolute inset-0 bg-black bg-opacity-0 group-hover:bg-opacity-20 transition-all duration-300"></div>
                        <div class="absolute top-4 left-4 bg-green-500 text-white px-3 py-1 rounded-full text-sm font-semibold transition-all duration-300">
                            Intensive
                        </div>
                    </div>
                    <div class="p-6 text-center relative">
                        <h3 class="text-xl font-bold text-gray-800 mb-2 group-hover:text-green-600 transition-colors duration-300">UTBK Class</h3>
                        <p class="text-gray-600 text-sm mb-2">Intensive</p>
                        <p class="text-gray-500 text-sm mb-4">29 Agustus 2024</p>
                        <button class="bg-gradient-to-r from-green-400 to-teal-500 text-white px-6 py-3 rounded-full font-bold hover:from-green-500 hover:to-teal-600 hover:scale-110 hover:shadow-lg transition-all duration-300 transform hover:-translate-y-1">
                            Join Now
                        </button>
                    </div>
                </div>
            </div>

            <!-- Event 4 -->
            <div class="event-card group flex-shrink-0 w-72">
                <div class="relative bg-white rounded-3xl shadow-2xl hover:shadow-indigo-500/25 transition-all duration-500 transform hover:scale-105 hover:rotate-1 overflow-hidden backdrop-blur-sm bg-opacity-95">
                    <div class="absolute inset-0 bg-gradient-to-br from-indigo-400/20 to-blue-600/20 opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
                    <div class="relative overflow-hidden">
                        <img src="{{ asset('assets/2.png') }}" class="w-full h-48 object-cover group-hover:scale-125 transition-transform duration-700" alt="Debate Club">
                        <div class="absolute inset-0 bg-black bg-opacity-0 group-hover:bg-opacity-20 transition-all duration-300"></div>
                        <div class="absolute top-4 left-4 bg-indigo-500 text-white px-3 py-1 rounded-full text-sm font-semibold transition-all duration-300">
                            Coming Soon
                        </div>
                    </div>
                    <div class="p-6 text-center relative">
                        <h3 class="text-xl font-bold text-gray-800 mb-2 group-hover:text-indigo-600 transition-colors duration-300">Debate Club</h3>
                        <p class="text-gray-600 text-sm mb-2">Interactive Session</p>
                        <p class="text-gray-500 text-sm mb-4">Coming Soon</p>
                        <button class="bg-gradient-to-r from-indigo-400 to-blue-500 text-white px-6 py-3 rounded-full font-bold hover:from-indigo-500 hover:to-blue-600 hover:scale-110 hover:shadow-lg transition-all duration-300 transform hover:-translate-y-1">
                            Join Now
                        </button>
                    </div>
                </div>
            </div>

            <!-- Duplicate for infinite scroll -->
            <!-- Event 1 Copy -->
            <div class="event-card group flex-shrink-0 w-72">
                <div class="relative bg-white rounded-3xl shadow-2xl hover:shadow-purple-500/25 transition-all duration-500 transform hover:scale-105 hover:-rotate-2 overflow-hidden backdrop-blur-sm bg-opacity-95">
                    <div class="absolute inset-0 bg-gradient-to-br from-blue-400/20 to-purple-600/20 opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
                    <div class="relative overflow-hidden">
                        <img src="{{ asset('assets/2.png') }}" class="w-full h-48 object-cover group-hover:scale-125 transition-transform duration-700" alt="English Course">
                        <div class="absolute inset-0 bg-black bg-opacity-0 group-hover:bg-opacity-20 transition-all duration-300"></div>
                        <div class="absolute top-4 left-4 bg-blue-500 text-white px-3 py-1 rounded-full text-sm font-semibold transition-all duration-300">
                            Featured
                        </div>
                    </div>
                    <div class="p-6 text-center relative">
                        <h3 class="text-xl font-bold text-gray-800 mb-2 group-hover:text-blue-600 transition-colors duration-300">English Course</h3>
                        <p class="text-gray-600 text-sm mb-2">Private Class</p>
                        <p class="text-gray-500 text-sm mb-4">29 Agustus 2024</p>
                        <button class="bg-gradient-to-r from-yellow-400 to-orange-500 text-white px-6 py-3 rounded-full font-bold hover:from-yellow-500 hover:to-orange-600 hover:scale-110 hover:shadow-lg transition-all duration-300 transform hover:-translate-y-1">
                            Join Now
                        </button>
                    </div>
                </div>
            </div>

            <!-- Event 2 Copy -->
            <div class="event-card group flex-shrink-0 w-72">
                <div class="relative bg-white rounded-3xl shadow-2xl hover:shadow-pink-500/25 transition-all duration-500 transform hover:scale-105 hover:rotate-2 overflow-hidden backdrop-blur-sm bg-opacity-95">
                    <div class="absolute inset-0 bg-gradient-to-br from-pink-400/20 to-red-600/20 opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
                    <div class="relative overflow-hidden">
                        <img src="{{ asset('assets/2.png') }}" class="w-full h-48 object-cover group-hover:scale-125 transition-transform duration-700" alt="KTI Writing">
                        <div class="absolute inset-0 bg-black bg-opacity-0 group-hover:bg-opacity-20 transition-all duration-300"></div>
                        <div class="absolute top-4 left-4 bg-pink-500 text-white px-3 py-1 rounded-full text-sm font-semibold transition-all duration-300">
                            Popular
                        </div>
                    </div>
                    <div class="p-6 text-center relative">
                        <h3 class="text-xl font-bold text-gray-800 mb-2 group-hover:text-pink-600 transition-colors duration-300">KTI Writing</h3>
                        <p class="text-gray-600 text-sm mb-2">Open Discussion</p>
                        <p class="text-gray-500 text-sm mb-4">29 Agustus 2024</p>
                        <button class="bg-gradient-to-r from-pink-400 to-purple-500 text-white px-6 py-3 rounded-full font-bold hover:from-pink-500 hover:to-purple-600 hover:scale-110 hover:shadow-lg transition-all duration-300 transform hover:-translate-y-1">
                            Join Now
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
        <!-- View More Button -->
    <div class="text-center mt-12">
        <a href="{{ route('events') }}">
            <button class="bg-gradient-to-r from-purple-600 via-pink-600 to-indigo-600 text-white px-12 py-4 rounded-full font-bold text-lg hover:scale-110 hover:shadow-2xl transition-all duration-300 transform hover:-translate-y-2 animate-pulse-glow-button">
                View All Events
            </button>
        </a>
    </div>
</section>

<!-- Blog Section -->
<section class="py-20 bg-gradient-to-br from-gray-50 via-white to-blue-50 relative overflow-hidden">
    <!-- Animated Background -->
    <div class="absolute inset-0 overflow-hidden">
        <div class="absolute top-10 left-10 w-64 h-64 bg-blue-200 rounded-full mix-blend-multiply filter blur-xl opacity-30 animate-float"></div>
        <div class="absolute top-10 right-10 w-64 h-64 bg-purple-200 rounded-full mix-blend-multiply filter blur-xl opacity-30 animate-float-delayed"></div>
        <div class="absolute bottom-10 left-1/2 w-64 h-64 bg-pink-200 rounded-full mix-blend-multiply filter blur-xl opacity-30 animate-float-slow"></div>
    </div>

    <div class="container mx-auto px-4 relative z-10">
        <div class="text-center mb-16">
            <h2 class="text-5xl md:text-6xl font-bold mb-6">
                <span class="bg-gradient-to-r from-blue-600 via-purple-600 to-indigo-800 bg-clip-text text-transparent animate-gradient-x">
                    Our Blog
                </span>
            </h2>
            <p class="text-xl text-gray-600 max-w-3xl mx-auto">Discover inspiring stories, educational insights, and community updates from our amazing journey</p>
        </div>

        <!-- Featured Blog Post -->
        <div class="mb-16">
            <div class="bg-white rounded-3xl shadow-2xl overflow-hidden transform hover:scale-[1.02] transition-all duration-500 hover:shadow-purple-500/20">
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-0">
                    <div class="relative overflow-hidden group">
                        <img src="{{ asset('assets/2.png') }}" alt="Featured Post" class="w-full h-80 lg:h-full object-cover group-hover:scale-110 transition-transform duration-700">
                        <div class="absolute inset-0 bg-gradient-to-r from-blue-600/20 to-purple-600/20 opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
                        <div class="absolute top-6 left-6 bg-yellow-500 text-black px-4 py-2 rounded-full font-bold text-sm transform -translate-y-3 group-hover:translate-y-7 transition-transform duration-300">
                            Featured
                        </div>
                    </div>
                    <div class="p-8 lg:p-12 flex flex-col justify-center">
                        <div class="flex items-center mb-4">
                            <span class="bg-blue-100 text-blue-800 px-3 py-1 rounded-full text-sm font-semibold mr-3">Education</span>
                            <span class="text-gray-500 text-sm">December 15, 2024</span>
                        </div>
                        <h3 class="text-3xl font-bold text-gray-900 mb-4 hover:text-blue-600 transition-colors duration-300">
                            Transforming Education Through Community Learning
                        </h3>
                        <p class="text-gray-600 text-lg leading-relaxed mb-6">
                            Discover how our community-driven approach is revolutionizing the way students learn and grow. From collaborative projects to peer mentoring, see the impact of collective knowledge sharing.
                        </p>
                        <div class="flex items-center justify-between">
                            <div class="flex items-center">
                                <img src="{{ asset('assets/2.png') }}" alt="Author" class="w-10 h-10 rounded-full mr-3">
                                <div>
                                    <p class="font-semibold text-gray-900">Akademi Juara Team</p>
                                    <p class="text-gray-500 text-sm">5 min read</p>
                                </div>
                            </div>
                            <button class="bg-gradient-to-r from-blue-500 to-purple-600 text-white px-6 py-3 rounded-full font-semibold hover:scale-105 hover:shadow-lg transition-all duration-300">
                                Read More
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Blog Grid -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            <!-- Blog Post 1 -->
            <article class="blog-card group">
                <div class="bg-white rounded-2xl shadow-xl hover:shadow-2xl transition-all duration-500 transform hover:scale-105 hover:-rotate-1 overflow-hidden">
                    <div class="relative overflow-hidden">
                        <img src="{{ asset('assets/2.png') }}" alt="Blog Post" class="w-full h-48 object-cover group-hover:scale-125 transition-transform duration-700">
                        <div class="absolute inset-0 bg-gradient-to-t from-black/50 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
                        <div class="absolute bottom-4 left-4 right-4 transition-all duration-300">
                            <span class="bg-green-500 text-white px-3 py-1 rounded-full text-sm font-semibold">Success Story</span>
                        </div>
                    </div>
                    <div class="p-6">
                        <div class="flex items-center text-sm text-gray-500 mb-3">
                            <span>December 10, 2024</span>
                            <span class="mx-2">•</span>
                            <span>3 min read</span>
                        </div>
                        <h3 class="text-xl font-bold text-gray-900 mb-3 group-hover:text-green-600 transition-colors duration-300">
                            Student Achieves International Recognition
                        </h3>
                        <p class="text-gray-600 mb-4 line-clamp-3">
                            Learn how one of our students won an international competition after joining our English mastery program...
                        </p>
                        <div class="flex items-center justify-between">
                            <div class="flex items-center">
                                <img src="{{ asset('assets/2.png') }}" alt="Author" class="w-8 h-8 rounded-full mr-2">
                                <span class="text-sm text-gray-700">Admin AJ</span>
                            </div>
                            <button class="text-green-600 font-semibold hover:text-green-700 hover:scale-105 transition-all duration-300">
                                Read More →
                            </button>
                        </div>
                    </div>
                </div>
            </article>

            <!-- Blog Post 2 -->
            <article class="blog-card group">
                <div class="bg-white rounded-2xl shadow-xl hover:shadow-2xl transition-all duration-500 transform hover:scale-105 hover:rotate-1 overflow-hidden">
                    <div class="relative overflow-hidden">
                        <img src="{{ asset('assets/2.png') }}" alt="Blog Post" class="w-full h-48 object-cover group-hover:scale-125 transition-transform duration-700">
                        <div class="absolute inset-0 bg-gradient-to-t from-black/50 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
            <div class="absolute bottom-4 left-4 right-4 transition-all duration-300">
                <span class="bg-blue-500 text-white px-3 py-1 rounded-full text-sm font-semibold shadow-lg">
                    Tips & Tricks
                </span>
            </div>

                    </div>
                    <div class="p-6">
                        <div class="flex items-center text-sm text-gray-500 mb-3">
                            <span>December 8, 2024</span>
                            <span class="mx-2">•</span>
                            <span>5 min read</span>
                        </div>
                        <h3 class="text-xl font-bold text-gray-900 mb-3 group-hover:text-blue-600 transition-colors duration-300">
                            5 Effective Study Techniques for Online Learning
                        </h3>
                        <p class="text-gray-600 mb-4 line-clamp-3">
                            Maximize your online learning experience with these proven study techniques that our top students swear by...
                        </p>
                        <div class="flex items-center justify-between">
                            <div class="flex items-center">
                                <img src="{{ asset('assets/2.png') }}" alt="Author" class="w-8 h-8 rounded-full mr-2">
                                <span class="text-sm text-gray-700">Mentor Team</span>
                            </div>
                            <button class="text-blue-600 font-semibold hover:text-blue-700 hover:scale-105 transition-all duration-300">
                                Read More →
                            </button>
                        </div>
                    </div>
                </div>
            </article>

            <!-- Blog Post 3 -->
            <article class="blog-card group">
                <div class="bg-white rounded-2xl shadow-xl hover:shadow-2xl transition-all duration-500 transform hover:scale-105 hover:-rotate-1 overflow-hidden">
                    <div class="relative overflow-hidden">
                        <img src="{{ asset('assets/2.png') }}" alt="Blog Post" class="w-full h-48 object-cover group-hover:scale-125 transition-transform duration-700">
                        <div class="absolute inset-0 bg-gradient-to-t from-black/50 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
                        <div class="absolute bottom-4 left-4 right-4 transition-all duration-300">
                            <span class="bg-purple-500 text-white px-3 py-1 rounded-full text-sm font-semibold">Community</span>
                        </div>
                    </div>
                    <div class="p-6">
                        <div class="flex items-center text-sm text-gray-500 mb-3">
                            <span>December 5, 2024</span>
                            <span class="mx-2">•</span>
                            <span>4 min read</span>
                        </div>
                        <h3 class="text-xl font-bold text-gray-900 mb-3 group-hover:text-purple-600 transition-colors duration-300">
                            Building Connections in Our Learning Community
                        </h3>
                        <p class="text-gray-600 mb-4 line-clamp-3">
                            Discover the power of peer learning and how our community members support each other's growth journey...
                        </p>
                        <div class="flex items-center justify-between">
                            <div class="flex items-center">
                                <img src="{{ asset('assets/2.png') }}" alt="Author" class="w-8 h-8 rounded-full mr-2">
                                <span class="text-sm text-gray-700">Community Team</span>
                            </div>
                            <button class="text-purple-600 font-semibold hover:text-purple-700 hover:scale-105 transition-all duration-300">
                                Read More →
                            </button>
                        </div>
                    </div>
                </div>
            </article>
        </div>

        <!-- View All Blogs Button -->
        <div class="text-center mt-12">
            <a href="{{ route('blog') }}" class="inline-block bg-gradient-to-r from-blue-600 via-purple-600 to-indigo-600 text-white px-12 py-4 rounded-full font-bold text-lg hover:scale-110 hover:shadow-2xl transition-all duration-300 transform hover:-translate-y-2 relative overflow-hidden group">
                <span class="relative z-10">Explore All Blog Posts</span>
                <div class="absolute inset-0 bg-gradient-to-r from-indigo-600 via-purple-600 to-blue-600 transform scale-x-0 group-hover:scale-x-100 transition-transform duration-300 origin-left"></div>
            </a>
        </div>
    </div>
</section>



<!-- Community Features Section -->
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

@keyframes fade-in-delayed {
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

.animate-fade-in-delayed {
    animation: fade-in-delayed 1s ease-out 0.6s both;
}

/* Custom scrollbar for events section */
.overflow-x-auto::-webkit-scrollbar {
    height: 8px;
}

.overflow-x-auto::-webkit-scrollbar-track {
    background: #f1f1f1;
    border-radius: 4px;
}

.overflow-x-auto::-webkit-scrollbar-thumb {
    background: var(--color-primary);
    border-radius: 4px;
}

.overflow-x-auto::-webkit-scrollbar-thumb:hover {
    background: #034854;
}
/* Advanced Animations */
@keyframes blob {
    0% { transform: translate(0px, 0px) scale(1); }
    33% { transform: translate(30px, -50px) scale(1.1); }
    66% { transform: translate(-20px, 20px) scale(0.9); }
    100% { transform: translate(0px, 0px) scale(1); }
}

@keyframes pulse-glow {
    0%, 100% {
        text-shadow: 0 0 20px rgba(255, 255, 255, 0.5);
        transform: scale(1);
    }
    50% {
        text-shadow: 0 0 30px rgba(255, 255, 255, 0.8);
        transform: scale(1.02);
    }
}

@keyframes pulse-glow-button {
    0%, 100% {
        box-shadow: 0 0 20px rgba(147, 51, 234, 0.4);
    }
    50% {
        box-shadow: 0 0 40px rgba(147, 51, 234, 0.8);
    }
}

@keyframes gradient-x {
    0%, 100% { background-position: 0% 50%; }
    50% { background-position: 100% 50%; }
}

@keyframes float {
    0%, 100% { transform: translateY(0px) rotate(0deg); }
    33% { transform: translateY(-20px) rotate(1deg); }
    66% { transform: translateY(-10px) rotate(-1deg); }
}

@keyframes float-delayed {
    0%, 100% { transform: translateY(0px) rotate(0deg); }
    33% { transform: translateY(-15px) rotate(-1deg); }
    66% { transform: translateY(-25px) rotate(1deg); }
}

@keyframes float-slow {
    0%, 100% { transform: translateY(0px) rotate(0deg); }
    50% { transform: translateY(-30px) rotate(2deg); }
}

/* Animation Classes */
.animate-blob {
    animation: blob 7s infinite;
}

.animation-delay-2000 {
    animation-delay: 2s;
}

.animation-delay-4000 {
    animation-delay: 4s;
}

.animate-pulse-glow {
    animation: pulse-glow 3s ease-in-out infinite;
}

.animate-pulse-glow-button {
    animation: pulse-glow-button 2s ease-in-out infinite;
}

.animate-gradient-x {
    background-size: 200% 200%;
    animation: gradient-x 3s ease infinite;
}

.animate-float {
    animation: float 6s ease-in-out infinite;
}

.animate-float-delayed {
    animation: float-delayed 8s ease-in-out infinite;
}

.animate-float-slow {
    animation: float-slow 10s ease-in-out infinite;
}

/* Utility Classes */
.line-clamp-3 {
    display: -webkit-box;
    -webkit-line-clamp: 3;
    -webkit-box-orient: vertical;
    overflow: hidden;
}

/* Auto Scroll Animation for Events */
@keyframes auto-scroll-fast {
    0% {
        transform: translateX(0);
    }
    100% {
        transform: translateX(-50%);
    }
}

.animate-auto-scroll-fast {
    animation: auto-scroll-fast 15s linear infinite;
}

.hover\:pause-animation:hover {
    animation-play-state: paused;
}

/* Enhanced Event Card Animations */
.event-card {
    perspective: 1000px;
}

.event-card:hover {
    transform-style: preserve-3d;
}

/* Advanced hover effects for event cards */
.event-card:hover .relative {
    transform: rotateY(5deg);
    transition: transform 0.5s ease;
}

.event-card .bg-gradient-to-br {
    transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
}

.event-card:hover .bg-gradient-to-br {
    background-size: 110% 110%;
}

/* Manual scroll support for events */
.event-scroll-container {
    position: relative;
}

.event-scroll-container:hover .animate-auto-scroll-fast {
    animation-play-state: paused;
}
</style>

<script>
let isEventDragging = false;
let eventStartX = 0;
let eventScrollLeft = 0;
let currentEventElement = null;

function startEventDrag(e) {
    isEventDragging = true;
    currentEventElement = document.getElementById('events-scroll');
    eventStartX = e.pageX - currentEventElement.offsetLeft;
    eventScrollLeft = currentEventElement.scrollLeft;
    currentEventElement.style.cursor = 'grabbing';
    currentEventElement.style.animationPlayState = 'paused';
}

function dragEvent(e) {
    if (!isEventDragging || !currentEventElement) return;
    e.preventDefault();
    const x = e.pageX - currentEventElement.offsetLeft;
    const walk = (x - eventStartX) * 2;
    currentEventElement.scrollLeft = eventScrollLeft - walk;
}

function endEventDrag() {
    if (!currentEventElement) return;
    isEventDragging = false;
    currentEventElement.style.cursor = 'grab';
    currentEventElement.style.animationPlayState = 'running';
    currentEventElement = null;
}

// Add scroll wheel support for events
document.addEventListener('DOMContentLoaded', function() {
    const eventContainer = document.getElementById('events-scroll');

    if (eventContainer) {
        eventContainer.addEventListener('wheel', function(e) {
            e.preventDefault();
            this.scrollLeft += e.deltaY;
        });
    }
});
</script>

@endpush
