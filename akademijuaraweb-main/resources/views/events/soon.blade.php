@extends('events.layouts.app')

@section('title', 'Coming Soon Events - Akademi Juara | Upcoming Learning Experiences')
@section('description', 'Discover upcoming events at Akademi Juara - exciting new courses, workshops, and educational programs launching soon. Be the first to register!')

@section('content')
<!-- Hero Section -->
<section class="bg-gradient-to-br from-blue-100 via-indigo-100 to-pink-100 py-24 px-6">
    <div class="max-w-4xl mx-auto text-center space-y-6">

    <h1 class="text-4xl md:text-5xl font-extrabold text-gray-800 leading-tight animate-fade-in-up">
        Join the <span class="text-indigo-500">Biggest Learning</span> Event of the Year!
        </h1>

        <p class="text-gray-600 text-lg md:text-xl max-w-2xl mx-auto animate-fade-in-up delay-100">
        Connect with mentors, win prizes, and level up your skills in an exciting 3-day journey full of inspiration and growth.
        </p>

        <div class="flex justify-center flex-col sm:flex-row gap-4">
            <button onclick="scrollToSection('events')" class="glass-effect px-8 py-4 rounded-full font-semibold text-slate-800 hover:scale-105 hover:shadow-xl transition-all duration-300 border border-white/30">
                Explore Events
            </button>
            <button onclick="scrollToSection('newsletter')" class="bg-gradient-to-r from-cyan-300 to-indigo-600 text-white px-8 py-4 rounded-full font-semibold hover:scale-105 hover:shadow-xl transition-all duration-300">
                Join Community
            </button>
        </div>

    </div>
</section>

<!-- Filter Section -->
<section id="filter" class="py-4 glass-effect sticky top-16 z-30 border-b border-white/20">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex flex-wrap justify-center gap-3">
            <a href="{{ url('/events') }}" class="blog-filter">
                <span class="relative z-10">All Events</span>
                <div class="hover-bg"></div>
            </a>
            <a href="{{ url('/events/featured') }}" class="blog-filter">
                <span class="relative z-10">Featured</span>
                <div class="hover-bg"></div>
            </a>
            <a href="{{ url('/events/popular') }}" class="blog-filter">
                <span class="relative z-10">Popular</span>
                <div class="hover-bg"></div>
            </a>
            <a href="{{ url('/events/soon') }}" class="blog-filter active">
                <span class="relative z-10">Coming Soon</span>
                <div class="hover-bg"></div>
            </a>
        </div>
    </div>
</section>

