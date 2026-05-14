<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" dir="{{ app()->getLocale() === 'ar' ? 'rtl' : 'ltr' }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Zeus Gym</title>
    @include('components.responsive-styles')
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Tajawal:wght@300;400;500;700;800&family=Bebas+Neue&family=Anton&display=swap');
        
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Tajawal', sans-serif;
            background: linear-gradient(135deg, #0f0f23 0%, #1a1a3e 50%, #0f0f23 100%);
            min-height: 100vh;
            color: #fff;
            overflow-x: hidden;
        }
        
        .glass-morphism {
            background: rgba(255, 255, 255, 0.05);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.1);
            box-shadow: 0 8px 32px rgba(0, 0, 0, 0.3);
        }
        
        .glass-morphism-dark {
            background: rgba(0, 0, 0, 0.3);
            backdrop-filter: blur(15px);
            border: 1px solid rgba(255, 255, 255, 0.1);
            box-shadow: 0 8px 32px rgba(0, 0, 0, 0.5);
        }
        
        .gradient-text {
            background: linear-gradient(135deg, #3b82f6, #1e40af, #60a5fa);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }
        
        .btn-primary {
            background: linear-gradient(135deg, #3b82f6 0%, #1e40af 100%);
            border: 1px solid rgba(59, 130, 246, 0.3);
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
        }
        
        .btn-primary:hover {
            background: linear-gradient(135deg, #2563eb 0%, #1d4ed8 100%);
            transform: translateY(-3px) scale(1.02);
            box-shadow: 0 15px 35px rgba(59, 130, 246, 0.5);
        }
        
        .btn-primary::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.2), transparent);
            transition: left 0.5s;
        }
        
        .btn-primary:hover::before {
            left: 100%;
        }
        
        .floating-shape {
            position: absolute;
            opacity: 0.15;
            animation: float 8s ease-in-out infinite;
            filter: blur(1px);
        }
        
        @keyframes float {
            0%, 100% { transform: translateY(0px) rotate(0deg); }
            25% { transform: translateY(-15px) rotate(90deg); }
            50% { transform: translateY(-30px) rotate(180deg); }
            75% { transform: translateY(-15px) rotate(270deg); }
        }
        
        @keyframes pulse {
            0%, 100% { transform: scale(1); opacity: 0.15; }
            50% { transform: scale(1.1); opacity: 0.25; }
        }
        
        @keyframes slideIn {
            from { transform: translateX(-100%); opacity: 0; }
            to { transform: translateX(0); opacity: 1; }
        }
        
        @keyframes slideInRight {
            from { transform: translateX(100%); opacity: 0; }
            to { transform: translateX(0); opacity: 1; }
        }
        
        @keyframes fadeInUp {
            from { transform: translateY(30px); opacity: 0; }
            to { transform: translateY(0); opacity: 1; }
        }
        
        @keyframes slideInUp {
            from { transform: translateY(50px); opacity: 0; }
            to { transform: translateY(0); opacity: 1; }
        }
        
        .shape-1 {
            top: 10%;
            left: 10%;
            width: 120px;
            height: 120px;
            background: linear-gradient(135deg, #3b82f6, #1e40af);
            border-radius: 50%;
            animation-delay: 0s, 1s;
            animation: float 8s ease-in-out infinite, pulse 4s ease-in-out infinite;
        }
        
        .shape-2 {
            top: 60%;
            right: 10%;
            width: 180px;
            height: 180px;
            background: linear-gradient(135deg, #60a5fa, #3b82f6);
            border-radius: 30% 70% 70% 30% / 30% 30% 70% 70%;
            animation-delay: 2s, 3s;
            animation: float 8s ease-in-out infinite, pulse 4s ease-in-out infinite;
        }
        
        .shape-3 {
            bottom: 15%;
            left: 25%;
            width: 100px;
            height: 100px;
            background: linear-gradient(135deg, #1e40af, #1e3a8a);
            border-radius: 50%;
            animation-delay: 4s, 5s;
            animation: float 8s ease-in-out infinite, pulse 4s ease-in-out infinite;
        }
        
        .shape-4 {
            top: 25%;
            right: 25%;
            width: 60px;
            height: 60px;
            background: linear-gradient(135deg, #60a5fa, #93c5fd);
            border-radius: 20% 80% 80% 20% / 80% 20% 20% 80%;
            animation-delay: 1s, 2s;
            animation: float 6s ease-in-out infinite, pulse 3s ease-in-out infinite;
        }
        
        .shape-5 {
            bottom: 30%;
            right: 40%;
            width: 80px;
            height: 80px;
            background: linear-gradient(135deg, #2563eb, #1d4ed8);
            border-radius: 50%;
            animation-delay: 3s, 4s;
            animation: float 7s ease-in-out infinite, pulse 3.5s ease-in-out infinite;
        }
        
        .nav-link {
            color: rgba(255, 255, 255, 0.7);
            transition: all 0.3s ease;
        }
        
        .nav-link:hover {
            color: #3b82f6;
            text-shadow: 0 0 10px rgba(59, 130, 246, 0.5);
        }
        
        .hero-section {
            padding: 120px 20px 80px;
            text-align: center;
            position: relative;
        }
        
        .hero-title {
            font-size: 5.5rem;
            font-weight: 400;
            margin-bottom: 10px;
            font-family: 'Anton', sans-serif;
            letter-spacing: 4px;
            background: linear-gradient(45deg, #1e40af 0%, #3b82f6 50%, #60a5fa 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            text-shadow: 0 0 40px rgba(59, 130, 246, 0.4);
        }
        
        .hero-subtitle {
            font-size: 1.8rem;
            margin-bottom: 40px;
            opacity: 0.9;
            font-weight: 300;
        }
        
        .features-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(350px, 1fr));
            gap: 30px;
            max-width: 1200px;
            margin: 0 auto;
            padding: 60px 20px;
        }
        
        .feature-card {
            padding: 40px;
            text-align: center;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            border-radius: 20px;
        }
        
        .feature-card:hover {
            transform: translateY(-10px) scale(1.02);
            box-shadow: 0 20px 50px rgba(59, 130, 246, 0.4);
        }
        
        .feature-icon {
            font-size: 3.5rem;
            margin-bottom: 20px;
            background: linear-gradient(45deg, #1e40af 0%, #3b82f6 50%, #60a5fa 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }
        
        .feature-title {
            font-size: 1.8rem;
            margin-bottom: 15px;
            font-weight: 600;
        }
        
        .feature-description {
            opacity: 0.8;
            line-height: 1.6;
            font-size: 1.1rem;
        }
        
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 30px;
            max-width: 1000px;
            margin: 60px auto;
            padding: 0 20px;
        }
        
        .stat-card {
            text-align: center;
            padding: 40px 30px;
            border-radius: 20px;
            transition: transform 0.3s ease;
        }
        
        .stat-card:hover {
            transform: translateY(-5px);
        }
        
        .stat-number {
            font-size: 3rem;
            font-weight: 700;
            margin-bottom: 10px;
            background: linear-gradient(45deg, #1e40af 0%, #3b82f6 50%, #60a5fa 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }
        
        .stat-label {
            font-size: 1.2rem;
            opacity: 0.8;
        }
        
        .social-link {
            text-decoration: none;
            color: inherit;
            display: block;
            transition: all 0.3s ease;
        }
        
        .social-link:hover {
            transform: translateY(-5px);
        }
        
        .social-icon {
            width: 80px;
            height: 80px;
            margin: 0 auto 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: linear-gradient(135deg, rgba(59, 130, 246, 0.2), rgba(147, 51, 234, 0.2));
            border-radius: 50%;
            transition: all 0.3s ease;
        }
        
        .social-title {
            font-size: 1.5rem;
            font-weight: 700;
            margin-bottom: 10px;
            background: linear-gradient(45deg, #1e40af 0%, #3b82f6 50%, #60a5fa 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }
        
        .social-description {
            font-size: 1rem;
            opacity: 0.9;
            line-height: 1.5;
        }
        
        .cta-section {
            padding: 80px 20px;
            text-align: center;
        }
        
        .cta-title {
            font-size: 2.5rem;
            margin-bottom: 20px;
            font-weight: 700;
        }
        
        .cta-description {
            font-size: 1.3rem;
            margin-bottom: 40px;
            opacity: 0.9;
            max-width: 600px;
            margin-left: auto;
            margin-right: auto;
        }
        
        .cta-buttons {
            display: flex;
            gap: 20px;
            justify-content: center;
            flex-wrap: wrap;
        }
        
        .btn-large {
            padding: 16px 32px;
            font-size: 1.2rem;
            border-radius: 12px;
            text-decoration: none;
            display: inline-block;
            transition: all 0.3s ease;
        }
        
        .btn-secondary {
            background: rgba(255, 255, 255, 0.1);
            color: white;
            border: 2px solid rgba(255, 255, 255, 0.2);
        }
        
        .btn-secondary:hover {
            background: rgba(255, 255, 255, 0.2);
            transform: translateY(-2px);
        }
        
        .footer {
            text-align: center;
            padding: 60px 20px;
            opacity: 0.8;
        }
        
        .section-animate {
            opacity: 0;
            transform: translateY(50px);
            transition: all 0.8s ease;
        }
        
        .section-animate.visible {
            opacity: 1;
            transform: translateY(0);
        }
        
        @media (max-width: 768px) {
            .hero-title {
                font-size: 3rem;
            }
            
            .hero-subtitle {
                font-size: 1.4rem;
            }
            
            .features-grid {
                grid-template-columns: 1fr;
                gap: 20px;
            }
            
            .cta-buttons {
                flex-direction: column;
                align-items: center;
            }
            
            .btn-large {
                width: 100%;
                max-width: 300px;
            }
        }
        </style>
    </head>
    <body>
        <!-- Floating Shapes -->
        <div class="floating-shape shape-1"></div>
        <div class="floating-shape shape-2"></div>
        <div class="floating-shape shape-3"></div>
        <div class="floating-shape shape-4"></div>
        <div class="floating-shape shape-5"></div>

        <!-- Navigation -->
        <nav class="glass-morphism-dark p-4 fixed top-0 left-0 right-0 z-50">
            <div class="container mx-auto flex justify-between items-center">
                <div class="flex items-center space-x-2 space-x-reverse">
                    <i class="fas fa-dumbbell text-blue-500 text-2xl"></i>
                    <h1 class="text-2xl font-bold gradient-text">Zeus Gym</h1>
                </div>
                <div class="flex space-x-6 space-x-reverse">
                    <a href="#" class="nav-link hover:text-blue-400 transition-colors">
                        <i class="fas fa-home ml-2"></i>الرئيسية
                    </a>
                    <a href="{{ url('/login') }}" class="nav-link hover:text-blue-400 transition-colors">
                        <i class="fas fa-sign-in-alt ml-2"></i>تسجيل الدخول
                    </a>
                    <a href="{{ url('/register') }}" class="nav-link hover:text-blue-400 transition-colors">
                        <i class="fas fa-user-plus ml-2"></i>تسجيل جديد
                    </a>
                </div>
            </div>
        </nav>
        
        <!-- Hero Section -->
        <header class="hero-section" style="animation: fadeInUp 0.8s ease-out;">
            <div class="text-center mb-8" style="animation: fadeInUp 0.8s ease-out 0.2s both;">
                <div class="flex items-center justify-center mb-6">
                    <img src="/zeus-logo.png" alt="Zeus Gym" class="h-48 w-auto object-contain" style="animation: pulse 2s ease-in-out infinite; filter: brightness(1.2) contrast(1.1) drop-shadow(0 0 25px rgba(59, 130, 246, 0.5));">
                </div>
                <h1 class="hero-title">ZEUS GYM</h1>
            </div>
        </header>

    <!-- Social Media Section -->
    <section class="features-grid section-animate">
        <div class="glass-morphism-dark feature-card">
            <a href="https://www.instagram.com/zeus88.gym" target="_blank" class="social-link">
                <div class="social-icon">
                    <i class="fab fa-instagram text-4xl"></i>
                </div>
                <h3 class="social-title">انستجرام</h3>
                <p class="social-description">تابعنا على انستجرام لأحدث الأخبار والعروض</p>
            </a>
        </div>
        <div class="glass-morphism-dark feature-card">
            <a href="https://web.facebook.com/watch/ZEUS88GYM88PS88CAFE/" target="_blank" class="social-link">
                <div class="social-icon">
                    <i class="fab fa-facebook text-4xl"></i>
                </div>
                <h3 class="social-title">فيسبوك</h3>
                <p class="social-description">انضم إلى مجتمعنا على فيسبوك</p>
            </a>
        </div>
        <div class="glass-morphism-dark feature-card">
            <a href="https://wa.me/201050305151" target="_blank" class="social-link">
                <div class="social-icon">
                    <i class="fab fa-whatsapp text-4xl"></i>
                </div>
                <h3 class="social-title">واتساب</h3>
                <p class="social-description">تواصل معنا عبر الواتساب</p>
            </a>
        </div>
        <div class="glass-morphism-dark feature-card">
            <a href="https://maps.app.goo.gl/FGnhYbowWLgT56VMA" target="_blank" class="social-link">
                <div class="social-icon">
                    <i class="fas fa-map-marker-alt text-4xl"></i>
                </div>
                <h3 class="social-title">الموقع</h3>
                <p class="social-description">اعثر على موقعنا على الخريطة</p>
            </a>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="cta-section section-animate">
        <h2 class="cta-title gradient-text">انضم إلى عائلة Zeus Gym اليوم</h2>
        <p class="cta-description">ابدأ رحلتك نحو اللياقة البدنية مع نظام إدارة متكامل يسهل حياتك وحياة أعضائك</p>
        <div class="cta-buttons">
            <a href="{{ url('/register') }}" class="btn-primary btn-large">
                <i class="fas fa-user-plus ml-2"></i>
                سجل الآن
            </a>
            <a href="{{ url('/login') }}" class="btn-secondary btn-large">
                <i class="fas fa-sign-in-alt ml-2"></i>
                تسجيل الدخول
            </a>
        </div>
    </section>

    
    <script>
        // Add floating animation to shapes with mouse interaction
        document.addEventListener('DOMContentLoaded', function() {
            const shapes = document.querySelectorAll('.floating-shape');
            shapes.forEach((shape, index) => {
                shape.style.animationDelay = `${index * 0.5}s`;
                
                // Add mouse interaction
                document.addEventListener('mousemove', (e) => {
                    const x = e.clientX / window.innerWidth;
                    const y = e.clientY / window.innerHeight;
                    
                    const moveX = (x - 0.5) * 20;
                    const moveY = (y - 0.5) * 20;
                    
                    shape.style.transform = `translate(${moveX}px, ${moveY}px)`;
                });
            });

            // Add scroll animations
            const observerOptions = {
                threshold: 0.1,
                rootMargin: '0px 0px -50px 0px'
            };

            const observer = new IntersectionObserver((entries) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        entry.target.classList.add('visible');
                    }
                });
            }, observerOptions);

            // Observe all sections
            document.querySelectorAll('.section-animate').forEach(el => {
                observer.observe(el);
            });
        });
    </script>
    
    
    @auth
        @include('components.support-chat')
    @endauth
    @include('components.copyright-footer')
</body>
</html>
