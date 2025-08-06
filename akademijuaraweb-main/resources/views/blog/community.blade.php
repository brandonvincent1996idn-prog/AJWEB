@extends('blog.layouts.app')

@section('title', 'Community - Akademi Juara Blog')
@section('description', 'Discover inspiring community stories, events, collaborations, and networking opportunities that connect learners worldwide.')

@section('content')
<!-- Hero Section - Community Theme -->
<section class="relative min-h-screen overflow-hidden bg-gradient-to-br from-cyan-50 via-blue-100 to-slate-200">
    <!-- Background Pattern -->
    <div class="absolute inset-0">
        <div class="absolute inset-0 bg-[radial-gradient(circle_at_center,rgba(112,250,255,0.15)_0%,transparent_50%)]"></div>
        <div class="absolute inset-0 bg-[radial-gradient(circle_at_80%_20%,rgba(99,102,241,0.15)_0%,transparent_50%)]"></div>
        <div class="absolute inset-0 bg-[radial-gradient(circle_at_20%_80%,rgba(37,84,103,0.15)_0%,transparent_50%)]"></div>
    </div>

    <!-- Floating Elements -->
    <div class="absolute inset-0 overflow-hidden">
        <div class="absolute top-20 left-10 w-32 h-32 bg-gradient-to-br from-cyan-300/20 to-blue-400/20 rounded-full blur-xl animate-pulse"></div>
        <div class="absolute top-40 right-20 w-48 h-48 bg-gradient-to-br from-blue-400/20 to-indigo-500/20 rounded-full blur-xl animate-pulse delay-1000"></div>
        <div class="absolute bottom-20 left-20 w-24 h-24 bg-gradient-to-br from-indigo-400/20 to-slate-300/20 rounded-full blur-xl animate-pulse delay-2000"></div>
    </div>

    <div class="relative z-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-20">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center min-h-[80vh]">
            <!-- Left Content -->
            <div class="space-y-8 animate-fade-in-up">
                <div class="space-y-4">
                    <p class="text-lg font-medium text-blue-600 tracking-wide uppercase">Together We Grow</p>
                    <h1 class="text-5xl md:text-7xl font-black leading-tight">
                        <span class="bg-gradient-to-r from-slate-800 via-blue-600 to-cyan-500 bg-clip-text text-transparent">
                            Community
                        </span>
                        <br>
                        <span class="bg-gradient-to-r from-blue-600 via-indigo-600 to-slate-800 bg-clip-text text-transparent">
                            Stories
                        </span>
                        <br>
                        <span class="bg-gradient-to-r from-indigo-600 via-blue-800 to-cyan-500 bg-clip-text text-transparent">
                            Connect
                        </span>
                    </h1>
                </div>

                <p class="text-xl text-slate-700 leading-relaxed max-w-xl">
                    Join a vibrant community of learners sharing experiences, celebrating achievements, and building connections that last a lifetime.
                </p>

                <div class="flex flex-col sm:flex-row gap-4">
                    <button onclick="scrollToSection('content')" class="glass-effect px-8 py-4 rounded-full font-semibold text-slate-800 hover:scale-105 hover:shadow-xl transition-all duration-300 border border-white/30 hover:bg-cyan-50">
                        Explore Stories
                    </button>
                    <button onclick="scrollToSection('newsletter')" class="bg-gradient-to-r from-cyan-400 to-blue-600 text-white px-8 py-4 rounded-full font-semibold hover:scale-105 hover:shadow-xl transition-all duration-300">
                        Join Community
                    </button>
                </div>

                <!-- Stats -->
                <div class="grid grid-cols-3 gap-6 pt-8">
                    <div class="text-center">
                        <div class="text-3xl font-bold text-slate-800">5K+</div>
                        <div class="text-sm text-blue-600">Active Members</div>
                    </div>
                    <div class="text-center">
                        <div class="text-3xl font-bold text-slate-800">120+</div>
                        <div class="text-sm text-blue-600">Events Hosted</div>
                    </div>
                    <div class="text-center">
                        <div class="text-3xl font-bold text-slate-800">95%</div>
                        <div class="text-sm text-blue-600">Satisfaction Rate</div>
                    </div>
                </div>
            </div>

            <!-- Right Content - Community Heart Animation -->
            <div class="flex justify-center items-center relative">
                <div class="community-heart relative">
                    <!-- Orbiting Elements -->
                    <div class="absolute inset-0 animate-spin" style="animation-duration: 35s;">
                        <div class="absolute top-0 left-1/2 transform -translate-x-1/2 -translate-y-1/2 w-8 h-8 bg-gradient-to-r from-blue-400 to-cyan-500 rounded-full opacity-80 flex items-center justify-center text-white text-xs">🤝</div>
                        <div class="absolute bottom-0 left-1/2 transform -translate-x-1/2 translate-y-1/2 w-6 h-6 bg-gradient-to-r from-cyan-500 to-blue-600 rounded-full opacity-80 flex items-center justify-center text-white text-xs">✨</div>
                    </div>
                    
                    <!-- Side floating icons -->
                    <div class="absolute -left-20 top-1/4 animate-bounce delay-1000">
                        <div class="w-12 h-12 glass-effect rounded-full flex items-center justify-center text-2xl hover:scale-110 transition-transform duration-300">👥</div>
                    </div>
                    <div class="absolute -right-20 top-3/4 animate-bounce delay-2000">
                        <div class="w-12 h-12 glass-effect rounded-full flex items-center justify-center text-2xl hover:scale-110 transition-transform duration-300">🌟</div>
                    </div>
                    <div class="absolute -top-20 left-3/4 animate-bounce delay-3000">
                        <div class="w-12 h-12 glass-effect rounded-full flex items-center justify-center text-2xl hover:scale-110 transition-transform duration-300">💬</div>
                    </div>
                    <div class="absolute -bottom-20 right-1/4 animate-bounce delay-4000">
                        <div class="w-12 h-12 glass-effect rounded-full flex items-center justify-center text-2xl hover:scale-110 transition-transform duration-300">🎉</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Filter Section -->
