@extends('blog.layouts.app')

@section('title', 'Education - Akademi Juara Blog')
@section('description', 'Explore educational insights, learning methodologies, and academic excellence from Akademi Juara experts.')

@section('content')
<!-- Hero Section - Education Theme -->
<section class="relative min-h-screen overflow-hidden bg-gradient-to-br from-blue-50 via-indigo-100 to-blue-200">
    <!-- Background Pattern -->
    <div class="absolute inset-0">
        <div class="absolute inset-0 bg-[radial-gradient(circle_at_center,rgba(59,130,246,0.15)_0%,transparent_50%)]"></div>
        <div class="absolute inset-0 bg-[radial-gradient(circle_at_80%_20%,rgba(99,102,241,0.15)_0%,transparent_50%)]"></div>
        <div class="absolute inset-0 bg-[radial-gradient(circle_at_20%_80%,rgba(37,99,235,0.15)_0%,transparent_50%)]"></div>
    </div>

    <!-- Floating Elements -->
    <div class="absolute inset-0 overflow-hidden">
        <div class="absolute top-20 left-10 w-32 h-32 bg-gradient-to-br from-blue-300/20 to-indigo-400/20 rounded-full blur-xl animate-pulse"></div>
        <div class="absolute top-40 right-20 w-48 h-48 bg-gradient-to-br from-indigo-400/20 to-blue-500/20 rounded-full blur-xl animate-pulse delay-1000"></div>
        <div class="absolute bottom-20 left-20 w-24 h-24 bg-gradient-to-br from-blue-400/20 to-indigo-300/20 rounded-full blur-xl animate-pulse delay-2000"></div>
    </div>

    <div class="relative z-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-20">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center min-h-[80vh]">
            <!-- Left Content -->
            <div class="space-y-8 animate-fade-in-up">
                <div class="space-y-4">
                    <p class="text-lg font-medium text-blue-600 tracking-wide uppercase">Educational Excellence</p>
                    <h1 class="text-5xl md:text-7xl font-black leading-tight">
                        <span class="bg-gradient-to-r from-blue-800 via-indigo-600 to-blue-500 bg-clip-text text-transparent">
                            Learn
                        </span>
                        <br>
                        <span class="bg-gradient-to-r from-indigo-600 via-blue-600 to-blue-800 bg-clip-text text-transparent">
                            Beyond
                        </span>
                        <br>
                        <span class="bg-gradient-to-r from-blue-600 via-indigo-800 to-blue-500 bg-clip-text text-transparent">
                            Limits
                        </span>
                    </h1>
                </div>

                <p class="text-xl text-blue-700 leading-relaxed max-w-xl">
                    Discover cutting-edge educational approaches, research-backed learning strategies, and innovative teaching methods that are shaping the future of education.
                </p>

                <div class="flex flex-col sm:flex-row gap-4">
                    <button onclick="scrollToSection('content')" class="glass-effect px-8 py-4 rounded-full font-semibold text-blue-800 hover:scale-105 hover:shadow-xl transition-all duration-300 border border-white/30 hover:bg-blue-50">
                        Explore Articles
                    </button>
                    <button onclick="scrollToSection('newsletter')" class="bg-gradient-to-r from-blue-400 to-indigo-600 text-white px-8 py-4 rounded-full font-semibold hover:scale-105 hover:shadow-xl transition-all duration-300">
                        Subscribe
                    </button>
                </div>

                <!-- Stats -->
                <div class="grid grid-cols-3 gap-6 pt-8">
                    <div class="text-center">
                        <div class="text-3xl font-bold text-blue-800">150+</div>
                        <div class="text-sm text-blue-600">Educational Articles</div>
                    </div>
                    <div class="text-center">
                        <div class="text-3xl font-bold text-blue-800">25K+</div>
                        <div class="text-sm text-blue-600">Educators Reached</div>
                    </div>
                    <div class="text-center">
                        <div class="text-3xl font-bold text-blue-800">50+</div>
                        <div class="text-sm text-blue-600">Research Studies</div>
                    </div>
                </div>
            </div>

            <!-- Right Content - Education Globe Animation -->
            <div class="flex justify-center items-center relative">
                <div class="education-globe relative">
                    <!-- Orbiting Elements -->
                    <div class="absolute inset-0 animate-spin" style="animation-duration: 40s;">
                        <div class="absolute top-0 left-1/2 transform -translate-x-1/2 -translate-y-1/2 w-8 h-8 bg-gradient-to-r from-blue-400 to-indigo-500 rounded-full opacity-80 flex items-center justify-center text-white text-xs">📖</div>
                        <div class="absolute bottom-0 left-1/2 transform -translate-x-1/2 translate-y-1/2 w-6 h-6 bg-gradient-to-r from-indigo-500 to-blue-600 rounded-full opacity-80 flex items-center justify-center text-white text-xs">📝</div>
                    </div>
                    
                    <!-- Side floating icons -->
                    <div class="absolute -left-20 top-1/4 animate-bounce delay-1000">
                        <div class="w-12 h-12 glass-effect rounded-full flex items-center justify-center text-2xl hover:scale-110 transition-transform duration-300">🎓</div>
                    </div>
                    <div class="absolute -right-20 top-3/4 animate-bounce delay-2000">
                        <div class="w-12 h-12 glass-effect rounded-full flex items-center justify-center text-2xl hover:scale-110 transition-transform duration-300">🔬</div>
                    </div>
                    <div class="absolute -top-20 left-3/4 animate-bounce delay-3000">
                        <div class="w-12 h-12 glass-effect rounded-full flex items-center justify-center text-2xl hover:scale-110 transition-transform duration-300">📚</div>
                    </div>
                    <div class="absolute -bottom-20 right-1/4 animate-bounce delay-4000">
                        <div class="w-12 h-12 glass-effect rounded-full flex items-center justify-center text-2xl hover:scale-110 transition-transform duration-300">🧠</div>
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
            <a href="{{ route('blog.education') }}" class="blog-filter active">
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
<section id="content" class="py-20 bg-gradient-to-br from-blue-50 via-white to-indigo-50 relative overflow-hidden">
    <!-- Educational Background Pattern -->
    <div class="absolute inset-0 opacity-5">
        <div class="absolute top-10 left-10 text-6xl text-blue-600">📚</div>
        <div class="absolute top-20 right-20 text-4xl text-indigo-500">🎓</div>
        <div class="absolute bottom-20 left-20 text-5xl text-blue-400">📝</div>
        <div class="absolute bottom-10 right-10 text-4xl text-indigo-400">🏆</div>
        <div class="absolute top-1/3 left-1/3 text-3xl text-blue-300">💡</div>
        <div class="absolute top-2/3 right-1/3 text-4xl text-indigo-300">🧠</div>
    </div>
    
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
        <div class="text-center mb-16">
            <h2 class="text-4xl md:text-5xl font-black text-blue-800 mb-4">Educational Excellence</h2>
            <p class="text-xl text-blue-600 max-w-3xl mx-auto">
                Dive into research-backed educational content, innovative teaching methods, and insights from leading educators worldwide.
            </p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            <!-- Education Post 1 -->
            <article class="glass-effect rounded-2xl overflow-hidden transform hover:scale-105 hover:-rotate-1 transition-all duration-500 border border-white/30 hover:shadow-2xl">
                <div class="relative overflow-hidden">
                    <img src="{{ asset('assets/2.png') }}" alt="AI in Education" class="w-full h-48 object-cover group-hover:scale-125 transition-transform duration-700">
                    <div class="absolute inset-0 bg-gradient-to-t from-blue-900/60 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
                    <div class="absolute top-4 left-4">
                        <span class="bg-blue-500 text-white px-3 py-1 rounded-full text-sm font-semibold">🤖 AI Learning</span>
                    </div>
                </div>
                <div class="p-6">
                    <div class="flex items-center text-sm text-blue-500 mb-3">
                        <span>January 15, 2025</span>
                        <span class="mx-2">•</span>
                        <span>8 min read</span>
                    </div>
                    <h3 class="text-xl font-bold text-blue-800 mb-3 hover:text-blue-600 transition-colors duration-300 leading-tight">
                        How AI is Transforming Personalized Learning Experiences
                    </h3>
                    <p class="text-blue-600 mb-4 line-clamp-3 leading-relaxed">
                        Explore how artificial intelligence is revolutionizing education by creating adaptive learning paths that respond to individual student needs, learning styles, and progress rates.
                    </p>
                    <div class="flex items-center justify-between">
                        <div class="flex items-center">
                            <img src="{{ asset('assets/2.png') }}" alt="Author" class="w-8 h-8 rounded-full mr-2">
                            <span class="text-sm text-blue-700 font-medium">Dr. Emily Chen</span>
                        </div>
                        <button class="text-blue-600 font-semibold hover:text-blue-700 hover:scale-105 transition-all duration-300 hover:underline">
                            Read Article →
                        </button>
                    </div>
                </div>
            </article>

            <!-- Education Post 2 -->
            <article class="glass-effect rounded-2xl overflow-hidden transform hover:scale-105 hover:rotate-1 transition-all duration-500 border border-white/30 hover:shadow-2xl">
                <div class="relative overflow-hidden">
                    <img src="{{ asset('assets/2.png') }}" alt="Interactive Learning" class="w-full h-48 object-cover group-hover:scale-125 transition-transform duration-700">
                    <div class="absolute inset-0 bg-gradient-to-t from-indigo-900/60 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
                    <div class="absolute top-4 left-4">
                        <span class="bg-indigo-500 text-white px-3 py-1 rounded-full text-sm font-semibold">🎯 Methods</span>
                    </div>
                </div>
                <div class="p-6">
                    <div class="flex items-center text-sm text-indigo-500 mb-3">
                        <span>January 12, 2025</span>
                        <span class="mx-2">•</span>
                        <span>6 min read</span>
                    </div>
                    <h3 class="text-xl font-bold text-indigo-800 mb-3 hover:text-indigo-600 transition-colors duration-300 leading-tight">
                        The Science Behind Interactive Learning Methods
                    </h3>
                    <p class="text-indigo-600 mb-4 line-clamp-3 leading-relaxed">
                        Discover research-backed interactive teaching methods that increase student engagement, improve retention rates, and foster deeper understanding of complex concepts.
                    </p>
                    <div class="flex items-center justify-between">
                        <div class="flex items-center">
                            <img src="{{ asset('assets/2.png') }}" alt="Author" class="w-8 h-8 rounded-full mr-2">
                            <span class="text-sm text-indigo-700 font-medium">Prof. Michael Rodriguez</span>
                        </div>
                        <button class="text-indigo-600 font-semibold hover:text-indigo-700 hover:scale-105 transition-all duration-300 hover:underline">
                            Read Article →
                        </button>
                    </div>
                </div>
            </article>

            <!-- Education Post 3 -->
            <article class="glass-effect rounded-2xl overflow-hidden transform hover:scale-105 hover:-rotate-1 transition-all duration-500 border border-white/30 hover:shadow-2xl">
                <div class="relative overflow-hidden">
                    <img src="{{ asset('assets/2.png') }}" alt="Future Classroom" class="w-full h-48 object-cover group-hover:scale-125 transition-transform duration-700">
                    <div class="absolute inset-0 bg-gradient-to-t from-blue-900/60 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
                    <div class="absolute top-4 left-4">
                        <span class="bg-blue-600 text-white px-3 py-1 rounded-full text-sm font-semibold">🚀 Future</span>
                    </div>
                </div>
                <div class="p-6">
                    <div class="flex items-center text-sm text-blue-500 mb-3">
                        <span>January 10, 2025</span>
                        <span class="mx-2">•</span>
                        <span>7 min read</span>
                    </div>
                    <h3 class="text-xl font-bold text-blue-800 mb-3 hover:text-blue-600 transition-colors duration-300 leading-tight">
                        Designing Tomorrow's Classroom: Spaces for Innovation
                    </h3>
                    <p class="text-blue-600 mb-4 line-clamp-3 leading-relaxed">
                        Explore how modern classroom design influences learning outcomes and discover innovative spatial solutions that foster creativity and collaboration.
                    </p>
                    <div class="flex items-center justify-between">
                        <div class="flex items-center">
                            <img src="{{ asset('assets/2.png') }}" alt="Author" class="w-8 h-8 rounded-full mr-2">
                            <span class="text-sm text-blue-700 font-medium">Sarah Kim</span>
                        </div>
                        <button class="text-blue-600 font-semibold hover:text-blue-700 hover:scale-105 transition-all duration-300 hover:underline">
                            Read Article →
                        </button>
                    </div>
                </div>
            </article>

            <!-- Education Post 4 -->
            <article class="glass-effect rounded-2xl overflow-hidden transform hover:scale-105 hover:rotate-1 transition-all duration-500 border border-white/30 hover:shadow-2xl">
                <div class="relative overflow-hidden">
                    <img src="{{ asset('assets/2.png') }}" alt="Assessment Innovation" class="w-full h-48 object-cover group-hover:scale-125 transition-transform duration-700">
                    <div class="absolute inset-0 bg-gradient-to-t from-indigo-900/60 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
                    <div class="absolute top-4 left-4">
                        <span class="bg-indigo-600 text-white px-3 py-1 rounded-full text-sm font-semibold">📊 Assessment</span>
                    </div>
                </div>
                <div class="p-6">
                    <div class="flex items-center text-sm text-indigo-500 mb-3">
                        <span>January 8, 2025</span>
                        <span class="mx-2">•</span>
                        <span>5 min read</span>
                    </div>
                    <h3 class="text-xl font-bold text-indigo-800 mb-3 hover:text-indigo-600 transition-colors duration-300 leading-tight">
                        Beyond Traditional Testing: New Assessment Approaches
                    </h3>
                    <p class="text-indigo-600 mb-4 line-clamp-3 leading-relaxed">
                        Learn about innovative assessment methods that provide deeper insights into student learning while reducing test anxiety and promoting authentic evaluation.
                    </p>
                    <div class="flex items-center justify-between">
                        <div class="flex items-center">
                            <img src="{{ asset('assets/2.png') }}" alt="Author" class="w-8 h-8 rounded-full mr-2">
                            <span class="text-sm text-indigo-700 font-medium">Dr. James Wilson</span>
                        </div>
                        <button class="text-indigo-600 font-semibold hover:text-indigo-700 hover:scale-105 transition-all duration-300 hover:underline">
                            Read Article →
                        </button>
                    </div>
                </div>
            </article>

            <!-- Education Post 5 -->
            <article class="glass-effect rounded-2xl overflow-hidden transform hover:scale-105 hover:-rotate-1 transition-all duration-500 border border-white/30 hover:shadow-2xl">
                <div class="relative overflow-hidden">
                    <img src="{{ asset('assets/2.png') }}" alt="Digital Literacy" class="w-full h-48 object-cover group-hover:scale-125 transition-transform duration-700">
                    <div class="absolute inset-0 bg-gradient-to-t from-blue-900/60 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
                    <div class="absolute top-4 left-4">
                        <span class="bg-blue-500 text-white px-3 py-1 rounded-full text-sm font-semibold">💻 Digital</span>
                    </div>
                </div>
                <div class="p-6">
                    <div class="flex items-center text-sm text-blue-500 mb-3">
                        <span>January 5, 2025</span>
                        <span class="mx-2">•</span>
                        <span>6 min read</span>
                    </div>
                    <h3 class="text-xl font-bold text-blue-800 mb-3 hover:text-blue-600 transition-colors duration-300 leading-tight">
                        Building Digital Literacy in the Modern Classroom
                    </h3>
                    <p class="text-blue-600 mb-4 line-clamp-3 leading-relaxed">
                        Understand the essential digital skills students need for success and practical strategies for integrating technology meaningfully into curriculum.
                    </p>
                    <div class="flex items-center justify-between">
                        <div class="flex items-center">
                            <img src="{{ asset('assets/2.png') }}" alt="Author" class="w-8 h-8 rounded-full mr-2">
                            <span class="text-sm text-blue-700 font-medium">Lisa Martinez</span>
                        </div>
                        <button class="text-blue-600 font-semibold hover:text-blue-700 hover:scale-105 transition-all duration-300 hover:underline">
                            Read Article →
                        </button>
                    </div>
                </div>
            </article>

            <!-- Education Post 6 -->
            <article class="glass-effect rounded-2xl overflow-hidden transform hover:scale-105 hover:rotate-1 transition-all duration-500 border border-white/30 hover:shadow-2xl">
                <div class="relative overflow-hidden">
                    <img src="{{ asset('assets/2.png') }}" alt="Inclusive Education" class="w-full h-48 object-cover group-hover:scale-125 transition-transform duration-700">
                    <div class="absolute inset-0 bg-gradient-to-t from-indigo-900/60 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
                    <div class="absolute top-4 left-4">
                        <span class="bg-indigo-500 text-white px-3 py-1 rounded-full text-sm font-semibold">🤝 Inclusive</span>
                    </div>
                </div>
                <div class="p-6">
                    <div class="flex items-center text-sm text-indigo-500 mb-3">
                        <span>January 3, 2025</span>
                        <span class="mx-2">•</span>
                        <span>9 min read</span>
                    </div>
                    <h3 class="text-xl font-bold text-indigo-800 mb-3 hover:text-indigo-600 transition-colors duration-300 leading-tight">
                        Creating Inclusive Learning Environments for All Students
                    </h3>
                    <p class="text-indigo-600 mb-4 line-clamp-3 leading-relaxed">
                        Discover evidence-based strategies for creating inclusive classrooms that support diverse learners and promote equity in educational outcomes.
                    </p>
                    <div class="flex items-center justify-between">
                        <div class="flex items-center">
                            <img src="{{ asset('assets/2.png') }}" alt="Author" class="w-8 h-8 rounded-full mr-2">
                            <span class="text-sm text-indigo-700 font-medium">Dr. Amanda Thompson</span>
                        </div>
                        <button class="text-indigo-600 font-semibold hover:text-indigo-700 hover:scale-105 transition-all duration-300 hover:underline">
                            Read Article →
                        </button>
                    </div>
                </div>
            </article>
        </div>

        <!-- Load More Button -->
        <div class="text-center mt-16">
            <button class="group relative overflow-hidden bg-gradient-to-r from-blue-400 to-indigo-600 text-white px-12 py-4 rounded-full font-bold text-lg hover:scale-110 hover:shadow-2xl transition-all duration-300 transform hover:-translate-y-2">
                <span class="relative z-10">Load More Educational Content</span>
                <div class="absolute inset-0 bg-gradient-to-r from-indigo-600 to-blue-800 transform scale-x-0 group-hover:scale-x-100 transition-transform duration-300 origin-left"></div>
            </button>
        </div>
    </div>
