@extends('layouts.app')

@push('styles')
<style>
    * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
    }

    body {
        background: linear-gradient(135deg, #0f0f23 0%, #1a1a3a 50%, #0f0f23 100%);
        color: #ffffff;
        font-family: 'Poppins', sans-serif;
        overflow-x: hidden;
    }

    /* Hide default navbar */
    body > nav {
        display: none !important;
    }

    /* Custom Navigation */
    .custom-navbar {
        position: fixed;
        top: 0;
        width: 100%;
        z-index: 1000;
        padding: 20px 0;
        background: rgba(15, 15, 35, 0.95);
        backdrop-filter: blur(20px);
        border-bottom: 1px solid rgba(255, 255, 255, 0.1);
        transition: all 0.3s ease;
    }

    .custom-navbar.scrolled {
        padding: 15px 0;
        background: rgba(15, 15, 35, 0.98);
        box-shadow: 0 5px 30px rgba(0, 0, 0, 0.3);
    }

    .nav-container {
        max-width: 1200px;
        margin: 0 auto;
        padding: 0 24px;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .logo {
        display: flex;
        align-items: center;
        gap: 12px;
        font-size: 24px;
        font-weight: 800;
        color: #ffffff;
        text-decoration: none;
    }

    .logo-icon {
        width: 40px;
        height: 40px;
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 20px;
        animation: logoFloat 3s ease-in-out infinite;
    }

    @keyframes logoFloat {
        0%, 100% { transform: translateY(0px); }
        50% { transform: translateY(-5px); }
    }

    .nav-links {
        display: flex;
        gap: 32px;
        list-style: none;
    }

    .nav-links a {
        color: rgba(255, 255, 255, 0.8);
        text-decoration: none;
        font-weight: 500;
        transition: all 0.3s ease;
        position: relative;
    }

    .nav-links a:hover {
        color: #667eea;
        transform: translateY(-2px);
    }

    .nav-links a::after {
        content: '';
        position: absolute;
        width: 0;
        height: 2px;
        bottom: -5px;
        left: 50%;
        background: linear-gradient(90deg, #667eea, #764ba2);
        transition: all 0.3s ease;
        transform: translateX(-50%);
    }

    .nav-links a:hover::after {
        width: 100%;
    }

    .nav-cta {
        padding: 12px 24px;
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        text-decoration: none;
        border-radius: 25px;
        font-weight: 600;
        transition: all 0.3s ease;
        box-shadow: 0 5px 15px rgba(102, 126, 234, 0.3);
    }

    .nav-cta:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 25px rgba(102, 126, 234, 0.4);
    }

    /* Hero Section */
    .hero {
        min-height: 100vh;
        display: flex;
        align-items: center;
        position: relative;
        padding: 100px 24px 0;
        overflow: hidden;
    }

    .hero-container {
        max-width: 1200px;
        margin: 0 auto;
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 80px;
        align-items: center;
        z-index: 10;
        position: relative;
    }

    .hero-content h1 {
        font-size: clamp(40px, 6vw, 60px);
        font-weight: 800;
        margin-bottom: 24px;
        background: linear-gradient(135deg, #ffffff 0%, #667eea 50%, #764ba2 100%);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
        line-height: 1.2;
    }

    .hero-content p {
        font-size: 20px;
        color: rgba(255, 255, 255, 0.8);
        margin-bottom: 32px;
        line-height: 1.6;
    }

    .hero-buttons {
        display: flex;
        gap: 20px;
        flex-wrap: wrap;
    }

    .btn-primary {
        padding: 16px 32px;
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        text-decoration: none;
        border-radius: 30px;
        font-weight: 600;
        transition: all 0.3s ease;
        box-shadow: 0 8px 25px rgba(102, 126, 234, 0.3);
        border: none;
        cursor: pointer;
    }

    .btn-primary:hover {
        transform: translateY(-3px);
        box-shadow: 0 12px 35px rgba(102, 126, 234, 0.4);
    }

    .btn-secondary {
        padding: 16px 32px;
        background: rgba(255, 255, 255, 0.1);
        color: white;
        text-decoration: none;
        border-radius: 30px;
        font-weight: 600;
        border: 2px solid rgba(255, 255, 255, 0.2);
        transition: all 0.3s ease;
        backdrop-filter: blur(10px);
    }

    .btn-secondary:hover {
        background: rgba(255, 255, 255, 0.2);
        transform: translateY(-3px);
        border-color: rgba(102, 126, 234, 0.5);
    }

    /* Earth Animation Container */
    .earth-container {
        position: relative;
        width: 500px;
        height: 500px;
        margin: 0 auto;
    }

    .earth {
        position: relative;
        width: 100%;
        height: 100%;
        border-radius: 50%;
        background: linear-gradient(135deg, #4a90e2 0%, #7b68ee 50%, #2e8b57 100%);
        animation: earthRotate 20s linear infinite;
        box-shadow: 
            inset -50px -50px 100px rgba(0, 0, 0, 0.3),
            0 0 80px rgba(74, 144, 226, 0.4),
            0 0 120px rgba(74, 144, 226, 0.2);
        overflow: hidden;
    }

    .earth::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: 
            radial-gradient(circle at 30% 30%, rgba(255, 255, 255, 0.3) 2px, transparent 3px),
            radial-gradient(circle at 70% 20%, rgba(255, 255, 255, 0.2) 1px, transparent 2px),
            radial-gradient(circle at 20% 70%, rgba(255, 255, 255, 0.4) 1.5px, transparent 2.5px),
            radial-gradient(circle at 80% 80%, rgba(255, 255, 255, 0.3) 2px, transparent 3px);
        border-radius: 50%;
        animation: starsRotate 30s linear infinite reverse;
    }

    .earth::after {
        content: '';
        position: absolute;
        top: -20px;
        left: -20px;
        width: calc(100% + 40px);
        height: calc(100% + 40px);
        border-radius: 50%;
        background: radial-gradient(circle, transparent 70%, rgba(74, 144, 226, 0.1) 71%, rgba(74, 144, 226, 0.3) 72%, transparent 73%);
        animation: atmosphereGlow 4s ease-in-out infinite alternate;
    }

    .continents {
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        border-radius: 50%;
        background: 
            radial-gradient(ellipse at 20% 30%, #2e8b57 20%, transparent 25%),
            radial-gradient(ellipse at 80% 70%, #228b22 15%, transparent 20%),
            radial-gradient(ellipse at 60% 20%, #32cd32 18%, transparent 23%),
            radial-gradient(ellipse at 30% 80%, #2e8b57 22%, transparent 27%);
        animation: earthRotate 20s linear infinite;
    }

    .education-icons {
        position: absolute;
        width: 100%;
        height: 100%;
    }

    .edu-icon {
        position: absolute;
        width: 40px;
        height: 40px;
        background: linear-gradient(135deg, #667eea, #764ba2);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-size: 18px;
        animation: orbitFloat 8s ease-in-out infinite;
        box-shadow: 0 5px 20px rgba(102, 126, 234, 0.3);
    }

    .edu-icon:nth-child(1) {
        top: 10%;
        left: 20%;
        animation-delay: 0s;
    }

    .edu-icon:nth-child(2) {
        top: 20%;
        right: 15%;
        animation-delay: -2s;
    }

    .edu-icon:nth-child(3) {
        bottom: 20%;
        left: 15%;
        animation-delay: -4s;
    }

    .edu-icon:nth-child(4) {
        bottom: 15%;
        right: 20%;
        animation-delay: -6s;
    }

    @keyframes earthRotate {
        from { transform: rotate(0deg); }
        to { transform: rotate(360deg); }
    }

    @keyframes starsRotate {
        from { transform: rotate(0deg); }
        to { transform: rotate(360deg); }
    }

    @keyframes atmosphereGlow {
        from { opacity: 0.3; }
        to { opacity: 0.7; }
    }

    @keyframes orbitFloat {
        0%, 100% { transform: translateY(0px) scale(1); }
        50% { transform: translateY(-15px) scale(1.1); }
    }

    /* Features Section */
    .features {
        padding: 120px 24px;
        background: linear-gradient(180deg, #1a1a3a 0%, #0f0f23 100%);
        position: relative;
    }

    .features::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: 
            radial-gradient(circle at 20% 20%, rgba(102, 126, 234, 0.1) 0%, transparent 50%),
            radial-gradient(circle at 80% 80%, rgba(118, 75, 162, 0.1) 0%, transparent 50%);
        pointer-events: none;
    }

    .container {
        max-width: 1200px;
        margin: 0 auto;
        position: relative;
        z-index: 10;
    }

    .section-title {
        text-align: center;
        margin-bottom: 80px;
    }

    .section-title h2 {
        font-size: 48px;
        font-weight: 800;
        margin-bottom: 20px;
        background: linear-gradient(135deg, #ffffff 0%, #667eea 100%);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
    }

    .section-title p {
        font-size: 20px;
        color: rgba(255, 255, 255, 0.7);
        max-width: 600px;
        margin: 0 auto;
        line-height: 1.6;
    }

    .features-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(350px, 1fr));
        gap: 40px;
    }

    .feature-card {
        background: rgba(255, 255, 255, 0.05);
        border: 1px solid rgba(255, 255, 255, 0.1);
        border-radius: 20px;
        padding: 40px;
        text-align: center;
        transition: all 0.4s ease;
        backdrop-filter: blur(20px);
        position: relative;
        overflow: hidden;
    }

    .feature-card::before {
        content: '';
        position: absolute;
        top: 0;
        left: -100%;
        width: 100%;
        height: 100%;
        background: linear-gradient(90deg, transparent, rgba(102, 126, 234, 0.1), transparent);
        transition: left 0.6s ease;
    }

    .feature-card:hover::before {
        left: 100%;
    }

    .feature-card:hover {
        transform: translateY(-10px);
        border-color: rgba(102, 126, 234, 0.5);
        box-shadow: 0 20px 40px rgba(102, 126, 234, 0.2);
    }

    .feature-icon {
        width: 80px;
        height: 80px;
        background: linear-gradient(135deg, #667eea, #764ba2);
        border-radius: 20px;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 24px;
        font-size: 32px;
        animation: iconFloat 3s ease-in-out infinite;
    }

    .feature-card:nth-child(even) .feature-icon {
        animation-delay: -1.5s;
    }

    @keyframes iconFloat {
        0%, 100% { transform: translateY(0px) rotate(0deg); }
        50% { transform: translateY(-8px) rotate(5deg); }
    }

    .feature-card h3 {
        font-size: 24px;
        font-weight: 700;
        margin-bottom: 16px;
        color: #ffffff;
    }

    .feature-card p {
        color: rgba(255, 255, 255, 0.7);
        line-height: 1.6;
        font-size: 16px;
    }

    /* Programs Section */
    .programs {
        padding: 120px 24px;
        background: linear-gradient(135deg, #0f0f23 0%, #1a1a3a 100%);
    }

    .programs-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
        gap: 30px;
        margin-top: 60px;
    }

    .program-card {
        background: linear-gradient(145deg, rgba(255, 255, 255, 0.1), rgba(255, 255, 255, 0.05));
        border-radius: 20px;
        padding: 30px;
        border: 1px solid rgba(255, 255, 255, 0.1);
        transition: all 0.3s ease;
        position: relative;
        overflow: hidden;
    }

    .program-card::after {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 4px;
        background: linear-gradient(90deg, #667eea, #764ba2);
        transform: scaleX(0);
        transition: transform 0.3s ease;
    }

    .program-card:hover::after {
        transform: scaleX(1);
    }

    .program-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 15px 30px rgba(102, 126, 234, 0.2);
    }

    .program-badge {
        display: inline-block;
        padding: 6px 16px;
        background: linear-gradient(135deg, #667eea, #764ba2);
        color: white;
        border-radius: 20px;
        font-size: 12px;
        font-weight: 600;
        margin-bottom: 20px;
    }

    .program-card h3 {
        font-size: 22px;
        font-weight: 700;
        margin-bottom: 12px;
        color: #ffffff;
    }

    .program-card p {
        color: rgba(255, 255, 255, 0.7);
        line-height: 1.5;
        margin-bottom: 20px;
    }

    .program-features {
        list-style: none;
        margin-bottom: 20px;
    }

    .program-features li {
        padding: 8px 0;
        color: rgba(255, 255, 255, 0.8);
        position: relative;
        padding-left: 24px;
    }

    .program-features li::before {
        content: '✓';
        position: absolute;
        left: 0;
        color: #667eea;
        font-weight: bold;
    }

    /* Stats Section */
    .stats {
        padding: 100px 24px;
        background: linear-gradient(135deg, #1a1a3a 0%, #0f0f23 100%);
        position: relative;
    }

    .stats-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
        gap: 40px;
        max-width: 1000px;
        margin: 0 auto;
    }

    .stat-card {
        text-align: center;
        padding: 40px 20px;
        background: rgba(255, 255, 255, 0.03);
        border-radius: 20px;
        border: 1px solid rgba(255, 255, 255, 0.1);
        transition: all 0.3s ease;
    }

    .stat-card:hover {
        transform: translateY(-5px);
        background: rgba(102, 126, 234, 0.1);
    }

    .stat-number {
        font-size: 48px;
        font-weight: 800;
        background: linear-gradient(135deg, #667eea, #764ba2);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
        margin-bottom: 12px;
        display: block;
    }

    .stat-label {
        font-size: 18px;
        color: rgba(255, 255, 255, 0.8);
        font-weight: 600;
    }

    /* Mobile Menu */
    .mobile-menu-btn {
        display: none;
        background: none;
        border: none;
        color: white;
        font-size: 24px;
        cursor: pointer;
    }

    .mobile-menu {
        display: none;
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100vh;
        background: rgba(15, 15, 35, 0.98);
        backdrop-filter: blur(20px);
        z-index: 9999;
        padding: 100px 24px 24px;
    }

    .mobile-menu.active {
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
    }

    .mobile-menu ul {
        list-style: none;
        text-align: center;
        margin-bottom: 40px;
    }

    .mobile-menu ul li {
        margin: 20px 0;
    }

    .mobile-menu ul li a {
        color: white;
        text-decoration: none;
        font-size: 24px;
        font-weight: 600;
        transition: all 0.3s ease;
    }

    .mobile-menu ul li a:hover {
        color: #667eea;
    }

    .mobile-close {
        position: absolute;
        top: 30px;
        right: 30px;
        background: none;
        border: none;
        color: white;
        font-size: 30px;
        cursor: pointer;
    }

    /* Enhanced Earth Animation */
    .earth-glow {
        position: absolute;
        top: -30px;
        left: -30px;
        width: calc(100% + 60px);
        height: calc(100% + 60px);
        border-radius: 50%;
        background: radial-gradient(circle, transparent 60%, rgba(102, 126, 234, 0.1) 61%, rgba(102, 126, 234, 0.2) 62%, transparent 65%);
        animation: earthGlow 6s ease-in-out infinite alternate;
        pointer-events: none;
    }

    @keyframes earthGlow {
        from { opacity: 0.5; transform: scale(1); }
        to { opacity: 0.8; transform: scale(1.05); }
    }

    /* Floating Background Elements */
    .floating-bg {
        position: fixed;
        pointer-events: none;
        z-index: 1;
    }

    .floating-bg-1 {
        top: 10%;
        left: 5%;
        width: 100px;
        height: 100px;
        background: radial-gradient(circle, rgba(102, 126, 234, 0.1), transparent);
        border-radius: 50%;
        animation: floatBg1 12s ease-in-out infinite;
    }

    .floating-bg-2 {
        top: 60%;
        right: 8%;
        width: 80px;
        height: 80px;
        background: radial-gradient(circle, rgba(118, 75, 162, 0.1), transparent);
        border-radius: 50%;
        animation: floatBg2 15s ease-in-out infinite;
    }

    .floating-bg-3 {
        bottom: 20%;
        left: 10%;
        width: 120px;
        height: 120px;
        background: radial-gradient(circle, rgba(102, 126, 234, 0.08), transparent);
        border-radius: 50%;
        animation: floatBg3 18s ease-in-out infinite;
    }

    @keyframes floatBg1 {
        0%, 100% { transform: translate(0, 0) scale(1); }
        33% { transform: translate(30px, -20px) scale(1.1); }
        66% { transform: translate(-20px, 30px) scale(0.9); }
    }

    @keyframes floatBg2 {
        0%, 100% { transform: translate(0, 0) scale(1); }
        50% { transform: translate(-25px, -35px) scale(1.2); }
    }

    @keyframes floatBg3 {
        0%, 100% { transform: translate(0, 0) scale(1); }
        25% { transform: translate(40px, -10px) scale(1.05); }
        75% { transform: translate(-30px, -25px) scale(0.95); }
    }

    /* Responsive Design */
    @media (max-width: 768px) {
        .nav-links {
            display: none;
        }

        .mobile-menu-btn {
            display: block;
        }

        .nav-cta {
            display: none;
        }

        .hero-container {
            grid-template-columns: 1fr;
            gap: 40px;
            text-align: center;
        }

        .earth-container {
            width: 350px;
            height: 350px;
            margin: 0 auto;
        }

        .features-grid {
            grid-template-columns: 1fr;
            gap: 30px;
        }

        .programs-grid {
            grid-template-columns: 1fr;
            gap: 25px;
        }

        .stats-grid {
            grid-template-columns: repeat(2, 1fr);
            gap: 30px;
        }

        .hero-content h1 {
            font-size: 36px;
            line-height: 1.2;
        }

        .section-title h2 {
            font-size: 32px;
        }

        .feature-card, .program-card {
            padding: 30px 20px;
        }

        .hero {
            padding: 80px 16px 0;
        }

        .features, .programs, .stats {
            padding: 80px 16px;
        }

        .nav-container {
            padding: 0 16px;
        }
    }

    @media (max-width: 480px) {
        .earth-container {
            width: 280px;
            height: 280px;
        }

        .stats-grid {
            grid-template-columns: 1fr;
            gap: 20px;
        }

        .hero-buttons {
            flex-direction: column;
            align-items: center;
            gap: 16px;
        }

        .btn-primary, .btn-secondary {
            width: 100%;
            max-width: 280px;
            text-align: center;
        }

        .hero-content h1 {
            font-size: 28px;
        }

        .hero-content p {
            font-size: 16px;
        }

        .section-title h2 {
            font-size: 28px;
        }

        .section-title p {
            font-size: 16px;
        }

        .feature-card, .program-card {
            padding: 24px 16px;
        }

        .stat-number {
            font-size: 36px;
        }

        .stat-label {
            font-size: 16px;
        }

        .edu-icon {
            width: 30px;
            height: 30px;
            font-size: 14px;
        }

        .logo {
            font-size: 20px;
        }

        .logo-icon {
            width: 32px;
            height: 32px;
            font-size: 16px;
        }
    }

    @media (max-width: 360px) {
        .earth-container {
            width: 250px;
            height: 250px;
        }

        .hero-content h1 {
            font-size: 24px;
        }

        .section-title h2 {
            font-size: 24px;
        }

        .features-grid, .programs-grid {
            gap: 20px;
        }
    }

    /* Smooth scrolling */
    html {
        scroll-behavior: smooth;
    }
</style>
@endpush

@section('content')
<!-- Floating Background Elements -->
<div class="floating-bg floating-bg-1"></div>
<div class="floating-bg floating-bg-2"></div>
<div class="floating-bg floating-bg-3"></div>

<!-- Custom Navigation -->
<nav class="custom-navbar" id="navbar">
    <div class="nav-container">
        <a href="{{ route('home') }}" class="logo">
            <div class="logo-icon">🎓</div>
            <span>Akademi Juara</span>
        </a>
        <ul class="nav-links">
            <li><a href="#tentang">Tentang</a></li>
            <li><a href="#program">Program</a></li>
            <li><a href="#prestasi">Prestasi</a></li>
            <li><a href="#testimoni">Testimoni</a></li>
            <li><a href="#kontak">Kontak</a></li>
        </ul>
        <a href="#daftar" class="nav-cta">Daftar Sekarang</a>
        <button class="mobile-menu-btn" id="mobileMenuBtn">☰</button>
    </div>
</nav>

<!-- Mobile Menu -->
<div class="mobile-menu" id="mobileMenu">
    <button class="mobile-close" id="mobileClose">×</button>
    <ul>
        <li><a href="#tentang">Tentang</a></li>
        <li><a href="#program">Program</a></li>
        <li><a href="#prestasi">Prestasi</a></li>
        <li><a href="#testimoni">Testimoni</a></li>
        <li><a href="#kontak">Kontak</a></li>
    </ul>
    <a href="#daftar" class="btn-primary">Daftar Sekarang</a>
</div>

<!-- Hero Section -->
<section class="hero">
    <div class="hero-container">
        <div class="hero-content">
            <h1>Wujudkan Mimpi Pendidikanmu Bersama Akademi Juara</h1>
            <p>Platform pembelajaran terdepan yang menghadirkan pendidikan berkualitas tinggi dengan teknologi inovatif dan mentor berpengalaman untuk masa depan yang gemilang.</p>
            <div class="hero-buttons">
                <a href="#program" class="btn-primary">Jelajahi Program</a>
                <a href="#tentang" class="btn-secondary">Pelajari Lebih Lanjut</a>
            </div>
        </div>
        
        <div class="earth-container">
            <div class="earth-glow"></div>
            <div class="earth">
                <div class="continents"></div>
            </div>
            <div class="education-icons">
                <div class="edu-icon">📚</div>
                <div class="edu-icon">🧬</div>
                <div class="edu-icon">💻</div>
                <div class="edu-icon">🎨</div>
            </div>
        </div>
    </div>
</section>

<!-- Features Section -->
<section class="features" id="tentang">
    <div class="container">
        <div class="section-title">
            <h2>Mengapa Memilih Akademi Juara?</h2>
            <p>Kami menyediakan pengalaman belajar yang komprehensif dengan pendekatan modern dan personal untuk setiap siswa</p>
        </div>
        
        <div class="features-grid">
            <div class="feature-card">
                <div class="feature-icon">🎯</div>
                <h3>Pembelajaran Terarah</h3>
                <p>Kurikulum yang dirancang khusus sesuai kebutuhan industri dan perkembangan teknologi terkini untuk memastikan relevansi pembelajaran.</p>
            </div>
            
            <div class="feature-card">
                <div class="feature-icon">👨‍🏫</div>
                <h3>Mentor Berpengalaman</h3>
                <p>Tim pengajar profesional dengan pengalaman puluhan tahun di bidangnya masing-masing, siap membimbing setiap langkah perjalanan belajar Anda.</p>
            </div>
            
            <div class="feature-card">
                <div class="feature-icon">💡</div>
                <h3>Metode Inovatif</h3>
                <p>Kombinasi pembelajaran online dan offline dengan teknologi AR/VR, simulasi real-time, dan project-based learning yang engaging.</p>
            </div>
            
            <div class="feature-card">
                <div class="feature-icon">🌐</div>
                <h3>Jaringan Global</h3>
                <p>Akses ke komunitas pembelajar internasional, partnership dengan universitas ternama, dan peluang magang di perusahaan multinasional.</p>
            </div>
            
            <div class="feature-card">
                <div class="feature-icon">📊</div>
                <h3>Tracking Progress</h3>
                <p>Sistem monitoring pembelajaran real-time dengan AI analytics untuk membantu mengoptimalkan proses belajar setiap individu.</p>
            </div>
            
            <div class="feature-card">
                <div class="feature-icon">🏆</div>
                <h3>Sertifikasi Resmi</h3>
                <p>Sertifikat yang diakui industri dan institusi pendidikan nasional maupun internasional untuk mendukung karir profesional Anda.</p>
            </div>
        </div>
    </div>
</section>

<!-- Programs Section -->
<section class="programs" id="program">
    <div class="container">
        <div class="section-title">
            <h2>Program Unggulan Kami</h2>
            <p>Pilihan program pembelajaran yang disesuaikan dengan passion dan tujuan karir Anda</p>
        </div>
        
        <div class="programs-grid">
            <div class="program-card">
                <div class="program-badge">Most Popular</div>
                <h3>Web Development Mastery</h3>
                <p>Program komprehensif untuk menjadi full-stack developer profesional dengan teknologi terkini.</p>
                <ul class="program-features">
                    <li>HTML5, CSS3, JavaScript ES6+</li>
                    <li>React.js & Node.js</li>
                    <li>Database Management</li>
                    <li>Cloud Deployment</li>
                    <li>Project Portfolio</li>
                </ul>
            </div>
            
            <div class="program-card">
                <div class="program-badge">High Demand</div>
                <h3>Data Science & AI</h3>
                <p>Kuasai analisis data dan kecerdasan buatan untuk masa depan yang berbasis data.</p>
                <ul class="program-features">
                    <li>Python & R Programming</li>
                    <li>Machine Learning</li>
                    <li>Deep Learning & Neural Networks</li>
                    <li>Data Visualization</li>
                    <li>Real Case Studies</li>
                </ul>
            </div>
            
            <div class="program-card">
                <div class="program-badge">Creative</div>
                <h3>Digital Marketing</h3>
                <p>Strategi pemasaran digital terdepan untuk membangun brand dan meningkatkan konversi.</p>
                <ul class="program-features">
                    <li>SEO & SEM Optimization</li>
                    <li>Social Media Strategy</li>
                    <li>Content Marketing</li>
                    <li>Analytics & Insights</li>
                    <li>Campaign Management</li>
                </ul>
            </div>
            
            <div class="program-card">
                <div class="program-badge">Future Ready</div>
                <h3>Mobile App Development</h3>
                <p>Bangun aplikasi mobile native dan cross-platform untuk iOS dan Android.</p>
                <ul class="program-features">
                    <li>React Native & Flutter</li>
                    <li>Native iOS & Android</li>
                    <li>UI/UX Design Principles</li>
                    <li>App Store Optimization</li>
                    <li>Backend Integration</li>
                </ul>
            </div>
            
            <div class="program-card">
                <div class="program-badge">Trending</div>
                <h3>Cybersecurity</h3>
                <p>Lindungi sistem digital dan data dengan keahlian cybersecurity profesional.</p>
                <ul class="program-features">
                    <li>Network Security</li>
                    <li>Ethical Hacking</li>
                    <li>Risk Assessment</li>
                    <li>Incident Response</li>
                    <li>Security Compliance</li>
                </ul>
            </div>
            
            <div class="program-card">
                <div class="program-badge">Essential</div>
                <h3>UI/UX Design</h3>
                <p>Desain pengalaman pengguna yang intuitive dan interface yang memukau.</p>
                <ul class="program-features">
                    <li>Design Thinking Process</li>
                    <li>Figma & Adobe Creative Suite</li>
                    <li>User Research & Testing</li>
                    <li>Prototyping & Wireframing</li>
                    <li>Design Systems</li>
                </ul>
            </div>
        </div>
    </div>
</section>

<!-- Stats Section -->
<section class="stats" id="prestasi">
    <div class="container">
        <div class="section-title">
            <h2>Pencapaian yang Membanggakan</h2>
            <p>Angka-angka yang menunjukkan komitmen kami dalam memberikan pendidikan terbaik</p>
        </div>
        
        <div class="stats-grid">
            <div class="stat-card">
                <span class="stat-number" data-target="15000">0</span>
                <div class="stat-label">Alumni Sukses</div>
            </div>
            
            <div class="stat-card">
                <span class="stat-number" data-target="98">0</span>
                <div class="stat-label">% Tingkat Kepuasan</div>
            </div>
            
            <div class="stat-card">
                <span class="stat-number" data-target="500">0</span>
                <div class="stat-label">Partner Industri</div>
            </div>
            
            <div class="stat-card">
                <span class="stat-number" data-target="50">0</span>
                <div class="stat-label">Kota di Indonesia</div>
            </div>
        </div>
    </div>
</section>
@endsection

@push('scripts')
<script>
    // Navbar scroll effect
    window.addEventListener('scroll', function() {
        const navbar = document.getElementById('navbar');
        if (window.scrollY > 100) {
            navbar.classList.add('scrolled');
        } else {
            navbar.classList.remove('scrolled');
        }
    });

    // Mobile menu functionality
    const mobileMenuBtn = document.getElementById('mobileMenuBtn');
    const mobileMenu = document.getElementById('mobileMenu');
    const mobileClose = document.getElementById('mobileClose');

    mobileMenuBtn.addEventListener('click', function() {
        mobileMenu.classList.add('active');
        document.body.style.overflow = 'hidden';
    });

    mobileClose.addEventListener('click', function() {
        mobileMenu.classList.remove('active');
        document.body.style.overflow = '';
    });

    // Close mobile menu when clicking on links
    document.querySelectorAll('.mobile-menu a').forEach(link => {
        link.addEventListener('click', function() {
            mobileMenu.classList.remove('active');
            document.body.style.overflow = '';
        });
    });

    // Smooth scrolling for navigation links
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function (e) {
            e.preventDefault();
            const target = document.querySelector(this.getAttribute('href'));
            if (target) {
                target.scrollIntoView({
                    behavior: 'smooth',
                    block: 'start'
                });
            }
        });
    });

    // Animated counter for stats
    function animateCounter(element, target, duration = 2000) {
        let start = 0;
        const increment = target / (duration / 16);
        
        function updateCounter() {
            start += increment;
            if (start < target) {
                element.textContent = Math.floor(start);
                requestAnimationFrame(updateCounter);
            } else {
                element.textContent = target;
            }
        }
        
        updateCounter();
    }

    // Intersection Observer for animations
    const observerOptions = {
        threshold: 0.2,
        rootMargin: '0px 0px -50px 0px'
    };

    const observer = new IntersectionObserver(function(entries) {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                // Animate stats counters
                if (entry.target.classList.contains('stats')) {
                    const statNumbers = entry.target.querySelectorAll('.stat-number');
                    statNumbers.forEach(stat => {
                        const target = parseInt(stat.getAttribute('data-target'));
                        animateCounter(stat, target);
                    });
                }
                
                // Fade in animations
                entry.target.style.opacity = '1';
                entry.target.style.transform = 'translateY(0)';
                
                // Unobserve after animation
                observer.unobserve(entry.target);
            }
        });
    }, observerOptions);

    // Apply animations to elements
    document.addEventListener('DOMContentLoaded', function() {
        const animatedElements = document.querySelectorAll('.feature-card, .program-card, .stats, .section-title');
        animatedElements.forEach(el => {
            el.style.opacity = '0';
            el.style.transform = 'translateY(30px)';
            el.style.transition = 'opacity 0.8s ease, transform 0.8s ease';
            observer.observe(el);
        });
    });

    // Enhanced hover effects for cards
    document.querySelectorAll('.feature-card, .program-card').forEach(card => {
        card.addEventListener('mouseenter', function() {
            this.style.transform = 'translateY(-10px) scale(1.02)';
        });
        
        card.addEventListener('mouseleave', function() {
            this.style.transform = 'translateY(0) scale(1)';
        });
    });

    // Earth rotation speed control on hover
    const earth = document.querySelector('.earth');
    if (earth) {
        earth.addEventListener('mouseenter', function() {
            this.style.animationDuration = '10s';
        });
        
        earth.addEventListener('mouseleave', function() {
            this.style.animationDuration = '20s';
        });
    }

    // Parallax effect for earth container
    window.addEventListener('scroll', function() {
        const scrolled = window.pageYOffset;
        const earthContainer = document.querySelector('.earth-container');
        if (earthContainer) {
            const rate = scrolled * 0.1;
            earthContainer.style.transform = `translateY(${rate}px)`;
        }
    });

    // Dynamic education icons animation
    function createFloatingElements() {
        const eduIcons = document.querySelectorAll('.edu-icon');
        eduIcons.forEach((icon, index) => {
            icon.addEventListener('mouseenter', function() {
                this.style.transform = 'scale(1.3) translateY(-10px)';
                this.style.boxShadow = '0 10px 30px rgba(102, 126, 234, 0.5)';
            });
            
            icon.addEventListener('mouseleave', function() {
                this.style.transform = 'scale(1) translateY(0px)';
                this.style.boxShadow = '0 5px 20px rgba(102, 126, 234, 0.3)';
            });
        });
    }

    document.addEventListener('DOMContentLoaded', createFloatingElements);
</script>
@endpush