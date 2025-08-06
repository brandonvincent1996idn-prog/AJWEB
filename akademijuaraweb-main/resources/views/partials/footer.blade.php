<!-- Footer -->
<footer class="text-white py-8 relative overflow-hidden"
style="background: linear-gradient(135deg, #1e3a48 0%, #2c5f73 25%, #3b7a8c 50%, #4a94a5 75%, #70faff 100%);
background-size: 400% 400%;
animation: footerGradient 8s ease-in-out infinite;">

    <!-- Subtle overlay for depth -->
    <div class="absolute inset-0 bg-gradient-to-t from-black/20 to-transparent"></div>

    <!-- Floating particles effect -->
    <div class="absolute inset-0 opacity-30">
        <div class="absolute top-10 left-10 w-2 h-2 bg-white/40 rounded-full animate-bounce" style="animation-delay: 0s; animation-duration: 3s;"></div>
        <div class="absolute top-20 right-20 w-1 h-1 bg-white/30 rounded-full animate-bounce" style="animation-delay: 1s; animation-duration: 4s;"></div>
        <div class="absolute bottom-20 left-1/4 w-1.5 h-1.5 bg-white/35 rounded-full animate-bounce" style="animation-delay: 2s; animation-duration: 5s;"></div>
        <div class="absolute bottom-32 right-1/3 w-1 h-1 bg-white/25 rounded-full animate-bounce" style="animation-delay: 0.5s; animation-duration: 3.5s;"></div>
    </div>

    <style>
        @keyframes footerGradient {
            0% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
            100% { background-position: 0% 50%; }
        }
    </style>
    <div class="container mx-auto px-4 relative z-10">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            <!-- Logo Section -->
            <div class="text-center md:text-left">
                <img src="{{ asset('assets/2.png') }}" alt="Logo" class="w-12 h-12 mx-auto md:mx-0 mb-3">
                <p class="font-bold text-lg mb-2">AKADEMI JUARA</p>

                <!-- Blog Link -->
                <a href="{{ url('/blog') }}"
                   class="group inline-flex items-center gap-2 px-4 py-2 text-xs bg-white/5 backdrop-blur-sm border border-white/15 rounded-lg text-white/80 hover:text-white hover:bg-white/10 hover:border-cyan-300/50 transition-all duration-300 hover:shadow-md hover:shadow-cyan-400/20 hover:scale-105 transform mt-1">
                    <span class="font-medium text-xs tracking-wide">Explore Our Blog</span>
                    <svg class="w-3 h-3 group-hover:translate-x-0.5 transition-transform duration-200" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                    </svg>
                </a>
            </div>

            <!-- Quote Section -->
            <div class="text-center flex flex-col justify-center items-center px-4">
                <p class="italic text-sm md:text-base mb-2 leading-relaxed">
                    "One child, One teacher, One pen can change the world"
                </p>
                <p class="italic text-sm opacity-85">
                    – Malala Yousafzai
                </p>
            </div>

            <!-- Contact Section -->
            <div class="text-center">
                <p class="font-bold mb-4">HUBUNGI KAMI</p>

                <div class="space-y-3">
                    <a href="https://www.instagram.com/akademi.juara/" target="_blank"
                       class="flex items-center justify-center gap-3 text-white hover:text-cyan-200 transition-all duration-300 hover:scale-105 transform hover:drop-shadow-lg">
                        <img src="{{ asset('assets/ig.png') }}" alt="Instagram" class="w-5 h-5">
                        <span>@akademi.juara</span>
                    </a>

                    <a href="https://www.youtube.com/@AkademiJuara" target="_blank"
                       class="flex items-center justify-center gap-3 text-white hover:text-red-200 transition-all duration-300 hover:scale-105 transform hover:drop-shadow-lg">
                        <img src="{{ asset('assets/yt.png') }}" alt="YouTube" class="w-5 h-5">
                        <span>Akademi Juara</span>
                    </a>

                    <a href="https://www.linkedin.com/company/akademijuara/?originalSubdomain=id" target="_blank"
                       class="flex items-center justify-center gap-3 text-white hover:text-cyan-300 transition-all duration-300 hover:scale-105 transform hover:drop-shadow-lg">
                        <img src="{{ asset('assets/in.png') }}" alt="LinkedIn" class="w-5 h-5">
                        <span>Akademi Juara</span>
                    </a>
                </div>
            </div>
        </div>


        <!-- Bottom Section -->
        <div class="text-center pt-6 mt-6 border-t border-white/40 backdrop-blur-sm">
            <p class="text-sm opacity-90 font-medium tracking-wide">&copy; {{ date('Y') }} Akademi Juara. All Rights Reserved.</p>
        </div>
    </div>
</footer>
