@extends('events.layouts.app')

@section('title', 'Popular Events - Akademi Juara | Most Loved Learning Experiences')
@section('description', 'Discover our most popular educational events at Akademi Juara - highly rated workshops, courses, and programs loved by thousands of students.')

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
            <a href="{{ url('/events/popular') }}" class="blog-filter active">
                <span class="relative z-10">Popular</span>
                <div class="hover-bg"></div>
            </a>
            <a href="{{ url('/events/soon') }}" class="blog-filter">
                <span class="relative z-10">Coming Soon</span>
                <div class="hover-bg"></div>
            </a>
        </div>
    </div>
</section>

<!-- Popular Events Section -->
<section id="popular-events" class="py-20 bg-gradient-to-br from-pink-900 via-purple-900 to-indigo-900 relative overflow-hidden">
    <!-- Animated Background Elements -->
    <div class="absolute inset-0 overflow-hidden">
        <div class="absolute -top-4 -left-4 w-72 h-72 bg-pink-300 rounded-full mix-blend-multiply filter blur-xl opacity-20 animate-blob"></div>
        <div class="absolute -top-4 -right-4 w-72 h-72 bg-purple-300 rounded-full mix-blend-multiply filter blur-xl opacity-20 animate-blob animation-delay-2000"></div>
        <div class="absolute -bottom-8 left-20 w-72 h-72 bg-indigo-300 rounded-full mix-blend-multiply filter blur-xl opacity-20 animate-blob animation-delay-4000"></div>
    </div>

    <div class="container mx-auto px-4 relative z-10">
        <div class="text-center mb-16">
            <h2 class="text-5xl md:text-6xl font-bold text-white mb-6 animate-pulse-glow">
                <span class="bg-gradient-to-r from-pink-400 via-purple-500 to-indigo-400 bg-clip-text text-transparent">
                    POPULAR EVENTS
                </span>
            </h2>
            <p class="text-xl text-gray-200 animate-fade-in-up">Most Loved & Highly Rated Learning Experiences</p>
        </div>

        <!-- Popular Events Grid -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8 max-w-7xl mx-auto">
            <!-- Popular Event 1 -->
            <div class="event-card group">
                <div class="relative bg-white rounded-3xl shadow-2xl hover:shadow-pink-500/25 transition-all duration-500 transform hover:scale-105 hover:-rotate-1 overflow-hidden backdrop-blur-sm bg-opacity-95">
                    <div class="absolute inset-0 bg-gradient-to-br from-pink-400/20 to-purple-600/20 opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
                    <div class="relative overflow-hidden">
                        <img src="{{ asset('assets/2.png') }}" class="w-full h-48 object-cover group-hover:scale-125 transition-transform duration-700" alt="English Speaking Club">
                        <div class="absolute inset-0 bg-black bg-opacity-0 group-hover:bg-opacity-20 transition-all duration-300"></div>
                        <div class="absolute top-4 left-4 bg-gradient-to-r from-pink-400 to-red-500 text-white px-3 py-1 rounded-full text-sm font-semibold flex items-center gap-1">
                            🔥 Most Popular
                        </div>
                        <div class="absolute top-4 right-4 flex flex-col gap-1">
                            <div class="bg-green-500 text-white px-2 py-1 rounded-full text-xs font-bold">
                                4.9⭐
                            </div>
                            <div class="bg-blue-500 text-white px-2 py-1 rounded-full text-xs font-bold">
                                2.1K Join
                            </div>
                        </div>
                    </div>
                    <div class="p-6 text-center relative">
                        <h3 class="text-xl font-bold text-gray-800 mb-2 group-hover:text-pink-600 transition-colors duration-300">English Speaking Club</h3>
                        <p class="text-gray-600 text-sm mb-2">Weekly Interactive Sessions</p>
                        <p class="text-gray-500 text-sm mb-2">Every Saturday</p>
                        <div class="flex items-center justify-center gap-2 mb-3">
                            <div class="flex text-yellow-400 text-sm">⭐⭐⭐⭐⭐</div>
                            <span class="text-sm text-gray-600">(2,145 reviews)</span>
                        </div>
                        <div class="flex items-center justify-center gap-2 mb-4">
                            <span class="text-lg font-bold text-green-600">FREE</span>
                            <span class="text-sm text-gray-400">Community Event</span>
                        </div>
                        <button class="bg-gradient-to-r from-pink-400 to-red-500 text-white px-6 py-3 rounded-full font-bold hover:from-pink-500 hover:to-red-600 hover:scale-110 hover:shadow-lg transition-all duration-300 transform hover:-translate-y-1">
                            Join 2.1K Others
                        </button>
                    </div>
                </div>
            </div>

            <!-- Popular Event 2 -->
            <div class="event-card group">
                <div class="relative bg-white rounded-3xl shadow-2xl hover:shadow-purple-500/25 transition-all duration-500 transform hover:scale-105 hover:rotate-1 overflow-hidden backdrop-blur-sm bg-opacity-95">
                    <div class="absolute inset-0 bg-gradient-to-br from-purple-400/20 to-indigo-600/20 opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
                    <div class="relative overflow-hidden">
                        <img src="{{ asset('assets/2.png') }}" class="w-full h-48 object-cover group-hover:scale-125 transition-transform duration-700" alt="Math Olympiad Prep">
                        <div class="absolute inset-0 bg-black bg-opacity-0 group-hover:bg-opacity-20 transition-all duration-300"></div>
                        <div class="absolute top-4 left-4 bg-gradient-to-r from-purple-400 to-indigo-500 text-white px-3 py-1 rounded-full text-sm font-semibold flex items-center gap-1">
                            🔥 Top Rated
                        </div>
                        <div class="absolute top-4 right-4 flex flex-col gap-1">
                            <div class="bg-green-500 text-white px-2 py-1 rounded-full text-xs font-bold">
                                4.8⭐
                            </div>
                            <div class="bg-purple-500 text-white px-2 py-1 rounded-full text-xs font-bold">
                                1.8K Join
                            </div>
                        </div>
                    </div>
                    <div class="p-6 text-center relative">
                        <h3 class="text-xl font-bold text-gray-800 mb-2 group-hover:text-purple-600 transition-colors duration-300">Math Olympiad Preparation</h3>
                        <p class="text-gray-600 text-sm mb-2">Advanced Problem Solving</p>
                        <p class="text-gray-500 text-sm mb-2">3-Month Program</p>
                        <div class="flex items-center justify-center gap-2 mb-3">
                            <div class="flex text-yellow-400 text-sm">⭐⭐⭐⭐⭐</div>
                            <span class="text-sm text-gray-600">(1,856 reviews)</span>
                        </div>
                        <div class="flex items-center justify-center gap-2 mb-4">
                            <span class="text-lg font-bold text-green-600">Rp 300.000</span>
                            <span class="text-sm text-gray-400 line-through">Rp 450.000</span>
                        </div>
                        <button class="bg-gradient-to-r from-purple-400 to-indigo-500 text-white px-6 py-3 rounded-full font-bold hover:from-purple-500 hover:to-indigo-600 hover:scale-110 hover:shadow-lg transition-all duration-300 transform hover:-translate-y-1">
                            Join 1.8K Students
                        </button>
                    </div>
                </div>
            </div>

            <!-- Popular Event 3 -->
            <div class="event-card group">
                <div class="relative bg-white rounded-3xl shadow-2xl hover:shadow-blue-500/25 transition-all duration-500 transform hover:scale-105 hover:-rotate-1 overflow-hidden backdrop-blur-sm bg-opacity-95">
                    <div class="absolute inset-0 bg-gradient-to-br from-blue-400/20 to-cyan-600/20 opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
                    <div class="relative overflow-hidden">
                        <img src="{{ asset('assets/2.png') }}" class="w-full h-48 object-cover group-hover:scale-125 transition-transform duration-700" alt="Study Group Session">
                        <div class="absolute inset-0 bg-black bg-opacity-0 group-hover:bg-opacity-20 transition-all duration-300"></div>
                        <div class="absolute top-4 left-4 bg-gradient-to-r from-blue-400 to-cyan-500 text-white px-3 py-1 rounded-full text-sm font-semibold flex items-center gap-1">
                            🔥 Community Choice
                        </div>
                        <div class="absolute top-4 right-4 flex flex-col gap-1">
                            <div class="bg-green-500 text-white px-2 py-1 rounded-full text-xs font-bold">
                                4.7⭐
                            </div>
                            <div class="bg-blue-500 text-white px-2 py-1 rounded-full text-xs font-bold">
                                3.2K Join
                            </div>
                        </div>
                    </div>
                    <div class="p-6 text-center relative">
                        <h3 class="text-xl font-bold text-gray-800 mb-2 group-hover:text-blue-600 transition-colors duration-300">Study Group Sessions</h3>
                        <p class="text-gray-600 text-sm mb-2">Collaborative Learning</p>
                        <p class="text-gray-500 text-sm mb-2">Daily Sessions</p>
                        <div class="flex items-center justify-center gap-2 mb-3">
                            <div class="flex text-yellow-400 text-sm">⭐⭐⭐⭐⭐</div>
                            <span class="text-sm text-gray-600">(3,267 reviews)</span>
                        </div>
                        <div class="flex items-center justify-center gap-2 mb-4">
                            <span class="text-lg font-bold text-green-600">FREE</span>
                            <span class="text-sm text-gray-400">Open to All</span>
                        </div>
                        <button class="bg-gradient-to-r from-blue-400 to-cyan-500 text-white px-6 py-3 rounded-full font-bold hover:from-blue-500 hover:to-cyan-600 hover:scale-110 hover:shadow-lg transition-all duration-300 transform hover:-translate-y-1">
                            Join 3.2K Learners
                        </button>
                    </div>
                </div>
            </div>

            <!-- Popular Event 4 -->
            <div class="event-card group">
                <div class="relative bg-white rounded-3xl shadow-2xl hover:shadow-green-500/25 transition-all duration-500 transform hover:scale-105 hover:rotate-1 overflow-hidden backdrop-blur-sm bg-opacity-95">
                    <div class="absolute inset-0 bg-gradient-to-br from-green-400/20 to-teal-600/20 opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
                    <div class="relative overflow-hidden">
                        <img src="{{ asset('assets/2.png') }}" class="w-full h-48 object-cover group-hover:scale-125 transition-transform duration-700" alt="Science Fair Workshop">
                        <div class="absolute inset-0 bg-black bg-opacity-0 group-hover:bg-opacity-20 transition-all duration-300"></div>
                        <div class="absolute top-4 left-4 bg-gradient-to-r from-green-400 to-teal-500 text-white px-3 py-1 rounded-full text-sm font-semibold flex items-center gap-1">
                            🔥 Trending
                        </div>
                        <div class="absolute top-4 right-4 flex flex-col gap-1">
                            <div class="bg-green-500 text-white px-2 py-1 rounded-full text-xs font-bold">
                                4.9⭐
                            </div>
                            <div class="bg-green-500 text-white px-2 py-1 rounded-full text-xs font-bold">
                                1.5K Join
                            </div>
                        </div>
                    </div>
                    <div class="p-6 text-center relative">
                        <h3 class="text-xl font-bold text-gray-800 mb-2 group-hover:text-green-600 transition-colors duration-300">Science Fair Workshop</h3>
                        <p class="text-gray-600 text-sm mb-2">Hands-on Experiments</p>
                        <p class="text-gray-500 text-sm mb-2">Monthly Event</p>
                        <div class="flex items-center justify-center gap-2 mb-3">
                            <div class="flex text-yellow-400 text-sm">⭐⭐⭐⭐⭐</div>
                            <span class="text-sm text-gray-600">(1,523 reviews)</span>
                        </div>
                        <div class="flex items-center justify-center gap-2 mb-4">
                            <span class="text-lg font-bold text-green-600">Rp 150.000</span>
                            <span class="text-sm text-gray-400 line-through">Rp 250.000</span>
                        </div>
                        <button class="bg-gradient-to-r from-green-400 to-teal-500 text-white px-6 py-3 rounded-full font-bold hover:from-green-500 hover:to-teal-600 hover:scale-110 hover:shadow-lg transition-all duration-300 transform hover:-translate-y-1">
                            Join 1.5K Scientists
                        </button>
                    </div>
                </div>
            </div>

            <!-- Popular Event 5 -->
            <div class="event-card group">
                <div class="relative bg-white rounded-3xl shadow-2xl hover:shadow-orange-500/25 transition-all duration-500 transform hover:scale-105 hover:-rotate-1 overflow-hidden backdrop-blur-sm bg-opacity-95">
                    <div class="absolute inset-0 bg-gradient-to-br from-orange-400/20 to-red-600/20 opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
                    <div class="relative overflow-hidden">
                        <img src="{{ asset('assets/2.png') }}" class="w-full h-48 object-cover group-hover:scale-125 transition-transform duration-700" alt="Coding Bootcamp">
                        <div class="absolute inset-0 bg-black bg-opacity-0 group-hover:bg-opacity-20 transition-all duration-300"></div>
                        <div class="absolute top-4 left-4 bg-gradient-to-r from-orange-400 to-red-500 text-white px-3 py-1 rounded-full text-sm font-semibold flex items-center gap-1">
                            🔥 Hot Pick
                        </div>
                        <div class="absolute top-4 right-4 flex flex-col gap-1">
                            <div class="bg-green-500 text-white px-2 py-1 rounded-full text-xs font-bold">
                                4.8⭐
                            </div>
                            <div class="bg-orange-500 text-white px-2 py-1 rounded-full text-xs font-bold">
                                987 Join
                            </div>
                        </div>
                    </div>
                    <div class="p-6 text-center relative">
                        <h3 class="text-xl font-bold text-gray-800 mb-2 group-hover:text-orange-600 transition-colors duration-300">Teen Coding Bootcamp</h3>
                        <p class="text-gray-600 text-sm mb-2">Web Development</p>
                        <p class="text-gray-500 text-sm mb-2">2-Week Intensive</p>
                        <div class="flex items-center justify-center gap-2 mb-3">
                            <div class="flex text-yellow-400 text-sm">⭐⭐⭐⭐⭐</div>
                            <span class="text-sm text-gray-600">(987 reviews)</span>
                        </div>
                        <div class="flex items-center justify-center gap-2 mb-4">
                            <span class="text-lg font-bold text-green-600">Rp 750.000</span>
                            <span class="text-sm text-gray-400 line-through">Rp 1.200.000</span>
                        </div>
                        <button class="bg-gradient-to-r from-orange-400 to-red-500 text-white px-6 py-3 rounded-full font-bold hover:from-orange-500 hover:to-red-600 hover:scale-110 hover:shadow-lg transition-all duration-300 transform hover:-translate-y-1">
                            Join 987 Coders
                        </button>
                    </div>
                </div>
            </div>

            <!-- Popular Event 6 -->
            <div class="event-card group">
                <div class="relative bg-white rounded-3xl shadow-2xl hover:shadow-indigo-500/25 transition-all duration-500 transform hover:scale-105 hover:rotate-1 overflow-hidden backdrop-blur-sm bg-opacity-95">
                    <div class="absolute inset-0 bg-gradient-to-br from-indigo-400/20 to-purple-600/20 opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
                    <div class="relative overflow-hidden">
                        <img src="{{ asset('assets/2.png') }}" class="w-full h-48 object-cover group-hover:scale-125 transition-transform duration-700" alt="Creative Writing Club">
                        <div class="absolute inset-0 bg-black bg-opacity-0 group-hover:bg-opacity-20 transition-all duration-300"></div>
                        <div class="absolute top-4 left-4 bg-gradient-to-r from-indigo-400 to-purple-500 text-white px-3 py-1 rounded-full text-sm font-semibold flex items-center gap-1">
                            🔥 Rising Star
                        </div>
                        <div class="absolute top-4 right-4 flex flex-col gap-1">
                            <div class="bg-green-500 text-white px-2 py-1 rounded-full text-xs font-bold">
                                4.6⭐
                            </div>
                            <div class="bg-indigo-500 text-white px-2 py-1 rounded-full text-xs font-bold">
                                1.2K Join
                            </div>
                        </div>
                    </div>
                    <div class="p-6 text-center relative">
                        <h3 class="text-xl font-bold text-gray-800 mb-2 group-hover:text-indigo-600 transition-colors duration-300">Creative Writing Club</h3>
                        <p class="text-gray-600 text-sm mb-2">Storytelling & Poetry</p>
                        <p class="text-gray-500 text-sm mb-2">Bi-weekly Sessions</p>
                        <div class="flex items-center justify-center gap-2 mb-3">
                            <div class="flex text-yellow-400 text-sm">⭐⭐⭐⭐⭐</div>
                            <span class="text-sm text-gray-600">(1,234 reviews)</span>
                        </div>
                        <div class="flex items-center justify-center gap-2 mb-4">
                            <span class="text-lg font-bold text-green-600">Rp 200.000</span>
                            <span class="text-sm text-gray-400">/month</span>
                        </div>
                        <button class="bg-gradient-to-r from-indigo-400 to-purple-500 text-white px-6 py-3 rounded-full font-bold hover:from-indigo-500 hover:to-purple-600 hover:scale-110 hover:shadow-lg transition-all duration-300 transform hover:-translate-y-1">
                            Join 1.2K Writers
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <!-- View All Button -->
        <div class="text-center mt-12">
            <a href="{{ url('/events') }}" class="bg-gradient-to-r from-pink-600 via-purple-600 to-indigo-600 text-white px-12 py-4 rounded-full font-bold text-lg hover:scale-110 hover:shadow-2xl transition-all duration-300 transform hover:-translate-y-2 animate-pulse-glow-button">
                View All Events
            </a>
        </div>
    </div>
