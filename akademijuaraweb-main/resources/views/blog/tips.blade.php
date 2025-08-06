@extends('blog.layouts.app')

@section('title', 'Tips & Tricks - Akademi Juara Blog')
@section('description', 'Discover powerful study tips, productivity hacks, learning strategies, and life skills to maximize your academic potential.')

@section('content')
<!-- Hero Section - Tips Theme -->
<section class="relative min-h-screen overflow-hidden bg-gradient-to-br from-cyan-50 via-blue-100 to-indigo-200">
    <!-- Background Pattern -->
    <div class="absolute inset-0">
        <div class="absolute inset-0 bg-[radial-gradient(circle_at_center,rgba(112,250,255,0.15)_0%,transparent_50%)]"></div>
        <div class="absolute inset-0 bg-[radial-gradient(circle_at_80%_20%,rgba(99,102,241,0.15)_0%,transparent_50%)]"></div>
        <div class="absolute inset-0 bg-[radial-gradient(circle_at_20%_80%,rgba(59,130,246,0.15)_0%,transparent_50%)]"></div>
    </div>

    <!-- Floating Elements -->
    <div class="absolute inset-0 overflow-hidden">
        <div class="absolute top-20 left-10 w-32 h-32 bg-gradient-to-br from-cyan-300/20 to-blue-400/20 rounded-full blur-xl animate-pulse"></div>
        <div class="absolute top-40 right-20 w-48 h-48 bg-gradient-to-br from-blue-400/20 to-indigo-500/20 rounded-full blur-xl animate-pulse delay-1000"></div>
        <div class="absolute bottom-20 left-20 w-24 h-24 bg-gradient-to-br from-indigo-400/20 to-cyan-300/20 rounded-full blur-xl animate-pulse delay-2000"></div>
    </div>

    <div class="relative z-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-20">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center min-h-[80vh]">
            <!-- Left Content -->
            <div class="space-y-8 animate-fade-in-up">
                <div class="space-y-4">
                    <p class="text-lg font-medium text-cyan-600 tracking-wide uppercase">Smart Learning</p>
                    <h1 class="text-5xl md:text-7xl font-black leading-tight">
                        <span class="bg-gradient-to-r from-blue-800 via-cyan-600 to-blue-500 bg-clip-text text-transparent">
                            Tips
                        </span>
                        <br>
                        <span class="bg-gradient-to-r from-cyan-600 via-indigo-600 to-blue-800 bg-clip-text text-transparent">
                            That
                        </span>
                        <br>
                        <span class="bg-gradient-to-r from-indigo-600 via-blue-800 to-cyan-500 bg-clip-text text-transparent">
                            Transform
                        </span>
                    </h1>
                </div>

                <p class="text-xl text-blue-700 leading-relaxed max-w-xl">
                    Master proven study techniques, productivity hacks, and learning strategies that turn academic challenges into achievements.
                </p>

                <div class="flex flex-col sm:flex-row gap-4">
                    <button onclick="scrollToSection('content')" class="glass-effect px-8 py-4 rounded-full font-semibold text-blue-800 hover:scale-105 hover:shadow-xl transition-all duration-300 border border-white/30 hover:bg-cyan-50">
                        Explore Tips
                    </button>
                    <button onclick="scrollToSection('newsletter')" class="bg-gradient-to-r from-cyan-400 to-blue-600 text-white px-8 py-4 rounded-full font-semibold hover:scale-105 hover:shadow-xl transition-all duration-300">
                        Subscribe
                    </button>
                </div>

                <!-- Stats -->
                <div class="grid grid-cols-3 gap-6 pt-8">
                    <div class="text-center">
                        <div class="text-3xl font-bold text-blue-800">200+</div>
                        <div class="text-sm text-cyan-600">Study Tips</div>
                    </div>
                    <div class="text-center">
                        <div class="text-3xl font-bold text-blue-800">15K+</div>
                        <div class="text-sm text-cyan-600">Students Helped</div>
                    </div>
                    <div class="text-center">
                        <div class="text-3xl font-bold text-blue-800">95%</div>
                        <div class="text-sm text-cyan-600">Success Rate</div>
                    </div>
                </div>
            </div>

            <!-- Right Content - Tips Brain Animation -->
            <div class="flex justify-center items-center relative">
                <div class="tips-brain relative">
                    <!-- Orbiting Elements -->
                    <div class="absolute inset-0 animate-spin" style="animation-duration: 30s;">
                        <div class="absolute top-0 left-1/2 transform -translate-x-1/2 -translate-y-1/2 w-8 h-8 bg-gradient-to-r from-purple-400 to-violet-500 rounded-full opacity-80 flex items-center justify-center text-white text-xs">💡</div>
                        <div class="absolute bottom-0 left-1/2 transform -translate-x-1/2 translate-y-1/2 w-6 h-6 bg-gradient-to-r from-violet-500 to-purple-600 rounded-full opacity-80 flex items-center justify-center text-white text-xs">🎯</div>
                    </div>
                    
                    <!-- Side floating icons -->
                    <div class="absolute -left-20 top-1/4 animate-bounce delay-1000">
                        <div class="w-12 h-12 glass-effect rounded-full flex items-center justify-center text-2xl hover:scale-110 transition-transform duration-300">📚</div>
                    </div>
                    <div class="absolute -right-20 top-3/4 animate-bounce delay-2000">
                        <div class="w-12 h-12 glass-effect rounded-full flex items-center justify-center text-2xl hover:scale-110 transition-transform duration-300">⚡</div>
                    </div>
                    <div class="absolute -top-20 left-3/4 animate-bounce delay-3000">
                        <div class="w-12 h-12 glass-effect rounded-full flex items-center justify-center text-2xl hover:scale-110 transition-transform duration-300">🧠</div>
                    </div>
                    <div class="absolute -bottom-20 right-1/4 animate-bounce delay-4000">
                        <div class="w-12 h-12 glass-effect rounded-full flex items-center justify-center text-2xl hover:scale-110 transition-transform duration-300">🚀</div>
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
            <a href="{{ route('blog.tips') }}" class="blog-filter active">
                <span class="relative z-10">Tips & Tricks</span>
                <div class="hover-bg"></div>
            </a>
            <a href="{{ route('blog.community') }}" class="blog-filter">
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
<section id="content" class="py-20 bg-gradient-to-br from-cyan-50 via-white to-blue-50 relative overflow-hidden">
    <!-- Tips Background Pattern -->
    <div class="absolute inset-0 opacity-5">
        <div class="absolute top-10 left-10 text-6xl text-cyan-600">💡</div>
        <div class="absolute top-20 right-20 text-4xl text-blue-500">🧠</div>
        <div class="absolute bottom-20 left-20 text-5xl text-cyan-400">⚡</div>
        <div class="absolute bottom-10 right-10 text-4xl text-blue-400">🎯</div>
        <div class="absolute top-1/3 left-1/3 text-3xl text-cyan-300">📊</div>
        <div class="absolute top-2/3 right-1/3 text-4xl text-blue-300">🚀</div>
    </div>
    
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
        <div class="text-center mb-16">
            <h2 class="text-4xl md:text-5xl font-black text-blue-800 mb-4">Smart Tips & Tricks</h2>
            <p class="text-xl text-cyan-600 max-w-3xl mx-auto">
                Transform your learning with proven strategies, productivity hacks, and life skills that guarantee academic success.
            </p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            <!-- Tips Post 1 -->
            <article class="glass-effect rounded-2xl overflow-hidden transform hover:scale-105 hover:-rotate-1 transition-all duration-500 border border-white/30 hover:shadow-2xl">
                <div class="relative overflow-hidden">
                    <img src="{{ asset('assets/2.png') }}" alt="Study Techniques" class="w-full h-48 object-cover group-hover:scale-125 transition-transform duration-700">
                    <div class="absolute inset-0 bg-gradient-to-t from-purple-900/60 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
                    <div class="absolute top-4 left-4">
                        <span class="bg-purple-500 text-white px-3 py-1 rounded-full text-sm font-semibold">🧠 Study</span>
                    </div>
                </div>
                <div class="p-6">
                    <div class="flex items-center text-sm text-purple-500 mb-3">
                        <span>January 15, 2025</span>
                        <span class="mx-2">•</span>
                        <span>5 min read</span>
                    </div>
                    <h3 class="text-xl font-bold text-purple-800 mb-3 hover:text-purple-600 transition-colors duration-300 leading-tight">
                        The Pomodoro Technique: Master Time Management in 25 Minutes
                    </h3>
                    <p class="text-purple-600 mb-4 line-clamp-3 leading-relaxed">
                        Learn how this simple time management method can boost your focus by 40% and help you accomplish more in less time with strategic breaks.
                    </p>
                    <div class="flex items-center justify-between">
                        <div class="flex items-center">
                            <img src="{{ asset('assets/2.png') }}" alt="Author" class="w-8 h-8 rounded-full mr-2">
                            <span class="text-sm text-purple-700 font-medium">Maria Santos</span>
                        </div>
                        <button class="text-purple-600 font-semibold hover:text-purple-700 hover:scale-105 transition-all duration-300 hover:underline">
                            Read Tips →
                        </button>
                    </div>
                </div>
            </article>

            <!-- Tips Post 2 -->
            <article class="glass-effect rounded-2xl overflow-hidden transform hover:scale-105 hover:rotate-1 transition-all duration-500 border border-white/30 hover:shadow-2xl">
                <div class="relative overflow-hidden">
                    <img src="{{ asset('assets/2.png') }}" alt="Memory Techniques" class="w-full h-48 object-cover group-hover:scale-125 transition-transform duration-700">
                    <div class="absolute inset-0 bg-gradient-to-t from-violet-900/60 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
                    <div class="absolute top-4 left-4">
                        <span class="bg-violet-500 text-white px-3 py-1 rounded-full text-sm font-semibold">💭 Memory</span>
                    </div>
                </div>
                <div class="p-6">
                    <div class="flex items-center text-sm text-violet-500 mb-3">
                        <span>January 12, 2025</span>
                        <span class="mx-2">•</span>
                        <span>7 min read</span>
                    </div>
                    <h3 class="text-xl font-bold text-violet-800 mb-3 hover:text-violet-600 transition-colors duration-300 leading-tight">
                        Memory Palace Method: Remember Anything Forever
                    </h3>
                    <p class="text-violet-600 mb-4 line-clamp-3 leading-relaxed">
                        Discover the ancient memory technique used by memory champions to remember vast amounts of information with 95% accuracy.
                    </p>
                    <div class="flex items-center justify-between">
                        <div class="flex items-center">
                            <img src="{{ asset('assets/2.png') }}" alt="Author" class="w-8 h-8 rounded-full mr-2">
                            <span class="text-sm text-violet-700 font-medium">Alex Chen</span>
                        </div>
                        <button class="text-violet-600 font-semibold hover:text-violet-700 hover:scale-105 transition-all duration-300 hover:underline">
                            Read Tips →
                        </button>
                    </div>
                </div>
            </article>

            <!-- Tips Post 3 -->
            <article class="glass-effect rounded-2xl overflow-hidden transform hover:scale-105 hover:-rotate-1 transition-all duration-500 border border-white/30 hover:shadow-2xl">
                <div class="relative overflow-hidden">
                    <img src="{{ asset('assets/2.png') }}" alt="Note Taking" class="w-full h-48 object-cover group-hover:scale-125 transition-transform duration-700">
                    <div class="absolute inset-0 bg-gradient-to-t from-purple-900/60 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
                    <div class="absolute top-4 left-4">
                        <span class="bg-purple-600 text-white px-3 py-1 rounded-full text-sm font-semibold">📝 Notes</span>
                    </div>
                </div>
                <div class="p-6">
                    <div class="flex items-center text-sm text-purple-500 mb-3">
                        <span>January 10, 2025</span>
                        <span class="mx-2">•</span>
                        <span>6 min read</span>
                    </div>
                    <h3 class="text-xl font-bold text-purple-800 mb-3 hover:text-purple-600 transition-colors duration-300 leading-tight">
                        Cornell Note-Taking System: Double Your Learning Speed
                    </h3>
                    <p class="text-purple-600 mb-4 line-clamp-3 leading-relaxed">
                        Transform your note-taking with this proven system that increases comprehension and makes review sessions 3x more effective.
                    </p>
                    <div class="flex items-center justify-between">
                        <div class="flex items-center">
                            <img src="{{ asset('assets/2.png') }}" alt="Author" class="w-8 h-8 rounded-full mr-2">
                            <span class="text-sm text-purple-700 font-medium">Sarah Johnson</span>
                        </div>
                        <button class="text-purple-600 font-semibold hover:text-purple-700 hover:scale-105 transition-all duration-300 hover:underline">
                            Read Tips →
                        </button>
                    </div>
                </div>
            </article>

            <!-- Tips Post 4 -->
            <article class="glass-effect rounded-2xl overflow-hidden transform hover:scale-105 hover:rotate-1 transition-all duration-500 border border-white/30 hover:shadow-2xl">
                <div class="relative overflow-hidden">
                    <img src="{{ asset('assets/2.png') }}" alt="Productivity Hacks" class="w-full h-48 object-cover group-hover:scale-125 transition-transform duration-700">
                    <div class="absolute inset-0 bg-gradient-to-t from-violet-900/60 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
                    <div class="absolute top-4 left-4">
                        <span class="bg-violet-600 text-white px-3 py-1 rounded-full text-sm font-semibold">⚡ Productivity</span>
                    </div>
                </div>
                <div class="p-6">
                    <div class="flex items-center text-sm text-violet-500 mb-3">
                        <span>January 8, 2025</span>
                        <span class="mx-2">•</span>
                        <span>4 min read</span>
                    </div>
                    <h3 class="text-xl font-bold text-violet-800 mb-3 hover:text-violet-600 transition-colors duration-300 leading-tight">
                        10 Productivity Hacks That Actually Work for Students
                    </h3>
                    <p class="text-violet-600 mb-4 line-clamp-3 leading-relaxed">
                        Evidence-based productivity strategies that help you get more done while maintaining work-life balance and reducing stress levels.
                    </p>
                    <div class="flex items-center justify-between">
                        <div class="flex items-center">
                            <img src="{{ asset('assets/2.png') }}" alt="Author" class="w-8 h-8 rounded-full mr-2">
                            <span class="text-sm text-violet-700 font-medium">David Kim</span>
                        </div>
                        <button class="text-violet-600 font-semibold hover:text-violet-700 hover:scale-105 transition-all duration-300 hover:underline">
                            Read Tips →
                        </button>
                    </div>
                </div>
            </article>

            <!-- Tips Post 5 -->
            <article class="glass-effect rounded-2xl overflow-hidden transform hover:scale-105 hover:-rotate-1 transition-all duration-500 border border-white/30 hover:shadow-2xl">
                <div class="relative overflow-hidden">
                    <img src="{{ asset('assets/2.png') }}" alt="Exam Preparation" class="w-full h-48 object-cover group-hover:scale-125 transition-transform duration-700">
                    <div class="absolute inset-0 bg-gradient-to-t from-purple-900/60 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
                    <div class="absolute top-4 left-4">
                        <span class="bg-purple-500 text-white px-3 py-1 rounded-full text-sm font-semibold">🎯 Exam</span>
                    </div>
                </div>
                <div class="p-6">
                    <div class="flex items-center text-sm text-purple-500 mb-3">
                        <span>January 5, 2025</span>
                        <span class="mx-2">•</span>
                        <span>8 min read</span>
                    </div>
                    <h3 class="text-xl font-bold text-purple-800 mb-3 hover:text-purple-600 transition-colors duration-300 leading-tight">
                        Last-Minute Exam Prep: 24-Hour Study Strategy
                    </h3>
                    <p class="text-purple-600 mb-4 line-clamp-3 leading-relaxed">
                        Emergency study tactics that maximize retention and performance when you're short on time before important exams.
                    </p>
                    <div class="flex items-center justify-between">
                        <div class="flex items-center">
                            <img src="{{ asset('assets/2.png') }}" alt="Author" class="w-8 h-8 rounded-full mr-2">
                            <span class="text-sm text-purple-700 font-medium">Lisa Martinez</span>
                        </div>
                        <button class="text-purple-600 font-semibold hover:text-purple-700 hover:scale-105 transition-all duration-300 hover:underline">
                            Read Tips →
                        </button>
                    </div>
                </div>
            </article>

            <!-- Tips Post 6 -->
            <article class="glass-effect rounded-2xl overflow-hidden transform hover:scale-105 hover:rotate-1 transition-all duration-500 border border-white/30 hover:shadow-2xl">
                <div class="relative overflow-hidden">
                    <img src="{{ asset('assets/2.png') }}" alt="Learning Strategies" class="w-full h-48 object-cover group-hover:scale-125 transition-transform duration-700">
                    <div class="absolute inset-0 bg-gradient-to-t from-violet-900/60 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
                    <div class="absolute top-4 left-4">
                        <span class="bg-violet-500 text-white px-3 py-1 rounded-full text-sm font-semibold">🚀 Strategy</span>
                    </div>
                </div>
                <div class="p-6">
                    <div class="flex items-center text-sm text-violet-500 mb-3">
                        <span>January 3, 2025</span>
                        <span class="mx-2">•</span>
                        <span>6 min read</span>
                    </div>
                    <h3 class="text-xl font-bold text-violet-800 mb-3 hover:text-violet-600 transition-colors duration-300 leading-tight">
                        Active Learning Techniques: From Passive to Powerful
                    </h3>
                    <p class="text-violet-600 mb-4 line-clamp-3 leading-relaxed">
                        Transform passive reading into active learning with techniques that increase understanding by 200% and improve long-term retention.
                    </p>
                    <div class="flex items-center justify-between">
                        <div class="flex items-center">
                            <img src="{{ asset('assets/2.png') }}" alt="Author" class="w-8 h-8 rounded-full mr-2">
                            <span class="text-sm text-violet-700 font-medium">Dr. Rachel Green</span>
                        </div>
                        <button class="text-violet-600 font-semibold hover:text-violet-700 hover:scale-105 transition-all duration-300 hover:underline">
                            Read Tips →
                        </button>
                    </div>
                </div>
            </article>
        </div>

        <!-- Load More Button -->
        <div class="text-center mt-16">
            <button class="group relative overflow-hidden bg-gradient-to-r from-purple-400 to-violet-600 text-white px-12 py-4 rounded-full font-bold text-lg hover:scale-110 hover:shadow-2xl transition-all duration-300 transform hover:-translate-y-2">
                <span class="relative z-10">Load More Smart Tips</span>
                <div class="absolute inset-0 bg-gradient-to-r from-violet-600 to-purple-800 transform scale-x-0 group-hover:scale-x-100 transition-transform duration-300 origin-left"></div>
            </button>
        </div>
    </div>
