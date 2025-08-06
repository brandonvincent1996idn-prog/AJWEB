@extends('layouts.app')

@push('styles')
<style>
    * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
    }

    body {
        background: #0a0a0a;
        color: #ffffff;
        font-family: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif;
        overflow-x: hidden;
    }

    /* Black Hole Animation */
    .black-hole-container {
        position: absolute;
        top: 50%;
        left: 50%;
        transform: translate(-50%, -50%);
        width: 600px;
        height: 600px;
        z-index: 1;
    }

    .black-hole {
        position: absolute;
        width: 100%;
        height: 100%;
        border-radius: 50%;
        background: radial-gradient(
            circle at center,
            transparent 20%,
            rgba(139, 69, 255, 0.1) 30%,
            rgba(236, 72, 153, 0.2) 50%,
            rgba(139, 69, 255, 0.3) 70%,
            rgba(236, 72, 153, 0.1) 90%,
            transparent
        );
        animation: blackHoleRotate 20s linear infinite;
    }

    .black-hole::before {
        content: '';
        position: absolute;
        top: 50%;
        left: 50%;
        transform: translate(-50%, -50%);
        width: 120px;
        height: 120px;
        background: #000;
        border-radius: 50%;
        box-shadow: 
            0 0 50px rgba(139, 69, 255, 0.5),
            0 0 100px rgba(236, 72, 153, 0.3),
            inset 0 0 50px rgba(0, 0, 0, 0.8);
    }

    .black-hole::after {
        content: '';
        position: absolute;
        top: 50%;
        left: 50%;
        transform: translate(-50%, -50%);
        width: 400px;
        height: 400px;
        border: 2px solid;
        border-image: linear-gradient(45deg, rgba(139, 69, 255, 0.6), rgba(236, 72, 153, 0.6)) 1;
        border-radius: 50%;
        animation: blackHolePulse 3s ease-in-out infinite alternate;
    }

    @keyframes blackHoleRotate {
        from { transform: rotate(0deg); }
        to { transform: rotate(360deg); }
    }

    @keyframes blackHolePulse {
        from { 
            transform: translate(-50%, -50%) scale(1);
            opacity: 0.6;
        }
        to { 
            transform: translate(-50%, -50%) scale(1.1);
            opacity: 0.8;
        }
    }

    /* Particles */
    .particles {
        position: absolute;
        width: 100%;
        height: 100%;
        top: 0;
        left: 0;
        pointer-events: none;
    }

    .particle {
        position: absolute;
        width: 2px;
        height: 2px;
        background: rgba(139, 69, 255, 0.8);
        border-radius: 50%;
        animation: float 6s ease-in-out infinite;
    }

    @keyframes float {
        0%, 100% { transform: translateY(0px); }
        50% { transform: translateY(-20px); }
    }

    /* Navigation */
    .navbar {
        position: fixed;
        top: 0;
        width: 100%;
        z-index: 1000;
        padding: 20px 0;
        background: rgba(10, 10, 10, 0.9);
        backdrop-filter: blur(10px);
        border-bottom: 1px solid rgba(255, 255, 255, 0.1);
        transition: all 0.3s ease;
    }

    .navbar.scrolled {
        padding: 15px 0;
        background: rgba(10, 10, 10, 0.95);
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
        font-size: 24px;
        font-weight: 700;
        color: #ffffff;
        text-decoration: none;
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
        transition: color 0.3s ease;
    }

    .nav-links a:hover {
        color: #8b45ff;
    }

    .nav-buttons {
        display: flex;
        gap: 16px;
        align-items: center;
    }

    .btn-login {
        color: rgba(255, 255, 255, 0.8);
        text-decoration: none;
        font-weight: 500;
        transition: color 0.3s ease;
    }

    .btn-login:hover {
        color: #ffffff;
    }

    .btn-primary {
        background: linear-gradient(135deg, #8b45ff, #ec4899);
        color: #ffffff;
        padding: 12px 24px;
        border-radius: 8px;
        text-decoration: none;
        font-weight: 600;
        transition: all 0.3s ease;
        border: none;
        cursor: pointer;
    }

    .btn-primary:hover {
        transform: translateY(-2px);
        box-shadow: 0 10px 25px rgba(139, 69, 255, 0.3);
    }

    /* Hero Section */
    .hero {
        min-height: 100vh;
        display: flex;
        align-items: center;
        justify-content: center;
        position: relative;
        text-align: center;
        padding: 100px 24px 0;
    }

    .hero-content {
        max-width: 800px;
        z-index: 10;
        position: relative;
    }

    .hero h1 {
        font-size: clamp(48px, 8vw, 96px);
        font-weight: 800;
        margin-bottom: 24px;
        background: linear-gradient(135deg, #ffffff, #8b45ff, #ec4899);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
        line-height: 1.1;
    }

    .hero p {
        font-size: 24px;
        color: rgba(255, 255, 255, 0.8);
        margin-bottom: 48px;
        line-height: 1.4;
    }

    .hero-buttons {
        display: flex;
        gap: 24px;
        justify-content: center;
        flex-wrap: wrap;
    }

    .btn-secondary {
        background: rgba(255, 255, 255, 0.1);
        color: #ffffff;
        padding: 16px 32px;
        border-radius: 8px;
        text-decoration: none;
        font-weight: 600;
        border: 1px solid rgba(255, 255, 255, 0.2);
        transition: all 0.3s ease;
        backdrop-filter: blur(10px);
    }

    .btn-secondary:hover {
        background: rgba(255, 255, 255, 0.2);
        transform: translateY(-2px);
    }

    /* Features Section */
    .features {
        padding: 120px 24px;
        background: linear-gradient(180deg, #0a0a0a 0%, #1a1a1a 100%);
    }

    .container {
        max-width: 1200px;
        margin: 0 auto;
    }

    .section-title {
        text-align: center;
        margin-bottom: 80px;
    }

    .section-title h2 {
        font-size: 48px;
        font-weight: 700;
        margin-bottom: 16px;
        background: linear-gradient(135deg, #ffffff, #8b45ff);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
    }

    .section-title p {
        font-size: 20px;
        color: rgba(255, 255, 255, 0.7);
    }

    .features-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(350px, 1fr));
        gap: 32px;
    }

    .feature-card {
        background: rgba(255, 255, 255, 0.05);
        border: 1px solid rgba(255, 255, 255, 0.1);
        border-radius: 16px;
        padding: 32px;
        transition: all 0.3s ease;
        backdrop-filter: blur(10px);
    }

    .feature-card:hover {
        transform: translateY(-8px);
        border-color: rgba(139, 69, 255, 0.5);
        box-shadow: 0 20px 40px rgba(139, 69, 255, 0.1);
    }

    .feature-icon {
        width: 64px;
        height: 64px;
        background: linear-gradient(135deg, #8b45ff, #ec4899);
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        margin-bottom: 24px;
        font-size: 24px;
    }

    .feature-card h3 {
        font-size: 24px;
        font-weight: 600;
        margin-bottom: 16px;
        color: #ffffff;
    }

    .feature-card p {
        color: rgba(255, 255, 255, 0.7);
        line-height: 1.6;
    }

    /* AI Section */
    .ai-section {
        padding: 120px 24px;
        background: #0a0a0a;
        position: relative;
        overflow: hidden;
    }

    .ai-content {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 80px;
        align-items: center;
        max-width: 1200px;
        margin: 0 auto;
    }

    .ai-text h2 {
        font-size: 48px;
        font-weight: 700;
        margin-bottom: 24px;
        background: linear-gradient(135deg, #ffffff, #8b45ff, #ec4899);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
    }

    .ai-text p {
        font-size: 18px;
        color: rgba(255, 255, 255, 0.7);
        line-height: 1.6;
        margin-bottom: 32px;
    }

    .ai-demo {
        background: rgba(255, 255, 255, 0.05);
        border-radius: 16px;
        padding: 32px;
        border: 1px solid rgba(255, 255, 255, 0.1);
        position: relative;
        overflow: hidden;
    }

    .ai-demo::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 2px;
        background: linear-gradient(90deg, #8b45ff, #ec4899);
    }

    .chat-interface {
        margin-bottom: 24px;
    }

    .chat-message {
        background: rgba(255, 255, 255, 0.1);
        border-radius: 12px;
        padding: 16px;
        margin-bottom: 12px;
        position: relative;
    }

    .chat-message.ai {
        background: linear-gradient(135deg, rgba(139, 69, 255, 0.2), rgba(236, 72, 153, 0.2));
        border: 1px solid rgba(139, 69, 255, 0.3);
    }

    .typing-indicator {
        display: flex;
        gap: 4px;
        align-items: center;
    }

    .typing-dot {
        width: 8px;
        height: 8px;
        background: #8b45ff;
        border-radius: 50%;
        animation: typing 1.4s ease-in-out infinite;
    }

    .typing-dot:nth-child(2) { animation-delay: 0.2s; }
    .typing-dot:nth-child(3) { animation-delay: 0.4s; }

    @keyframes typing {
        0%, 60%, 100% { transform: scale(1); opacity: 0.5; }
        30% { transform: scale(1.2); opacity: 1; }
    }

    /* Footer */
    .footer {
        background: #000000;
        padding: 80px 24px 40px;
        border-top: 1px solid rgba(255, 255, 255, 0.1);
    }

    .footer-content {
        max-width: 1200px;
        margin: 0 auto;
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
        gap: 48px;
        margin-bottom: 48px;
    }

    .footer-section h4 {
        font-size: 18px;
        font-weight: 600;
        margin-bottom: 24px;
        color: #ffffff;
    }

    .footer-section ul {
        list-style: none;
    }

    .footer-section ul li {
        margin-bottom: 12px;
    }

    .footer-section ul li a {
        color: rgba(255, 255, 255, 0.7);
        text-decoration: none;
        transition: color 0.3s ease;
    }

    .footer-section ul li a:hover {
        color: #8b45ff;
    }

    .footer-bottom {
        max-width: 1200px;
        margin: 0 auto;
        padding-top: 32px;
        border-top: 1px solid rgba(255, 255, 255, 0.1);
        text-align: center;
        color: rgba(255, 255, 255, 0.5);
    }

    /* Responsive */
    @media (max-width: 768px) {
        .nav-links {
            display: none;
        }

        .hero h1 {
            font-size: 48px;
        }

        .hero p {
            font-size: 18px;
        }

        .hero-buttons {
            flex-direction: column;
            align-items: center;
        }

        .btn-primary, .btn-secondary {
            width: 100%;
            max-width: 300px;
            text-align: center;
        }

        .features-grid {
            grid-template-columns: 1fr;
        }

        .ai-content {
            grid-template-columns: 1fr;
            gap: 48px;
        }

        .black-hole-container {
            width: 300px;
            height: 300px;
        }

        .security-grid {
            grid-template-columns: 1fr;
        }

        .testimonials-grid {
            grid-template-columns: 1fr;
        }

        .section-title h2 {
            font-size: 36px;
        }

        .ai-text h2 {
            font-size: 36px;
        }

        .hero {
            padding: 80px 24px 0;
        }

        .features, .ai-section, .security-section, .testimonials, .pricing-section {
            padding: 80px 24px;
        }
    }

    @media (max-width: 480px) {
        .hero h1 {
            font-size: 36px;
        }

        .black-hole-container {
            width: 250px;
            height: 250px;
        }

        .feature-card, .security-card, .testimonial-card {
            padding: 24px;
        }

        .nav-buttons {
            flex-direction: column;
            gap: 8px;
        }

        .nav-container {
            padding: 0 16px;
        }
    }

    /* Smooth scrolling */
    html {
        scroll-behavior: smooth;
    }

    /* Hide default navbar from layout */
    body > nav {
        display: none !important;
    }

    /* Custom navbar overrides layout navbar */
    nav.navbar {
        display: block !important;
    }

    /* Security section */
    .security-section {
        padding: 120px 24px;
        background: linear-gradient(135deg, #1a1a1a 0%, #0a0a0a 100%);
        position: relative;
    }

    .security-content {
        max-width: 1200px;
        margin: 0 auto;
        text-align: center;
    }

    .security-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
        gap: 48px;
        margin-top: 80px;
    }

    .security-card {
        background: rgba(255, 255, 255, 0.02);
        border: 1px solid rgba(255, 255, 255, 0.1);
        border-radius: 16px;
        padding: 48px 32px;
        text-align: center;
        transition: all 0.3s ease;
        position: relative;
        overflow: hidden;
    }

    .security-card::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 1px;
        background: linear-gradient(90deg, transparent, #8b45ff, transparent);
        opacity: 0;
        transition: opacity 0.3s ease;
    }

    .security-card:hover::before {
        opacity: 1;
    }

    .security-card:hover {
        border-color: rgba(139, 69, 255, 0.3);
        transform: translateY(-8px);
        background: rgba(139, 69, 255, 0.05);
    }

    .security-icon {
        width: 80px;
        height: 80px;
        margin: 0 auto 24px;
        background: linear-gradient(135deg, #8b45ff, #ec4899);
        border-radius: 16px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 32px;
    }

    /* Testimonials section */
    .testimonials {
        padding: 120px 24px;
        background: #0a0a0a;
    }

    .testimonials-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(350px, 1fr));
        gap: 32px;
        max-width: 1200px;
        margin: 80px auto 0;
    }

    .testimonial-card {
        background: rgba(255, 255, 255, 0.03);
        border: 1px solid rgba(255, 255, 255, 0.1);
        border-radius: 16px;
        padding: 32px;
        transition: all 0.3s ease;
    }

    .testimonial-card:hover {
        border-color: rgba(139, 69, 255, 0.3);
        transform: translateY(-4px);
    }

    .testimonial-text {
        font-size: 16px;
        color: rgba(255, 255, 255, 0.8);
        line-height: 1.6;
        margin-bottom: 24px;
        font-style: italic;
    }

    .testimonial-author {
        display: flex;
        align-items: center;
        gap: 16px;
    }

    .author-avatar {
        width: 48px;
        height: 48px;
        background: linear-gradient(135deg, #8b45ff, #ec4899);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-weight: 600;
    }

    .author-info h4 {
        color: #ffffff;
        font-size: 16px;
        margin-bottom: 4px;
    }

    .author-info p {
        color: rgba(255, 255, 255, 0.6);
        font-size: 14px;
    }

    /* Pricing section */
    .pricing-section {
        padding: 120px 24px;
        background: linear-gradient(180deg, #0a0a0a 0%, #1a1a1a 100%);
    }

    .pricing-card {
        max-width: 400px;
        margin: 80px auto 0;
        background: rgba(255, 255, 255, 0.05);
        border: 2px solid rgba(139, 69, 255, 0.3);
        border-radius: 20px;
        padding: 48px;
        text-align: center;
        position: relative;
        overflow: hidden;
    }

    .pricing-card::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 4px;
        background: linear-gradient(90deg, #8b45ff, #ec4899);
    }

    .pricing-badge {
        background: linear-gradient(135deg, #8b45ff, #ec4899);
        color: white;
        padding: 8px 16px;
        border-radius: 20px;
        font-size: 14px;
        font-weight: 600;
        margin-bottom: 24px;
        display: inline-block;
    }

    .pricing-amount {
        font-size: 48px;
        font-weight: 800;
        color: #ffffff;
        margin-bottom: 8px;
    }

    .pricing-period {
        color: rgba(255, 255, 255, 0.7);
        margin-bottom: 32px;
    }

    .pricing-features {
        list-style: none;
        margin-bottom: 32px;
        text-align: left;
    }

    .pricing-features li {
        padding: 12px 0;
        color: rgba(255, 255, 255, 0.8);
        position: relative;
        padding-left: 32px;
    }

    .pricing-features li::before {
        content: '✓';
        position: absolute;
        left: 0;
        color: #8b45ff;
        font-weight: bold;
    }

    /* Enhanced animations */
    @keyframes float-gentle {
        0%, 100% { transform: translateY(0px) rotate(0deg); }
        50% { transform: translateY(-10px) rotate(5deg); }
    }

    .floating-element {
        animation: float-gentle 6s ease-in-out infinite;
    }
</style>
@endpush

@section('content')
<!-- Custom Navigation -->
<nav class="navbar" id="navbar">
    <div class="nav-container">
        <a href="#" class="logo">Reflect</a>
        <ul class="nav-links">
            <li><a href="#product">Product</a></li>
            <li><a href="#pricing">Pricing</a></li>
            <li><a href="#company">Company</a></li>
            <li><a href="#blog">Blog</a></li>
            <li><a href="#changelog">Changelog</a></li>
        </ul>
        <div class="nav-buttons">
            <a href="#" class="btn-login">Login</a>
            <a href="#" class="btn-primary">Start free trial</a>
        </div>
    </div>
</nav>

<!-- Hero Section -->
<section class="hero">
    <div class="black-hole-container">
        <div class="black-hole"></div>
        <div class="particles">
            <!-- Particles will be generated by JavaScript -->
        </div>
    </div>
    
    <div class="hero-content">
        <h1>Think better<br>with Reflect</h1>
        <p>Never miss a note, idea or connection.</p>
        <div class="hero-buttons">
            <a href="#" class="btn-primary">Start your 14-day trial</a>
            <a href="#" class="btn-secondary">Watch demo</a>
        </div>
    </div>
</section>

<!-- Features Section -->
<section class="features" id="product">
    <div class="container">
        <div class="section-title">
            <h2>Built for speed</h2>
            <p>Everything you need to think better and organize your thoughts</p>
        </div>
        
        <div class="features-grid">
            <div class="feature-card">
                <div class="feature-icon">⚡</div>
                <h3>Built for speed</h3>
                <p>Instantly sync your notes across devices</p>
            </div>
            
            <div class="feature-card">
                <div class="feature-icon">🔗</div>
                <h3>Networked notes</h3>
                <p>Form a graph of ideas with backlinked notes</p>
            </div>
            
            <div class="feature-card">
                <div class="feature-icon">📱</div>
                <h3>iOS app</h3>
                <p>Capture ideas on the go, online or offline</p>
            </div>
            
            <div class="feature-card">
                <div class="feature-icon">🔒</div>
                <h3>End-to-end encryption</h3>
                <p>Only you can access your notes</p>
            </div>
            
            <div class="feature-card">
                <div class="feature-icon">📅</div>
                <h3>Calendar integration</h3>
                <p>Keep track of meetings and agendas</p>
            </div>
            
            <div class="feature-card">
                <div class="feature-icon">🔍</div>
                <h3>Frictionless search</h3>
                <p>Easily recall and index past notes and ideas</p>
            </div>
        </div>
    </div>
</section>

<!-- AI Section -->
<section class="ai-section">
    <div class="ai-content">
        <div class="ai-text">
            <h2>Notes with an<br>AI assistant</h2>
            <p>Reflect uses GPT-4 and Whisper from OpenAI to improve your writing, organize your thoughts, and act as your intellectual thought partner.</p>
            <a href="#" class="btn-primary">Learn more about AI</a>
        </div>
        
        <div class="ai-demo">
            <div class="chat-interface">
                <div class="chat-message">
                    <strong>You:</strong> Help me organize my thoughts about the project
                </div>
                <div class="chat-message ai">
                    <strong>AI:</strong> I'd be happy to help you organize your project thoughts. Let me suggest a structure based on your notes...
                    <div class="typing-indicator" style="margin-top: 12px;">
                        <div class="typing-dot"></div>
                        <div class="typing-dot"></div>
                        <div class="typing-dot"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Security Section -->
<section class="security-section">
    <div class="security-content">
        <div class="section-title">
            <h2>Hardened security</h2>
            <p>The contents of your notes are end-to-end encrypted. No one else can read them (not even us).</p>
        </div>
        
        <div class="security-grid">
            <div class="security-card floating-element">
                <div class="security-icon">🔐</div>
                <h3>End-to-end encryption</h3>
                <p>Your notes are encrypted before they leave your device. Only you have the key to decrypt them.</p>
            </div>
            
            <div class="security-card floating-element" style="animation-delay: 0.5s;">
                <div class="security-icon">🛡️</div>
                <h3>Zero-knowledge architecture</h3>
                <p>We can't read your notes even if we wanted to. Your privacy is built into our infrastructure.</p>
            </div>
            
            <div class="security-card floating-element" style="animation-delay: 1s;">
                <div class="security-icon">🔒</div>
                <h3>Secure but open</h3>
                <p>End-to-end encryption keeps your notes secure. Our export and API keeps your notes accessible.</p>
            </div>
        </div>
    </div>
</section>

<!-- Testimonials Section -->
<section class="testimonials">
    <div class="container">
        <div class="section-title">
            <h2>Loved by thinkers</h2>
            <p>Here's what people are saying about us</p>
        </div>
        
        <div class="testimonials-grid">
            <div class="testimonial-card">
                <div class="testimonial-text">
                    "Really, really liking @reflectnotes so far. It's just the right amount of simple/fast for a personal note taking app and does most of the hard work of organizing in the background."
                </div>
                <div class="testimonial-author">
                    <div class="author-avatar">SR</div>
                    <div class="author-info">
                        <h4>Sean Rose</h4>
                        <p>@seanrose</p>
                    </div>
                </div>
            </div>
            
            <div class="testimonial-card">
                <div class="testimonial-text">
                    "Don't take it from me: @reflectnotes is magic."
                </div>
                <div class="testimonial-author">
                    <div class="author-avatar">RD</div>
                    <div class="author-info">
                        <h4>Ryan Delk</h4>
                        <p>@delk</p>
                    </div>
                </div>
            </div>
            
            <div class="testimonial-card">
                <div class="testimonial-text">
                    "Playing around with @reflectnotes. I'm back logging key thoughts, details and soundbites from episodes, books, meetings, articles, etc from the past week. So far, it's a knowledge worker's dream come true."
                </div>
                <div class="testimonial-author">
                    <div class="author-avatar">DG</div>
                    <div class="author-info">
                        <h4>Demetria Giles</h4>
                        <p>@drosewritings</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Pricing Section -->
<section class="pricing-section" id="pricing">
    <div class="container">
        <div class="section-title">
            <h2>We like keeping things simple</h2>
            <p>One plan, one price</p>
        </div>
        
        <div class="pricing-card">
            <div class="pricing-badge">Most Popular</div>
            <div class="pricing-amount">$10</div>
            <div class="pricing-period">/month (billed annually)</div>
            
            <ul class="pricing-features">
                <li>Networked note-taking</li>
                <li>Chrome and Safari web clipper</li>
                <li>Kindle offline sync</li>
                <li>End to end encryption</li>
                <li>Kindle highlights sync</li>
                <li>iOS app</li>
            </ul>
            
            <a href="#" class="btn-primary" style="width: 100%; text-align: center; display: block;">Start your 14-day trial</a>
        </div>
    </div>
</section>

<!-- Footer -->
<footer class="footer">
    <div class="footer-content">
        <div class="footer-section">
            <h4>Product</h4>
            <ul>
                <li><a href="#">Features</a></li>
                <li><a href="#">Integrations</a></li>
                <li><a href="#">Pricing</a></li>
                <li><a href="#">Changelog</a></li>
                <li><a href="#">Roadmap</a></li>
            </ul>
        </div>
        
        <div class="footer-section">
            <h4>Company</h4>
            <ul>
                <li><a href="#">Our team</a></li>
                <li><a href="#">Our values</a></li>
                <li><a href="#">Blog</a></li>
            </ul>
        </div>
        
        <div class="footer-section">
            <h4>Resources</h4>
            <ul>
                <li><a href="#">Downloads</a></li>
                <li><a href="#">Documentation</a></li>
                <li><a href="#">Contact</a></li>
            </ul>
        </div>
        
        <div class="footer-section">
            <h4>Get started</h4>
            <p style="color: rgba(255, 255, 255, 0.7); margin-bottom: 24px;">Think better with Reflect</p>
            <a href="#" class="btn-primary">Start your 14-day trial</a>
        </div>
    </div>
    
    <div class="footer-bottom">
        <p>&copy; 2024 Reflect App, LLC. All rights reserved.</p>
    </div>
</footer>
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

    // Generate particles for black hole effect
    function createParticles() {
        const particlesContainer = document.querySelector('.particles');
        const particleCount = 50;
        
        for (let i = 0; i < particleCount; i++) {
            const particle = document.createElement('div');
            particle.className = 'particle';
            
            // Random position around the black hole
            const angle = (Math.PI * 2 * i) / particleCount;
            const radius = 150 + Math.random() * 100;
            const x = Math.cos(angle) * radius + 300;
            const y = Math.sin(angle) * radius + 300;
            
            particle.style.left = x + 'px';
            particle.style.top = y + 'px';
            particle.style.animationDelay = Math.random() * 6 + 's';
            particle.style.animationDuration = (3 + Math.random() * 6) + 's';
            
            // Random colors between purple and pink
            const hue = 280 + Math.random() * 40; // 280-320 for purple to pink
            particle.style.background = `hsl(${hue}, 70%, 60%)`;
            particle.style.boxShadow = `0 0 10px hsl(${hue}, 70%, 60%)`;
            
            particlesContainer.appendChild(particle);
        }
    }

    // Initialize particles when page loads
    document.addEventListener('DOMContentLoaded', createParticles);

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

    // Add some interactive hover effects
    document.querySelectorAll('.feature-card').forEach(card => {
        card.addEventListener('mouseenter', function() {
            this.style.transform = 'translateY(-8px) scale(1.02)';
        });
        
        card.addEventListener('mouseleave', function() {
            this.style.transform = 'translateY(0) scale(1)';
        });
    });

    // Parallax effect for black hole
    window.addEventListener('scroll', function() {
        const scrolled = window.pageYOffset;
        const blackHole = document.querySelector('.black-hole-container');
        if (blackHole) {
            const rate = scrolled * -0.3;
            blackHole.style.transform = `translate(-50%, calc(-50% + ${rate}px))`;
        }
    });

    // Enhanced particle effects
    function updateParticles() {
        const particles = document.querySelectorAll('.particle');
        particles.forEach((particle, index) => {
            const time = Date.now() * 0.001;
            const speed = 0.5 + (index % 3) * 0.2;
            const radius = 150 + (index % 50) * 2;
            const angle = (time * speed) + (index * 0.1);
            
            const x = Math.cos(angle) * radius + 300;
            const y = Math.sin(angle) * radius + 300;
            
            particle.style.left = x + 'px';
            particle.style.top = y + 'px';
        });
        
        requestAnimationFrame(updateParticles);
    }

    // Start particle animation
    document.addEventListener('DOMContentLoaded', function() {
        setTimeout(updateParticles, 1000);
    });

    // Intersection Observer for animations
    const observerOptions = {
        threshold: 0.1,
        rootMargin: '0px 0px -50px 0px'
    };

    const observer = new IntersectionObserver(function(entries) {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.style.opacity = '1';
                entry.target.style.transform = 'translateY(0)';
            }
        });
    }, observerOptions);

    // Observe elements for scroll animations
    document.addEventListener('DOMContentLoaded', function() {
        const animatedElements = document.querySelectorAll('.feature-card, .security-card, .testimonial-card, .ai-demo');
        animatedElements.forEach(el => {
            el.style.opacity = '0';
            el.style.transform = 'translateY(30px)';
            el.style.transition = 'opacity 0.6s ease, transform 0.6s ease';
            observer.observe(el);
        });
    });

    // Add mouse movement effect to black hole
    document.addEventListener('mousemove', function(e) {
        const blackHole = document.querySelector('.black-hole');
        if (blackHole) {
            const rect = blackHole.getBoundingClientRect();
            const centerX = rect.left + rect.width / 2;
            const centerY = rect.top + rect.height / 2;
            
            const deltaX = (e.clientX - centerX) * 0.01;
            const deltaY = (e.clientY - centerY) * 0.01;
            
            blackHole.style.transform = `translate(${deltaX}px, ${deltaY}px)`;
        }
    });

    // Add typing animation to AI chat
    function typeMessage(element, text, speed = 50) {
        let i = 0;
        const timer = setInterval(() => {
            if (i < text.length) {
                element.textContent += text.charAt(i);
                i++;
            } else {
                clearInterval(timer);
            }
        }, speed);
    }

    // Trigger typing animation when AI section comes into view
    const aiSection = document.querySelector('.ai-section');
    if (aiSection) {
        const aiObserver = new IntersectionObserver(function(entries) {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    const aiMessage = entry.target.querySelector('.chat-message.ai strong + text()');
                    // This animation would be implemented for better UX
                    aiObserver.unobserve(entry.target);
                }
            });
        }, observerOptions);
        
        aiObserver.observe(aiSection);
    }
</script>
@endpush