@extends('layouts.app')

@section('content')
<!-- Debug info - can be removed later -->
<!-- Current Route: {{ request()->route()->getName() }} -->
<!-- Classes Page Working -->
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

<!-- Classes Section -->
<section class="aj-gradient-bg min-h-screen flex flex-col items-center justify-center py-16" >
        <div class="container mx-auto px-4 text-center">
        <h2 class="text-4xl font-bold mb-12 animate-fade-in">Explore Our Classes</h2>
        </div>
    <!-- Grid Wrapper dengan efek grup -->
    <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-8 group relative">
        <!-- Card -->
    <div class="card group/card animate-float transition-all duration-300 p-6 rounded-xl shadow-lg text-center w-72 mx-auto hover:scale-110 hover:-translate-y-1 hover:shadow-2xl group-hover/card:animate-none" style="background-color: #111d5a;">

        <img src="assets/2.png" class="w-10 h-10 mx-auto rounded-full mb-4 border-4 border-[#0a0a3c]" />
        <h2 class="text-lg font-bold tracking-wide" style="color: #f9fafb">UTBK Class</h2>
        <p class="text-sm mt-3 text-gray-300 leading-relaxed">Persiapkan UTBK dengan tangguh</p>
        <button class="mt-5 px-5 py-2 bg-white text-[#0a0a3c] font-semibold rounded-full shadow hover:bg-gray-300 transition">Lihat Kelas</button>
    </div>
        <!-- Card -->
    <div class="card group/card animate-float transition-all duration-300 p-6 rounded-xl shadow-lg text-center w-72 mx-auto hover:scale-110 hover:-translate-y-1 hover:shadow-2xl group-hover/card:animate-none" style="background-color: #111d5a;">

        <img src="assets/2.png" class="w-10 h-10 mx-auto rounded-full mb-4 border-4 border-[#0a0a3c]" />
        <h2 class="text-lg font-bold tracking-wide" style="color: #f9fafb">UTBK Class</h2>
        <p class="text-sm mt-3 text-gray-300 leading-relaxed">Persiapkan UTBK dengan tangguh</p>
        <button class="mt-5 px-5 py-2 bg-white text-[#0a0a3c] font-semibold rounded-full shadow hover:bg-gray-300 transition">Lihat Kelas</button>
    </div>
        <!-- Card -->
    <div class="card group/card animate-float transition-all duration-300 p-6 rounded-xl shadow-lg text-center w-72 mx-auto hover:scale-110 hover:-translate-y-1 hover:shadow-2xl group-hover/card:animate-none" style="background-color: #111d5a;">

        <img src="assets/2.png" class="w-10 h-10 mx-auto rounded-full mb-4 border-4 border-[#0a0a3c]" />
        <h2 class="text-lg font-bold tracking-wide" style="color: #f9fafb">UTBK Class</h2>
        <p class="text-sm mt-3 text-gray-300 leading-relaxed">Persiapkan UTBK dengan tangguh</p>
        <button class="mt-5 px-5 py-2 bg-white text-[#0a0a3c] font-semibold rounded-full shadow hover:bg-gray-300 transition">Lihat Kelas</button>
    </div>
        <!-- Card -->
    <div class="card group/card animate-float transition-all duration-300 p-6 rounded-xl shadow-lg text-center w-72 mx-auto hover:scale-110 hover:-translate-y-1 hover:shadow-2xl group-hover/card:animate-none" style="background-color: #111d5a;">

        <img src="assets/2.png" class="w-10 h-10 mx-auto rounded-full mb-4 border-4 border-[#0a0a3c]" />
        <h2 class="text-lg font-bold tracking-wide" style="color: #f9fafb">UTBK Class</h2>
        <p class="text-sm mt-3 text-gray-300 leading-relaxed">Persiapkan UTBK dengan tangguh</p>
        <button class="mt-5 px-5 py-2 bg-white text-[#0a0a3c] font-semibold rounded-full shadow hover:bg-gray-300 transition">Lihat Kelas</button>
    </div>
        <!-- Card -->
    <div class="card group/card animate-float transition-all duration-300 p-6 rounded-xl shadow-lg text-center w-72 mx-auto hover:scale-110 hover:-translate-y-1 hover:shadow-2xl group-hover/card:animate-none" style="background-color: #111d5a;">

        <img src="assets/2.png" class="w-10 h-10 mx-auto rounded-full mb-4 border-4 border-[#0a0a3c]" />
        <h2 class="text-lg font-bold tracking-wide" style="color: #f9fafb">UTBK Class</h2>
        <p class="text-sm mt-3 text-gray-300 leading-relaxed">Persiapkan UTBK dengan tangguh</p>
        <button class="mt-5 px-5 py-2 bg-white text-[#0a0a3c] font-semibold rounded-full shadow hover:bg-gray-300 transition">Lihat Kelas</button>
    </div>
        <!-- Card -->
    <div class="card group/card animate-float transition-all duration-300 p-6 rounded-xl shadow-lg text-center w-72 mx-auto hover:scale-110 hover:-translate-y-1 hover:shadow-2xl group-hover/card:animate-none" style="background-color: #111d5a;">

        <img src="assets/2.png" class="w-10 h-10 mx-auto rounded-full mb-4 border-4 border-[#0a0a3c]" />
        <h2 class="text-lg font-bold tracking-wide" style="color: #f9fafb">UTBK Class</h2>
        <p class="text-sm mt-3 text-gray-300 leading-relaxed">Persiapkan UTBK dengan tangguh</p>
        <button class="mt-5 px-5 py-2 bg-white text-[#0a0a3c] font-semibold rounded-full shadow hover:bg-gray-300 transition">Lihat Kelas</button>
    </div>


    </div>
    <!-- CTA Section -->
    <div class="bg-[#0a0a3c] py-12 text-center">
        <h3 class="text-2xl font-bold text-white mb-6">Siap untuk bergabung?</h3>
        <div class="flex flex-col md:flex-row justify-center items-center gap-4">
            <a href="https://docs.google.com/forms/d/e/1FAIpQLSeC484UKTp61gHfyBFxin4akaeXsCG51-7XaUnq7pL5j0HOGw/viewform"
               class="bg-white text-blue-900 px-8 py-4 rounded-full font-bold hover:bg-blue-50 hover:scale-105 transition-all duration-300 shadow-lg hover:shadow-xl">
                DAFTAR SEKARANG
            </a>
            <span class="text-blue-200">atau</span>
            <a href="{{ route('community') }}"
               class="border-2 border-white text-white px-8 py-4 rounded-full font-bold hover:bg-white hover:text-blue-900 hover:scale-105 transition-all duration-300">
                LIHAT KOMUNITAS
            </a>
        </div>
    </div>