<!-- Coming Soon Events Section -->
<section id="coming-soon-events" class="py-20 bg-gradient-to-br from-orange-900 via-amber-900 to-yellow-900 relative overflow-hidden">
    <!-- Animated Background Elements -->
    <div class="absolute inset-0 overflow-hidden">
        <div class="absolute -top-4 -left-4 w-72 h-72 bg-orange-300 rounded-full mix-blend-multiply filter blur-xl opacity-20 animate-blob"></div>
        <div class="absolute -top-4 -right-4 w-72 h-72 bg-amber-300 rounded-full mix-blend-multiply filter blur-xl opacity-20 animate-blob animation-delay-2000"></div>
        <div class="absolute -bottom-8 left-20 w-72 h-72 bg-yellow-300 rounded-full mix-blend-multiply filter blur-xl opacity-20 animate-blob animation-delay-4000"></div>
    </div>

    <div class="container mx-auto px-4 relative z-10">
        <div class="text-center mb-16">
            <h2 class="text-5xl md:text-6xl font-bold text-white mb-6 animate-pulse-glow">
                <span class="bg-gradient-to-r from-orange-400 via-amber-400 to-yellow-400 bg-clip-text text-transparent">
                    COMING SOON
                </span>
            </h2>
            <p class="text-xl text-gray-200 animate-fade-in-up">Exciting New Events & Revolutionary Learning Experiences</p>
        </div>

        <!-- Coming Soon Events Grid -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8 max-w-7xl mx-auto">
            <!-- Soon Event 1 -->
            <div class="event-card group">
                <div class="relative bg-white rounded-3xl shadow-2xl hover:shadow-orange-500/25 transition-all duration-500 transform hover:scale-105 hover:-rotate-1 overflow-hidden backdrop-blur-sm bg-opacity-95">
                    <div class="absolute inset-0 bg-gradient-to-br from-orange-400/20 to-red-600/20 opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
                    <div class="relative overflow-hidden">
                        <img src="{{ asset('assets/2.png') }}" class="w-full h-48 object-cover group-hover:scale-125 transition-transform duration-700 filter grayscale group-hover:grayscale-0" alt="AI & Machine Learning Course">
                        <div class="absolute inset-0 bg-black bg-opacity-30 group-hover:bg-opacity-10 transition-all duration-300"></div>
                        <div class="absolute top-4 left-4 bg-gradient-to-r from-orange-400 to-red-500 text-white px-3 py-1 rounded-full text-sm font-semibold flex items-center gap-1 animate-pulse">
                            🚀 Coming Soon
                        </div>
                        <div class="absolute top-4 right-4 bg-orange-500 text-white px-2 py-1 rounded-full text-xs font-bold">
                            JANUARY 2025
                        </div>
                        <div class="absolute inset-0 flex items-center justify-center">
                            <div class="bg-white/90 text-orange-600 px-4 py-2 rounded-full font-bold text-lg backdrop-blur-sm">
                                Coming Soon!
                            </div>
                        </div>
                    </div>
                    <div class="p-6 text-center relative">
                        <h3 class="text-xl font-bold text-gray-800 mb-2 group-hover:text-orange-600 transition-colors duration-300">AI & Machine Learning for Teens</h3>
                        <p class="text-gray-600 text-sm mb-2">Revolutionary Tech Course</p>
                        <p class="text-gray-500 text-sm mb-2">Launch: January 15, 2025</p>
                        <div class="flex items-center justify-center gap-2 mb-4">
                            <span class="text-lg font-bold text-orange-600">Early Bird Price</span>
                            <span class="text-sm text-gray-400">50% OFF</span>
                        </div>
                        <button class="bg-gradient-to-r from-orange-400 to-red-500 text-white px-6 py-3 rounded-full font-bold hover:from-orange-500 hover:to-red-600 hover:scale-110 hover:shadow-lg transition-all duration-300 transform hover:-translate-y-1">
                            Get Early Access
                        </button>
                        <p class="text-xs text-gray-500 mt-2">287 people interested</p>
                    </div>
                </div>
            </div>

            <!-- Soon Event 2 -->
            <div class="event-card group">
                <div class="relative bg-white rounded-3xl shadow-2xl hover:shadow-blue-500/25 transition-all duration-500 transform hover:scale-105 hover:rotate-1 overflow-hidden backdrop-blur-sm bg-opacity-95">
                    <div class="absolute inset-0 bg-gradient-to-br from-blue-400/20 to-indigo-600/20 opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
                    <div class="relative overflow-hidden">
                        <img src="{{ asset('assets/2.png') }}" class="w-full h-48 object-cover group-hover:scale-125 transition-transform duration-700 filter grayscale group-hover:grayscale-0" alt="Advanced Robotics Workshop">
                        <div class="absolute inset-0 bg-black bg-opacity-30 group-hover:bg-opacity-10 transition-all duration-300"></div>
                        <div class="absolute top-4 left-4 bg-gradient-to-r from-blue-400 to-indigo-500 text-white px-3 py-1 rounded-full text-sm font-semibold flex items-center gap-1 animate-pulse">
                            🤖 Coming Soon
                        </div>
                        <div class="absolute top-4 right-4 bg-blue-500 text-white px-2 py-1 rounded-full text-xs font-bold">
                            FEBRUARY 2025
                        </div>
                        <div class="absolute inset-0 flex items-center justify-center">
                            <div class="bg-white/90 text-blue-600 px-4 py-2 rounded-full font-bold text-lg backdrop-blur-sm">
                                Coming Soon!
                            </div>
                        </div>
                    </div>
                    <div class="p-6 text-center relative">
                        <h3 class="text-xl font-bold text-gray-800 mb-2 group-hover:text-blue-600 transition-colors duration-300">Advanced Robotics Workshop</h3>
                        <p class="text-gray-600 text-sm mb-2">Hands-on Engineering</p>
                        <p class="text-gray-500 text-sm mb-2">Launch: February 1, 2025</p>
                        <div class="flex items-center justify-center gap-2 mb-4">
                            <span class="text-lg font-bold text-blue-600">Pre-order Now</span>
                            <span class="text-sm text-gray-400">40% OFF</span>
                        </div>
                        <button class="bg-gradient-to-r from-blue-400 to-indigo-500 text-white px-6 py-3 rounded-full font-bold hover:from-blue-500 hover:to-indigo-600 hover:scale-110 hover:shadow-lg transition-all duration-300 transform hover:-translate-y-1">
                            Reserve Your Spot
                        </button>
                        <p class="text-xs text-gray-500 mt-2">156 people waiting</p>
                    </div>
                </div>
            </div>

            <!-- Soon Event 3 -->
            <div class="event-card group">
                <div class="relative bg-white rounded-3xl shadow-2xl hover:shadow-green-500/25 transition-all duration-500 transform hover:scale-105 hover:-rotate-1 overflow-hidden backdrop-blur-sm bg-opacity-95">
                    <div class="absolute inset-0 bg-gradient-to-br from-green-400/20 to-emerald-600/20 opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
                    <div class="relative overflow-hidden">
                        <img src="{{ asset('assets/2.png') }}" class="w-full h-48 object-cover group-hover:scale-125 transition-transform duration-700 filter grayscale group-hover:grayscale-0" alt="Environmental Science Lab">
                        <div class="absolute inset-0 bg-black bg-opacity-30 group-hover:bg-opacity-10 transition-all duration-300"></div>
                        <div class="absolute top-4 left-4 bg-gradient-to-r from-green-400 to-emerald-500 text-white px-3 py-1 rounded-full text-sm font-semibold flex items-center gap-1 animate-pulse">
                            🌱 Coming Soon
                        </div>
                        <div class="absolute top-4 right-4 bg-green-500 text-white px-2 py-1 rounded-full text-xs font-bold">
                            MARCH 2025
                        </div>
                        <div class="absolute inset-0 flex items-center justify-center">
                            <div class="bg-white/90 text-green-600 px-4 py-2 rounded-full font-bold text-lg backdrop-blur-sm">
                                Coming Soon!
                            </div>
                        </div>
                    </div>
                    <div class="p-6 text-center relative">
                        <h3 class="text-xl font-bold text-gray-800 mb-2 group-hover:text-green-600 transition-colors duration-300">Environmental Science Lab</h3>
                        <p class="text-gray-600 text-sm mb-2">Sustainability Focus</p>
                        <p class="text-gray-500 text-sm mb-2">Launch: March 10, 2025</p>
                        <div class="flex items-center justify-center gap-2 mb-4">
                            <span class="text-lg font-bold text-green-600">Early Registration</span>
                            <span class="text-sm text-gray-400">35% OFF</span>
                        </div>
                        <button class="bg-gradient-to-r from-green-400 to-emerald-500 text-white px-6 py-3 rounded-full font-bold hover:from-green-500 hover:to-emerald-600 hover:scale-110 hover:shadow-lg transition-all duration-300 transform hover:-translate-y-1">
                            Join Waitlist
                        </button>
                        <p class="text-xs text-gray-500 mt-2">203 eco-warriors waiting</p>
                    </div>
                </div>
            </div>

            <!-- Soon Event 4 -->
            <div class="event-card group">
                <div class="relative bg-white rounded-3xl shadow-2xl hover:shadow-purple-500/25 transition-all duration-500 transform hover:scale-105 hover:rotate-1 overflow-hidden backdrop-blur-sm bg-opacity-95">
                    <div class="absolute inset-0 bg-gradient-to-br from-purple-400/20 to-pink-600/20 opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
                    <div class="relative overflow-hidden">
                        <img src="{{ asset('assets/2.png') }}" class="w-full h-48 object-cover group-hover:scale-125 transition-transform duration-700 filter grayscale group-hover:grayscale-0" alt="Digital Art Academy">
                        <div class="absolute inset-0 bg-black bg-opacity-30 group-hover:bg-opacity-10 transition-all duration-300"></div>
                        <div class="absolute top-4 left-4 bg-gradient-to-r from-purple-400 to-pink-500 text-white px-3 py-1 rounded-full text-sm font-semibold flex items-center gap-1 animate-pulse">
                            🎨 Coming Soon
                        </div>
                        <div class="absolute top-4 right-4 bg-purple-500 text-white px-2 py-1 rounded-full text-xs font-bold">
                            APRIL 2025
                        </div>
                        <div class="absolute inset-0 flex items-center justify-center">
                            <div class="bg-white/90 text-purple-600 px-4 py-2 rounded-full font-bold text-lg backdrop-blur-sm">
                                Coming Soon!
                            </div>
                        </div>
                    </div>
                    <div class="p-6 text-center relative">
                        <h3 class="text-xl font-bold text-gray-800 mb-2 group-hover:text-purple-600 transition-colors duration-300">Digital Art Academy</h3>
                        <p class="text-gray-600 text-sm mb-2">Creative & Tech Fusion</p>
                        <p class="text-gray-500 text-sm mb-2">Launch: April 5, 2025</p>
                        <div class="flex items-center justify-center gap-2 mb-4">
                            <span class="text-lg font-bold text-purple-600">Beta Access</span>
                            <span class="text-sm text-gray-400">60% OFF</span>
                        </div>
                        <button class="bg-gradient-to-r from-purple-400 to-pink-500 text-white px-6 py-3 rounded-full font-bold hover:from-purple-500 hover:to-pink-600 hover:scale-110 hover:shadow-lg transition-all duration-300 transform hover:-translate-y-1">
                            Get Beta Access
                        </button>
                        <p class="text-xs text-gray-500 mt-2">334 artists interested</p>
                    </div>
                </div>
            </div>

            <!-- Soon Event 5 -->
            <div class="event-card group">
                <div class="relative bg-white rounded-3xl shadow-2xl hover:shadow-cyan-500/25 transition-all duration-500 transform hover:scale-105 hover:-rotate-1 overflow-hidden backdrop-blur-sm bg-opacity-95">
                    <div class="absolute inset-0 bg-gradient-to-br from-cyan-400/20 to-blue-600/20 opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
                    <div class="relative overflow-hidden">
                        <img src="{{ asset('assets/2.png') }}" class="w-full h-48 object-cover group-hover:scale-125 transition-transform duration-700 filter grayscale group-hover:grayscale-0" alt="Virtual Reality Learning">
                        <div class="absolute inset-0 bg-black bg-opacity-30 group-hover:bg-opacity-10 transition-all duration-300"></div>
                        <div class="absolute top-4 left-4 bg-gradient-to-r from-cyan-400 to-blue-500 text-white px-3 py-1 rounded-full text-sm font-semibold flex items-center gap-1 animate-pulse">
                            🥽 Coming Soon
                        </div>
                        <div class="absolute top-4 right-4 bg-cyan-500 text-white px-2 py-1 rounded-full text-xs font-bold">
                            MAY 2025
                        </div>
                        <div class="absolute inset-0 flex items-center justify-center">
                            <div class="bg-white/90 text-cyan-600 px-4 py-2 rounded-full font-bold text-lg backdrop-blur-sm">
                                Coming Soon!
                            </div>
                        </div>
                    </div>
                    <div class="p-6 text-center relative">
                        <h3 class="text-xl font-bold text-gray-800 mb-2 group-hover:text-cyan-600 transition-colors duration-300">VR Learning Experience</h3>
                        <p class="text-gray-600 text-sm mb-2">Immersive Education</p>
                        <p class="text-gray-500 text-sm mb-2">Launch: May 15, 2025</p>
                        <div class="flex items-center justify-center gap-2 mb-4">
                            <span class="text-lg font-bold text-cyan-600">VIP Preview</span>
                            <span class="text-sm text-gray-400">LIMITED</span>
                        </div>
                        <button class="bg-gradient-to-r from-cyan-400 to-blue-500 text-white px-6 py-3 rounded-full font-bold hover:from-cyan-500 hover:to-blue-600 hover:scale-110 hover:shadow-lg transition-all duration-300 transform hover:-translate-y-1">
                            Request VIP Access
                        </button>
                        <p class="text-xs text-gray-500 mt-2">89 VR enthusiasts waiting</p>
                    </div>
                </div>
            </div>

            <!-- Soon Event 6 -->
            <div class="event-card group">
                <div class="relative bg-white rounded-3xl shadow-2xl hover:shadow-yellow-500/25 transition-all duration-500 transform hover:scale-105 hover:rotate-1 overflow-hidden backdrop-blur-sm bg-opacity-95">
                    <div class="absolute inset-0 bg-gradient-to-br from-yellow-400/20 to-orange-600/20 opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
                    <div class="relative overflow-hidden">
                        <img src="{{ asset('assets/2.png') }}" class="w-full h-48 object-cover group-hover:scale-125 transition-transform duration-700 filter grayscale group-hover:grayscale-0" alt="Entrepreneurship Bootcamp">
                        <div class="absolute inset-0 bg-black bg-opacity-30 group-hover:bg-opacity-10 transition-all duration-300"></div>
                        <div class="absolute top-4 left-4 bg-gradient-to-r from-yellow-400 to-orange-500 text-white px-3 py-1 rounded-full text-sm font-semibold flex items-center gap-1 animate-pulse">
                            💡 Coming Soon
                        </div>
                        <div class="absolute top-4 right-4 bg-yellow-500 text-white px-2 py-1 rounded-full text-xs font-bold">
                            JUNE 2025
                        </div>
                        <div class="absolute inset-0 flex items-center justify-center">
                            <div class="bg-white/90 text-yellow-600 px-4 py-2 rounded-full font-bold text-lg backdrop-blur-sm">
                                Coming Soon!
                            </div>
                        </div>
                    </div>
                    <div class="p-6 text-center relative">
                        <h3 class="text-xl font-bold text-gray-800 mb-2 group-hover:text-yellow-600 transition-colors duration-300">Young Entrepreneur Bootcamp</h3>
                        <p class="text-gray-600 text-sm mb-2">Business & Innovation</p>
                        <p class="text-gray-500 text-sm mb-2">Launch: June 1, 2025</p>
                        <div class="flex items-center justify-center gap-2 mb-4">
                            <span class="text-lg font-bold text-yellow-600">Founder Pass</span>
                            <span class="text-sm text-gray-400">50% OFF</span>
                        </div>
                        <button class="bg-gradient-to-r from-yellow-400 to-orange-500 text-white px-6 py-3 rounded-full font-bold hover:from-yellow-500 hover:to-orange-600 hover:scale-110 hover:shadow-lg transition-all duration-300 transform hover:-translate-y-1">
                            Claim Founder Pass
                        </button>
                        <p class="text-xs text-gray-500 mt-2">445 future CEOs waiting</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Notification Banner -->
        <div class="mt-16 text-center">
            <div class="inline-block bg-gradient-to-r from-orange-500 to-amber-500 text-white px-8 py-4 rounded-full shadow-lg animate-pulse">
                <p class="text-lg font-semibold">🔔 Be the first to know! Get notified when new events launch</p>
            </div>
        </div>
    </div>
