@extends('blog.layouts.app')

@section('title', 'Blog - Akademi Juara | Inspiring Stories & Educational Insights')
@section('description', 'Discover inspiring stories, educational insights, and community updates from Akademi Juara. Learn from success stories, expert tips, and our vibrant learning community.')

@section('content')
<!-- Hero Section with Earth Education -->
<section class="relative min-h-screen overflow-hidden bg-gradient-to-br from-slate-50 via-slate-100 to-slate-200">
    <!-- Background Pattern -->
    <div class="absolute inset-0">
        <div class="absolute inset-0 bg-[radial-gradient(circle_at_center,rgba(112,250,255,0.1)_0%,transparent_50%)]"></div>
        <div class="absolute inset-0 bg-[radial-gradient(circle_at_80%_20%,rgba(99,102,241,0.1)_0%,transparent_50%)]"></div>
        <div class="absolute inset-0 bg-[radial-gradient(circle_at_20%_80%,rgba(37,84,103,0.1)_0%,transparent_50%)]"></div>
    </div>

    <!-- Floating Elements -->
    <div class="absolute inset-0 overflow-hidden">
        <div class="absolute top-20 left-10 w-32 h-32 bg-gradient-to-br from-cyan-300/20 to-indigo-400/20 rounded-full blur-xl animate-pulse"></div>
        <div class="absolute top-40 right-20 w-48 h-48 bg-gradient-to-br from-indigo-400/20 to-slate-500/20 rounded-full blur-xl animate-pulse delay-1000"></div>
        <div class="absolute bottom-20 left-20 w-24 h-24 bg-gradient-to-br from-slate-400/20 to-cyan-300/20 rounded-full blur-xl animate-pulse delay-2000"></div>
    </div>

    <div class="relative z-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-20">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center min-h-[80vh]">
            <!-- Left Content -->
            <div class="space-y-8 animate-fade-in-up">
                <div class="space-y-4">
                    <p class="text-lg font-medium text-indigo-600 tracking-wide uppercase">Blog & Stories</p>
                    <h1 class="text-5xl md:text-7xl font-black leading-tight">
                        <span class="bg-gradient-to-r from-slate-800 via-indigo-600 to-cyan-500 bg-clip-text text-transparent">
                            Akademi Juara
                        </span>
                        <br>
                        <span class="bg-gradient-to-r from-cyan-500 via-indigo-600 to-slate-800 bg-clip-text text-transparent">
                            Stories.
                        </span>
                    </h1>
                </div>

                <p class="text-xl text-slate-600 leading-relaxed max-w-xl">
                    Discover inspiring stories, educational insights, and community updates that will transform your learning journey. From success stories to expert tips, find everything you need to excel.
                </p>

                <div class="flex flex-col sm:flex-row gap-4">
                    <button onclick="scrollToSection('featured')" class="glass-effect px-8 py-4 rounded-full font-semibold text-slate-800 hover:scale-105 hover:shadow-xl transition-all duration-300 border border-white/30">
                        Explore Stories
                    </button>
                    <button onclick="scrollToSection('newsletter')" class="bg-gradient-to-r from-cyan-300 to-indigo-600 text-white px-8 py-4 rounded-full font-semibold hover:scale-105 hover:shadow-xl transition-all duration-300">
                        Join Community
                    </button>
                </div>

                <!-- Stats -->
                <div class="grid grid-cols-3 gap-6 pt-8">
                    <div class="text-center">
                        <div class="text-3xl font-bold text-slate-800">500+</div>
                        <div class="text-sm text-slate-600">Success Stories</div>
                    </div>
                    <div class="text-center">
                        <div class="text-3xl font-bold text-slate-800">50K+</div>
                        <div class="text-sm text-slate-600">Readers</div>
                    </div>
                    <div class="text-center">
                        <div class="text-3xl font-bold text-slate-800">100+</div>
                        <div class="text-sm text-slate-600">Expert Tips</div>
                    </div>
                </div>
            </div>

            <!-- Right Content - Earth Education Animation -->
            <div class="flex justify-center items-center relative">
                <div class="earth-education relative">
                    <!-- Orbiting Elements -->
                    <div class="absolute inset-0 animate-spin" style="animation-duration: 45s;">
                        <div class="absolute top-0 left-1/2 transform -translate-x-1/2 -translate-y-1/2 w-6 h-6 bg-gradient-to-r from-cyan-300 to-indigo-500 rounded-full opacity-80"></div>
                        <div class="absolute bottom-0 left-1/2 transform -translate-x-1/2 translate-y-1/2 w-4 h-4 bg-gradient-to-r from-indigo-500 to-slate-600 rounded-full opacity-80"></div>
                    </div>

                    <!-- Side floating icons -->
                    <div class="absolute -left-20 top-1/4 animate-bounce delay-1000">
                        <div class="w-12 h-12 glass-effect rounded-full flex items-center justify-center text-2xl">📚</div>
                    </div>
                    <div class="absolute -right-20 top-3/4 animate-bounce delay-2000">
                        <div class="w-12 h-12 glass-effect rounded-full flex items-center justify-center text-2xl">🚀</div>
                    </div>
                    <div class="absolute -top-20 left-3/4 animate-bounce delay-3000">
                        <div class="w-12 h-12 glass-effect rounded-full flex items-center justify-center text-2xl">💡</div>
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
            <a href="{{ route('blog') }}" class="blog-filter active">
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

