<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>NovaWear - Boutique Mode Élégante</title>

    <!-- Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;500;600;700&family=Montserrat:wght@300;400;500&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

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
            --radius-lg: 20px;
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

        /* NAVBAR ÉLÉGANTE */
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
            transition: all 0.3s ease;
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

        /* HERO ÉLÉGANT */
        .hero {
            height: 85vh;
            background: linear-gradient(rgba(0, 0, 0, 0.3), rgba(0, 0, 0, 0.3)), 
                        url("{{ asset('assets/images/first.jpg') }}") center/cover no-repeat;
            display: flex;
            align-items: center;
            padding-left: 100px;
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

        .hero-text {
            max-width: 500px;
            position: relative;
            z-index: 2;
        }

        .hero-text h1 {
            font-family: 'Playfair Display', serif;
            font-size: 56px;
            font-weight: 700;
            color: white;
            margin-bottom: 20px;
            text-shadow: 0 4px 12px rgba(0, 0, 0, 0.2);
            line-height: 1.2;
        }

        .hero-text p {
            font-size: 18px;
            color: rgba(255, 255, 255, 0.9);
            margin-bottom: 30px;
            line-height: 1.6;
        }

        .hero-text button {
            padding: 16px 40px;
            background: linear-gradient(135deg, var(--primary), var(--accent));
            color: white;
            border: none;
            border-radius: 30px;
            cursor: pointer;
            font-weight: 600;
            font-size: 16px;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            gap: 10px;
            box-shadow: var(--shadow-md);
        }

        .hero-text button a {
            color: white;
            text-decoration: none;
        }

        .hero-text button:hover {
            transform: translateY(-5px);
            box-shadow: var(--shadow-lg);
        }

        /* CATEGORIES ÉLÉGANTES */
        .categories {
            display: flex;
            justify-content: center;
            gap: 60px;
            padding: 70px 0;
            background: rgba(30, 30, 30, 0.5);
            backdrop-filter: blur(10px);
        }

        .category {
            text-align: center;
            font-weight: 500;
            color: var(--dark);
            font-size: 18px;
            position: relative;
            padding: 15px 30px;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .category::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 50%;
            transform: translateX(-50%);
            width: 0;
            height: 2px;
            background: linear-gradient(90deg, var(--primary), var(--accent));
            transition: width 0.3s ease;
        }

        .category:hover {
            color: var(--primary);
            transform: translateY(-5px);
        }

        .category:hover::after {
            width: 100%;
        }

        /* PRODUCTS ÉLÉGANTS */
        .products {
            padding: 80px;
            position: relative;
        }

        .products h2 {
            font-family: 'Playfair Display', serif;
            font-size: 42px;
            font-weight: 600;
            text-align: center;
            margin-bottom: 60px;
            color: var(--dark);
            position: relative;
            display: inline-block;
            left: 50%;
            transform: translateX(-50%);
        }

        .products h2::after {
            content: '';
            position: absolute;
            bottom: -15px;
            left: 50%;
            transform: translateX(-50%);
            width: 100px;
            height: 3px;
            background: linear-gradient(90deg, var(--primary), var(--accent));
        }

        .product-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 40px;
            max-width: 1400px;
            margin: 0 auto;
        }

        .product {
            background: var(--light);
            padding: 25px;
            text-align: center;
            border-radius: var(--radius);
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            border: 1px solid var(--gray-200);
            overflow: hidden;
            position: relative;
            box-shadow: var(--shadow-sm);
        }

        .product:hover {
            transform: translateY(-15px);
            box-shadow: var(--shadow-lg);
            border-color: transparent;
        }

        .product::before {
            content: '';
            position: absolute;
            inset: -1px;
            background: linear-gradient(45deg, var(--primary), var(--accent), var(--gold));
            border-radius: var(--radius);
            z-index: -1;
            opacity: 0;
            transition: opacity 0.4s ease;
        }

        .product:hover::before {
            opacity: 0.3;
        }

        .product img {
            width: 100%;
            height: 350px;
            object-fit: cover;
            margin-bottom: 20px;
            border-radius: var(--radius);
            transition: transform 0.5s ease;
        }

        .product:hover img {
            transform: scale(1.05);
        }

        .product h4 {
            font-family: 'Playfair Display', serif;
            font-size: 20px;
            font-weight: 600;
            margin-bottom: 10px;
            color: var(--dark);
        }

        .product span {
            font-size: 18px;
            color: var(--primary);
            font-weight: 600;
        }

        /* FOOTER ÉLÉGANT - CORRIGÉ */
        footer {
            background: linear-gradient(135deg, var(--secondary), #5D536B);
            color: white;
            padding: 60px 80px 30px;
            margin-top: 80px;
            position: relative;
        }

        footer::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: linear-gradient(90deg, var(--primary), var(--accent), var(--gold));
        }

        .footer-content {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 40px;
            max-width: 1400px;
            margin: 0 auto;
        }

        .footer-section h4 {
            font-family: 'Playfair Display', serif;
            font-size: 22px;
            font-weight: 600;
            margin-bottom: 20px;
            color: white;
            position: relative;
            display: inline-block;
        }

        .footer-section h4::after {
            content: '';
            position: absolute;
            bottom: -8px;
            left: 0;
            width: 40px;
            height: 2px;
            background: var(--primary);
        }

        .footer-section p {
            color: rgba(255, 255, 255, 0.8);
            margin-bottom: 12px;
            line-height: 1.6;
        }

        .footer-section a {
            color: rgba(255, 255, 255, 0.8);
            text-decoration: none;
            display: block;
            margin-bottom: 10px;
            transition: all 0.3s ease;
        }

        .footer-section a:hover {
            color: white;
            transform: translateX(5px);
        }

        .footer-section i {
            margin-right: 10px;
            width: 20px;
            text-align: center;
            color: var(--gold);
        }

        .footer-bottom {
            text-align: center;
            margin-top: 50px;
            padding-top: 30px;
            border-top: 1px solid rgba(255, 255, 255, 0.1);
            color: rgba(255, 255, 255, 0.6);
            font-size: 14px;
            max-width: 1400px;
            margin-left: auto;
            margin-right: auto;
        }

        /* Cart badge */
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
        @media (max-width: 1200px) {
            .product-grid {
                grid-template-columns: repeat(3, 1fr);
            }
            
            .footer-content {
                gap: 30px;
            }
        }

        @media (max-width: 992px) {
            header {
                padding: 20px 40px;
            }
            
            .products {
                padding: 60px 40px;
            }
            
            .footer-content {
                grid-template-columns: repeat(2, 1fr);
            }
            
            .hero {
                padding-left: 60px;
            }
        }

        @media (max-width: 768px) {
            header {
                flex-direction: column;
                gap: 20px;
                padding: 20px;
            }
            
            nav {
                gap: 20px;
                flex-wrap: wrap;
                justify-content: center;
            }
            
            .header-right {
                gap: 15px;
            }
            
            .product-grid {
                grid-template-columns: repeat(2, 1fr);
                gap: 30px;
            }
            
            .hero {
                padding: 40px;
                height: 70vh;
            }
            
            .hero-text h1 {
                font-size: 36px;
            }
            
            .categories {
                gap: 30px;
                padding: 50px 20px;
                flex-wrap: wrap;
            }
            
            .footer-content {
                grid-template-columns: 1fr;
                gap: 30px;
            }
            
            footer {
                padding: 50px 30px 20px;
            }
        }

        @media (max-width: 480px) {
            .product-grid {
                grid-template-columns: 1fr;
            }
            
            .hero-text h1 {
                font-size: 28px;
            }
            
            .products h2 {
                font-size: 32px;
            }
            
            .footer-section {
                text-align: center;
            }
            
            .footer-section h4::after {
                left: 50%;
                transform: translateX(-50%);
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

    <header>
        <div class="logo">NovaWear</div>
        <nav>
            <a href="/dashboard">Accueil</a>
            <a href="/boutique">Boutique</a>
            <a href="/about">À propos</a>
            <a href="/contact">Contact</a>
        </nav>
        
        
            
            {{-- Bouton de déconnexion --}}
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

    <section class="hero">
        <div class="hero-text">
            <h1>L'Élégance au Quotidien</h1>
            <p>Découvrez la mode élégante et moderne pour chaque occasion.</p>
            <button>
                <a href="{{ route('shop') }}">
                    <i class="fas fa-store"></i> Découvrir la Collection
                </a>
            </button>
        </div>
    </section>

    <section class="categories">
        <div class="category">Nouveautés Mode</div>
        <div class="category">Pulls & Cardigans</div>
        <div class="category">Chaussures</div>
        <div class="category">Accessoires</div>
    </section>

    <section class="products">
        <h2>Produits Phares</h2>

        <div class="product-grid">
            <div class="product">
                <img src="{{ asset('assets/images/aviator.jpg') }}" alt="Veste Cuir">
                <h4>Veste Cuir</h4>
                <span>150dt</span>
            </div>

            <div class="product">
                <img src="{{ asset('assets/images/nike.jpg') }}" alt="Nike Jordan">
                <h4>Nike Jordan</h4>
                <span>170dt</span>
            </div>

            <div class="product">
                <img src="{{ asset('assets/images/set.jpg') }}" alt="Set Marron">
                <h4>Set Marron</h4>
                <span>120dt</span>
            </div>

            <div class="product">
                <img src="{{ asset('assets/images/manteau.jpg') }}" alt="Manteau Beige">
                <h4>Manteau Beige</h4>
                <span>90dt</span>
            </div>

            <div class="product">
                <img src="{{ asset('assets/images/r1.jpg') }}" alt="Capuche rouge">
                <h4>Capuche rouge</h4>
                <span>35dt</span>
            </div>

            <div class="product">
                <img src="{{ asset('assets/images/r2.jpg') }}" alt="Robe djean">
                <h4>Robe djean</h4>
                <span>70dt</span>
            </div>

            <div class="product">
                <img src="{{ asset('assets/images/r3.jpg') }}" alt="pull rayé noir">
                <h4>pull rayé noir</h4>
                <span>25dt</span>
            </div>

            <div class="product">
                <img src="{{ asset('assets/images/r.jpg') }}" alt="Robe noir fleurie">
                <h4>Robe noir fleurie</h4>
                <span>70dt</span>
            </div>

            <div class="product">
                <img src="{{ asset('assets/images/r5.jpg') }}" alt="Chemise marron Modern">
                <h4>Chemise marron Modern</h4>
                <span>30dt</span>
            </div>
        </div>
    </section>

    <footer>
        <div class="footer-content">
            <div class="footer-section">
                <h4>NovaWear</h4>
                <p>Mode élégante et moderne pour la femme contemporaine. Des collections uniques pour chaque occasion.</p>
            </div>
            
            <div class="footer-section">
                <h4>Liens rapides</h4>
                <a href="{{ route('login') }}"><i class="fas fa-home"></i> Accueil</a>
                <a href="{{ route('about') }}"><i class="fas fa-info-circle"></i> À propos</a>
                <a href="/contact"><i class="fas fa-envelope"></i> Contact</a>
            </div>
            
            <div class="footer-section">
                <h4>Contact</h4>
                <p><i class="fas fa-map-marker-alt"></i> Centre ville, Tunis</p>
                <p><i class="fas fa-phone"></i> +216 50313282</p>
                <p><i class="fas fa-envelope"></i> novawear@gmail.com</p>
            </div>
        </div>
        
        <div class="footer-bottom">
            <p>&copy; NovaWear. Tous droits réservés. | Conçu avec <i class="fas fa-heart" style="color: var(--primary);"></i> pour l'élégance moderne</p>
        </div>
    </footer>

    <script>
        // Confirmation avant déconnexion
        document.querySelector('.logout-form')?.addEventListener('submit', function(e) {
            if (!confirm('Êtes-vous sûr de vouloir vous déconnecter?')) {
                e.preventDefault();
            }
        });

        // Product hover effect
        document.querySelectorAll('.product').forEach(product => {
            product.addEventListener('mouseenter', () => {
                const img = product.querySelector('img');
                img.style.transform = 'scale(1.05)';
            });
            
            product.addEventListener('mouseleave', () => {
                const img = product.querySelector('img');
                img.style.transform = 'scale(1)';
            });
        });

        // Category hover effect
        document.querySelectorAll('.category').forEach(category => {
            category.addEventListener('mouseenter', () => {
                category.style.transform = 'translateY(-5px)';
            });
            
            category.addEventListener('mouseleave', () => {
                category.style.transform = 'translateY(0)';
            });
        });

        // Initialize everything when page loads
        document.addEventListener('DOMContentLoaded', function() {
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
        });

        // Search functionality
        document.querySelector('.fa-search')?.addEventListener('click', () => {
            const searchInput = prompt('Que cherchez-vous?');
            if (searchInput) {
                alert(`Recherche pour: ${searchInput}\n\n(Cette fonctionnalité serait implémentée dans une application complète)`);
            }
        });

        // Cart functionality
        document.querySelector('.fa-shopping-cart')?.addEventListener('click', () => {
            alert('Votre panier contient 3 articles.\n\n(Cette fonctionnalité serait implémentée dans une application complète)');
        });
    </script>
</body>
</html>