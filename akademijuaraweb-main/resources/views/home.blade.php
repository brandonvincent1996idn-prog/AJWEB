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


<!-- Events Section -->
<section class="py-16 text-center relative overflow-hidden"
style="background: linear-gradient(135deg, #ffffff 0%, #f0f9ff 25%, #e0f2fe 50%, #bae6fd 75%, #70faff 100%);">
    <!-- Floating background elements -->
    <div class="absolute inset-0 overflow-hidden pointer-events-none">
        <div class="absolute -top-4 -left-4 w-20 h-20 bg-gradient-to-br from-blue-200 to-cyan-300 rounded-full opacity-20 animate-pulse"></div>
        <div class="absolute top-1/4 right-10 w-16 h-16 bg-gradient-to-br from-cyan-200 to-blue-300 rounded-full opacity-30 animate-bounce-slow"></div>
        <div class="absolute bottom-10 left-1/4 w-12 h-12 bg-gradient-to-br from-blue-300 to-cyan-400 rounded-full opacity-25 animate-float"></div>
    </div>

    <div class="relative z-10">
        <h2 class="text-4xl md:text-5xl font-bold mb-12 animate-fade-in-up text-transparent bg-clip-text bg-gradient-to-r from-blue-600 via-cyan-500 to-blue-800"
        style="font-family: 'Poppins', sans-serif; font-weight: 800;">
            HAPPENING IN AKADEMI JUARA
        </h2>

    <div class="container mx-auto px-4">
        <div class="max-w-3xl mx-auto">
            <div class="relative">
                <div class="carousel-container overflow-hidden rounded-lg h-[300px]"> <!-- Tetapkan tinggi tetap -->
                    <div class="carousel-slides flex transition-transform duration-500 ease-in-out h-full" id="carousel">

                        <!-- Slide 1 -->
                        <div class="carousel-slide w-full flex-shrink-0 h-full">
                            <img src="{{ asset('assets/bgimg.png') }}" class="w-full h-full object-cover" alt="Event 1">
                        </div>

                        <!-- Slide 2 -->
                        <div class="carousel-slide w-full flex-shrink-0 h-full">
                            <img src="{{ asset('assets/bgimg.png') }}" class="w-full h-full object-cover" alt="Event 2">
                        </div>

                        <!-- Slide 3 -->
                        <div class="carousel-slide w-full flex-shrink-0 h-full">
                            <img src="{{ asset('assets/bgimg.png') }}" class="w-full h-full object-cover" alt="Event 3">
                        </div>

                    </div>
                </div>

                <!-- Navigation Buttons -->
                 <button class="absolute left-4 top-1/2 transform -translate-y-1/2 bg-black bg-opacity-40 text-white w-10 h-10 rounded-full hover:bg-opacity-60 transition-all duration-300 hover:scale-110" onclick="prevSlide()">
                    <svg class="w-5 h-5 mx-auto" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
                    </svg>
                </button>
                <button class="absolute right-4 top-1/2 transform -translate-y-1/2 bg-black bg-opacity-40 text-white w-10 h-10 rounded-full hover:bg-opacity-60 transition-all duration-300 hover:scale-110" onclick="nextSlide()">
 <svg class="w-5 h-5 mx-auto" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>

                    </svg>
                </button>

                <!-- Indicators -->
                 <div class="flex justify-center mt-4 space-x-2">
                    <button class="carousel-indicator w-3 h-3 rounded-full bg-blue-800 opacity-50 hover:opacity-100 transition-opacity duration-300"
                            onclick="goToSlide(0)"></button>
                    <button class="carousel-indicator w-3 h-3 rounded-full bg-blue-800 opacity-50 hover:opacity-100 transition-opacity duration-300"
                            onclick="goToSlide(1)"></button>
                    <button class="carousel-indicator w-3 h-3 rounded-full bg-blue-800 opacity-50 hover:opacity-100 transition-opacity duration-300"
                            onclick="goToSlide(2)"></button>
                </div>
            </div>
        </div>
    </div>
</section>