</section>

<!-- Newsletter Section -->
<section id="newsletter" class="py-20 bg-gradient-to-br from-blue-800 via-indigo-900 to-blue-900 text-white relative overflow-hidden">
    <!-- Background Pattern -->
    <div class="absolute inset-0">
        <div class="absolute inset-0 bg-[radial-gradient(circle_at_center,rgba(59,130,246,0.1)_0%,transparent_70%)]"></div>
        <div class="absolute inset-0 bg-[radial-gradient(circle_at_80%_20%,rgba(99,102,241,0.1)_0%,transparent_70%)]"></div>
    </div>

    <div class="relative z-10 max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <div class="space-y-8">
            <div>
                <h2 class="text-4xl md:text-5xl font-black mb-6">
                    <span class="bg-gradient-to-r from-blue-300 to-white bg-clip-text text-transparent">
                        Stay Updated on Educational Innovation
                    </span>
                </h2>
                <p class="text-xl text-blue-200 max-w-2xl mx-auto leading-relaxed">
                    Join 15,000+ educators receiving cutting-edge research, innovative teaching methods, and educational technology insights.
                </p>
            </div>

            <form class="max-w-2xl mx-auto">
                <div class="flex flex-col md:flex-row gap-4">
                    <input type="email" 
                           placeholder="Enter your educator email" 
                           class="flex-1 px-6 py-4 rounded-full text-blue-800 bg-white focus:outline-none focus:ring-4 focus:ring-blue-300/50 transition-all duration-300 font-medium"
                           required>
                    <button type="submit" 
                            class="bg-gradient-to-r from-blue-400 to-indigo-500 text-white px-8 py-4 rounded-full font-bold hover:scale-105 hover:shadow-lg transition-all duration-300 whitespace-nowrap">
                        Subscribe to Educational Excellence
                    </button>
                </div>
                <p class="text-sm text-blue-300 mt-4">
                    Research-backed content. No spam. Unsubscribe anytime. 📚
                </p>
            </form>
        </div>
    </div>