</section>

<!-- Newsletter Section -->
<section id="newsletter" class="py-20 bg-gradient-to-br from-purple-800 via-violet-900 to-purple-900 text-white relative overflow-hidden">
    <!-- Background Pattern -->
    <div class="absolute inset-0">
        <div class="absolute inset-0 bg-[radial-gradient(circle_at_center,rgba(147,51,234,0.1)_0%,transparent_70%)]"></div>
        <div class="absolute inset-0 bg-[radial-gradient(circle_at_80%_20%,rgba(168,85,247,0.1)_0%,transparent_70%)]"></div>
    </div>

    <div class="relative z-10 max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <div class="space-y-8">
            <div>
                <h2 class="text-4xl md:text-5xl font-black mb-6">
                    <span class="bg-gradient-to-r from-purple-300 to-white bg-clip-text text-transparent">
                        Get Weekly Study Tips & Tricks
                    </span>
                </h2>
                <p class="text-xl text-purple-200 max-w-2xl mx-auto leading-relaxed">
                    Join 12,000+ smart students receiving actionable tips, productivity hacks, and learning strategies every week.
                </p>
            </div>

            <form class="max-w-2xl mx-auto">
                <div class="flex flex-col md:flex-row gap-4">
                    <input type="email" 
                           placeholder="Enter your student email" 
                           class="flex-1 px-6 py-4 rounded-full text-purple-800 bg-white focus:outline-none focus:ring-4 focus:ring-purple-300/50 transition-all duration-300 font-medium"
                           required>
                    <button type="submit" 
                            class="bg-gradient-to-r from-purple-400 to-violet-500 text-white px-8 py-4 rounded-full font-bold hover:scale-105 hover:shadow-lg transition-all duration-300 whitespace-nowrap">
                        Get Smart Tips Weekly
                    </button>
                </div>
                <p class="text-sm text-purple-300 mt-4">
                    Proven strategies. No spam. Unsubscribe anytime. 🧠
                </p>
            </form>
        </div>
    </div>