<!-- Featured Post Section -->
<section id="featured" class="py-20 bg-gradient-to-br from-white via-slate-50 to-slate-100">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-16">
            <h2 class="text-4xl md:text-5xl font-black text-slate-800 mb-4">Featured Story</h2>
            <p class="text-xl text-slate-600 max-w-3xl mx-auto">
                Dive deep into our most inspiring and impactful stories that showcase the power of education and community.
            </p>
        </div>

        <div class="max-w-6xl mx-auto">
            <article class="glass-effect rounded-3xl overflow-hidden transform hover:scale-[1.02] transition-all duration-700 hover:shadow-2xl border border-white/30">
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-0">
                    <div class="relative overflow-hidden group">
                        <img src="{{ asset('assets/2.png') }}" alt="Featured Post" class="w-full h-80 lg:h-full object-cover group-hover:scale-110 transition-transform duration-700">
                        <div class="absolute inset-0 bg-gradient-to-r from-cyan-300/20 to-indigo-600/20 opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
                        <div class="absolute top-6 left-6">
                            <span class="bg-gradient-to-r from-cyan-300 to-indigo-600 text-white px-4 py-2 rounded-full font-bold text-sm transform -translate-y-8 group-hover:translate-y-0 transition-transform duration-300">
                                ⭐ Featured
                            </span>
                        </div>
                    </div>
                    <div class="p-8 lg:p-12 flex flex-col justify-center">
                        <div class="flex items-center mb-6">
                            <span class="bg-indigo-100 text-indigo-800 px-3 py-1 rounded-full text-sm font-semibold mr-3">Education</span>
                            <span class="text-slate-500 text-sm">December 20, 2024</span>
                        </div>
                        <h3 class="text-3xl lg:text-4xl font-black text-slate-800 mb-6 hover:text-indigo-600 transition-colors duration-300 leading-tight">
                            The Future of Learning: How AI is Revolutionizing Education
                        </h3>
                        <p class="text-slate-600 text-lg leading-relaxed mb-8">
                            Explore how artificial intelligence is transforming the educational landscape, creating personalized learning experiences that adapt to each student's unique needs and learning style.
                        </p>
                        <div class="flex items-center justify-between">
                            <div class="flex items-center">
                                <img src="{{ asset('assets/2.png') }}" alt="Author" class="w-14 h-14 rounded-full mr-4 border-2 border-white shadow-lg">
                                <div>
                                    <p class="font-bold text-slate-800">Dr. Sarah Johnson</p>
                                    <p class="text-slate-500 text-sm">AI Education Researcher</p>
                                </div>
                            </div>
                            <button class="bg-gradient-to-r from-cyan-300 to-indigo-600 text-white px-8 py-3 rounded-full font-semibold hover:scale-105 hover:shadow-lg transition-all duration-300">
                                Read Full Story →
                            </button>
                        </div>
                    </div>
                </div>
            </article>
        </div>
    </div>
