@extends('layouts.app')

@push('styles')
<style>
    @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap');
    
    * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
    }

    body {
        font-family: 'Poppins', sans-serif;
        overflow-x: hidden;
    }

    .hero-section {
        position: relative;
        height: 100vh;
        background: linear-gradient(135deg, #0f0f23 0%, #1a1a2e 50%, #16213e 100%);
        overflow: hidden;
    }

    .stars {
        position: absolute;
        width: 100%;
        height: 100%;
    }

    .star {
        position: absolute;
        background: white;
        border-radius: 50%;
        animation: twinkle 3s infinite;
    }

    @keyframes twinkle {
        0%, 100% { opacity: 0.3; transform: scale(1); }
        50% { opacity: 1; transform: scale(1.2); }
    }

    .earth-container {
        position: absolute;
        top: 50%;
        left: 50%;
        transform: translate(-50%, -50%);
        width: 400px;
        height: 400px;
    }

    .earth {
        width: 100%;
        height: 100%;
        border-radius: 50%;
        background: radial-gradient(circle at 30% 30%, #4a90e2, #2c5aa0, #1e3a8a);
        position: relative;
        animation: rotate 20s linear infinite;
        box-shadow: 
            0 0 100px rgba(74, 144, 226, 0.8),
            inset -30px -30px 50px rgba(0, 0, 0, 0.5);
    }

    .earth::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        border-radius: 50%;
        background: 
            radial-gradient(circle at 20% 20%, transparent 10%, rgba(46, 125, 50, 0.8) 15%, transparent 25%),
            radial-gradient(circle at 60% 30%, transparent 15%, rgba(76, 175, 80, 0.9) 20%, transparent 30%),
            radial-gradient(circle at 40% 70%, transparent 10%, rgba(56, 142, 60, 0.7) 15%, transparent 25%),
            radial-gradient(circle at 80% 60%, transparent 8%, rgba(67, 160, 71, 0.8) 12%, transparent 20%);
        animation: continents 30s linear infinite reverse;
    }

    .earth::after {
        content: '';
        position: absolute;
        top: -20px;
        left: -20px;
        width: calc(100% + 40px);
        height: calc(100% + 40px);
        border-radius: 50%;
        background: radial-gradient(circle, transparent 45%, rgba(135, 206, 250, 0.3) 50%, transparent 60%);
        animation: atmosphere 8s ease-in-out infinite alternate;
    }

    @keyframes rotate {
        0% { transform: rotate(0deg); }
        100% { transform: rotate(360deg); }
    }

    @keyframes continents {
        0% { transform: rotate(0deg); }
        100% { transform: rotate(-360deg); }
    }

    @keyframes atmosphere {
        0% { opacity: 0.6; transform: scale(1); }
        100% { opacity: 1; transform: scale(1.1); }
    }

    .education-orbits {
        position: absolute;
        top: 50%;
        left: 50%;
        transform: translate(-50%, -50%);
    }

    .orbit {
        position: absolute;
        border: 1px solid rgba(255, 255, 255, 0.2);
        border-radius: 50%;
        animation: orbit-rotate 15s linear infinite;
    }

    .orbit-1 {
        width: 500px;
        height: 500px;
        top: -250px;
        left: -250px;
    }

    .orbit-2 {
        width: 600px;
        height: 600px;
        top: -300px;
        left: -300px;
        animation-duration: 20s;
        animation-direction: reverse;
    }

    .orbit-3 {
        width: 700px;
        height: 700px;
        top: -350px;
        left: -350px;
        animation-duration: 25s;
    }

    @keyframes orbit-rotate {
        0% { transform: rotate(0deg); }
        100% { transform: rotate(360deg); }
    }

    .education-icon {
        position: absolute;
        width: 40px;
        height: 40px;
        background: linear-gradient(45deg, #ff6b6b, #feca57);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-weight: bold;
        animation: float 3s ease-in-out infinite;
        box-shadow: 0 0 20px rgba(255, 107, 107, 0.6);
    }

    .education-icon:nth-child(2) { animation-delay: -1s; }
    .education-icon:nth-child(3) { animation-delay: -2s; }

    @keyframes float {
        0%, 100% { transform: translateY(0px) rotate(-360deg); }
        50% { transform: translateY(-10px) rotate(-180deg); }
    }

    .hero-content {
        position: absolute;
        top: 50%;
        left: 80px;
        transform: translateY(-50%);
        color: white;
        z-index: 10;
        max-width: 500px;
    }

    .hero-title {
        font-size: 4rem;
        font-weight: 800;
        margin-bottom: 1rem;
        background: linear-gradient(45deg, #00f5ff, #0080ff, #ff6b6b);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
        animation: title-glow 3s ease-in-out infinite alternate;
    }

    @keyframes title-glow {
        0% { filter: drop-shadow(0 0 20px rgba(0, 245, 255, 0.8)); }
        100% { filter: drop-shadow(0 0 40px rgba(0, 128, 255, 1)); }
    }

    .hero-subtitle {
        font-size: 1.5rem;
        margin-bottom: 2rem;
        opacity: 0.9;
        animation: subtitle-fade 2s ease-in-out;
    }

    @keyframes subtitle-fade {
        0% { opacity: 0; transform: translateY(30px); }
        100% { opacity: 0.9; transform: translateY(0); }
    }

    .cta-button {
        display: inline-block;
        padding: 15px 40px;
        background: linear-gradient(45deg, #ff6b6b, #feca57, #48cae4);
        background-size: 300% 300%;
        color: white;
        text-decoration: none;
        border-radius: 50px;
        font-weight: 600;
        font-size: 1.1rem;
        transition: all 0.3s ease;
        animation: gradient-shift 3s ease infinite;
        box-shadow: 0 10px 30px rgba(255, 107, 107, 0.4);
    }

    @keyframes gradient-shift {
        0% { background-position: 0% 50%; }
        50% { background-position: 100% 50%; }
        100% { background-position: 0% 50%; }
    }

    .cta-button:hover {
        transform: translateY(-5px);
        box-shadow: 0 20px 40px rgba(255, 107, 107, 0.6);
    }

    .features-section {
        padding: 120px 0;
        background: linear-gradient(135deg, #f8fafc 0%, #e2e8f0 50%, #cbd5e0 100%);
        position: relative;
    }

    .features-container {
        max-width: 1200px;
        margin: 0 auto;
        padding: 0 20px;
    }

    .section-title {
        text-align: center;
        font-size: 3.5rem;
        font-weight: 800;
        margin-bottom: 3rem;
        background: linear-gradient(45deg, #2d3748, #4a5568, #1a202c);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
    }

    .features-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(350px, 1fr));
        gap: 40px;
        margin-top: 60px;
    }

    .feature-card {
        background: rgba(255, 255, 255, 0.9);
        backdrop-filter: blur(10px);
        border-radius: 20px;
        padding: 40px;
        text-align: center;
        box-shadow: 0 20px 40px rgba(0, 0, 0, 0.1);
        transition: all 0.3s ease;
        border: 1px solid rgba(255, 255, 255, 0.2);
    }

    .feature-card:hover {
        transform: translateY(-10px);
        box-shadow: 0 30px 60px rgba(0, 0, 0, 0.15);
    }

    .feature-icon {
        width: 80px;
        height: 80px;
        margin: 0 auto 20px;
        background: linear-gradient(45deg, #667eea, #764ba2);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 2rem;
        color: white;
        animation: icon-pulse 2s ease-in-out infinite;
    }

    @keyframes icon-pulse {
        0%, 100% { transform: scale(1); }
        50% { transform: scale(1.1); }
    }

    .feature-title {
        font-size: 1.5rem;
        font-weight: 700;
        margin-bottom: 15px;
        color: #2d3748;
    }

    .feature-description {
        color: #4a5568;
        line-height: 1.6;
        font-size: 1rem;
    }

    .stats-section {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        padding: 100px 0;
        color: white;
        text-align: center;
    }

    .stats-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 40px;
        max-width: 800px;
        margin: 60px auto 0;
    }

    .stat-item {
        padding: 30px;
    }

    .stat-number {
        font-size: 3rem;
        font-weight: 800;
        margin-bottom: 10px;
        background: linear-gradient(45deg, #feca57, #ff6b6b);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
    }

    .stat-label {
        font-size: 1.1rem;
        opacity: 0.9;
    }

    .contact-section {
        padding: 120px 0;
        background: linear-gradient(135deg, #1a1a2e 0%, #16213e 50%, #0f0f23 100%);
        color: white;
        text-align: center;
        position: relative;
    }

    .contact-form {
        max-width: 600px;
        margin: 60px auto 0;
        padding: 40px;
        background: rgba(255, 255, 255, 0.1);
        backdrop-filter: blur(10px);
        border-radius: 20px;
        border: 1px solid rgba(255, 255, 255, 0.2);
    }

    .form-group {
        margin-bottom: 25px;
        text-align: left;
    }

    .form-group label {
        display: block;
        margin-bottom: 8px;
        font-weight: 600;
    }

    .form-group input,
    .form-group textarea {
        width: 100%;
        padding: 15px;
        border: none;
        border-radius: 10px;
        background: rgba(255, 255, 255, 0.9);
        color: #333;
        font-size: 1rem;
        transition: all 0.3s ease;
    }

    .form-group input:focus,
    .form-group textarea:focus {
        outline: none;
        box-shadow: 0 0 20px rgba(72, 202, 228, 0.5);
        transform: scale(1.02);
    }

    .submit-btn {
        width: 100%;
        padding: 15px;
        background: linear-gradient(45deg, #ff6b6b, #feca57);
        border: none;
        border-radius: 10px;
        color: white;
        font-size: 1.1rem;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.3s ease;
    }

    .submit-btn:hover {
        transform: translateY(-3px);
        box-shadow: 0 10px 30px rgba(255, 107, 107, 0.4);
    }

    @media (max-width: 768px) {
        .hero-content {
            left: 20px;
            right: 20px;
            max-width: none;
        }
        
        .hero-title {
            font-size: 2.5rem;
        }
        
        .earth-container {
            width: 300px;
            height: 300px;
        }
        
        .orbit-1, .orbit-2, .orbit-3 {
            display: none;
        }
    }
</style>
@endpush

@section('content')
<!-- Hero Section with 3D Earth -->
<section class="hero-section">
    <!-- Animated Stars Background -->
    <div class="stars"></div>

    <!-- 3D Earth with Educational Theme -->
    <div class="earth-container">
        <div class="earth"></div>
    </div>

    <!-- Educational Orbits -->
    <div class="education-orbits">
        <div class="orbit orbit-1">
            <div class="education-icon" style="top: -20px; left: 50%; transform: translateX(-50%);">📚</div>
        </div>
        <div class="orbit orbit-2">
            <div class="education-icon" style="top: 50%; right: -20px; transform: translateY(-50%);">🎓</div>
        </div>
        <div class="orbit orbit-3">
            <div class="education-icon" style="bottom: -20px; left: 50%; transform: translateX(-50%);">💡</div>
        </div>
    </div>

    <!-- Hero Content -->
    <div class="hero-content">
        <h1 class="hero-title">AKADEMI JUARA</h1>
        <p class="hero-subtitle">Membangun Masa Depan Melalui Pendidikan Berkualitas</p>
        <a href="#features" class="cta-button">Jelajahi Program Kami</a>
    </div>
</section>

<!-- Features Section -->
<section id="features" class="features-section">
    <div class="features-container">
        <h2 class="section-title">Mengapa Memilih Akademi Juara?</h2>
        
        <div class="features-grid">
            <div class="feature-card">
                <div class="feature-icon">🎯</div>
                <h3 class="feature-title">Pembelajaran Terarah</h3>
                <p class="feature-description">Kurikulum yang dirancang khusus untuk mengembangkan potensi maksimal setiap siswa dengan pendekatan personal dan terarah.</p>
            </div>

            <div class="feature-card">
                <div class="feature-icon">👥</div>
                <h3 class="feature-title">Mentor Berpengalaman</h3>
                <p class="feature-description">Tim pengajar profesional dengan pengalaman bertahun-tahun dalam bidang pendidikan dan industri.</p>
            </div>

            <div class="feature-card">
                <div class="feature-icon">🚀</div>
                <h3 class="feature-title">Teknologi Modern</h3>
                <p class="feature-description">Fasilitas pembelajaran yang dilengkapi teknologi terdepan untuk mendukung proses belajar yang efektif.</p>
            </div>

            <div class="feature-card">
                <div class="feature-icon">🏆</div>
                <h3 class="feature-title">Prestasi Terbukti</h3>
                <p class="feature-description">Track record yang excellent dengan ribuan alumni sukses di berbagai bidang karir.</p>
            </div>

            <div class="feature-card">
                <div class="feature-icon">🌍</div>
                <h3 class="feature-title">Jaringan Global</h3>
                <p class="feature-description">Akses ke komunitas global dan peluang kerjasama internasional untuk memperluas wawasan.</p>
            </div>

            <div class="feature-card">
                <div class="feature-icon">💼</div>
                <h3 class="feature-title">Career Support</h3>
                <p class="feature-description">Bimbingan karir dan job placement untuk memastikan masa depan cemerlang setelah lulus.</p>
            </div>
        </div>
    </div>
</section>

<!-- Statistics Section -->
<section class="stats-section">
    <div class="features-container">
        <h2 class="section-title" style="color: white;">Pencapaian Akademi Juara</h2>
        
        <div class="stats-grid">
            <div class="stat-item">
                <div class="stat-number" id="students-count">0</div>
                <div class="stat-label">Siswa Aktif</div>
            </div>
            
            <div class="stat-item">
                <div class="stat-number" id="programs-count">0</div>
                <div class="stat-label">Program Unggulan</div>
            </div>
            
            <div class="stat-item">
                <div class="stat-number" id="mentors-count">0</div>
                <div class="stat-label">Mentor Ahli</div>
            </div>
            
            <div class="stat-item">
                <div class="stat-number" id="success-rate">0%</div>
                <div class="stat-label">Tingkat Keberhasilan</div>
            </div>
        </div>
    </div>
</section>

<!-- Contact Section -->
<section class="contact-section">
    <div class="features-container">
        <h2 class="section-title" style="color: white;">Bergabung Dengan Kami</h2>
        <p style="font-size: 1.2rem; opacity: 0.9; margin-bottom: 40px;">
            Mulai perjalanan pendidikan Anda menuju kesuksesan bersama Akademi Juara
        </p>

        <form class="contact-form">
            <div class="form-group">
                <label for="name">Nama Lengkap</label>
                <input type="text" id="name" name="name" required>
            </div>
            
            <div class="form-group">
                <label for="email">Email</label>
                <input type="email" id="email" name="email" required>
            </div>
            
            <div class="form-group">
                <label for="phone">Nomor Telepon</label>
                <input type="tel" id="phone" name="phone" required>
            </div>
            
            <div class="form-group">
                <label for="program">Program yang Diminati</label>
                <input type="text" id="program" name="program" placeholder="Contoh: Web Development, Digital Marketing" required>
            </div>
            
            <div class="form-group">
                <label for="message">Pesan</label>
                <textarea id="message" name="message" rows="4" placeholder="Ceritakan tentang tujuan belajar Anda..."></textarea>
            </div>
            
            <button type="submit" class="submit-btn">Daftar Sekarang</button>
        </form>
    </div>
</section>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Create animated stars
    function createStars() {
        const starsContainer = document.querySelector('.stars');
        const starCount = 100;
        
        for (let i = 0; i < starCount; i++) {
            const star = document.createElement('div');
            star.className = 'star';
            star.style.left = Math.random() * 100 + '%';
            star.style.top = Math.random() * 100 + '%';
            star.style.width = Math.random() * 3 + 1 + 'px';
            star.style.height = star.style.width;
            star.style.animationDelay = Math.random() * 3 + 's';
            star.style.animationDuration = (Math.random() * 3 + 2) + 's';
            starsContainer.appendChild(star);
        }
    }

    // Animated counter for statistics
    function animateCounter(element, target, suffix = '') {
        let current = 0;
        const increment = target / 100;
        const timer = setInterval(() => {
            current += increment;
            if (current >= target) {
                current = target;
                clearInterval(timer);
            }
            element.textContent = Math.floor(current) + suffix;
        }, 20);
    }

    // Intersection Observer for animations
    const observerOptions = {
        threshold: 0.1,
        rootMargin: '0px 0px -50px 0px'
    };

    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                if (entry.target.classList.contains('stats-section')) {
                    // Animate statistics
                    animateCounter(document.getElementById('students-count'), 2500, '+');
                    animateCounter(document.getElementById('programs-count'), 15, '+');
                    animateCounter(document.getElementById('mentors-count'), 50, '+');
                    animateCounter(document.getElementById('success-rate'), 95, '%');
                }
            }
        });
    }, observerOptions);

    // Observe elements
    observer.observe(document.querySelector('.stats-section'));

    // Form submission handling
    const contactForm = document.querySelector('.contact-form');
    contactForm.addEventListener('submit', function(e) {
        e.preventDefault();
        
        // Get form data
        const formData = new FormData(this);
        const name = formData.get('name');
        
        // Simple validation
        if (!name || !formData.get('email') || !formData.get('phone')) {
            alert('Mohon lengkapi semua field yang wajib diisi.');
            return;
        }
        
        // Simulate form submission
        const submitBtn = this.querySelector('.submit-btn');
        submitBtn.textContent = 'Sedang Mengirim...';
        submitBtn.disabled = true;
        
        setTimeout(() => {
            alert(`Terima kasih ${name}! Formulir Anda telah dikirim. Tim kami akan menghubungi Anda segera.`);
            this.reset();
            submitBtn.textContent = 'Daftar Sekarang';
            submitBtn.disabled = false;
        }, 2000);
    });

    // Initialize stars
    createStars();

    // Smooth scrolling for CTA button
    document.querySelector('.cta-button').addEventListener('click', function(e) {
        e.preventDefault();
        document.querySelector('#features').scrollIntoView({
            behavior: 'smooth'
        });
    });

    // Add floating animation to feature cards
    const featureCards = document.querySelectorAll('.feature-card');
    featureCards.forEach((card, index) => {
        card.style.animationDelay = (index * 0.2) + 's';
        card.style.animation = 'fadeInUp 0.8s ease-out forwards';
    });

    // Add parallax effect to earth
    window.addEventListener('scroll', () => {
        const scrolled = window.pageYOffset;
        const earthContainer = document.querySelector('.earth-container');
        if (earthContainer) {
            earthContainer.style.transform = `translate(-50%, -50%) translateY(${scrolled * 0.5}px)`;
        }
    });
});

// Additional CSS animations
const style = document.createElement('style');
style.textContent = `
    @keyframes fadeInUp {
        0% {
            opacity: 0;
            transform: translateY(30px);
        }
        100% {
            opacity: 1;
            transform: translateY(0);
        }
    }
`;
document.head.appendChild(style);
</script>
@endpush