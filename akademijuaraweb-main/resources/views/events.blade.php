@extends('events.layouts.app')

@section('title', 'Blog - Akademi Juara | Inspiring Stories & Educational Insights')
@section('description', 'Discover inspiring stories, educational insights, and community updates from Akademi Juara. Learn from success stories, expert tips, and our vibrant learning community.')

@section('content')
<!-- Hero Section with Earth Education -->
{{-- <section class="relative min-h-screen overflow-hidden bg-gradient-to-br from-slate-50 via-slate-100 to-slate-200">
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
                    <p class="text-lg font-medium text-indigo-600 tracking-wide uppercase">All Events</p>
                    <h1 class="text-5xl md:text-7xl font-black leading-tight">
                        <span class="bg-gradient-to-r from-slate-800 via-indigo-600 to-cyan-500 bg-clip-text text-transparent">
                            Akademi Juara
                        </span>
                        <br>
                        <span class="bg-gradient-to-r from-cyan-500 via-indigo-600 to-slate-800 bg-clip-text text-transparent">
                            Events.
                        </span>
                    </h1>
                </div>

                <p class="text-xl text-slate-600 leading-relaxed max-w-xl">
                    Discover inspiring stories, educational insights, and community updates that will transform your learning journey. From success stories to expert tips, find everything you need to excel.
                </p>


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


</section> --}}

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
            <a href="{{ url('/events') }}" class="blog-filter active">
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
            <a href="{{ url('/events/soon') }}" class="blog-filter">
                <span class="relative z-10">Coming Soon</span>
                <div class="hover-bg"></div>
            </a>
        </div>
    </div>
</section>



<section id="events" class="py-20 bg-gradient-to-br from-indigo-900 via-blue-900 to-grey-900 relative overflow-hidden">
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
                    FEATURED EVENTS
                </span>
            </h2>
            <p class="text-xl text-gray-200 animate-fade-in-up">Premium Educational Experiences & Exclusive Workshops</p>
        </div>

        <!-- Featured Events Grid -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8 max-w-7xl mx-auto">
            <!-- Featured Event 1 -->
            <div class="event-card group">
                <div class="relative bg-white rounded-3xl shadow-2xl hover:shadow-purple-500/25 transition-all duration-500 transform hover:scale-105 hover:-rotate-1 overflow-hidden backdrop-blur-sm bg-opacity-95">
                    <div class="absolute inset-0 bg-gradient-to-br from-blue-400/20 to-purple-600/20 opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
                    <div class="relative overflow-hidden">
                        <img src="{{ asset('assets/2.png') }}" class="w-full h-48 object-cover group-hover:scale-125 transition-transform duration-700" alt="English Mastery Program">
                        <div class="absolute inset-0 bg-black bg-opacity-0 group-hover:bg-opacity-20 transition-all duration-300"></div>
                        <div class="absolute top-4 left-4 bg-gradient-to-r from-yellow-400 to-orange-500 text-white px-3 py-1 rounded-full text-sm font-semibold flex items-center gap-1">
                            ⭐ Featured
                        </div>
                        <div class="absolute top-4 right-4 bg-red-500 text-white px-2 py-1 rounded-full text-xs font-bold animate-pulse">
                            PREMIUM
                        </div>
                    </div>
                    <div class="p-6 text-center relative">
                        <h3 class="text-xl font-bold text-gray-800 mb-2 group-hover:text-blue-600 transition-colors duration-300">English Mastery Program</h3>
                        <p class="text-gray-600 text-sm mb-2">Intensive Course</p>
                        <p class="text-gray-500 text-sm mb-2">15 September 2024</p>
                        <div class="flex items-center justify-center gap-2 mb-4">
                            <span class="text-lg font-bold text-green-600">Rp 500.000</span>
                            <span class="text-sm text-gray-400 line-through">Rp 750.000</span>
                        </div>
                        <button class="bg-gradient-to-r from-yellow-400 to-orange-500 text-white px-6 py-3 rounded-full font-bold hover:from-yellow-500 hover:to-orange-600 hover:scale-110 hover:shadow-lg transition-all duration-300 transform hover:-translate-y-1">
                            Join Premium
                        </button>
                    </div>
                </div>
            </div>

            <!-- Featured Event 2 -->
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

            <!-- Featured Event 3 -->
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

                        </div>
                        <button class="bg-gradient-to-r from-orange-400 to-red-500 text-white px-6 py-3 rounded-full font-bold hover:from-orange-500 hover:to-red-600 hover:scale-110 hover:shadow-lg transition-all duration-300 transform hover:-translate-y-1">
                            Get Early Access
                        </button>
                    </div>
                </div>
            </div>

    </div>

        <!-- View More Button -->
    <div class="text-center mt-12">
            <button class="bg-gradient-to-r from-purple-600 via-pink-600 to-indigo-600 text-white px-12 py-4 rounded-full font-bold text-lg hover:scale-110 hover:shadow-2xl transition-all duration-300 transform hover:-translate-y-2 animate-pulse-glow-button">
                More Event
            </button>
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