</section>

<!-- Blog Grid Section -->
<section class="py-20 bg-gradient-to-br from-slate-100 via-white to-slate-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-16">
            <h2 class="text-4xl md:text-5xl font-black text-slate-800 mb-4">Latest Stories</h2>
            <p class="text-xl text-slate-600 max-w-3xl mx-auto">
                Discover fresh insights, success stories, and expert tips from our community of learners and educators.
            </p>
        </div>

        <div id="blog-grid" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            <!-- Blog Post 1 -->
            <article class="blog-post group" data-category="success">
                <div class="glass-effect rounded-2xl overflow-hidden transform hover:scale-105 hover:-rotate-1 transition-all duration-500 border border-white/30 hover:shadow-2xl">
                    <div class="relative overflow-hidden">
                        <img src="{{ asset('assets/2.png') }}" alt="Success Story" class="w-full h-48 object-cover group-hover:scale-125 transition-transform duration-700">
                        <div class="absolute inset-0 bg-gradient-to-t from-black/60 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
                        <div class="absolute bottom-4 left-4 right-4 transition-all duration-300">
                            <span class="bg-green-500 text-white px-3 py-1 rounded-full text-sm font-semibold">🎉 Success Story</span>
                        </div>
                    </div>
                    <div class="p-6">
                        <div class="flex items-center text-sm text-slate-500 mb-3">
                            <span>December 18, 2024</span>
                            <span class="mx-2">•</span>
                            <span>4 min read</span>
                        </div>
                        <h3 class="text-xl font-bold text-slate-800 mb-3 group-hover:text-green-600 transition-colors duration-300 leading-tight">
                            From Zero to Hero: Maria's Coding Journey
                        </h3>
                        <p class="text-slate-600 mb-4 line-clamp-3 leading-relaxed">
                            How Maria transformed from a complete beginner to landing her dream job as a senior developer in just 8 months through determination and our intensive programming course.
                        </p>
                        <div class="flex items-center justify-between">
                            <div class="flex items-center author-info transition-transform duration-300">
                                <img src="{{ asset('assets/2.png') }}" alt="Author" class="w-8 h-8 rounded-full mr-2">
                                <span class="text-sm text-slate-700 font-medium hover:text-green-600 transition-colors duration-300">Maria Rodriguez</span>
                            </div>
                            <button class="text-green-600 font-semibold hover:text-white hover:bg-green-600 px-4 py-2 rounded-full hover:scale-105 transition-all duration-300 hover:shadow-lg">
                                Read Story →
                            </button>
                        </div>
                    </div>
                </div>
            </article>

            <!-- Blog Post 2 -->
            <article class="blog-post group" data-category="tips">
                <div class="glass-effect rounded-2xl overflow-hidden transform hover:scale-105 hover:rotate-1 transition-all duration-500 border border-white/30 hover:shadow-2xl">
                    <div class="relative overflow-hidden">
                        <img src="{{ asset('assets/2.png') }}" alt="Study Tips" class="w-full h-48 object-cover group-hover:scale-125 transition-transform duration-700">
                        <div class="absolute inset-0 bg-gradient-to-t from-black/60 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
                        <div class="absolute bottom-4 left-4 right-4 transition-all duration-300">
                            <span class="bg-blue-500 text-white px-3 py-1 rounded-full text-sm font-semibold">💡 Tips & Tricks</span>
                        </div>
                    </div>
                    <div class="p-6">
                        <div class="flex items-center text-sm text-slate-500 mb-3">
                            <span>December 16, 2024</span>
                            <span class="mx-2">•</span>
                            <span>6 min read</span>
                        </div>
                        <h3 class="text-xl font-bold text-slate-800 mb-3 group-hover:text-blue-600 transition-colors duration-300 leading-tight">
                            10 Science-Based Study Hacks for Better Memory
                        </h3>
                        <p class="text-slate-600 mb-4 line-clamp-3 leading-relaxed">
                            Unlock the secrets to effective studying with these scientifically-proven techniques that will help you remember more and study less effectively.
                        </p>
                        <div class="flex items-center justify-between">
                            <div class="flex items-center author-info transition-transform duration-300">
                                <img src="{{ asset('assets/2.png') }}" alt="Author" class="w-8 h-8 rounded-full mr-2">
                                <span class="text-sm text-slate-700 font-medium hover:text-blue-600 transition-colors duration-300">Dr. Michael Chen</span>
                            </div>
                            <button class="text-blue-600 font-semibold hover:text-white hover:bg-blue-600 px-4 py-2 rounded-full hover:scale-105 transition-all duration-300 hover:shadow-lg">
                                Learn More →
                            </button>
                        </div>
                    </div>
                </div>
            </article>

            <!-- Blog Post 3 -->
            <article class="blog-post group" data-category="education">
                <div class="glass-effect rounded-2xl overflow-hidden transform hover:scale-105 hover:-rotate-1 transition-all duration-500 border border-white/30 hover:shadow-2xl">
                    <div class="relative overflow-hidden">
                        <img src="{{ asset('assets/2.png') }}" alt="Interactive Learning" class="w-full h-48 object-cover group-hover:scale-125 transition-transform duration-700">
                        <div class="absolute inset-0 bg-gradient-to-t from-black/60 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
                        <div class="absolute bottom-4 left-4 right-4 transition-all duration-300">
                            <span class="bg-purple-500 text-white px-3 py-1 rounded-full text-sm font-semibold">📚 Education</span>
                        </div>
                    </div>
                    <div class="p-6">
                        <div class="flex items-center text-sm text-slate-500 mb-3">
                            <span>December 14, 2024</span>
                            <span class="mx-2">•</span>
                            <span>5 min read</span>
                        </div>
                        <h3 class="text-xl font-bold text-slate-800 mb-3 group-hover:text-purple-600 transition-colors duration-300 leading-tight">
                            The Power of Interactive Learning
                        </h3>
                        <p class="text-slate-600 mb-4 line-clamp-3 leading-relaxed">
                            Explore how interactive learning methods are revolutionizing education and why hands-on experience beats traditional lecture-style teaching every time.
                        </p>
                        <div class="flex items-center justify-between">
                            <div class="flex items-center author-info transition-transform duration-300">
                                <img src="{{ asset('assets/2.png') }}" alt="Author" class="w-8 h-8 rounded-full mr-2">
                                <span class="text-sm text-slate-700 font-medium hover:text-purple-600 transition-colors duration-300">Prof. Lisa Kim</span>
                            </div>
                            <button class="text-purple-600 font-semibold hover:text-white hover:bg-purple-600 px-4 py-2 rounded-full hover:scale-105 transition-all duration-300 hover:shadow-lg">
                                Discover →
                            </button>
                        </div>
                    </div>
                </div>
            </article>

            <!-- Blog Post 4 -->
            <article class="blog-post group" data-category="community">
                <div class="glass-effect rounded-2xl overflow-hidden transform hover:scale-105 hover:rotate-1 transition-all duration-500 border border-white/30 hover:shadow-2xl">
                    <div class="relative overflow-hidden">
                        <img src="{{ asset('assets/2.png') }}" alt="Community Building" class="w-full h-48 object-cover group-hover:scale-125 transition-transform duration-700">
                        <div class="absolute inset-0 bg-gradient-to-t from-black/60 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
                        <div class="absolute bottom-4 left-4 right-4 transition-all duration-300">
                            <span class="bg-pink-500 text-white px-3 py-1 rounded-full text-sm font-semibold">🤝 Community</span>
                        </div>
                    </div>
                    <div class="p-6">
                        <div class="flex items-center text-sm text-slate-500 mb-3">
                            <span>December 12, 2024</span>
                            <span class="mx-2">•</span>
                            <span>3 min read</span>
                        </div>
                        <h3 class="text-xl font-bold text-slate-800 mb-3 group-hover:text-pink-600 transition-colors duration-300 leading-tight">
                            Building Connections That Last a Lifetime
                        </h3>
                        <p class="text-slate-600 mb-4 line-clamp-3 leading-relaxed">
                            Learn how our community members are forming lasting friendships and professional networks that extend far beyond the virtual classroom walls.
                        </p>
                        <div class="flex items-center justify-between">
                            <div class="flex items-center author-info transition-transform duration-300">
                                <img src="{{ asset('assets/2.png') }}" alt="Author" class="w-8 h-8 rounded-full mr-2">
                                <span class="text-sm text-slate-700 font-medium hover:text-pink-600 transition-colors duration-300">Community Team</span>
                            </div>
                            <button class="text-pink-600 font-semibold hover:text-white hover:bg-pink-600 px-4 py-2 rounded-full hover:scale-105 transition-all duration-300 hover:shadow-lg">
                                Join Us →
                            </button>
                        </div>
                    </div>
                </div>
            </article>

            <!-- Blog Post 5 -->
            <article class="blog-post group" data-category="success">
                <div class="glass-effect rounded-2xl overflow-hidden transform hover:scale-105 hover:-rotate-1 transition-all duration-500 border border-white/30 hover:shadow-2xl">
                    <div class="relative overflow-hidden">
                        <img src="{{ asset('assets/2.png') }}" alt="TOEFL Success" class="w-full h-48 object-cover group-hover:scale-125 transition-transform duration-700">
                        <div class="absolute inset-0 bg-gradient-to-t from-black/60 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
                        <div class="absolute bottom-4 left-4 right-4 transition-all duration-300">
                            <span class="bg-green-500 text-white px-3 py-1 rounded-full text-sm font-semibold">🎉 Success Story</span>
                        </div>
                    </div>
                    <div class="p-6">
                        <div class="flex items-center text-sm text-slate-500 mb-3">
                            <span>December 10, 2024</span>
                            <span class="mx-2">•</span>
                            <span>4 min read</span>
                        </div>
                        <h3 class="text-xl font-bold text-slate-800 mb-3 group-hover:text-green-600 transition-colors duration-300 leading-tight">
                            How I Aced the TOEFL with 110+ Score
                        </h3>
                        <p class="text-slate-600 mb-4 line-clamp-3 leading-relaxed">
                            Follow John's inspiring journey as he shares his preparation strategy and insider tips that helped him achieve an outstanding TOEFL score in just 3 months.
                        </p>
                        <div class="flex items-center justify-between">
                            <div class="flex items-center author-info transition-transform duration-300">
                                <img src="{{ asset('assets/2.png') }}" alt="Author" class="w-8 h-8 rounded-full mr-2">
                                <span class="text-sm text-slate-700 font-medium hover:text-green-600 transition-colors duration-300">John Smith</span>
                            </div>
                            <button class="text-green-600 font-semibold hover:text-white hover:bg-green-600 px-4 py-2 rounded-full hover:scale-105 transition-all duration-300 hover:shadow-lg">
                                Read Story →
                            </button>
                        </div>
                    </div>
                </div>
            </article>

            <!-- Blog Post 6 -->
            <article class="blog-post group" data-category="tips">
                <div class="glass-effect rounded-2xl overflow-hidden transform hover:scale-105 hover:rotate-1 transition-all duration-500 border border-white/30 hover:shadow-2xl">
                    <div class="relative overflow-hidden">
                        <img src="{{ asset('assets/2.png') }}" alt="Time Management" class="w-full h-48 object-cover group-hover:scale-125 transition-transform duration-700">
                        <div class="absolute inset-0 bg-gradient-to-t from-black/60 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
                        <div class="absolute bottom-4 left-4 right-4 transition-all duration-300">
                            <span class="bg-blue-500 text-white px-3 py-1 rounded-full text-sm font-semibold">💡 Tips & Tricks</span>
                        </div>
                    </div>
                    <div class="p-6">
                        <div class="flex items-center text-sm text-slate-500 mb-3">
                            <span>December 8, 2024</span>
                            <span class="mx-2">•</span>
                            <span>5 min read</span>
                        </div>
                        <h3 class="text-xl font-bold text-slate-800 mb-3 group-hover:text-blue-600 transition-colors duration-300 leading-tight">
                            Time Management Secrets for Busy Students
                        </h3>
                        <p class="text-slate-600 mb-4 line-clamp-3 leading-relaxed">
                            Master the art of balancing studies, work, and personal life with these proven time management techniques used by top performers worldwide.
                        </p>
                        <div class="flex items-center justify-between">
                            <div class="flex items-center author-info transition-transform duration-300">
                                <img src="{{ asset('assets/2.png') }}" alt="Author" class="w-8 h-8 rounded-full mr-2">
                                <span class="text-sm text-slate-700 font-medium hover:text-blue-600 transition-colors duration-300">Time Coach Alex</span>
                            </div>
                            <button class="text-blue-600 font-semibold hover:text-white hover:bg-blue-600 px-4 py-2 rounded-full hover:scale-105 transition-all duration-300 hover:shadow-lg">
                                Learn More →
                            </button>
                        </div>
                    </div>
                </div>
            </article>
        </div>

        <!-- Load More Button -->
        <div class="text-center mt-16">
            <button id="load-more" class="group relative overflow-hidden bg-gradient-to-r from-cyan-300 to-indigo-600 text-white px-12 py-4 rounded-full font-bold text-lg hover:scale-110 hover:shadow-2xl transition-all duration-300 transform hover:-translate-y-2">
                <span class="relative z-10">Load More Stories</span>
                <div class="absolute inset-0 bg-gradient-to-r from-indigo-600 to-slate-800 transform scale-x-0 group-hover:scale-x-100 transition-transform duration-300 origin-left"></div>
            </button>
        </div>
    </div>