</section>

<!-- Newsletter Section -->
<section id="newsletter" class="py-20 bg-gradient-to-br from-slate-800 via-orange-900 to-slate-900 text-white relative overflow-hidden">
    <!-- Background Pattern -->
    <div class="absolute inset-0">
        <div class="absolute inset-0 bg-[radial-gradient(circle_at_center,rgba(112,250,255,0.1)_0%,transparent_70%)]"></div>
        <div class="absolute inset-0 bg-[radial-gradient(circle_at_80%_20%,rgba(99,102,241,0.1)_0%,transparent_70%)]"></div>
    </div>

    <div class="relative z-10 max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <div class="space-y-8">
            <div>
                <h2 class="text-4xl md:text-5xl font-black mb-6">
                    <span class="bg-gradient-to-r from-orange-300 to-white bg-clip-text text-transparent">
                        Don't Miss the Launch
                    </span>
                </h2>
                <p class="text-xl text-slate-300 max-w-2xl mx-auto leading-relaxed">
                    Be the first to access our exciting new events. Get early bird pricing, VIP access, and exclusive previews of upcoming programs.
                </p>
            </div>

            <form id="newsletter-form" class="max-w-2xl mx-auto">
                <div class="flex flex-col md:flex-row gap-4">
                    <input type="email"
                           placeholder="Enter your email for early access alerts"
                           class="flex-1 px-6 py-4 rounded-full text-slate-800 bg-white focus:outline-none focus:ring-4 focus:ring-orange-300/50 transition-all duration-300 font-medium"
                           required>
                    <button type="submit"
                            class="bg-gradient-to-r from-orange-400 to-amber-500 text-white px-8 py-4 rounded-full font-bold hover:scale-105 hover:shadow-lg transition-all duration-300 whitespace-nowrap">
                        Get Early Access
                    </button>
                </div>
                <p class="text-sm text-slate-400 mt-4">
                    Early access alerts • VIP pricing • Exclusive previews • No spam! 🚀
                </p>
            </form>

            <!-- Social Proof -->
            <div class="flex justify-center items-center space-x-8 pt-8">
                <div class="flex items-center space-x-2">
                    <div class="flex -space-x-2">
                        <img src="{{ asset('assets/2.png') }}" alt="Early Access Member" class="w-8 h-8 rounded-full border-2 border-white">
                        <img src="{{ asset('assets/2.png') }}" alt="Early Access Member" class="w-8 h-8 rounded-full border-2 border-white">
                        <img src="{{ asset('assets/2.png') }}" alt="Early Access Member" class="w-8 h-8 rounded-full border-2 border-white">
                        <div class="w-8 h-8 rounded-full border-2 border-white bg-orange-400 flex items-center justify-center text-xs font-bold text-white">
                            +2.5K
                        </div>
                    </div>
                    <span class="text-sm text-slate-300">Waiting for early access</span>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection

@push('styles')
<style>
/* Custom animations */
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

.animate-fade-in-up {
    animation: fade-in-up 1s ease-out;
}

/* Event card animations */
.event-card {
    opacity: 1;
    transform: scale(1);
    transition: all 0.5s cubic-bezier(0.4, 0, 0.2, 1);
}

.event-card.hide {
    opacity: 0;
    transform: scale(0.8);
    pointer-events: none;
}

/* Smooth scrolling */
html {
    scroll-behavior: smooth;
}

/* Loading animation */
@keyframes spin {
    to {
        transform: rotate(360deg);
    }
}

.animate-spin {
    animation: spin 1s linear infinite;
}

/* Blob animation for background */
@keyframes blob {
    0% {
        transform: translate(0px, 0px) scale(1);
    }
    33% {
        transform: translate(30px, -50px) scale(1.1);
    }
    66% {
        transform: translate(-20px, 20px) scale(0.9);
    }
    100% {
        transform: translate(0px, 0px) scale(1);
    }
}

.animate-blob {
    animation: blob 7s infinite;
}

.animation-delay-2000 {
    animation-delay: 2s;
}

.animation-delay-4000 {
    animation-delay: 4s;
}

/* Pulse glow animation */
@keyframes pulse-glow {
    0%, 100% {
        text-shadow: 0 0 5px rgba(255, 255, 255, 0.5), 0 0 10px rgba(255, 255, 255, 0.5), 0 0 15px rgba(255, 255, 255, 0.5);
    }
    50% {
        text-shadow: 0 0 10px rgba(255, 255, 255, 0.8), 0 0 20px rgba(255, 255, 255, 0.8), 0 0 30px rgba(255, 255, 255, 0.8);
    }
}