<section id="filter" class="py-4 glass-effect sticky top-16 z-30 border-b border-white/20">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex flex-wrap justify-center gap-3">
            <a href="{{ route('blog') }}" class="blog-filter">
                <span class="relative z-10">All Posts</span>
                <div class="hover-bg"></div>
            </a>
            <a href="{{ route('blog.education') }}" class="blog-filter">
                <span class="relative z-10">Education</span>
                <div class="hover-bg"></div>
            </a>
            <a href="{{ route('blog.success') }}" class="blog-filter">
                <span class="relative z-10">Success Stories</span>
                <div class="hover-bg"></div>
            </a>
            <a href="{{ route('blog.tips') }}" class="blog-filter">
                <span class="relative z-10">Tips & Tricks</span>
                <div class="hover-bg"></div>
            </a>
            <a href="{{ route('blog.community') }}" class="blog-filter active">
                <span class="relative z-10">Community</span>
                <div class="hover-bg"></div>
            </a>
            <a href="{{ route('blog.news') }}" class="blog-filter">
                <span class="relative z-10">News</span>
                <div class="hover-bg"></div>
            </a>
        </div>
    </div>
</section>

<!-- Content Section -->
<section id="content" class="py-20 bg-gradient-to-br from-cyan-50 via-white to-slate-50 relative overflow-hidden">
    <!-- Community Background Pattern -->
    <div class="absolute inset-0 opacity-5">
        <div class="absolute top-10 left-10 text-6xl text-blue-600">👥</div>
        <div class="absolute top-20 right-20 text-4xl text-cyan-500">🤝</div>
        <div class="absolute bottom-20 left-20 text-5xl text-blue-400">💬</div>
        <div class="absolute bottom-10 right-10 text-4xl text-slate-400">🌟</div>
        <div class="absolute top-1/3 left-1/3 text-3xl text-cyan-300">❤️</div>
        <div class="absolute top-2/3 right-1/3 text-4xl text-blue-300">🎉</div>
    </div>
    
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
        <div class="text-center mb-16">
            <h2 class="text-4xl md:text-5xl font-black text-slate-800 mb-4">Community Connection</h2>
            <p class="text-xl text-blue-600 max-w-3xl mx-auto">
                Explore inspiring stories, meaningful connections, and collaborative experiences from our vibrant learning community.
            </p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            <!-- Community Post 1 -->
            <article class="glass-effect rounded-2xl overflow-hidden transform hover:scale-105 hover:-rotate-1 transition-all duration-500 border border-white/30 hover:shadow-2xl">
                <div class="relative overflow-hidden">
                    <img src="{{ asset('assets/2.png') }}" alt="Study Group" class="w-full h-48 object-cover group-hover:scale-125 transition-transform duration-700">
                    <div class="absolute inset-0 bg-gradient-to-t from-blue-900/60 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
                    <div class="absolute top-4 left-4">
                        <span class="bg-blue-500 text-white px-3 py-1 rounded-full text-sm font-semibold">👥 Collaboration</span>
                    </div>
                </div>
                <div class="p-6">
                    <div class="flex items-center text-sm text-blue-500 mb-3">
                        <span>January 15, 2025</span>
                        <span class="mx-2">•</span>
                        <span>6 min read</span>
                    </div>
                    <h3 class="text-xl font-bold text-slate-800 mb-3 hover:text-blue-600 transition-colors duration-300 leading-tight">
                        How Virtual Study Groups Transformed Learning Outcomes
                    </h3>
                    <p class="text-slate-600 mb-4 line-clamp-3 leading-relaxed">
                        Discover how five students from different continents formed a study group that improved their grades by 35% and created lifelong friendships.
                    </p>
                    <div class="flex items-center justify-between">
                        <div class="flex items-center">
                            <img src="{{ asset('assets/2.png') }}" alt="Author" class="w-8 h-8 rounded-full mr-2">
                            <span class="text-sm text-slate-700 font-medium">Community Team</span>
                        </div>
                        <button class="text-blue-600 font-semibold hover:text-blue-700 hover:scale-105 transition-all duration-300 hover:underline">
                            Read Story →
                        </button>
                    </div>
                </div>
            </article>

            <!-- Community Post 2 -->
            <article class="glass-effect rounded-2xl overflow-hidden transform hover:scale-105 hover:rotate-1 transition-all duration-500 border border-white/30 hover:shadow-2xl">
                <div class="relative overflow-hidden">
                    <img src="{{ asset('assets/2.png') }}" alt="Community Event" class="w-full h-48 object-cover group-hover:scale-125 transition-transform duration-700">
                    <div class="absolute inset-0 bg-gradient-to-t from-cyan-900/60 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
                    <div class="absolute top-4 left-4">
                        <span class="bg-cyan-500 text-white px-3 py-1 rounded-full text-sm font-semibold">🎉 Events</span>
                    </div>
                </div>
                <div class="p-6">
                    <div class="flex items-center text-sm text-cyan-500 mb-3">
                        <span>January 12, 2025</span>
                        <span class="mx-2">•</span>
                        <span>4 min read</span>
                    </div>
                    <h3 class="text-xl font-bold text-slate-800 mb-3 hover:text-cyan-600 transition-colors duration-300 leading-tight">
                        Annual Learning Festival: 500+ Students, Endless Connections
                    </h3>
                    <p class="text-slate-600 mb-4 line-clamp-3 leading-relaxed">
                        Relive the highlights from our biggest community event ever, featuring workshops, networking sessions, and inspiring student presentations.
                    </p>
                    <div class="flex items-center justify-between">
                        <div class="flex items-center">
                            <img src="{{ asset('assets/2.png') }}" alt="Author" class="w-8 h-8 rounded-full mr-2">
                            <span class="text-sm text-slate-700 font-medium">Sarah Chen</span>
                        </div>
                        <button class="text-cyan-600 font-semibold hover:text-cyan-700 hover:scale-105 transition-all duration-300 hover:underline">
                            Read Story →
                        </button>
                    </div>
                </div>
            </article>

            <!-- Community Post 3 -->
            <article class="glass-effect rounded-2xl overflow-hidden transform hover:scale-105 hover:-rotate-1 transition-all duration-500 border border-white/30 hover:shadow-2xl">
                <div class="relative overflow-hidden">
                    <img src="{{ asset('assets/2.png') }}" alt="Mentorship Program" class="w-full h-48 object-cover group-hover:scale-125 transition-transform duration-700">
                    <div class="absolute inset-0 bg-gradient-to-t from-indigo-900/60 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
                    <div class="absolute top-4 left-4">
                        <span class="bg-indigo-600 text-white px-3 py-1 rounded-full text-sm font-semibold">🌱 Mentorship</span>
                    </div>
                </div>
                <div class="p-6">
                    <div class="flex items-center text-sm text-indigo-500 mb-3">
                        <span>January 10, 2025</span>
                        <span class="mx-2">•</span>
                        <span>7 min read</span>
                    </div>
                    <h3 class="text-xl font-bold text-slate-800 mb-3 hover:text-indigo-600 transition-colors duration-300 leading-tight">
                        Peer Mentorship Program: Where Learning Meets Leadership
                    </h3>
                    <p class="text-slate-600 mb-4 line-clamp-3 leading-relaxed">
                        Learn how our peer mentorship program has connected 1,000+ students, creating a supportive network of academic and personal growth.
                    </p>
                    <div class="flex items-center justify-between">
                        <div class="flex items-center">
                            <img src="{{ asset('assets/2.png') }}" alt="Author" class="w-8 h-8 rounded-full mr-2">
                            <span class="text-sm text-slate-700 font-medium">Alex Rodriguez</span>
                        </div>
                        <button class="text-indigo-600 font-semibold hover:text-indigo-700 hover:scale-105 transition-all duration-300 hover:underline">
                            Read Story →
                        </button>
                    </div>
                </div>
            </article>

            <!-- Community Post 4 -->
            <article class="glass-effect rounded-2xl overflow-hidden transform hover:scale-105 hover:rotate-1 transition-all duration-500 border border-white/30 hover:shadow-2xl">
                <div class="relative overflow-hidden">
                    <img src="{{ asset('assets/2.png') }}" alt="Student Showcase" class="w-full h-48 object-cover group-hover:scale-125 transition-transform duration-700">
                    <div class="absolute inset-0 bg-gradient-to-t from-blue-900/60 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
                    <div class="absolute top-4 left-4">
                        <span class="bg-blue-600 text-white px-3 py-1 rounded-full text-sm font-semibold">🎨 Showcase</span>
                    </div>
                </div>
                <div class="p-6">
                    <div class="flex items-center text-sm text-blue-500 mb-3">
                        <span>January 8, 2025</span>
                        <span class="mx-2">•</span>
                        <span>5 min read</span>
                    </div>
                    <h3 class="text-xl font-bold text-slate-800 mb-3 hover:text-blue-600 transition-colors duration-300 leading-tight">
                        Student Project Showcase: Innovation Meets Creativity
                    </h3>
                    <p class="text-slate-600 mb-4 line-clamp-3 leading-relaxed">
                        Celebrate outstanding student projects that demonstrate creativity, innovation, and the power of collaborative learning in action.
                    </p>
                    <div class="flex items-center justify-between">
                        <div class="flex items-center">
                            <img src="{{ asset('assets/2.png') }}" alt="Author" class="w-8 h-8 rounded-full mr-2">
                            <span class="text-sm text-slate-700 font-medium">Maria Lopez</span>
                        </div>
                        <button class="text-blue-600 font-semibold hover:text-blue-700 hover:scale-105 transition-all duration-300 hover:underline">
                            Read Story →
                        </button>
                    </div>
                </div>
            </article>

            <!-- Community Post 5 -->
            <article class="glass-effect rounded-2xl overflow-hidden transform hover:scale-105 hover:-rotate-1 transition-all duration-500 border border-white/30 hover:shadow-2xl">
                <div class="relative overflow-hidden">
                    <img src="{{ asset('assets/2.png') }}" alt="Global Connections" class="w-full h-48 object-cover group-hover:scale-125 transition-transform duration-700">
                    <div class="absolute inset-0 bg-gradient-to-t from-cyan-900/60 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
                    <div class="absolute top-4 left-4">
                        <span class="bg-cyan-500 text-white px-3 py-1 rounded-full text-sm font-semibold">🌍 Global</span>
                    </div>
                </div>
                <div class="p-6">
                    <div class="flex items-center text-sm text-cyan-500 mb-3">
                        <span>January 5, 2025</span>
                        <span class="mx-2">•</span>
                        <span>8 min read</span>
                    </div>
                    <h3 class="text-xl font-bold text-slate-800 mb-3 hover:text-cyan-600 transition-colors duration-300 leading-tight">
                        Breaking Boundaries: Cultural Exchange Through Learning
                    </h3>
                    <p class="text-slate-600 mb-4 line-clamp-3 leading-relaxed">
                        Explore how students from 40+ countries share knowledge, traditions, and perspectives to create a truly global learning community.
                    </p>
                    <div class="flex items-center justify-between">
                        <div class="flex items-center">
                            <img src="{{ asset('assets/2.png') }}" alt="Author" class="w-8 h-8 rounded-full mr-2">
                            <span class="text-sm text-slate-700 font-medium">Global Team</span>
                        </div>
                        <button class="text-cyan-600 font-semibold hover:text-cyan-700 hover:scale-105 transition-all duration-300 hover:underline">
                            Read Story →
                        </button>
                    </div>
                </div>
            </article>

            <!-- Community Post 6 -->
            <article class="glass-effect rounded-2xl overflow-hidden transform hover:scale-105 hover:rotate-1 transition-all duration-500 border border-white/30 hover:shadow-2xl">
                <div class="relative overflow-hidden">
                    <img src="{{ asset('assets/2.png') }}" alt="Community Impact" class="w-full h-48 object-cover group-hover:scale-125 transition-transform duration-700">
                    <div class="absolute inset-0 bg-gradient-to-t from-blue-900/60 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
                    <div class="absolute top-4 left-4">
                        <span class="bg-blue-500 text-white px-3 py-1 rounded-full text-sm font-semibold">💝 Impact</span>
                    </div>
                </div>
                <div class="p-6">
                    <div class="flex items-center text-sm text-blue-500 mb-3">
                        <span>January 3, 2025</span>
                        <span class="mx-2">•</span>
                        <span>6 min read</span>
                    </div>
                    <h3 class="text-xl font-bold text-slate-800 mb-3 hover:text-blue-600 transition-colors duration-300 leading-tight">
                        Giving Back: How Our Community Creates Real-World Impact
                    </h3>
                    <p class="text-slate-600 mb-4 line-clamp-3 leading-relaxed">
                        Discover community-driven initiatives that have raised $50,000+ for education and created positive change in local communities worldwide.
                    </p>
                    <div class="flex items-center justify-between">
                        <div class="flex items-center">
                            <img src="{{ asset('assets/2.png') }}" alt="Author" class="w-8 h-8 rounded-full mr-2">
                            <span class="text-sm text-slate-700 font-medium">Impact Team</span>
                        </div>
                        <button class="text-blue-600 font-semibold hover:text-blue-700 hover:scale-105 transition-all duration-300 hover:underline">
                            Read Story →
                        </button>
                    </div>
                </div>
            </article>
        </div>

        <!-- Load More Button -->
        <div class="text-center mt-16">
            <button class="group relative overflow-hidden bg-gradient-to-r from-cyan-400 to-blue-600 text-white px-12 py-4 rounded-full font-bold text-lg hover:scale-110 hover:shadow-2xl transition-all duration-300 transform hover:-translate-y-2">
                <span class="relative z-10">Load More Community Stories</span>
                <div class="absolute inset-0 bg-gradient-to-r from-blue-600 to-indigo-800 transform scale-x-0 group-hover:scale-x-100 transition-transform duration-300 origin-left"></div>
            </button>
        </div>
    </div>
