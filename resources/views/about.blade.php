<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>À Propos - NovaWear</title>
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

        /* Hero Section simplifiée */
        .hero-about {
            background: linear-gradient(135deg, var(--primary), var(--secondary), var(--accent));
            color: white;
            text-align: center;
            padding: 5rem 2rem;
        }

        .hero-about h1 {
            font-family: 'Playfair Display', serif;
            font-size: 3rem;
            margin-bottom: 1.5rem;
        }

        .hero-about p {
            font-size: 1.1rem;
            max-width: 800px;
            margin: 0 auto;
            line-height: 1.8;
            opacity: 0.9;
        }

        /* Mission Section simplifiée */
        .mission-section {
            padding: 4rem 2rem;
            max-width: 1200px;
            margin: 0 auto;
        }

        .mission-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 3rem;
            align-items: center;
        }

        .mission-content h2 {
            font-family: 'Playfair Display', serif;
            font-size: 2.2rem;
            color: var(--dark);
            margin-bottom: 1.5rem;
        }

        .mission-content p {
            color: var(--gray-600);
            margin-bottom: 1.5rem;
            line-height: 1.8;
        }

        .mission-list {
            list-style: none;
            margin: 2rem 0;
        }

        .mission-list li {
            display: flex;
            align-items: center;
            margin-bottom: 1rem;
            padding: 0.5rem 0;
            border-bottom: 1px solid var(--gray-200);
            color: var(--dark);
        }

        .mission-list i {
            color: var(--primary);
            margin-right: 1rem;
            width: 24px;
        }

        .mission-image {
            border-radius: var(--radius);
            overflow: hidden;
            box-shadow: var(--shadow-lg);
        }

        .mission-image img {
            width: 100%;
            height: auto;
            display: block;
        }

        /* Valeurs Section simplifiée */
        .valeurs-section {
            background: var(--light);
            padding: 4rem 2rem;
        }

        .section-title {
            text-align: center;
            margin-bottom: 3rem;
        }

        .section-title h2 {
            font-family: 'Playfair Display', serif;
            font-size: 2.2rem;
            color: var(--dark);
            margin-bottom: 1rem;
        }

        .section-title p {
            color: var(--gray-600);
            max-width: 600px;
            margin: 0 auto;
        }

        .valeurs-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 2rem;
            max-width: 1200px;
            margin: 0 auto;
        }

        .valeur-card {
            background: var(--light);
            padding: 2rem;
            border-radius: var(--radius);
            text-align: center;
            border: 1px solid var(--gray-200);
            transition: all 0.3s ease;
        }

        .valeur-card:hover {
            transform: translateY(-5px);
            border-color: var(--primary);
        }

        .valeur-icon {
            width: 70px;
            height: 70px;
            background: linear-gradient(135deg, var(--primary), var(--accent));
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 1.5rem;
            color: white;
            font-size: 1.5rem;
        }

        .valeur-card h3 {
            font-family: 'Playfair Display', serif;
            font-size: 1.3rem;
            color: var(--dark);
            margin-bottom: 1rem;
        }

        .valeur-card p {
            color: var(--gray-600);
            line-height: 1.6;
            font-size: 0.95rem;
        }

        /* CTA Section simplifiée */
        .cta-section {
            background: linear-gradient(135deg, var(--dark), #000);
            color: white;
            padding: 4rem 2rem;
            text-align: center;
        }

        .cta-content h2 {
            font-family: 'Playfair Display', serif;
            font-size: 2.2rem;
            margin-bottom: 1.5rem;
        }

        .cta-content p {
            font-size: 1.1rem;
            color: rgba(255, 255, 255, 0.8);
            margin-bottom: 2rem;
            max-width: 700px;
            margin-left: auto;
            margin-right: auto;
        }

        .btn-cta {
            display: inline-block;
            background: linear-gradient(135deg, var(--primary), var(--accent));
            color: white;
            padding: 1rem 2.5rem;
            font-size: 1rem;
            font-weight: 600;
            border-radius: 50px;
            text-decoration: none;
            border: none;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .btn-cta:hover {
            transform: translateY(-3px);
            box-shadow: var(--shadow-md);
        }

        /* Footer simplifié */
        .footer {
            background: linear-gradient(135deg, var(--secondary), #5D536B);
            color: white;
            padding: 3rem 2rem 1.5rem;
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
            font-size: 0.95rem;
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
            
            .mission-grid,
            .valeurs-grid,
            .footer-content {
                grid-template-columns: 1fr;
            }
            
            .hero-about h1 {
                font-size: 2rem;
            }
            
            .hero-about {
                padding: 3rem 1rem;
            }
            
            .footer-section {
                text-align: center;
            }
        }

        @media (max-width: 480px) {
            .hero-about h1 {
                font-size: 1.8rem;
            }
            
            .section-title h2 {
                font-size: 1.8rem;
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
            <a href="{{ url('/about') }}" style="color: var(--primary);">À propos</a>
            <a href="{{ url('/contact') }}">Contact</a>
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
    <section class="hero-about">
        <div class="hero-content">
            <h1>Notre Histoire</h1>
            <p>NovaWear est une boutique en ligne spécialisée dans la vente de vêtements pour femmes. Nous proposons des collections modernes et élégantes : robes, pulls, manteaux, chaussures et accessoires. Toutes nos pièces sont sélectionnées pour leur qualité et leur style. Notre objectif est de vous aider à trouver des vêtements qui vous ressemblent, à des prix accessibles. Que ce soit pour le quotidien ou les occasions spéciales, NovaWear vous accompagne avec des produits tendance et un service client à votre écoute.</p>
        </div>
    </section>

    <!-- Mission Section -->
    <section class="mission-section">
        <div class="mission-grid">
            <div class="mission-content">
                <h2>Notre Mission</h2>
                <ul class="mission-list">
                    <li><i class="fas fa-check"></i> Des designs exclusifs créés par nos stylistes talentueux</li>
                    <li><i class="fas fa-check"></i> Des matières premium et durables pour un confort optimal</li>
                    <li><i class="fas fa-check"></i> Un service client dédié disponible 7j/7</li>
                </ul>
                <p>Nous ne créons pas simplement des vêtements, nous concevons des expériences qui célèbrent votre individualité et votre style unique.</p>
            </div>
            
            <div class="mission-image">
                <img src="https://images.unsplash.com/photo-1556742049-0cfed4f6a45d?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80" alt="Notre équipe NovaWear">
            </div>
        </div>
    </section>

    <!-- Valeurs Section -->
    <section class="valeurs-section">
        <div class="section-title">
            <h2>Nos Valeurs Fondamentales</h2>
            <p>Ces principes guident chacune de nos créations</p>
        </div>
        
        <div class="valeurs-grid">
            <div class="valeur-card">
                <div class="valeur-icon">
                    <i class="fas fa-star"></i>
                </div>
                <h3>Excellence du Design</h3>
                <p>Chaque pièce est conçue avec une attention méticuleuse aux détails, alliant esthétique et fonctionnalité.</p>
            </div>
            
            <div class="valeur-card">
                <div class="valeur-icon">
                    <i class="fas fa-leaf"></i>
                </div>
                <h3>Mode Responsable</h3>
                <p>Nous nous engageons pour une mode durable avec des matériaux respectueux de l'environnement.</p>
            </div>
            
            <div class="valeur-card">
                <div class="valeur-icon">
                    <i class="fas fa-heart"></i>
                </div>
                <h3>Expérience Client</h3>
                <p>Votre satisfaction est notre priorité. Nous créons des expériences d'achat mémorables.</p>
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="cta-section">
        <div class="cta-content">
            <h2>Rejoignez la Révolution de la Mode</h2>
            <p>Découvrez nos collections exclusives et laissez-vous inspirer par l'élégance moderne de NovaWear.</p>
            <button class="btn-cta" onclick="window.location.href='{{ route('shop') }}'">
                <i class="fas fa-shopping-bag"></i> Explorer la Collection
            </button>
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
                <a href="{{ url('/about') }}"><i class="fas fa-info-circle"></i> À Propos</a>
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