<!-- Join Section -->
<section class="py-12 mt-10 bg-gray-50">
    <div class="container mx-auto px-4 text-center">
        <!-- Main Button -->
        <a href="https://docs.google.com/forms/d/e/1FAIpQLSfL7QM15vKv34Jwmb-bXo20AMSsR86NJZHpV74G-S2kWfg12Q/closedform"
            class="inline-block bg-primary text-white px-8 py-3 rounded-lg font-medium uppercase mb-8 hover:bg-opacity-90 hover:scale-105 transition-all duration-300 shadow-lg hover:shadow-xl">
            Gabung Menjadi Staff Baru
        </a>

        <!-- Description -->
        <p class="text-primary italic max-w-4xl mx-auto mb-8 text-lg leading-relaxed">
            Akademi Juara (AJ) is more than just an educational platform. Whether you're a student,
            an aspiring educator, or a professional looking to make an impact, AJ provides a
            collaborative space where everyone can thrive, grow, and contribute to the future of education.
        </p>

        <!-- Action Buttons -->
        <div class="flex flex-col md:flex-row justify-center items-center gap-4">
            <a href="https://docs.google.com/forms/d/e/1FAIpQLSeKKNBrocPoDmrgwow483WLBBgkAQnyKqOUmOrLVLZ1AiDthg/viewform"
                class="bg-primary text-white px-6 py-3 rounded-lg font-medium hover:bg-opacity-90 hover:scale-105 transition-all duration-300 shadow-lg hover:shadow-xl">
                LET'S BE PART OF AKADEMI JUARA
            </a>
            <span class="font-bold text-gray-600">OR</span>
            <a href="https://docs.google.com/forms/d/e/1FAIpQLSeC484UKTp61gHfyBFxin4akaeXsCG51-7XaUnq7pL5j0HOGw/viewform"
                class="bg-primary text-white px-6 py-3 rounded-lg font-medium hover:bg-opacity-90 hover:scale-105 transition-all duration-300 shadow-lg hover:shadow-xl">
                JOIN AKADEMI JUARA CLASS
            </a>
        </div>
    </div>
</section>

<!-- Programs Section -->
<section class="py-12 text-center relative overflow-hidden"
style="background: linear-gradient(to right, #70faff, #008fc0);">
    <!-- Animated Background Elements -->
<div class="absolute inset-0 z-0 pointer-events-none" id="bg-ornaments">
    <!-- Akan diisi oleh JavaScript -->
