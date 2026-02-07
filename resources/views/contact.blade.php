<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact - NovaWear</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;500;600;700&family=Montserrat:wght@300;400;500&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary: #FF6B8B;        /* Rose vif */
            --primary-light: #FFE4E9;
            --secondary: #6D5D6B;      /* Mauve moderne */
            --accent: #4ECDC4;         /* Turquoise */
            --gold: #FFD166;           /* Jaune doux */
            --dark: #2A2A2A;
            --light: #FFFFFF;
            --gray-200: #F0F0F0;
            --gray-600: #666666;
            --shadow-sm: 0 4px 12px rgba(0, 0, 0, 0.08);
            --shadow-md: 0 8px 24px rgba(0, 0, 0, 0.12);
            --shadow-lg: 0 12px 32px rgba(0, 0, 0, 0.16);
            --radius: 12px;
        }

        /* Dark mode */
        @media (prefers-color-scheme: dark) {
            :root {
                --primary: #FF8FA3;
                --primary-light: #33262A;
                --secondary: #B8A9B9;
                --accent: #6FE0D9;
                --gold: #FFDF80;
                --dark: #F5F5F7;
                --light: #121212;
                --gray-200: #2D2D2D;
                --gray-600: #A0A0A0;
                --shadow-sm: 0 4px 12px rgba(0, 0, 0, 0.25);
                --shadow-md: 0 8px 24px rgba(0, 0, 0, 0.35);
                --shadow-lg: 0 12px 32px rgba(0, 0, 0, 0.45);
            }
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Montserrat', sans-serif;
        }

        body {
            background: linear-gradient(135deg, #FFE4E9 0%, #FFF8F0 30%, #F0F9FF 100%);
            color: var(--dark);
            line-height: 1.6;
            min-height: 100vh;
            transition: background 0.5s ease, color 0.5s ease;
        }

        @media (prefers-color-scheme: dark) {
            body {
                background: linear-gradient(135deg, #1A0F12 0%, #1A1A1A 30%, #0F1A1A 100%);
            }
        }

        /* Abstract background shapes */
        .color-shapes {
            position: fixed;
            width: 100%;
            height: 100%;
            z-index: -2;
            overflow: hidden;
        }

        .shape {
            position: absolute;
            border-radius: 50%;
            opacity: 0.15;
            filter: blur(40px);
        }

        .shape-1 {
            width: 400px;
            height: 400px;
            background: var(--primary);
            top: -100px;
            right: -100px;
            animation: float 25s infinite linear;
        }

        .shape-2 {
            width: 300px;
            height: 300px;
            background: var(--accent);
            bottom: -50px;
            left: -50px;
            animation: float 30s infinite linear reverse;
        }

        .shape-3 {
            width: 200px;
            height: 200px;
            background: var(--gold);
            top: 50%;
            left: 10%;
            animation: float 20s infinite linear;
        }

        /* NAVBAR NOVAWEAR */
        header {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            padding: 20px 80px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            position: sticky;
            top: 0;
            z-index: 1000;
            border-bottom: 2px solid var(--primary-light);
            transition: all 0.3s ease;
        }

        @media (prefers-color-scheme: dark) {
            header {
                background: rgba(18, 18, 18, 0.95);
                border-bottom: 2px solid var(--secondary);
            }
        }

        header .logo {
            font-family: 'Playfair Display', serif;
            font-size: 28px;
            font-weight: 700;
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            letter-spacing: -0.5px;
        }

        header nav {
            display: flex;
            gap: 35px;
        }

        header nav a {
            text-decoration: none;
            color: var(--dark);
            font-weight: 500;
            font-size: 15px;
            position: relative;
            padding: 8px 0;
            transition: all 0.3s ease;
        }

        header nav a::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            width: 0;
            height: 2px;
            background: linear-gradient(90deg, var(--primary), var(--accent));
            transition: width 0.3s ease;
        }

        header nav a:hover {
            color: var(--primary);
        }

        header nav a:hover::after {
            width: 100%;
        }

        .header-right {
            display: flex;
            align-items: center;
            gap: 25px;
        }

        .header-icons {
            display: flex;
            gap: 20px;
        }

        .header-icons i {
            width: 40px;
            height: 40px;
            background: var(--gray-200);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: all 0.3s ease;
            color: var(--dark);
        }

        .header-icons i:hover {
            background: var(--primary);
            color: white;
            transform: translateY(-3px);
        }

        @media (prefers-color-scheme: dark) {
            .header-icons i {
                background: var(--gray-200);
                color: var(--dark);
            }
        }

        /* Bouton de déconnexion élégant */
        .logout-btn {
            background: linear-gradient(135deg, var(--primary), var(--accent));
            color: white;
            border: none;
            padding: 10px 22px;
            border-radius: 25px;
            cursor: pointer;
            font-weight: 500;
            font-size: 14px;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            transition: all 0.3s ease;
            box-shadow: var(--shadow-sm);
        }

        .logout-btn:hover {
            transform: translateY(-3px);
            box-shadow: var(--shadow-md);
        }

        .logout-form {
            display: inline;
        }

        .cart-icon {
            position: relative;
        }

        .cart-badge {
            position: absolute;
            top: -5px;
            right: -5px;
            background: var(--primary);
            color: white;
            border-radius: 50%;
            width: 18px;
            height: 18px;
            font-size: 11px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 600;
        }

        /* HERO SECTION NOVAWEAR */
        .hero {
            background: linear-gradient(rgba(0, 0, 0, 0.3), rgba(0, 0, 0, 0.3)), 
                        linear-gradient(135deg, var(--primary), var(--secondary), var(--accent));
            color: white;
            text-align: center;
            padding: 6rem 2rem;
            margin-bottom: 3rem;
            position: relative;
            overflow: hidden;
        }

        .hero::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: linear-gradient(135deg, rgba(255, 107, 139, 0.2), rgba(78, 205, 196, 0.1));
        }

        .hero-content {
            position: relative;
            z-index: 2;
            max-width: 800px;
            margin: 0 auto;
        }

        .hero h1 {
            font-family: 'Playfair Display', serif;
            font-size: 3.5rem;
            font-weight: 700;
            margin-bottom: 1.5rem;
            text-shadow: 0 4px 12px rgba(0, 0, 0, 0.2);
        }

        .hero p {
            font-size: 1.2rem;
            opacity: 0.9;
            max-width: 600px;
            margin: 0 auto;
        }

        /* Contact Section */
        .contact-section {
            padding: 4rem 0;
            max-width: 1200px;
            margin: 0 auto;
        }

        .contact-grid {
            display: grid;
            grid-template-columns: 1fr;
            gap: 3rem;
            margin-bottom: 3rem;
            padding: 0 2rem;
        }

        @media (min-width: 1024px) {
            .contact-grid {
                grid-template-columns: 1fr 1fr;
            }
        }

        /* Contact Form */
        .contact-form {
            background: var(--light);
            border-radius: var(--radius);
            padding: 2.5rem;
            box-shadow: var(--shadow-lg);
            border: 1px solid var(--gray-200);
            transition: all 0.4s ease;
        }

        .contact-form:hover {
            transform: translateY(-5px);
            box-shadow: var(--shadow-lg);
        }

        .contact-form h2 {
            font-family: 'Playfair Display', serif;
            font-size: 2.2rem;
            color: var(--dark);
            margin-bottom: 2rem;
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .form-group {
            margin-bottom: 1.5rem;
        }

        .form-group label {
            display: block;
            font-weight: 500;
            margin-bottom: 0.5rem;
            color: var(--gray-600);
        }

        .form-group input,
        .form-group textarea {
            width: 100%;
            padding: 1rem;
            border: 2px solid var(--gray-200);
            border-radius: 0.75rem;
            font-size: 1rem;
            background: var(--light);
            color: var(--dark);
            transition: all 0.3s ease;
        }

        .form-group input:focus,
        .form-group textarea:focus {
            outline: none;
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(255, 107, 139, 0.1);
        }

        .btn-submit {
            background: linear-gradient(135deg, var(--primary), var(--accent));
            color: white;
            border: none;
            padding: 1rem 2rem;
            font-size: 1rem;
            font-weight: 600;
            border-radius: 0.75rem;
            cursor: pointer;
            width: 100%;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            margin-top: 1rem;
        }

        .btn-submit:hover {
            transform: translateY(-3px);
            box-shadow: var(--shadow-md);
            background: linear-gradient(135deg, var(--accent), var(--primary));
        }

        /* Contact Info */
        .contact-info {
            background: var(--light);
            border-radius: var(--radius);
            padding: 2.5rem;
            box-shadow: var(--shadow-lg);
            border: 1px solid var(--gray-200);
        }

        .contact-info h2 {
            font-family: 'Playfair Display', serif;
            font-size: 2.2rem;
            color: var(--dark);
            margin-bottom: 2rem;
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .info-item {
            display: flex;
            align-items: center;
            margin-bottom: 2rem;
            padding: 1.5rem;
            border-radius: var(--radius);
            transition: all 0.3s ease;
            background: var(--gray-200);
        }

        .info-item:hover {
            transform: translateX(10px);
            background: linear-gradient(135deg, var(--primary-light), var(--gray-200));
        }

        .info-icon {
            background: linear-gradient(135deg, var(--primary), var(--accent));
            width: 50px;
            height: 50px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-right: 1.5rem;
            flex-shrink: 0;
            color: white;
            font-size: 1.25rem;
        }

        .info-content h3 {
            font-size: 1.1rem;
            font-weight: 600;
            color: var(--dark);
            margin-bottom: 0.25rem;
        }

        .info-content p {
            color: var(--gray-600);
            line-height: 1.5;
        }

        /* FAQ Section */
        .faq-section {
            background: var(--light);
            border-radius: var(--radius);
            padding: 2.5rem;
            margin-top: 2rem;
            box-shadow: var(--shadow-md);
            border: 1px solid var(--gray-200);
        }

        .faq-section h2 {
            font-family: 'Playfair Display', serif;
            font-size: 1.75rem;
            color: var(--dark);
            margin-bottom: 1.5rem;
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .faq-item {
            margin-bottom: 1rem;
            border-bottom: 2px solid var(--gray-200);
            padding-bottom: 1rem;
            transition: all 0.3s ease;
        }

        .faq-item:hover {
            border-color: var(--primary);
        }

        .faq-question {
            display: flex;
            justify-content: space-between;
            align-items: center;
            cursor: pointer;
            padding: 1rem 0;
        }

        .faq-question h3 {
            font-size: 1.1rem;
            font-weight: 600;
            color: var(--dark);
            transition: color 0.3s ease;
        }

        .faq-question:hover h3 {
            color: var(--primary);
        }

        .faq-answer {
            padding: 1rem 0;
            color: var(--gray-600);
            display: none;
            animation: slideDown 0.3s ease;
        }

        .faq-answer.active {
            display: block;
        }

        /* Map Section */
        .map-section {
            background: var(--light);
            border-radius: var(--radius);
            padding: 2.5rem;
            box-shadow: var(--shadow-lg);
            margin-top: 3rem;
            border: 1px solid var(--gray-200);
        }

        .map-section h2 {
            text-align: center;
            font-family: 'Playfair Display', serif;
            font-size: 2rem;
            color: var(--dark);
            margin-bottom: 1.5rem;
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .map-placeholder {
            height: 400px;
            background: linear-gradient(135deg, var(--primary-light), var(--gray-200));
            border-radius: var(--radius);
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
            overflow: hidden;
        }

        .map-placeholder::before {
            content: '';
            position: absolute;
            width: 100%;
            height: 100%;
            background: linear-gradient(45deg, transparent 40%, rgba(255, 255, 255, 0.2) 50%, transparent 60%);
            animation: shimmer 2s infinite;
        }

        .map-placeholder i {
            font-size: 4rem;
            color: var(--primary);
            z-index: 1;
        }

        /* Footer */
        .footer {
            background: linear-gradient(135deg, var(--secondary), #5D536B);
            color: white;
            padding: 4rem 0 2rem;
            margin-top: 4rem;
        }

        .footer-content {
            display: grid;
            grid-template-columns: repeat(1, 1fr);
            gap: 3rem;
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 2rem;
        }

        @media (min-width: 768px) {
            .footer-content {
                grid-template-columns: repeat(3, 1fr);
            }
        }

        .footer-section h3 {
            font-family: 'Playfair Display', serif;
            font-size: 1.5rem;
            margin-bottom: 1.5rem;
            color: var(--gold);
        }

        .footer-section p, .footer-section a {
            color: rgba(255, 255, 255, 0.8);
            margin-bottom: 0.75rem;
            display: block;
            text-decoration: none;
            transition: all 0.3s ease;
        }

        .footer-section a:hover {
            color: white;
            transform: translateX(5px);
        }

        .footer-section i {
            margin-right: 10px;
            color: var(--gold);
        }

        .copyright {
            text-align: center;
            padding-top: 2rem;
            margin-top: 2rem;
            border-top: 1px solid rgba(255, 255, 255, 0.1);
            color: rgba(255, 255, 255, 0.6);
            max-width: 1200px;
            margin: 2rem auto 0;
            padding: 2rem 2rem 0;
        }

        /* Theme toggle */
        .theme-toggle {
            position: fixed;
            bottom: 30px;
            right: 30px;
            z-index: 1000;
        }

        .theme-btn {
            width: 50px;
            height: 50px;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.9);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 107, 139, 0.2);
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: all 0.3s ease;
            color: var(--dark);
            font-size: 20px;
            box-shadow: var(--shadow-sm);
        }

        .theme-btn:hover {
            transform: scale(1.1) rotate(180deg);
            background: var(--primary);
            color: white;
        }

        @media (prefers-color-scheme: dark) {
            .theme-btn {
                background: rgba(30, 30, 30, 0.9);
                color: var(--dark);
            }
        }

        /* Animations */
        @keyframes float {
            0% { transform: translate(0, 0) rotate(0deg); }
            25% { transform: translate(30px, 30px) rotate(90deg); }
            50% { transform: translate(0, 60px) rotate(180deg); }
            75% { transform: translate(-30px, 30px) rotate(270deg); }
            100% { transform: translate(0, 0) rotate(360deg); }
        }

        @keyframes shimmer {
            0% { transform: translateX(-100%); }
            100% { transform: translateX(100%); }
        }

        @keyframes slideDown {
            from {
                opacity: 0;
                transform: translateY(-10px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* Responsive */
        @media (max-width: 992px) {
            header {
                padding: 20px 40px;
            }
            
            .contact-section {
                padding: 3rem 0;
            }
            
            .hero h1 {
                font-size: 2.5rem;
            }
        }

        @media (max-width: 768px) {
            header {
                flex-direction: column;
                gap: 20px;
                padding: 20px;
            }
            
            header nav {
                gap: 20px;
                flex-wrap: wrap;
                justify-content: center;
            }
            
            .header-right {
                gap: 15px;
            }
            
            .hero {
                padding: 4rem 1rem;
            }
            
            .hero h1 {
                font-size: 2rem;
            }
            
            .contact-form,
            .contact-info,
            .faq-section {
                padding: 1.5rem;
            }
            
            .contact-grid {
                padding: 0 1rem;
            }
        }

        @media (max-width: 480px) {
            .hero h1 {
                font-size: 1.75rem;
            }
            
            .contact-form h2,
            .contact-info h2 {
                font-size: 1.75rem;
            }
            
            .info-item {
                flex-direction: column;
                text-align: center;
            }
            
            .info-icon {
                margin-right: 0;
                margin-bottom: 1rem;
            }
        }
    </style>
</head>
<body>
    <!-- Abstract background shapes -->
    <div class="color-shapes">
        <div class="shape shape-1"></div>
        <div class="shape shape-2"></div>
        <div class="shape shape-3"></div>
    </div>

    <!-- Theme Toggle -->
    <div class="theme-toggle">
        <button class="theme-btn" id="themeToggle" aria-label="Toggle dark mode">
            <i class="fas fa-moon"></i>
        </button>
    </div>

    <!-- NAVBAR NOVAWEAR -->
    <header>
        <div class="logo">NovaWear</div>
        <nav>
            <a href="{{ url('/dashboard') }}">Accueil</a>
            <a href="{{ route('shop') }}">Boutique</a>
            <a href="{{ route('about') }}">À propos</a>
            <a href="{{ url('/contact') }}" style="color: var(--primary);">Contact</a>
        </nav>
        <div class="header-right">
            <div class="header-icons">
                <i class="fas fa-search"></i>
                <div class="cart-icon">
                    <i class="fas fa-shopping-cart"></i>
                    <span class="cart-badge">3</span>
                </div>
            </div>
            
            <!-- Bouton de déconnexion -->
            @auth
                <form method="POST" action="{{ route('logout') }}" class="logout-form">
                    @csrf
                    <button type="submit" class="logout-btn">
                        <i class="fas fa-sign-out-alt"></i> Déconnexion
                    </button>
                </form>
            @else
                <a href="{{ route('login') }}" class="logout-btn">
                    <i class="fas fa-sign-in-alt"></i> Connexion
                </a>
            @endauth
        </div>
    </header>

    <!-- Hero Section -->
    <section class="hero">
        <div class="hero-content">
            <h1>Contactez-nous</h1>
            <p>Nous sommes là pour vous aider. N'hésitez pas à nous contacter pour toute question, suggestion ou préoccupation concernant NovaWear.</p>
        </div>
    </section>

    <!-- Contact Section -->
    <section class="contact-section">
        <div class="contact-grid">
            <!-- Formulaire de contact -->
            <div class="contact-form">
                <h2>Envoyez-nous un message</h2>
                <form id="contactForm">
                    <div class="form-group">
                        <label for="name">Nom complet *</label>
                        <input type="text" id="name" name="name" required placeholder="Votre nom">
                    </div>
                    
                    <div class="form-group">
                        <label for="email">Email *</label>
                        <input type="email" id="email" name="email" required placeholder="votre@email.com">
                    </div>
                    
                    <div class="form-group">
                        <label for="subject">Sujet *</label>
                        <input type="text" id="subject" name="subject" required placeholder="Sujet de votre message">
                    </div>
                    
                    <div class="form-group">
                        <label for="message">Message *</label>
                        <textarea id="message" name="message" rows="6" required placeholder="Votre message..."></textarea>
                    </div>
                    
                    <button type="submit" class="btn-submit">
                        <i class="fas fa-paper-plane"></i> Envoyer le message
                    </button>
                </form>
            </div>

            <!-- Informations de contact -->
            <div>
                <div class="contact-info">
                    <h2>Nos coordonnées</h2>
                    
                    <div class="info-item">
                        <div class="info-icon">
                            <i class="fas fa-map-marker-alt"></i>
                        </div>
                        <div class="info-content">
                            <h3>Adresse</h3>
                            <p>123 Avenue de la Mode<br>75001 Paris, France</p>
                        </div>
                    </div>
                    
                    <div class="info-item">
                        <div class="info-icon">
                            <i class="fas fa-phone"></i>
                        </div>
                        <div class="info-content">
                            <h3>Téléphone</h3>
                            <p>+33 1 23 45 67 89</p>
                            <small>Lun-Ven: 9h-18h</small>
                        </div>
                    </div>
                    
                    <div class="info-item">
                        <div class="info-icon">
                            <i class="fas fa-envelope"></i>
                        </div>
                        <div class="info-content">
                            <h3>Email</h3>
                            <p>contact@novawear.com</p>
                            <small>Réponse sous 24h</small>
                        </div>
                    </div>
                    
                    <div class="info-item">
                        <div class="info-icon">
                            <i class="fas fa-clock"></i>
                        </div>
                        <div class="info-content">
                            <h3>Horaires d'ouverture</h3>
                            <p>Lundi - Vendredi: 9h-18h<br>Samedi: 10h-16h</p>
                        </div>
                    </div>
                </div>

                <!-- FAQ -->
                <div class="faq-section">
                    <h2>Questions fréquentes</h2>
                    
                    <div class="faq-item">
                        <div class="faq-question" onclick="toggleFAQ(1)">
                            <h3>Quels sont les délais de livraison ?</h3>
                            <i class="fas fa-chevron-down"></i>
                        </div>
                        <div class="faq-answer" id="faq1">
                            <p>Les livraisons sont effectuées sous 2-3 jours ouvrés en France métropolitaine. Pour les DOM-TOM, comptez 5-7 jours ouvrés.</p>
                        </div>
                    </div>
                    
                    <div class="faq-item">
                        <div class="faq-question" onclick="toggleFAQ(2)">
                            <h3>Puis-je retourner un article ?</h3>
                            <i class="fas fa-chevron-down"></i>
                        </div>
                        <div class="faq-answer" id="faq2">
                            <p>Oui, vous avez 30 jours pour retourner un article non utilisé dans son emballage d'origine. Les retours sont gratuits.</p>
                        </div>
                    </div>
                    
                    <div class="faq-item">
                        <div class="faq-question" onclick="toggleFAQ(3)">
                            <h3>Quels modes de paiement acceptez-vous ?</h3>
                            <i class="fas fa-chevron-down"></i>
                        </div>
                        <div class="faq-answer" id="faq3">
                            <p>Nous acceptons les cartes bancaires (Visa, Mastercard), PayPal, Apple Pay et Google Pay.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Carte -->
        <div class="map-section">
            <h2>Nous trouver</h2>
            <div class="map-placeholder">
                <i class="fas fa-map-marker-alt"></i>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="footer">
        <div class="footer-content">
            <div class="footer-section">
                <h3>NovaWear</h3>
                <p>Mode élégante et moderne pour la femme contemporaine. Des collections uniques pour chaque occasion.</p>
            </div>
            
            <div class="footer-section">
                <h3>Liens rapides</h3>
                <a href="{{ url('/dashboard') }}"><i class="fas fa-home"></i> Accueil</a>
                <a href="{{ route('shop') }}"><i class="fas fa-store"></i> Boutique</a>
                <a href="#"><i class="fas fa-star"></i> Collections</a>
                <a href="{{ url('/contact') }}"><i class="fas fa-envelope"></i> Contact</a>
            </div>
            
            <div class="footer-section">
                <h3>Contact</h3>
                <p><i class="fas fa-phone"></i> +33 1 23 45 67 89</p>
                <p><i class="fas fa-envelope"></i> contact@novawear.com</p>
                <p><i class="fas fa-map-marker-alt"></i> 123 Avenue de la Mode, Paris</p>
            </div>
        </div>
        
        <div class="copyright">
            <p>&copy; 2024 NovaWear. Tous droits réservés.</p>
        </div>
    </footer>

    <script>
        // Gestion du formulaire
        document.getElementById('contactForm').addEventListener('submit', function(e) {
            e.preventDefault();
            
            // Récupération des valeurs
            const name = document.getElementById('name').value;
            const email = document.getElementById('email').value;
            const subject = document.getElementById('subject').value;
            const message = document.getElementById('message').value;
            
            // Simulation d'envoi
            alert(`Merci ${name} ! Votre message a été envoyé. Nous vous répondrons à ${email} sous 24h.`);
            
            // Réinitialisation du formulaire
            this.reset();
        });
        
        // Fonction pour les FAQ
        function toggleFAQ(id) {
            const answer = document.getElementById('faq' + id);
            const icon = answer.previousElementSibling.querySelector('i');
            
            answer.classList.toggle('active');
            icon.classList.toggle('fa-chevron-down');
            icon.classList.toggle('fa-chevron-up');
        }
        
        // Initialiser certaines FAQ comme ouvertes
        document.addEventListener('DOMContentLoaded', function() {
            toggleFAQ(1); // Ouvrir la première FAQ
        });

        // Dark mode functionality
        const themeToggle = document.getElementById('themeToggle');
        const themeIcon = themeToggle.querySelector('i');
        let isDarkMode = window.matchMedia('(prefers-color-scheme: dark)').matches;

        updateThemeIcon();

        themeToggle.addEventListener('click', () => {
            isDarkMode = !isDarkMode;
            updateThemeIcon();
            applyTheme();
            saveThemePreference();
        });

        function updateThemeIcon() {
            themeIcon.className = isDarkMode ? 'fas fa-sun' : 'fas fa-moon';
            themeToggle.setAttribute('aria-label', isDarkMode ? 'Passer en mode clair' : 'Passer en mode sombre');
        }

        function applyTheme() {
            if (isDarkMode) {
                document.documentElement.style.setProperty('--primary', '#FF8FA3');
                document.documentElement.style.setProperty('--primary-light', '#33262A');
                document.documentElement.style.setProperty('--secondary', '#B8A9B9');
                document.documentElement.style.setProperty('--accent', '#6FE0D9');
                document.documentElement.style.setProperty('--gold', '#FFDF80');
                document.documentElement.style.setProperty('--dark', '#F5F5F7');
                document.documentElement.style.setProperty('--light', '#121212');
                document.documentElement.style.setProperty('--gray-200', '#2D2D2D');
                document.documentElement.style.setProperty('--gray-600', '#A0A0A0');
                
                document.body.style.background = 'linear-gradient(135deg, #1A0F12 0%, #1A1A1A 30%, #0F1A1A 100%)';
            } else {
                document.documentElement.style.setProperty('--primary', '#FF6B8B');
                document.documentElement.style.setProperty('--primary-light', '#FFE4E9');
                document.documentElement.style.setProperty('--secondary', '#6D5D6B');
                document.documentElement.style.setProperty('--accent', '#4ECDC4');
                document.documentElement.style.setProperty('--gold', '#FFD166');
                document.documentElement.style.setProperty('--dark', '#2A2A2A');
                document.documentElement.style.setProperty('--light', '#FFFFFF');
                document.documentElement.style.setProperty('--gray-200', '#F0F0F0');
                document.documentElement.style.setProperty('--gray-600', '#666666');
                
                document.body.style.background = 'linear-gradient(135deg, #FFE4E9 0%, #FFF8F0 30%, #F0F9FF 100%)';
            }
        }

        function saveThemePreference() {
            localStorage.setItem('novaWearDarkMode', isDarkMode);
        }

        function loadThemePreference() {
            const savedTheme = localStorage.getItem('novaWearDarkMode');
            if (savedTheme !== null) {
                isDarkMode = savedTheme === 'true';
                applyTheme();
                updateThemeIcon();
            }
        }

        // Confirmation avant déconnexion
        document.querySelector('.logout-form')?.addEventListener('submit', function(e) {
            if (!confirm('Êtes-vous sûr de vouloir vous déconnecter?')) {
                e.preventDefault();
            }
        });

        // Search icon functionality
        document.querySelector('.fa-search').addEventListener('click', () => {
            const searchInput = prompt('Que cherchez-vous?');
            if (searchInput) {
                alert(`Recherche pour: ${searchInput}\n\n(Cette fonctionnalité serait implémentée dans une application complète)`);
            }
        });

        // Initialize everything
        document.addEventListener('DOMContentLoaded', function() {
            loadThemePreference();
            
            // Interactive shapes
            document.querySelectorAll('.shape').forEach(shape => {
                shape.addEventListener('mouseenter', () => {
                    shape.style.opacity = '0.25';
                    shape.style.filter = 'blur(30px)';
                });
                
                shape.addEventListener('mouseleave', () => {
                    shape.style.opacity = '0.15';
                    shape.style.filter = 'blur(40px)';
                });
            });
        });
    </script>
</body>
</html>