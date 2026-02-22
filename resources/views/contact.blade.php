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
            --primary: #FF8FA3;        /* Rose vif (mode sombre) */
            --primary-light: #33262A;
            --secondary: #B8A9B9;      /* Mauve moderne */
            --accent: #6FE0D9;         /* Turquoise */
            --gold: #FFDF80;           /* Jaune doux */
            --dark: #F5F5F7;
            --light: #121212;
            --gray-200: #2D2D2D;
            --gray-600: #A0A0A0;
            --shadow-sm: 0 4px 12px rgba(0, 0, 0, 0.25);
            --shadow-md: 0 8px 24px rgba(0, 0, 0, 0.35);
            --shadow-lg: 0 12px 32px rgba(0, 0, 0, 0.45);
            --radius: 12px;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Montserrat', sans-serif;
        }

        body {
            background: linear-gradient(135deg, #1A0F12 0%, #1A1A1A 30%, #0F1A1A 100%);
            color: var(--dark);
            line-height: 1.6;
            min-height: 100vh;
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
            opacity: 0.2;
            filter: blur(50px);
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
            background: rgba(18, 18, 18, 0.95);
            backdrop-filter: blur(10px);
            padding: 20px 80px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            position: sticky;
            top: 0;
            z-index: 1000;
            border-bottom: 2px solid var(--secondary);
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

        /* HERO SECTION */
        .hero {
            background: linear-gradient(135deg, var(--primary), var(--secondary), var(--accent));
            color: white;
            text-align: center;
            padding: 5rem 2rem;
        }

        .hero h1 {
            font-family: 'Playfair Display', serif;
            font-size: 3rem;
            margin-bottom: 1rem;
        }

        .hero p {
            font-size: 1.1rem;
            max-width: 600px;
            margin: 0 auto;
            opacity: 0.9;
        }

        /* Contact Section */
        .contact-section {
            padding: 4rem 2rem;
            max-width: 1200px;
            margin: 0 auto;
        }

        .contact-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 2rem;
        }

        /* Contact Form */
        .contact-form {
            background: var(--light);
            border-radius: var(--radius);
            padding: 2rem;
            border: 1px solid var(--gray-200);
        }

        .contact-form h2 {
            font-family: 'Playfair Display', serif;
            font-size: 2rem;
            margin-bottom: 1.5rem;
            color: var(--primary);
        }

        .form-group {
            margin-bottom: 1.2rem;
        }

        .form-group label {
            display: block;
            font-weight: 500;
            margin-bottom: 0.3rem;
            color: var(--gray-600);
            font-size: 0.9rem;
        }

        .form-group input,
        .form-group textarea {
            width: 100%;
            padding: 0.8rem;
            border: 1px solid var(--gray-200);
            border-radius: 8px;
            background: var(--light);
            color: var(--dark);
            font-size: 1rem;
        }

        .form-group input:focus,
        .form-group textarea:focus {
            outline: none;
            border-color: var(--primary);
        }

        .btn-submit {
            background: linear-gradient(135deg, var(--primary), var(--accent));
            color: white;
            border: none;
            padding: 1rem;
            font-size: 1rem;
            font-weight: 600;
            border-radius: 8px;
            cursor: pointer;
            width: 100%;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
        }

        .btn-submit:hover {
            transform: translateY(-2px);
            box-shadow: var(--shadow-md);
        }

        /* Contact Info */
        .contact-info {
            background: var(--light);
            border-radius: var(--radius);
            padding: 2rem;
            border: 1px solid var(--gray-200);
        }

        .contact-info h2 {
            font-family: 'Playfair Display', serif;
            font-size: 2rem;
            margin-bottom: 1.5rem;
            color: var(--primary);
        }

        .info-item {
            display: flex;
            align-items: center;
            gap: 1rem;
            margin-bottom: 1.5rem;
            padding: 1rem;
            background: var(--gray-200);
            border-radius: 8px;
        }

        .info-icon {
            width: 40px;
            height: 40px;
            background: linear-gradient(135deg, var(--primary), var(--accent));
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
        }

        .info-content h3 {
            font-size: 1rem;
            color: var(--dark);
            margin-bottom: 0.2rem;
        }

        .info-content p {
            color: var(--gray-600);
            font-size: 0.9rem;
        }

        /* Footer */
        .footer {
            background: linear-gradient(135deg, var(--secondary), #5D536B);
            color: white;
            padding: 3rem 2rem 1.5rem;
            margin-top: 3rem;
        }

        .footer-content {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 2rem;
            max-width: 1200px;
            margin: 0 auto;
        }

        .footer-section h3 {
            font-family: 'Playfair Display', serif;
            font-size: 1.3rem;
            margin-bottom: 1rem;
            color: var(--gold);
        }

        .footer-section p, .footer-section a {
            color: rgba(255, 255, 255, 0.8);
            margin-bottom: 0.5rem;
            display: block;
            text-decoration: none;
            font-size: 0.9rem;
        }

        .footer-section a:hover {
            color: white;
        }

        .footer-section i {
            margin-right: 8px;
            color: var(--gold);
            width: 20px;
        }

        .copyright {
            text-align: center;
            padding-top: 2rem;
            margin-top: 2rem;
            border-top: 1px solid rgba(255, 255, 255, 0.1);
            color: rgba(255, 255, 255, 0.6);
            font-size: 0.9rem;
            max-width: 1200px;
            margin: 2rem auto 0;
        }

        /* Animations */
        @keyframes float {
            0% { transform: translate(0, 0) rotate(0deg); }
            25% { transform: translate(30px, 30px) rotate(90deg); }
            50% { transform: translate(0, 60px) rotate(180deg); }
            75% { transform: translate(-30px, 30px) rotate(270deg); }
            100% { transform: translate(0, 0) rotate(360deg); }
        }

        /* Responsive */
        @media (max-width: 992px) {
            header {
                padding: 20px 40px;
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
            
            .contact-grid {
                grid-template-columns: 1fr;
            }
            
            .hero h1 {
                font-size: 2rem;
            }
            
            .footer-content {
                grid-template-columns: 1fr;
                text-align: center;
            }
        }

        @media (max-width: 480px) {
            .hero h1 {
                font-size: 1.8rem;
            }
            
            .contact-form,
            .contact-info {
                padding: 1.5rem;
            }
            
            .info-item {
                flex-direction: column;
                text-align: center;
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
            <p>Nous sommes là pour vous aider. N'hésitez pas à nous contacter pour toute question.</p>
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
                        <textarea id="message" name="message" rows="5" required placeholder="Votre message..."></textarea>
                    </div>
                    
                    <button type="submit" class="btn-submit">
                        <i class="fas fa-paper-plane"></i> Envoyer
                    </button>
                </form>
            </div>

            <!-- Informations de contact -->
            <div class="contact-info">
                <h2>Nos coordonnées</h2>
                
                <div class="info-item">
                    <div class="info-icon">
                        <i class="fas fa-map-marker-alt"></i>
                    </div>
                    <div class="info-content">
                        <h3>Adresse</h3>
                        <p>Centre Ville, Tunis</p>
                    </div>
                </div>
                
                <div class="info-item">
                    <div class="info-icon">
                        <i class="fas fa-phone"></i>
                    </div>
                    <div class="info-content">
                        <h3>Téléphone</h3>
                        <p>+216 50 313 282</p>
                    </div>
                </div>
                
                <div class="info-item">
                    <div class="info-icon">
                        <i class="fas fa-envelope"></i>
                    </div>
                    <div class="info-content">
                        <h3>Email</h3>
                        <p>novawear@gmail.com</p>
                    </div>
                </div>
                
                <div class="info-item">
                    <div class="info-icon">
                        <i class="fas fa-clock"></i>
                    </div>
                    <div class="info-content">
                        <h3>Horaires</h3>
                        <p>Lun-Ven: 9h-18h</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="footer">
        <div class="footer-content">
            <div class="footer-section">
                <h3>NovaWear</h3>
                <p>Mode élégante et moderne pour la femme contemporaine.</p>
            </div>
            
            <div class="footer-section">
                <h3>Liens rapides</h3>
                <a href="{{ url('/dashboard') }}"><i class="fas fa-home"></i> Accueil</a>
                <a href="{{ route('shop') }}"><i class="fas fa-store"></i> Boutique</a>
                <a href="{{ route('about') }}"><i class="fas fa-info-circle"></i> À propos</a>
                <a href="{{ url('/contact') }}"><i class="fas fa-envelope"></i> Contact</a>
            </div>
            
            <div class="footer-section">
                <h3>Contact</h3>
                <p><i class="fas fa-phone"></i> +216 50 313 282</p>
                <p><i class="fas fa-envelope"></i> novawear@gmail.com</p>
                <p><i class="fas fa-map-marker-alt"></i> Centre Ville, Tunis</p>
            </div>
        </div>
        
        <div class="copyright">
            <p>&copy; 2026 NovaWear. Tous droits réservés.</p>
        </div>
    </footer>

    <script>
        // Gestion du formulaire
        document.getElementById('contactForm').addEventListener('submit', function(e) {
            e.preventDefault();
            
            const name = document.getElementById('name').value;
            const email = document.getElementById('email').value;
            
            alert(`Merci ${name} ! Votre message a été envoyé. Nous vous répondrons sous 24h.`);
            this.reset();
        });
        
        // Confirmation avant déconnexion
        document.querySelector('.logout-form')?.addEventListener('submit', function(e) {
            if (!confirm('Êtes-vous sûr de vouloir vous déconnecter ?')) {
                e.preventDefault();
            }
        });

        // Interactive shapes
        document.querySelectorAll('.shape').forEach(shape => {
            shape.addEventListener('mouseenter', () => {
                shape.style.opacity = '0.3';
                shape.style.filter = 'blur(40px)';
            });
            
            shape.addEventListener('mouseleave', () => {
                shape.style.opacity = '0.2';
                shape.style.filter = 'blur(50px)';
            });
        });
    </script>
</body>
</html>