</div>

    <div class="container mx-auto px-4 relative z-10">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8 mb-12">
            <a href="{{ url('/classes') }}">
                <div class="program-card group transition-all duration-700 hover:scale-105 hover:-rotate-1" style="animation-delay: 0.1s;">
                    <div class="glass p-6 rounded-xl text-center">
                        <!-- Photo Area -->
                    <div class="relative h-72 bg-cover bg-center rounded-lg overflow-hidden shadow-lg hover:shadow-xl transition-all duration-300 transform hover:scale-105"
                    style="background-image: url('{{ asset('assets/1.png') }}')">
                    <!-- Overlay saja -->
                    <div class="absolute inset-0"
                        style="background: linear-gradient(to bottom, #70faff, #008fc0); opacity: 0.3;"></div>

                        </div>
                        <div class="font-semibold text-white transition-all duration-300 group-hover:scale-105 group-hover:text-blue-300 group-hover:font-bold">Online classes</div>
                    </div>
                </div>
            </a>
            <a href="https://docs.google.com/forms/d/e/1FAIpQLSeKKNBrocPoDmrgwow483WLBBgkAQnyKqOUmOrLVLZ1AiDthg/viewform">
            <div class="program-card group transition-all duration-700 hover:scale-105 hover:rotate-1" style="animation-delay: 0.3s;">
                <div class="glass p-6 rounded-xl text-center">
                        <div class="relative h-72 bg-cover bg-center rounded-lg overflow-hidden shadow-lg hover:shadow-xl transition-all duration-300 transform hover:scale-105"
                        style="background-image: url('{{ asset('assets/1.png') }}')">
                        <!-- Overlay saja -->
                        <div class="absolute inset-0"
                            style="background: linear-gradient(to bottom, #70faff, #008fc0); opacity: 0.3;"></div>

                    </div>
                    <div class="font-semibold text-white transition-all duration-300 group-hover:scale-105 group-hover:text-purple-300 group-hover:font-bold">Scholarship & Competition Info</div>
                </div>
            </div>
            </a>

            <a href ="{{url('/community')}}">
            <div class="program-card group transition-all duration-700 hover:scale-105 hover:-rotate-1" style="animation-delay: 0.5s;">
                <div class="glass p-6 rounded-xl text-center">
                    <!-- Photo Area -->
                        <div class="relative h-72 bg-cover bg-center rounded-lg overflow-hidden shadow-lg hover:shadow-xl transition-all duration-300 transform hover:scale-105"
                        style="background-image: url('{{ asset('assets/1.png') }}')">
                        <!-- Overlay saja -->
                        <div class="absolute inset-0"
                            style="background: linear-gradient(to bottom, #70faff, #008fc0); opacity: 0.3;"></div>

                    </div>
                <div class="font-semibold text-white transition-all duration-300 group-hover:scale-105 group-hover:text-indigo-300 group-hover:font-bold">International Exposure</div>
            </div>
            </div>
            </a>
        </div>

        <!-- CTA -->
        <div class="program-callout text-center">
            <div class="glass p-8 rounded-3xl max-w-4xl mx-auto">
                <p class="text-2xl md:text-3xl font-bold mb-8 text-white drop-shadow-lg"
                style="font-family: 'Poppins', sans-serif;">
                    🌟 Collaborate with us to make more impact on the community! 🌟
                </p>

                <div class="flex flex-col md:flex-row justify-center items-center gap-6">
                    <!-- Collaborator Button -->
                    <a href="https://docs.google.com/forms/d/e/1FAIpQLScHieofjVp8Qp1uK1cZZtf2z-ms3ovVUdgNCNbAtnpFwmX0IQ/viewform"
                        class="group bg-gradient-to-r from-orange-500 to-red-500 text-white px-8 py-4 rounded-xl font-bold hover:from-orange-600 hover:to-red-600 hover:scale-105 transition-all duration-300 shadow-xl hover:shadow-orange-500/40 transform hover:-translate-y-1"
                        style="font-family: 'Poppins', sans-serif;">
                        <span class="inline-block group-hover:animate-spin">🤝</span> BE A COLLABORATOR
                    </a>

                    <!-- OR Separator -->
                    <div class="flex items-center gap-2">
                        <div class="w-8 h-0.5 bg-gradient-to-r from-white/60 to-transparent"></div>
                        <span class="font-bold text-white bg-white/30 px-4 py-2 rounded-full text-sm backdrop-blur-sm">OR</span>
                        <div class="w-8 h-0.5 bg-gradient-to-l from-white/60 to-transparent"></div>
                    </div>

                    <!-- Mentor Button -->
                    <a href="https://docs.google.com/forms/d/e/1FAIpQLSeYBhKDRfmm6i39qyQ16Ku6bij6zjrwEPh0Q_z-86U1pjZ-vg/viewform"
                        class="group bg-gradient-to-r from-indigo-500 to-purple-500 text-white px-8 py-4 rounded-xl font-bold hover:from-indigo-600 hover:to-purple-600 hover:scale-105 transition-all duration-300 shadow-xl hover:shadow-indigo-500/40 transform hover:-translate-y-1"
                        style="font-family: 'Poppins', sans-serif;">
                        <span class="inline-block group-hover:animate-bounce">🎓</span> BE A MASTER MENTOR
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Statistics Section -->
<section class="py-12">
    <div class="container mx-auto px-4">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
        <a href="https://docs.google.com/forms/d/e/1FAIpQLSeKKNBrocPoDmrgwow483WLBBgkAQnyKqOUmOrLVLZ1AiDthg/viewform">
            <div class="text-center group">
                <div class="relative h-72 bg-cover bg-center rounded-lg overflow-hidden shadow-lg hover:shadow-xl transition-all duration-300 transform hover:scale-105"
                style="background-image: url('{{ asset('assets/1.png') }}')">
                <!-- Overlay saja -->
                <div class="absolute inset-0"
                    style="background: linear-gradient(to bottom, #70faff, #008fc0); opacity: 0.3;"></div>

                <div class="absolute inset-0 flex items-center justify-center">
                    <div class="text-white text-6xl font-bold group-hover:scale-110 transition-transform duration-300 opacity-70">
                        150+
                    </div>
                    </div>
            </div>
            <div class="mt-4 text-xl font-bold text-gray-800">Total Member</div>
        </div>
        </a>
        <a href="https://docs.google.com/forms/d/e/1FAIpQLScHieofjVp8Qp1uK1cZZtf2z-ms3ovVUdgNCNbAtnpFwmX0IQ/viewform">
            <div class="text-center group">
                <div class="relative h-72 bg-cover bg-center rounded-lg overflow-hidden shadow-lg hover:shadow-xl transition-all duration-300 transform hover:scale-105"
                style="background-image: url('{{ asset('assets/1.png') }}')">
                <div class="absolute inset-0"
                    style="background: linear-gradient(to bottom, #70faff, #008fc0); opacity: 0.3;"></div>
                    <div class="absolute inset-0 flex items-center justify-center">
                        <div class="text-white text-6xl font-bold group-hover:scale-110 transition-transform duration-300">🤝</div>
                    </div>
                </div>
                <div class="mt-4 text-xl font-bold text-gray-800">Collaborations</div>
            </div>
        </a>
        <a href="{{url('/about')}}">
            <div class="text-center group">
                <div class="relative h-72 bg-cover bg-center rounded-lg overflow-hidden shadow-lg hover:shadow-xl transition-all duration-300 transform hover:scale-105"
                style="background-image: url('{{ asset('assets/1.png') }}')">
                <div class="absolute inset-0"
                    style="background: linear-gradient(to bottom, #70faff, #008fc0); opacity: 0.3;"></div>

                <div class="absolute inset-0 flex items-center justify-center">
                    <div class="text-white text-6xl font-bold group-hover:scale-110 transition-transform duration-300">10+</div>
                </div>
                </div>
                <div class="mt-4 text-xl font-bold text-gray-800">Total Mentor</div>
            </div>
        </a>
        </div>
    </div>