</section>
@endsection

@push('styles')
<style>
/* Education Globe Animation */
.education-globe {
    width: 320px;
    height: 320px;
    border-radius: 50%;
    background: conic-gradient(from 0deg, #3b82f6, #6366f1, #1e40af, #2563eb, #3b82f6);
    animation: rotate 35s linear infinite;
    position: relative;
    filter: drop-shadow(0 25px 50px rgba(59, 130, 246, 0.4));
}

.education-globe::before {
    content: '';
    position: absolute;
    top: 50%;
    left: 50%;
    transform: translate(-50%, -50%);
    width: 300px;
    height: 300px;
    border-radius: 50%;
    background: radial-gradient(circle at 30% 30%, #3b82f6, #6366f1, #1e40af);
    box-shadow: inset 0 0 80px rgba(0, 0, 0, 0.3);
}

.education-globe::after {
    content: '🎓';
    position: absolute;
    top: 50%;
    left: 50%;
    transform: translate(-50%, -50%);
    font-size: 5rem;
    z-index: 10;
    animation: pulse 4s ease-in-out infinite;
}

/* Animation improvements */
@keyframes rotate {
    0% { transform: rotate(0deg); }
    100% { transform: rotate(360deg); }
}

@keyframes pulse {
    0%, 100% { transform: translate(-50%, -50%) scale(1); }
    50% { transform: translate(-50%, -50%) scale(1.1); }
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
            
            submitBtn.innerHTML = '✅ Subscribed to Educational Excellence!';
            this.reset();
            
            setTimeout(() => {
                submitBtn.innerHTML = originalText;
            }, 3000);
        }
    });
});
</script>
@endpush
