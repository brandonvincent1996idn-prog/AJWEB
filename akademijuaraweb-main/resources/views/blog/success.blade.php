@extends('blog.layouts.app')

@section('title', 'Success Stories - Akademi Juara Blog')
@section('description', 'Inspiring success stories from our students and graduates who achieved their dreams through
    dedication and learning.')

@section('content')
    <!-- Hero Section - Success Theme -->
    <section class="relative min-h-screen overflow-hidden bg-gradient-to-br from-blue-50 via-cyan-100 to-blue-200">
        <!-- Background Pattern -->
        <div class="absolute inset-0">
            <div class="absolute inset-0 bg-[radial-gradient(circle_at_center,rgba(59,130,246,0.15)_0%,transparent_50%)]">
            </div>
            <div class="absolute inset-0 bg-[radial-gradient(circle_at_80%_20%,rgba(34,211,238,0.15)_0%,transparent_50%)]">
            </div>
            <div class="absolute inset-0 bg-[radial-gradient(circle_at_20%_80%,rgba(99,102,241,0.15)_0%,transparent_50%)]">
            </div>
        </div>

        <!-- Floating Elements -->
        <div class="absolute inset-0 overflow-hidden">
            <div
                class="absolute top-20 left-10 w-32 h-32 bg-gradient-to-br from-blue-300/20 to-cyan-400/20 rounded-full blur-xl animate-pulse">
            </div>
            <div
                class="absolute top-40 right-20 w-48 h-48 bg-gradient-to-br from-cyan-400/20 to-blue-500/20 rounded-full blur-xl animate-pulse delay-1000">
            </div>
            <div
                class="absolute bottom-20 left-20 w-24 h-24 bg-gradient-to-br from-blue-400/20 to-cyan-300/20 rounded-full blur-xl animate-pulse delay-2000">
            </div>
        </div>

        <div class="relative z-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-20">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center min-h-[80vh]">
                <!-- Left Content -->
                <div class="space-y-8 animate-fade-in-up">
                    <div class="space-y-4">
                        <p class="text-lg font-medium text-blue-600 tracking-wide uppercase">Success Stories</p>
                        <h1 class="text-5xl md:text-7xl font-black leading-tight">
                            <span
                                class="bg-gradient-to-r from-blue-800 via-cyan-600 to-blue-500 bg-clip-text text-transparent">
                                Dreams
                            </span>
                            <br>
                            <span
                                class="bg-gradient-to-r from-cyan-600 via-blue-600 to-indigo-800 bg-clip-text text-transparent">
                                Achieved
                            </span>
                            <br>
                            <span
                                class="bg-gradient-to-r from-blue-600 via-indigo-800 to-cyan-500 bg-clip-text text-transparent">
                                Here
                            </span>
                        </h1>
                    </div>

                    <p class="text-xl text-blue-700 leading-relaxed max-w-xl">
                        Be inspired by real stories from our students who transformed their lives through dedication,
                        learning, and the support of our community. Their success is your motivation.
                    </p>

                    <div class="flex flex-col sm:flex-row gap-4">
                        <button onclick="scrollToSection('stories')"
                            class="glass-effect px-8 py-4 rounded-full font-semibold text-blue-800 hover:scale-105 hover:shadow-xl transition-all duration-300 border border-white/30 hover:bg-blue-50">
                            Read Success Stories
                        </button>
                        <button onclick="scrollToSection('newsletter')"
                            class="bg-gradient-to-r from-blue-400 to-cyan-600 text-white px-8 py-4 rounded-full font-semibold hover:scale-105 hover:shadow-xl transition-all duration-300">
                            Share Your Story
                        </button>
                    </div>

                    <!-- Stats -->
                    <div class="grid grid-cols-3 gap-6 pt-8">
                        <div class="text-center">
                            <div class="text-3xl font-bold text-blue-800">500+</div>
                            <div class="text-sm text-blue-600">Success Stories</div>
                        </div>
                        <div class="text-center">
                            <div class="text-3xl font-bold text-blue-800">95%</div>
                            <div class="text-sm text-blue-600">Achievement Rate</div>
                        </div>
                        <div class="text-center">
                            <div class="text-3xl font-bold text-blue-800">50+</div>
                            <div class="text-sm text-blue-600">Career Fields</div>
                        </div>
                    </div>
                </div>

                <!-- Right Content - Success Trophy Animation -->
                <div class="flex justify-center items-center relative">
                    <div class="success-trophy relative">
                        <!-- Orbiting Elements -->
                        <div class="absolute inset-0 animate-spin" style="animation-duration: 30s;">
                            <div
                                class="absolute top-0 left-1/2 transform -translate-x-1/2 -translate-y-1/2 w-8 h-8 bg-gradient-to-r from-blue-400 to-cyan-500 rounded-full opacity-80 flex items-center justify-center text-white text-xs">
                                ⭐</div>
                            <div
                                class="absolute bottom-0 left-1/2 transform -translate-x-1/2 translate-y-1/2 w-6 h-6 bg-gradient-to-r from-cyan-500 to-blue-600 rounded-full opacity-80 flex items-center justify-center text-white text-xs">
                                ✨</div>
                        </div>

                        <!-- Side floating icons -->
                        <div class="absolute -left-20 top-1/4 animate-bounce delay-1000">
                            <div
                                class="w-12 h-12 glass-effect rounded-full flex items-center justify-center text-2xl hover:scale-110 transition-transform duration-300">
                                🎯</div>
                        </div>
                        <div class="absolute -right-20 top-3/4 animate-bounce delay-2000">
                            <div
                                class="w-12 h-12 glass-effect rounded-full flex items-center justify-center text-2xl hover:scale-110 transition-transform duration-300">
                                💪</div>
                        </div>
                        <div class="absolute -top-20 left-3/4 animate-bounce delay-3000">
                            <div
                                class="w-12 h-12 glass-effect rounded-full flex items-center justify-center text-2xl hover:scale-110 transition-transform duration-300">
                                🚀</div>
                        </div>
                        <div class="absolute -bottom-20 right-1/4 animate-bounce delay-4000">
                            <div
                                class="w-12 h-12 glass-effect rounded-full flex items-center justify-center text-2xl hover:scale-110 transition-transform duration-300">
                                💎</div>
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
                <a href="{{ route('blog.success') }}" class="blog-filter active">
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

    <!-- Success Stories Section -->
    <section id="stories" class="py-20 bg-gradient-to-br from-blue-50 via-white to-cyan-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-16">
                <h2 class="text-4xl md:text-5xl font-black text-blue-800 mb-4">Inspiring Success Stories</h2>
                <p class="text-xl text-blue-600 max-w-3xl mx-auto">
                    Real stories from real people who transformed their lives through learning, dedication, and the power of
                    believing in themselves.
                </p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                <!-- Success Story 1 -->
                <article
                    class="glass-effect rounded-2xl overflow-hidden transform hover:scale-105 hover:-rotate-1 transition-all duration-500 border border-white/30 hover:shadow-2xl">
                    <div class="relative overflow-hidden">
                        <img src="{{ asset('assets/2.png') }}" alt="Maria Rodriguez Success"
                            class="w-full h-48 object-cover group-hover:scale-125 transition-transform duration-700">
                        <div
                            class="absolute inset-0 bg-gradient-to-t from-blue-900/60 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300">
                        </div>
                        <div class="absolute top-4 left-4">
                            <span class="bg-blue-500 text-white px-3 py-1 rounded-full text-sm font-semibold">🎉 Career
                                Change</span>
                        </div>
                    </div>
                    <div class="p-6">
                        <div class="flex items-center text-sm text-blue-500 mb-3">
                            <span>January 15, 2025</span>
                            <span class="mx-2">•</span>
                            <span>5 min read</span>
                        </div>
                        <h3
                            class="text-xl font-bold text-blue-800 mb-3 hover:text-blue-600 transition-colors duration-300 leading-tight">
                            From Waitress to Software Developer: Maria's Incredible Journey
                        </h3>
                        <p class="text-blue-600 mb-4 line-clamp-3 leading-relaxed">
                            How Maria Rodriguez went from working multiple jobs to landing her dream role as a senior
                            software developer at a Fortune 500 company in just 10 months.
                        </p>
                        <div class="flex items-center justify-between">
                            <div class="flex items-center">
                                <img src="{{ asset('assets/2.png') }}" alt="Maria Rodriguez"
                                    class="w-8 h-8 rounded-full mr-2">
                                <span class="text-sm text-blue-700 font-medium">Maria Rodriguez</span>
                            </div>
                            <button
                                class="text-blue-600 font-semibold hover:text-blue-700 hover:scale-105 transition-all duration-300 hover:underline">
                                Read Story →
                            </button>
                        </div>
                    </div>
                </article>

                <!-- Success Story 2 -->
                <article
                    class="glass-effect rounded-2xl overflow-hidden transform hover:scale-105 hover:rotate-1 transition-all duration-500 border border-white/30 hover:shadow-2xl">
                    <div class="relative overflow-hidden">
                        <img src="{{ asset('assets/2.png') }}" alt="John Smith TOEFL Success"
                            class="w-full h-48 object-cover group-hover:scale-125 transition-transform duration-700">
                        <div
                            class="absolute inset-0 bg-gradient-to-t from-cyan-900/60 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300">
                        </div>
                        <div class="absolute top-4 left-4">
                            <span class="bg-cyan-500 text-white px-3 py-1 rounded-full text-sm font-semibold">📚
                                TOEFL</span>
                        </div>
                    </div>
                    <div class="p-6">
                        <div class="flex items-center text-sm text-cyan-500 mb-3">
                            <span>January 12, 2025</span>
                            <span class="mx-2">•</span>
                            <span>4 min read</span>
                        </div>
                        <h3
                            class="text-xl font-bold text-cyan-800 mb-3 hover:text-cyan-600 transition-colors duration-300 leading-tight">
                            Achieving TOEFL 115: John's Study Strategy That Worked
                        </h3>
                        <p class="text-cyan-600 mb-4 line-clamp-3 leading-relaxed">
                            Discover how John Smith went from struggling with English to achieving a perfect TOEFL score and
                            securing admission to his dream university in the US.
                        </p>
                        <div class="flex items-center justify-between">
                            <div class="flex items-center">
                                <img src="{{ asset('assets/2.png') }}" alt="John Smith"
                                    class="w-8 h-8 rounded-full mr-2">
                                <span class="text-sm text-cyan-700 font-medium">John Smith</span>
                            </div>
                            <button
                                class="text-cyan-600 font-semibold hover:text-cyan-700 hover:scale-105 transition-all duration-300 hover:underline">
                                Read Story →
                            </button>
                        </div>
                    </div>
                </article>

                <!-- Success Story 3 -->
                <article
                    class="glass-effect rounded-2xl overflow-hidden transform hover:scale-105 hover:-rotate-1 transition-all duration-500 border border-white/30 hover:shadow-2xl">
                    <div class="relative overflow-hidden">
                        <img src="{{ asset('assets/2.png') }}" alt="Sarah Kim Entrepreneur"
                            class="w-full h-48 object-cover group-hover:scale-125 transition-transform duration-700">
                        <div
                            class="absolute inset-0 bg-gradient-to-t from-indigo-900/60 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300">
                        </div>
                        <div class="absolute top-4 left-4">
                            <span class="bg-indigo-600 text-white px-3 py-1 rounded-full text-sm font-semibold">💼
                                Entrepreneur</span>
                        </div>
                    </div>
                    <div class="p-6">
                        <div class="flex items-center text-sm text-indigo-500 mb-3">
                            <span>January 10, 2025</span>
                            <span class="mx-2">•</span>
                            <span>6 min read</span>
                        </div>
                        <h3
                            class="text-xl font-bold text-indigo-800 mb-3 hover:text-indigo-600 transition-colors duration-300 leading-tight">
                            Building a Million-Dollar Startup: Sarah's Entrepreneurial Journey
                        </h3>
                        <p class="text-indigo-600 mb-4 line-clamp-3 leading-relaxed">
                            Learn how Sarah Kim turned her small business idea into a thriving company that now employs 50+
                            people and generates over $1M in annual revenue.
                        </p>
                        <div class="flex items-center justify-between">
                            <div class="flex items-center">
                                <img src="{{ asset('assets/2.png') }}" alt="Sarah Kim"
                                    class="w-8 h-8 rounded-full mr-2">
                                <span class="text-sm text-indigo-700 font-medium">Sarah Kim</span>
                            </div>
                            <button
                                class="text-indigo-600 font-semibold hover:text-indigo-700 hover:scale-105 transition-all duration-300 hover:underline">
                                Read Story →
                            </button>
                        </div>
                    </div>
                </article>

                <!-- Success Story 4 -->
                <article
                    class="glass-effect rounded-2xl overflow-hidden transform hover:scale-105 hover:rotate-1 transition-all duration-500 border border-white/30 hover:shadow-2xl">
                    <div class="relative overflow-hidden">
                        <img src="{{ asset('assets/2.png') }}" alt="David Wilson Career Switch"
                            class="w-full h-48 object-cover group-hover:scale-125 transition-transform duration-700">
                        <div
                            class="absolute inset-0 bg-gradient-to-t from-blue-900/60 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300">
                        </div>
                        <div class="absolute top-4 left-4">
                            <span class="bg-blue-600 text-white px-3 py-1 rounded-full text-sm font-semibold">🔄 Career
                                Switch</span>
                        </div>
                    </div>
                    <div class="p-6">
                        <div class="flex items-center text-sm text-blue-500 mb-3">
                            <span>January 8, 2025</span>
                            <span class="mx-2">•</span>
                            <span>7 min read</span>
                        </div>
                        <h3
                            class="text-xl font-bold text-blue-800 mb-3 hover:text-blue-600 transition-colors duration-300 leading-tight">
                            At 45, David Became a Data Scientist and Tripled His Salary
                        </h3>
                        <p class="text-blue-600 mb-4 line-clamp-3 leading-relaxed">
                            Discover how David Wilson successfully transitioned from accounting to data science at age 45,
                            proving it's never too late to chase your dreams.
                        </p>
                        <div class="flex items-center justify-between">
                            <div class="flex items-center">
                                <img src="{{ asset('assets/2.png') }}" alt="David Wilson"
                                    class="w-8 h-8 rounded-full mr-2">
                                <span class="text-sm text-blue-700 font-medium">David Wilson</span>
                            </div>
                            <button
                                class="text-blue-600 font-semibold hover:text-blue-700 hover:scale-105 transition-all duration-300 hover:underline">
                                Read Story →
                            </button>
                        </div>
                    </div>
                </article>

                <!-- Success Story 5 -->
                <article
                    class="glass-effect rounded-2xl overflow-hidden transform hover:scale-105 hover:-rotate-1 transition-all duration-500 border border-white/30 hover:shadow-2xl">
                    <div class="relative overflow-hidden">
                        <img src="{{ asset('assets/2.png') }}" alt="Lisa Chen Medical School"
                            class="w-full h-48 object-cover group-hover:scale-125 transition-transform duration-700">
                        <div
                            class="absolute inset-0 bg-gradient-to-t from-cyan-900/60 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300">
                        </div>
                        <div class="absolute top-4 left-4">
                            <span class="bg-cyan-500 text-white px-3 py-1 rounded-full text-sm font-semibold">👩‍⚕️
                                Medical</span>
                        </div>
                    </div>
                    <div class="p-6">
                        <div class="flex items-center text-sm text-cyan-500 mb-3">
                            <span>January 5, 2025</span>
                            <span class="mx-2">•</span>
                            <span>8 min read</span>
                        </div>
                        <h3
                            class="text-xl font-bold text-cyan-800 mb-3 hover:text-cyan-600 transition-colors duration-300 leading-tight">
                            From Struggling Student to Medical School: Lisa's Transformation
                        </h3>
                        <p class="text-cyan-600 mb-4 line-clamp-3 leading-relaxed">
                            Follow Lisa Chen's incredible journey from failing her first semester to graduating top of her
                            class and getting accepted into her dream medical school.
                        </p>
                        <div class="flex items-center justify-between">
                            <div class="flex items-center">
                                <img src="{{ asset('assets/2.png') }}" alt="Lisa Chen"
                                    class="w-8 h-8 rounded-full mr-2">
                                <span class="text-sm text-cyan-700 font-medium">Lisa Chen</span>
                            </div>
                            <button
                                class="text-cyan-600 font-semibold hover:text-cyan-700 hover:scale-105 transition-all duration-300 hover:underline">
                                Read Story →
                            </button>
                        </div>
                    </div>
                </article>

                <!-- Success Story 6 -->
                <article
                    class="glass-effect rounded-2xl overflow-hidden transform hover:scale-105 hover:rotate-1 transition-all duration-500 border border-white/30 hover:shadow-2xl">
                    <div class="relative overflow-hidden">
                        <img src="{{ asset('assets/2.png') }}" alt="Michael Johnson Artist"
                            class="w-full h-48 object-cover group-hover:scale-125 transition-transform duration-700">
                        <div
                            class="absolute inset-0 bg-gradient-to-t from-indigo-900/60 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300">
                        </div>
                        <div class="absolute top-4 left-4">
                            <span class="bg-indigo-500 text-white px-3 py-1 rounded-full text-sm font-semibold">🎨
                                Creative</span>
                        </div>
                    </div>
                    <div class="p-6">
                        <div class="flex items-center text-sm text-indigo-500 mb-3">
                            <span>January 3, 2025</span>
                            <span class="mx-2">•</span>
                            <span>5 min read</span>
                        </div>
                        <h3
                            class="text-xl font-bold text-indigo-800 mb-3 hover:text-indigo-600 transition-colors duration-300 leading-tight">
                            Turning Passion into Profit: Michael's Art Career Breakthrough
                        </h3>
                        <p class="text-indigo-600 mb-4 line-clamp-3 leading-relaxed">
                            See how Michael Johnson transformed his hobby into a successful art career, selling his
                            paintings internationally and building a sustainable creative business.
                        </p>
                        <div class="flex items-center justify-between">
                            <div class="flex items-center">
                                <img src="{{ asset('assets/2.png') }}" alt="Michael Johnson"
                                    class="w-8 h-8 rounded-full mr-2">
                                <span class="text-sm text-indigo-700 font-medium">Michael Johnson</span>
                            </div>
                            <button
                                class="text-indigo-600 font-semibold hover:text-indigo-700 hover:scale-105 transition-all duration-300 hover:underline">
                                Read Story →
                            </button>
                        </div>
                    </div>
                </article>
            </div>

            <!-- Load More Button -->
            <div class="text-center mt-16">
                <button
                    class="group relative overflow-hidden bg-gradient-to-r from-blue-400 to-cyan-600 text-white px-12 py-4 rounded-full font-bold text-lg hover:scale-110 hover:shadow-2xl transition-all duration-300 transform hover:-translate-y-2">
                    <span class="relative z-10">More Success Stories</span>
                    <div
                        class="absolute inset-0 bg-gradient-to-r from-cyan-600 to-blue-800 transform scale-x-0 group-hover:scale-x-100 transition-transform duration-300 origin-left">
                    </div>
                </button>
            </div>
        </div>
    </section>

    <!-- Newsletter Section -->
    <section id="newsletter"
        class="py-20 bg-gradient-to-br from-blue-800 via-cyan-900 to-blue-900 text-white relative overflow-hidden">
        <!-- Background Pattern -->
        <div class="absolute inset-0">
            <div class="absolute inset-0 bg-[radial-gradient(circle_at_center,rgba(59,130,246,0.1)_0%,transparent_70%)]">
            </div>
            <div class="absolute inset-0 bg-[radial-gradient(circle_at_80%_20%,rgba(34,211,238,0.1)_0%,transparent_70%)]">
            </div>
        </div>

        <div class="relative z-10 max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <div class="space-y-8">
                <div>
                    <h2 class="text-4xl md:text-5xl font-black mb-6">
                        <span class="bg-gradient-to-r from-cyan-300 to-white bg-clip-text text-transparent">
                            Share Your Success Story
                        </span>
                    </h2>
                    <p class="text-xl text-blue-200 max-w-2xl mx-auto leading-relaxed">
                        Join thousands of achievers sharing their journey. Your story could inspire someone to chase their
                        dreams too.
                    </p>
                </div>

                <form class="max-w-2xl mx-auto">
                    <div class="flex flex-col md:flex-row gap-4">
                        <input type="email" placeholder="Enter your email to share your story"
                            class="flex-1 px-6 py-4 rounded-full text-blue-800 bg-white focus:outline-none focus:ring-4 focus:ring-blue-300/50 transition-all duration-300 font-medium"
                            required>
                        <button type="submit"
                            class="bg-gradient-to-r from-blue-400 to-cyan-500 text-white px-8 py-4 rounded-full font-bold hover:scale-105 hover:shadow-lg transition-all duration-300 whitespace-nowrap">
                            Share My Success
                        </button>
                    </div>
                    <p class="text-sm text-blue-300 mt-4">
                        Inspire others with your journey. Free submission. 🌟
                    </p>
                </form>
            </div>
        </div>
    </section>
@endsection

@push('styles')
    <style>
        /* Success Trophy Animation */
        .success-trophy {
            width: 320px;
            height: 320px;
            border-radius: 50%;
            background: conic-gradient(from 0deg, #3b82f6, #22d3ee, #6366f1, #1d4ed8, #3b82f6);
            animation: rotate 25s linear infinite;
            position: relative;
            filter: drop-shadow(0 25px 50px rgba(59, 130, 246, 0.4));
        }

        .success-trophy::before {
            content: '';
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            width: 300px;
            height: 300px;
            border-radius: 50%;
            background: radial-gradient(circle at 30% 30%, #3b82f6, #22d3ee, #6366f1);
            box-shadow: inset 0 0 80px rgba(0, 0, 0, 0.3);
        }

        .success-trophy::after {
            content: '🏆';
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
            0% {
                transform: rotate(0deg);
            }

            100% {
                transform: rotate(360deg);
            }
        }

        @keyframes pulse {

            0%,
            100% {
                transform: translate(-50%, -50%) scale(1);
            }

            50% {
                transform: translate(-50%, -50%) scale(1.1);
            }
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
            // Enhanced hover effects for articles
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

                    submitBtn.innerHTML = '🎉 Thank you for sharing!';
                    this.reset();

                    setTimeout(() => {
                        submitBtn.innerHTML = originalText;
                    }, 3000);
                }
            });
        });
    </script>
@endpush