</section>
@endsection

@push('scripts')
<script>
let currentSlide = 0;
const slides = document.querySelectorAll('.carousel-slide');
const indicators = document.querySelectorAll('.carousel-indicator');
const carousel = document.getElementById('carousel');

function updateCarousel() {
    carousel.style.transform = `translateX(-${currentSlide * 100}%)`;

    indicators.forEach((indicator, index) => {
        if (index === currentSlide) {
            indicator.classList.remove('opacity-50');
            indicator.classList.add('opacity-100');
        } else {
            indicator.classList.add('opacity-50');
            indicator.classList.remove('opacity-100');
        }
    });
}

function nextSlide() {
    currentSlide = (currentSlide + 1) % slides.length;
    updateCarousel();
}

function prevSlide() {
    currentSlide = (currentSlide - 1 + slides.length) % slides.length;
    updateCarousel();
}

function goToSlide(slideIndex) {
    currentSlide = slideIndex;
    updateCarousel();
}

// Auto-play carousel
setInterval(nextSlide, 5000);

// Initialize carousel
updateCarousel();

document.addEventListener("DOMContentLoaded", () => {
    const container = document.getElementById("bg-ornaments");
    const ornaments = [
    { class: "falling-star", count: 10 },
    { class: "bouncing-ball", count: 8 },
    { class: "floating-particle", count: 8 },
    { class: "rotating-shape", count: 6 },
    { class: "pulsing-circle", count: 6 }
    ];

    ornaments.forEach(item => {
    for (let i = 0; i < item.count; i++) {
        const div = document.createElement("div");
        div.className = `absolute ${item.class}`;

      // Acak posisi dalam viewport
      const top = Math.random() * 100;
      const left = Math.random() * 100;
        div.style.top = `${top}%`;
        div.style.left = `${left}%`;

      // Acak delay animasi
      const delay = (Math.random() * 4).toFixed(2);
        div.style.animationDelay = `${delay}s`;

        container.appendChild(div);
    }
    });
});
</script>
@endpush

@push('styles')
<style>
/* Enhanced animations */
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

@keyframes bounce-slow {
    0%, 100% {
        transform: translateY(0);
    }
    50% {
        transform: translateY(-10px);
    }
}

@keyframes float {
    0%, 100% {
        transform: translateY(0px) rotate(0deg);
    }
    50% {
        transform: translateY(-20px) rotate(180deg);
    }
}

/* Enhanced glass effect animations */
@keyframes float-slow {
    0%, 100% {
        transform: translateY(0px) translateX(0px) rotate(0deg);
    }
    33% {
        transform: translateY(-15px) translateX(10px) rotate(120deg);
    }
    66% {
        transform: translateY(-5px) translateX(-8px) rotate(240deg);
    }
}

@keyframes float-reverse {
    0%, 100% {
        transform: translateY(0px) translateX(0px) rotate(360deg);
    }
    50% {
        transform: translateY(-25px) translateX(15px) rotate(180deg);
    }
}

@keyframes bounce-gentle {
    0%, 100% {
        transform: translateY(0) scale(1);
    }
    50% {
        transform: translateY(-8px) scale(1.05);
    }
}

@keyframes pulse-soft {
    0%, 100% {
        transform: scale(1);
        opacity: 0.8;
    }
    50% {
        transform: scale(1.1);
        opacity: 0.6;
    }
}