</section>

<!-- Newsletter Section -->
<section id="newsletter" class="py-20 bg-gradient-to-br from-slate-800 via-indigo-900 to-slate-900 text-white relative overflow-hidden">
    <!-- Background Pattern -->
    <div class="absolute inset-0">
        <div class="absolute inset-0 bg-[radial-gradient(circle_at_center,rgba(112,250,255,0.1)_0%,transparent_70%)]"></div>
        <div class="absolute inset-0 bg-[radial-gradient(circle_at_80%_20%,rgba(99,102,241,0.1)_0%,transparent_70%)]"></div>
    </div>

    <div class="relative z-10 max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <div class="space-y-8">
            <div>
                <h2 class="text-4xl md:text-5xl font-black mb-6">
                    <span class="bg-gradient-to-r from-cyan-300 to-white bg-clip-text text-transparent">
                        Never Miss a Story
                    </span>
                </h2>
                <p class="text-xl text-slate-300 max-w-2xl mx-auto leading-relaxed">
                    Join 50,000+ learners who get our weekly newsletter with inspiring stories, expert tips, and exclusive content delivered straight to their inbox.
                </p>
            </div>

            <form id="newsletter-form" class="max-w-2xl mx-auto">
                <div class="flex flex-col md:flex-row gap-4">
                    <input type="email"
                           placeholder="Enter your email address"
                           class="flex-1 px-6 py-4 rounded-full text-slate-800 bg-white focus:outline-none focus:ring-4 focus:ring-cyan-300/50 transition-all duration-300 font-medium"
                           required>
                    <button type="submit"
                            class="bg-gradient-to-r from-cyan-300 to-indigo-500 text-slate-800 px-8 py-4 rounded-full font-bold hover:scale-105 hover:shadow-lg transition-all duration-300 whitespace-nowrap">
                        Join Community
                    </button>
                </div>
                <p class="text-sm text-slate-400 mt-4">
                    Free forever. Unsubscribe anytime. No spam, we promise! 🤝
                </p>
            </form>

            <!-- Social Proof -->
            <div class="flex justify-center items-center space-x-8 pt-8">
                <div class="flex items-center space-x-2">
                    <div class="flex -space-x-2">
                        <img src="{{ asset('assets/2.png') }}" alt="Subscriber" class="w-8 h-8 rounded-full border-2 border-white">
                        <img src="{{ asset('assets/2.png') }}" alt="Subscriber" class="w-8 h-8 rounded-full border-2 border-white">
                        <img src="{{ asset('assets/2.png') }}" alt="Subscriber" class="w-8 h-8 rounded-full border-2 border-white">
                        <div class="w-8 h-8 rounded-full border-2 border-white bg-cyan-300 flex items-center justify-center text-xs font-bold text-slate-800">
                            +50K
                        </div>
                    </div>
                    <span class="text-sm text-slate-300">Trusted by students worldwide</span>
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