</section>

<!-- Newsletter Section -->
<section id="newsletter" class="py-20 bg-gradient-to-br from-blue-800 via-cyan-900 to-blue-900 text-white relative overflow-hidden">
    <!-- Background Pattern -->
    <div class="absolute inset-0">
        <div class="absolute inset-0 bg-[radial-gradient(circle_at_center,rgba(112,250,255,0.1)_0%,transparent_70%)]"></div>
        <div class="absolute inset-0 bg-[radial-gradient(circle_at_80%_20%,rgba(59,130,246,0.1)_0%,transparent_70%)]"></div>
    </div>

    <div class="relative z-10 max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <div class="space-y-8">
            <div>
                <h2 class="text-4xl md:text-5xl font-black mb-6">
                    <span class="bg-gradient-to-r from-cyan-300 to-white bg-clip-text text-transparent">
                        Join Our Vibrant Community
                    </span>
                </h2>
                <p class="text-xl text-cyan-200 max-w-2xl mx-auto leading-relaxed">
                    Connect with 5,000+ passionate learners sharing stories, celebrating wins, and building lifelong connections.
                </p>
            </div>

            <form class="max-w-2xl mx-auto">
                <div class="flex flex-col md:flex-row gap-4">
                    <input type="email" 
                           placeholder="Enter your email to connect" 
                           class="flex-1 px-6 py-4 rounded-full text-blue-800 bg-white focus:outline-none focus:ring-4 focus:ring-cyan-300/50 transition-all duration-300 font-medium"
                           required>
                    <button type="submit" 
                            class="bg-gradient-to-r from-cyan-400 to-blue-500 text-white px-8 py-4 rounded-full font-bold hover:scale-105 hover:shadow-lg transition-all duration-300 whitespace-nowrap">
                        Join Community Stories
                    </button>
                </div>
                <p class="text-sm text-cyan-300 mt-4">
                    Inspiring stories. Real connections. Unsubscribe anytime. 💝
                </p>
            </form>
        </div>
    </div>