@keyframes shimmer {
    0% {
        transform: translateX(-100%) skewX(-12deg);
    }
    100% {
        transform: translateX(200%) skewX(-12deg);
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
/* Falling Stars Animation */
.falling-star {
    width: 4px;
    height: 4px;
    background: linear-gradient(45deg, #ffd700, #ffff00);
    border-radius: 50%;
    animation: fallingStar 6s linear infinite;
    box-shadow: 0 0 6px #ffd700;
}

.falling-star::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    width: 20px;
    height: 2px;
    background: linear-gradient(90deg, transparent, #ffd700, transparent);
    transform-origin: 0 0;
    transform: rotate(45deg);
}

@keyframes fallingStar {
    0% {
        transform: translateX(0) translateY(-100px);
        opacity: 0;
    }
    10% {
        opacity: 1;
    }
    90% {
        opacity: 1;
    }
    100% {
        transform: translateX(100px) translateY(calc(100vh + 100px));
        opacity: 0;
    }
}

/* Bouncing Balls */
.bouncing-ball {
    width: 12px;
    height: 12px;
    background: radial-gradient(circle at 30% 30%, #87ceeb, #4682b4);
    border-radius: 50%;
    animation: bouncingBall 2s ease-in-out infinite;
    box-shadow: 0 2px 4px rgba(0,0,0,0.2);
}

@keyframes bouncingBall {
    0%, 100% {
        transform: translateY(0);
    }
    50% {
        transform: translateY(-40px);
    }
}

/* Floating Particles */
.floating-particle {
    width: 6px;
    height: 6px;
    background: #ff69b4;
    border-radius: 50%;
    animation: floatingParticle 8s ease-in-out infinite;
    opacity: 0.7;
}

@keyframes floatingParticle {
    0%, 100% {
        transform: translateY(0) translateX(0) scale(1);
    }
    25% {
        transform: translateY(-20px) translateX(10px) scale(1.2);
    }
    50% {
        transform: translateY(-10px) translateX(-15px) scale(0.8);
    }
    75% {
        transform: translateY(-30px) translateX(5px) scale(1.1);
    }
}

/* Rotating Shapes */
.rotating-shape {
    width: 20px;
    height: 20px;
    background: #9370db;
    animation: rotatingShape 4s linear infinite;
    clip-path: polygon(50% 0%, 0% 100%, 100% 100%);
    opacity: 0.6;
}

@keyframes rotatingShape {
    0% {
        transform: rotate(0deg) scale(1);
    }
    50% {
        transform: rotate(180deg) scale(1.2);
    }
    100% {
        transform: rotate(360deg) scale(1);
    }
}

/* Pulsing Circles */
.pulsing-circle {
    width: 16px;
    height: 16px;
    background: radial-gradient(circle, #20b2aa, #008b8b);
    border-radius: 50%;
    animation: pulsingCircle 3s ease-in-out infinite;
}

@keyframes pulsingCircle {
    0%, 100% {
        transform: scale(1);
        opacity: 0.8;
    }
    50% {
        transform: scale(1.5);
        opacity: 0.4;
    }
}

/* Program Card Elegant Animations */
.program-card {
    animation: cardEntrance 0.8s ease-out forwards;
    opacity: 0;
    transform: translateY(30px);
}

@keyframes cardEntrance {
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

.animate-bounce-slow {
    animation: bounce-slow 3s ease-in-out infinite;
}

.animate-float {
    animation: float 4s ease-in-out infinite;
}

/* Enhanced glass effect utilities */
.animate-float-slow {
    animation: float-slow 6s ease-in-out infinite;
}

.animate-float-reverse {
    animation: float-reverse 5s ease-in-out infinite;
}

.animate-bounce-gentle {
    animation: bounce-gentle 3s ease-in-out infinite;
}

.animate-pulse-soft {
    animation: pulse-soft 4s ease-in-out infinite;
}

.animate-shimmer {
    animation: shimmer 2s linear infinite;
}

/* Glass morphism utilities */
.glass {
    background: rgba(255, 255, 255, 0.1);
    backdrop-filter: blur(10px);
    box-shadow: 0 8px 32px rgba(0, 0, 0, 0.1);
}

/* Additional glass effects */
.hover\:scale-102:hover {
    transform: scale(1.02);
}

.hover\:shadow-3xl:hover {
    box-shadow: 0 35px 60px -12px rgba(0, 0, 0, 0.25);
}

.title{
    z-index: 10;
}
</style>
@endpush