</section>
@endsection

@push('styles')
<style>
/* Tips Brain Animation */
.tips-brain {
    width: 320px;
    height: 320px;
    border-radius: 50%;
    background: conic-gradient(from 0deg, #9333ea, #a855f7, #7c3aed, #8b5cf6, #9333ea);
    animation: rotate 25s linear infinite;
    position: relative;
    filter: drop-shadow(0 25px 50px rgba(147, 51, 234, 0.4));
}

.tips-brain::before {
    content: '';
    position: absolute;
    top: 50%;
    left: 50%;
    transform: translate(-50%, -50%);
    width: 300px;
    height: 300px;
    border-radius: 50%;
    background: radial-gradient(circle at 30% 30%, #9333ea, #a855f7, #7c3aed);
    box-shadow: inset 0 0 80px rgba(0, 0, 0, 0.3);
}

.tips-brain::after {
    content: '💡';
    position: absolute;
    top: 50%;
    left: 50%;
    transform: translate(-50%, -50%);
    font-size: 5rem;
    z-index: 10;
    animation: pulse 3s ease-in-out infinite;
}

/* Animation improvements */
@keyframes rotate {
    0% { transform: rotate(0deg); }
    100% { transform: rotate(360deg); }
}

@keyframes pulse {
    0%, 100% { transform: translate(-50%, -50%) scale(1); }
    50% { transform: translate(-50%, -50%) scale(1.15); }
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
            
            submitBtn.innerHTML = '✅ Subscribed to Smart Tips!';
            this.reset();
            
            setTimeout(() => {
                submitBtn.innerHTML = originalText;
            }, 3000);
        }
    });
});
</script>
@endpush