/* Blog filter styles */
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
}

.blog-filter.active {
    color: white;
}

.blog-filter.active .absolute {
    background: linear-gradient(135deg, #70faff 0%, #6366f1 100%);
}

.blog-filter:hover {
    transform: scale(1.05);
    color: white;
}

/* Blog post animations */
.blog-post {
    opacity: 1;
    transform: scale(1);
    transition: all 0.5s cubic-bezier(0.4, 0, 0.2, 1);
}

.blog-post.hide {
    opacity: 0;
    transform: scale(0.8);
    pointer-events: none;
}

/* Enhanced hover effects */
.blog-post:hover {
    transform: scale(1.02);
}

.blog-post:hover h3 {
    color: #4f46e5 !important;
}

.blog-post:hover .author-info {
    transform: scale(1.05);
}

.blog-post button:hover {
    transform: scale(1.1) !important;
    box-shadow: 0 10px 25px rgba(0, 0, 0, 0.2) !important;
}

/* Line clamp utility */
.line-clamp-3 {
    display: -webkit-box;
    -webkit-line-clamp: 3;
    -webkit-box-orient: vertical;
    overflow: hidden;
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
    // Blog filter functionality
    const filterButtons = document.querySelectorAll('.blog-filter');
    const blogPosts = document.querySelectorAll('.blog-post');

    filterButtons.forEach(button => {
        button.addEventListener('click', function() {
            const filter = this.getAttribute('data-filter');

            // Update active button
            filterButtons.forEach(btn => {
                btn.classList.remove('active');
                const bg = btn.querySelector('.absolute');
                if (bg) {
                    bg.style.background = '#e2e8f0';
                }
            });

            this.classList.add('active');
            const activeBg = this.querySelector('.absolute');
            if (activeBg) {
                activeBg.style.background = 'linear-gradient(135deg, #70faff 0%, #6366f1 100%)';
            }

            // Filter posts with stagger animation
            blogPosts.forEach((post, index) => {
                setTimeout(() => {
                    if (filter === 'all' || post.getAttribute('data-category') === filter) {
                        post.classList.remove('hide');
                    } else {
                        post.classList.add('hide');
                    }
                }, index * 50);
            });
        });
    });

    // Load more functionality
    const loadMoreBtn = document.getElementById('load-more');
    let isLoading = false;

    loadMoreBtn.addEventListener('click', function() {
        if (isLoading) return;

        isLoading = true;

        // Add loading animation
        this.innerHTML = `
            <span class="relative z-10 flex items-center">
                <svg class="animate-spin -ml-1 mr-3 h-5 w-5 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                </svg>
                Loading amazing stories...
            </span>
        `;

        // Simulate loading
        setTimeout(() => {
            this.innerHTML = `
                <span class="relative z-10">Load More Stories</span>
                <div class="absolute inset-0 bg-gradient-to-r from-indigo-600 to-slate-800 transform scale-x-0 group-hover:scale-x-100 transition-transform duration-300 origin-left"></div>
            `;
            isLoading = false;

            // Show success message
            const toast = document.createElement('div');
            toast.className = 'fixed top-24 right-4 bg-green-500 text-white px-6 py-3 rounded-lg shadow-lg z-50 transform translate-x-full transition-transform duration-300';
            toast.textContent = 'More stories loaded!';
            document.body.appendChild(toast);

            setTimeout(() => toast.classList.remove('translate-x-full'), 100);
            setTimeout(() => {
                toast.classList.add('translate-x-full');
                setTimeout(() => document.body.removeChild(toast), 300);
            }, 3000);
        }, 2000);
    });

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
                <svg class="animate-spin -ml-1 mr-3 h-5 w-5 text-slate-800" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                </svg>
                Joining...
            `;

            setTimeout(() => {
                submitBtn.innerHTML = '✅ Welcome!';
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

    // Observe blog posts for scroll animations
    blogPosts.forEach(post => {
        post.style.opacity = '0';
        post.style.transform = 'translateY(30px)';
        post.style.transition = 'all 0.6s ease-out';
        observer.observe(post);
    });
});
</script>
@endpush