.animate-pulse-glow {
    animation: pulse-glow 2s ease-in-out infinite;
}

.animate-pulse-glow-button {
    animation: pulse-glow 2s ease-in-out infinite;
}

/* Countdown timer styles */
.countdown-timer {
    font-family: 'Courier New', monospace;
}
</style>
@endpush

@push('scripts')
<script>
// Smooth scroll to section
function scrollToSection(sectionId) {
    const element = document.getElementById(sectionId);
    if (element) {
        element.scrollIntoView({
            behavior: 'smooth',
            block: 'start'
        });
    }
}

// Countdown timer for the first event (January 15, 2025)
function updateCountdown() {
    const targetDate = new Date('2025-01-15T00:00:00').getTime();
    const now = new Date().getTime();
    const distance = targetDate - now;

    if (distance > 0) {
        const days = Math.floor(distance / (1000 * 60 * 60 * 24));
        const hours = Math.floor((distance % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
        const minutes = Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60));

        document.getElementById('days').textContent = days.toString().padStart(2, '0');
        document.getElementById('hours').textContent = hours.toString().padStart(2, '0');
        document.getElementById('minutes').textContent = minutes.toString().padStart(2, '0');
    } else {
        document.querySelector('.countdown-timer').innerHTML = '<span class="text-green-500">Now Available!</span>';
    }
}