</section>
@endsection

@push('styles')
<style>
/* Community Heart Animation */
.community-heart {
    width: 320px;
    height: 320px;
    border-radius: 50%;
    background: conic-gradient(from 0deg, #3b82f6, #06b6d4, #1d4ed8, #0ea5e9, #3b82f6);
    animation: rotate 30s linear infinite;
    position: relative;
    filter: drop-shadow(0 25px 50px rgba(59, 130, 246, 0.4));
}

.community-heart::before {
    content: '';
    position: absolute;
    top: 50%;
    left: 50%;
    transform: translate(-50%, -50%);
    width: 300px;
    height: 300px;
    border-radius: 50%;
    background: radial-gradient(circle at 30% 30%, #3b82f6, #06b6d4, #1d4ed8);
    box-shadow: inset 0 0 80px rgba(0, 0, 0, 0.3);
}

.community-heart::after {
    content: '❤️';
    position: absolute;
    top: 50%;
    left: 50%;
    transform: translate(-50%, -50%);
    font-size: 5rem;
    z-index: 10;
    animation: pulse 2.5s ease-in-out infinite;
}

/* Animation improvements */
@keyframes rotate {
    0% { transform: rotate(0deg); }
    100% { transform: rotate(360deg); }
}

@keyframes pulse {
    0%, 100% { transform: translate(-50%, -50%) scale(1); }
    50% { transform: translate(-50%, -50%) scale(1.2); }
}



/* Line clamp utility */
.line-clamp-3 {
    display: -webkit-box;
    -webkit-line-clamp: 3;
    -webkit-box-orient: vertical;
    overflow: hidden;
}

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

/* Smooth scrolling */
html {
    scroll-behavior: smooth;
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
    // Enhanced hover effects
    const articles = document.querySelectorAll('article');
    
    articles.forEach(article => {
        article.addEventListener('mouseenter', function() {
            this.style.transform = 'scale(1.05) rotate(1deg)';
            this.classList.add('shadow-2xl');
        });
        
        article.addEventListener('mouseleave', function() {
            this.style.transform = 'scale(1) rotate(0deg)';
            this.classList.remove('shadow-2xl');
        });
    });
    
    // Newsletter form handling
    const form = document.querySelector('form');
    form.addEventListener('submit', function(e) {
        e.preventDefault();
        const email = this.querySelector('input[type="email"]').value;
        
        if (email) {
            const submitBtn = this.querySelector('button[type="submit"]');
            const originalText = submitBtn.innerHTML;
            
            submitBtn.innerHTML = '✅ Welcome to Community!';
            this.reset();
            
            setTimeout(() => {
                submitBtn.innerHTML = originalText;
            }, 3000);
        }
    });
});
</script>
@endpush