</section>

<!-- Newsletter Section -->
<section id="newsletter" class="py-20 bg-gradient-to-br from-slate-800 via-purple-900 to-slate-900 text-white relative overflow-hidden">
    <!-- Background Pattern -->
    <div class="absolute inset-0">
        <div class="absolute inset-0 bg-[radial-gradient(circle_at_center,rgba(112,250,255,0.1)_0%,transparent_70%)]"></div>
        <div class="absolute inset-0 bg-[radial-gradient(circle_at_80%_20%,rgba(99,102,241,0.1)_0%,transparent_70%)]"></div>
    </div>

    <div class="relative z-10 max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <div class="space-y-8">
            <div>
                <h2 class="text-4xl md:text-5xl font-black mb-6">
                    <span class="bg-gradient-to-r from-pink-300 to-white bg-clip-text text-transparent">
                        Join the Popular Crowd
                    </span>
                </h2>
                <p class="text-xl text-slate-300 max-w-2xl mx-auto leading-relaxed">
                    Be part of our most loved events. Get notifications for popular programs and join thousands of happy learners.
                </p>
            </div>

            <form id="newsletter-form" class="max-w-2xl mx-auto">
                <div class="flex flex-col md:flex-row gap-4">
                    <input type="email"
                           placeholder="Enter your email to join the popular events"
                           class="flex-1 px-6 py-4 rounded-full text-slate-800 bg-white focus:outline-none focus:ring-4 focus:ring-pink-300/50 transition-all duration-300 font-medium"
                           required>
                    <button type="submit"
                            class="bg-gradient-to-r from-pink-400 to-purple-500 text-white px-8 py-4 rounded-full font-bold hover:scale-105 hover:shadow-lg transition-all duration-300 whitespace-nowrap">
                        Join Popular Events
                    </button>
                </div>
                <p class="text-sm text-slate-400 mt-4">
                    Popular event alerts • Exclusive access • Join 5K+ happy learners! 🔥
                </p>
            </form>

            <!-- Social Proof -->
            <div class="flex justify-center items-center space-x-8 pt-8">
                <div class="flex items-center space-x-2">
                    <div class="flex -space-x-2">
                        <img src="{{ asset('assets/2.png') }}" alt="Happy Member" class="w-8 h-8 rounded-full border-2 border-white">
                        <img src="{{ asset('assets/2.png') }}" alt="Happy Member" class="w-8 h-8 rounded-full border-2 border-white">
                        <img src="{{ asset('assets/2.png') }}" alt="Happy Member" class="w-8 h-8 rounded-full border-2 border-white">
                        <div class="w-8 h-8 rounded-full border-2 border-white bg-pink-400 flex items-center justify-center text-xs font-bold text-white">
                            +5K
                        </div>
                    </div>
                    <span class="text-sm text-slate-300">Happy participants worldwide</span>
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

document.addEventListener('DOMContentLoaded', function() {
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
                Joining Popular Events...
            `;

            setTimeout(() => {
                submitBtn.innerHTML = '🔥 Welcome to the Club!';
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