document.addEventListener('DOMContentLoaded', function() {
    // Update countdown every minute
    updateCountdown();
    setInterval(updateCountdown, 60000);

    // Newsletter form
    const newsletterForm = document.getElementById('newsletter-form');
    newsletterForm.addEventListener('submit', function(e) {
        e.preventDefault();
        const email = this.querySelector('input[type="email"]').value;

        if (email) {
            // Show loading state
            const submitBtn = this.querySelector('button[type="submit"]');
            const originalText = submitBtn.innerHTML;
            submitBtn.innerHTML = `
                <svg class="animate-spin -ml-1 mr-3 h-5 w-5 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                </svg>
                Getting Early Access...
            `;

            setTimeout(() => {
                submitBtn.innerHTML = '🚀 You\'re In!';
                this.reset();

                setTimeout(() => {
                    submitBtn.innerHTML = originalText;
                }, 2000);
            }, 1500);
        }
    });

    // Intersection Observer for animations
    const observerOptions = {
        threshold: 0.1,
        rootMargin: '0px 0px -50px 0px'
    };

    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.style.opacity = '1';
                entry.target.style.transform = 'translateY(0)';
            }
        });
    }, observerOptions);

    // Observe event cards for scroll animations
    const eventCards = document.querySelectorAll('.event-card');
    eventCards.forEach(card => {
        card.style.opacity = '0';
        card.style.transform = 'translateY(30px)';
        card.style.transition = 'all 0.6s ease-out';
        observer.observe(card);
    });
});
</script>
@endpush