</section>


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

@keyframes float {
    0%, 100% {
        transform: translateY(0px);
    }
    50% {
        transform: translateY(-10px);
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

.class-card:nth-child(odd) {
    animation: float 3s ease-in-out infinite;
}

.class-card:nth-child(even) {
    animation: float 3s ease-in-out infinite 1.5s;
}

.class-card:hover {
    animation-play-state: paused;
}

/* Additional debug styles */
body {
    background-color: #f9fafb;
}
    .card {
        transition: all 0.3s ease;
    }

    .card.blur {
        filter: blur(4px);
        opacity: 0.7;
    }

    .card.hovered {
        transform: scale(1.05);
        z-index: 10;
    }



@keyframes gradientAj {
   0% {
        background-position: 0% 50%;
    }
    50% {
        background-position: 100% 50%;
    }
    100% {
        background-position: 0% 50%;
    }
}

.aj-gradient-bg {
    background: linear-gradient(270deg, #005980 40%, #4a94a5,#9ac0e5);
    background-size: 1000% 1000%;
    animation: gradientAj 15s ease-in-out infinite;
    }


@keyframes float {
    0%, 100% { transform: translateY(0px); }
    50% { transform: translateY(-10px); }
}
.animate-float {
    animation: float 3s ease-in-out infinite;
}
</style>

@endpush
@push('scripts')

    <script>
    const cards = document.querySelectorAll('.card');

    cards.forEach(card => {
        card.addEventListener('mouseenter', () => {
        cards.forEach(c => {
            if (c !== card) {
            c.classList.add('blur');
            } else {
            c.classList.add('hovered');
            }
        });
        });

        card.addEventListener('mouseleave', () => {
        cards.forEach(c => {
            c.classList.remove('blur', 'hovered');
        });
        });
    });
    </script>
@endpush
