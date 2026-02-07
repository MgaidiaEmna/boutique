<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>NovaWear - Élégance Moderne</title>

    <!-- Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;500;600;700&family=Montserrat:wght@300;400;500&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <style>
        :root {
            --primary: #FF6B8B;        /* Rose vif */
            --primary-light: #FFE4E9;
            --secondary: #6D5D6B;      /* Mauve moderne */
            --accent: #4ECDC4;         /* Turquoise */
            --gold: #FFD166;           /* Jaune doux */
            --dark: #2A2A2A;
            --light: #FFFFFF;
            --gray-100: #F8F9FA;
            --gray-200: #F0F0F0;
            --gray-600: #666666;
            --shadow-sm: 0 4px 12px rgba(0, 0, 0, 0.08);
            --shadow-md: 0 8px 24px rgba(0, 0, 0, 0.12);
            --shadow-lg: 0 12px 32px rgba(0, 0, 0, 0.16);
            --radius: 12px;
            --radius-lg: 20px;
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
                --gray-100: #1A1A1A;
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
            background: var(--gray-100);
            color: var(--dark);
            line-height: 1.6;
            min-height: 100vh;
            transition: background 0.5s ease, color 0.5s ease;
            overflow-x: hidden;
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
            opacity: 0.1;
            filter: blur(60px);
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

        /* Geometric pattern overlay */
        .geometric-pattern {
            position: fixed;
            width: 100%;
            height: 100%;
            background-image: 
                radial-gradient(circle at 25% 25%, var(--primary-light) 2px, transparent 2px),
                radial-gradient(circle at 75% 75%, var(--primary-light) 2px, transparent 2px);
            background-size: 80px 80px;
            opacity: 0.03;
            z-index: -1;
        }

        /* NAVBAR MODERNE */
        header {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            padding: 25px 80px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            position: sticky;
            top: 0;
            z-index: 1000;
            border-bottom: 1px solid rgba(255, 107, 139, 0.1);
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
        }

        @media (prefers-color-scheme: dark) {
            header {
                background: rgba(18, 18, 18, 0.95);
                border-bottom: 1px solid rgba(255, 143, 163, 0.1);
            }
        }

        header.scrolled {
            padding: 15px 80px;
            box-shadow: var(--shadow-md);
            background: rgba(255, 255, 255, 0.98);
        }

        @media (prefers-color-scheme: dark) {
            header.scrolled {
                background: rgba(18, 18, 18, 0.98);
            }
        }

        header .logo {
            font-family: 'Playfair Display', serif;
            font-size: 32px;
            font-weight: 700;
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            letter-spacing: -0.5px;
            position: relative;
            padding: 10px 0;
        }

        header .logo::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            width: 40px;
            height: 3px;
            background: linear-gradient(90deg, var(--primary), var(--accent));
            border-radius: 2px;
        }

        header nav {
            display: flex;
            gap: 40px;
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

        header nav a::before {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            width: 0;
            height: 2px;
            background: linear-gradient(90deg, var(--primary), var(--accent));
            transition: width 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            border-radius: 1px;
        }

        header nav a:hover {
            color: var(--primary);
        }

        header nav a:hover::before {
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

        .icon-wrapper {
            position: relative;
            width: 44px;
            height: 44px;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .icon-wrapper i {
            font-size: 18px;
            color: var(--dark);
            transition: all 0.3s ease;
        }

        .icon-wrapper:hover i {
            color: var(--primary);
            transform: scale(1.1);
        }

        .icon-wrapper::after {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            border-radius: 50%;
            background: var(--gray-200);
            z-index: -1;
            transition: all 0.3s ease;
        }

        @media (prefers-color-scheme: dark) {
            .icon-wrapper::after {
                background: var(--gray-200);
            }
        }

        .icon-wrapper:hover::after {
            background: linear-gradient(135deg, var(--primary-light), var(--gray-200));
            transform: scale(1.1);
        }

        /* Bouton de déconnexion élégant */
        .logout-btn {
            background: linear-gradient(135deg, var(--primary), var(--accent));
            color: white;
            border: none;
            padding: 12px 28px;
            border-radius: 25px;
            cursor: pointer;
            font-weight: 500;
            font-size: 14px;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 10px;
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            box-shadow: var(--shadow-sm);
            position: relative;
            overflow: hidden;
        }

        .logout-btn::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.2), transparent);
            transition: left 0.6s ease;
        }

        .logout-btn:hover::before {
            left: 100%;
        }

        .logout-btn:hover {
            transform: translateY(-3px);
            box-shadow: var(--shadow-md);
            background: linear-gradient(135deg, var(--accent), var(--primary));
        }

        .logout-form {
            display: inline;
        }

        .cart-badge {
            position: absolute;
            top: -5px;
            right: -5px;
            background: var(--primary);
            color: white;
            border-radius: 50%;
            width: 20px;
            height: 20px;
            font-size: 11px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 600;
            border: 2px solid var(--light);
        }

        @media (prefers-color-scheme: dark) {
            .cart-badge {
                border: 2px solid var(--light);
            }
        }

        /* HERO MODERNE */
        .hero {
            min-height: 90vh;
            display: flex;
            align-items: center;
            position: relative;
            padding: 0 80px;
            overflow: hidden;
        }

        .hero-background {
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: linear-gradient(135deg, var(--primary-light) 0%, rgba(255, 255, 255, 0) 50%);
            z-index: -1;
        }

        @media (prefers-color-scheme: dark) {
            .hero-background {
                background: linear-gradient(135deg, var(--primary-light) 0%, rgba(18, 18, 18, 0) 50%);
            }
        }

        .hero-content {
            max-width: 1200px;
            margin: 0 auto;
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 80px;
            align-items: center;
        }

        .hero-text {
            animation: fadeInUp 1s ease-out;
        }

        .hero-text h1 {
            font-family: 'Playfair Display', serif;
            font-size: 64px;
            font-weight: 700;
            margin-bottom: 25px;
            line-height: 1.1;
            background: linear-gradient(135deg, var(--primary), var(--secondary), var(--accent));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            background-size: 200% auto;
            animation: gradientShift 5s ease-in-out infinite;
        }

        .hero-text p {
            font-size: 18px;
            color: var(--gray-600);
            margin-bottom: 40px;
            line-height: 1.7;
            max-width: 500px;
        }

        .hero-buttons {
            display: flex;
            gap: 20px;
            margin-top: 30px;
        }

        .hero-btn {
            padding: 18px 36px;
            border-radius: 30px;
            font-size: 16px;
            font-weight: 600;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 12px;
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            position: relative;
            overflow: hidden;
        }

        .hero-btn-primary {
            background: linear-gradient(135deg, var(--primary), var(--accent));
            color: white;
            border: none;
            box-shadow: var(--shadow-md);
        }

        .hero-btn-primary:hover {
            transform: translateY(-5px);
            box-shadow: var(--shadow-lg);
            background: linear-gradient(135deg, var(--accent), var(--primary));
        }

        .hero-btn-secondary {
            background: transparent;
            color: var(--secondary);
            border: 2px solid var(--secondary);
        }

        .hero-btn-secondary:hover {
            background: var(--secondary);
            color: white;
            transform: translateY(-5px);
            box-shadow: var(--shadow-md);
        }

        .hero-image-container {
            position: relative;
            animation: floatImage 6s ease-in-out infinite;
        }

        .hero-image {
            width: 100%;
            height: 500px;
            border-radius: var(--radius-lg);
            overflow: hidden;
            box-shadow: var(--shadow-lg);
            position: relative;
        }

        .hero-image::before {
            content: '';
            position: absolute;
            top: -10px;
            left: -10px;
            right: -10px;
            bottom: -10px;
            background: linear-gradient(45deg, var(--primary), var(--accent), var(--gold));
            border-radius: var(--radius-lg);
            z-index: -1;
            opacity: 0.3;
            filter: blur(20px);
        }

        .hero-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 1s ease;
        }

        .hero-image-container:hover .hero-image img {
            transform: scale(1.05);
        }

        /* FEATURES SECTION */
        .features {
            padding: 100px 80px;
            background: var(--light);
            position: relative;
        }

        .features::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 1px;
            background: linear-gradient(90deg, transparent, var(--primary-light), transparent);
        }

        .section-title {
            text-align: center;
            margin-bottom: 60px;
        }

        .section-title h2 {
            font-family: 'Playfair Display', serif;
            font-size: 42px;
            font-weight: 600;
            margin-bottom: 20px;
            color: var(--dark);
            position: relative;
            display: inline-block;
        }

        .section-title h2::after {
            content: '';
            position: absolute;
            bottom: -10px;
            left: 50%;
            transform: translateX(-50%);
            width: 80px;
            height: 3px;
            background: linear-gradient(90deg, var(--primary), var(--accent));
            border-radius: 2px;
        }

        .section-title p {
            color: var(--gray-600);
            max-width: 600px;
            margin: 0 auto;
            font-size: 16px;
        }

        .features-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 40px;
            max-width: 1200px;
            margin: 0 auto;
        }

        .feature-card {
            background: var(--light);
            padding: 40px 30px;
            border-radius: var(--radius);
            text-align: center;
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            border: 1px solid var(--gray-200);
            position: relative;
            overflow: hidden;
        }

        .feature-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: linear-gradient(90deg, var(--primary), var(--accent));
            transform: scaleX(0);
            transform-origin: left;
            transition: transform 0.4s ease;
        }

        .feature-card:hover::before {
            transform: scaleX(1);
        }

        .feature-card:hover {
            transform: translateY(-10px);
            box-shadow: var(--shadow-lg);
            border-color: transparent;
        }

        .feature-icon {
            width: 70px;
            height: 70px;
            background: linear-gradient(135deg, var(--primary-light), var(--gray-100));
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 25px;
            color: var(--primary);
            font-size: 28px;
            transition: all 0.3s ease;
        }

        .feature-card:hover .feature-icon {
            background: linear-gradient(135deg, var(--primary), var(--accent));
            color: white;
            transform: scale(1.1) rotate(5deg);
        }

        .feature-card h3 {
            font-family: 'Playfair Display', serif;
            font-size: 22px;
            font-weight: 600;
            margin-bottom: 15px;
            color: var(--dark);
        }

        .feature-card p {
            color: var(--gray-600);
            line-height: 1.6;
        }

        /* CATEGORIES MODERNES */
        .categories-section {
            padding: 100px 80px;
            background: var(--gray-100);
        }

        .categories-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 30px;
            max-width: 1200px;
            margin: 0 auto;
        }

        .category-card {
            position: relative;
            border-radius: var(--radius);
            overflow: hidden;
            height: 300px;
            cursor: pointer;
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .category-card:hover {
            transform: translateY(-10px);
            box-shadow: var(--shadow-lg);
        }

        .category-image {
            width: 100%;
            height: 100%;
            position: relative;
        }

        .category-image::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: linear-gradient(to top, rgba(0,0,0,0.8), transparent);
            z-index: 1;
            opacity: 0.7;
            transition: opacity 0.4s ease;
        }

        .category-card:hover .category-image::before {
            opacity: 0.5;
        }

        .category-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.6s ease;
        }

        .category-card:hover .category-image img {
            transform: scale(1.1);
        }

        .category-content {
            position: absolute;
            bottom: 0;
            left: 0;
            right: 0;
            padding: 30px;
            z-index: 2;
            color: white;
        }

        .category-content h3 {
            font-family: 'Playfair Display', serif;
            font-size: 24px;
            font-weight: 600;
            margin-bottom: 10px;
            opacity: 0.9;
        }

        .category-content p {
            font-size: 14px;
            opacity: 0.8;
            margin-bottom: 15px;
        }

        .category-link {
            color: var(--gold);
            text-decoration: none;
            font-weight: 500;
            font-size: 14px;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            transition: all 0.3s ease;
        }

        .category-link:hover {
            gap: 12px;
            color: white;
        }

        /* PRODUCTS MODERNES */
        .products-section {
            padding: 100px 80px;
            background: var(--light);
        }

        .products-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 50px;
            flex-wrap: wrap;
            gap: 20px;
        }

        .products-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 30px;
            max-width: 1200px;
            margin: 0 auto;
        }

        .product-card {
            background: var(--light);
            border-radius: var(--radius);
            overflow: hidden;
            position: relative;
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            border: 1px solid var(--gray-200);
        }

        .product-card:hover {
            transform: translateY(-10px);
            box-shadow: var(--shadow-lg);
            border-color: transparent;
        }

        .product-card::before {
            content: '';
            position: absolute;
            inset: -1px;
            background: linear-gradient(45deg, var(--primary), var(--accent), var(--gold));
            border-radius: var(--radius);
            z-index: -1;
            opacity: 0;
            transition: opacity 0.4s ease;
        }

        .product-card:hover::before {
            opacity: 0.3;
        }

        .product-image {
            height: 250px;
            position: relative;
            overflow: hidden;
        }

        .product-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.6s ease;
        }

        .product-card:hover .product-image img {
            transform: scale(1.05);
        }

        .product-badge {
            position: absolute;
            top: 15px;
            right: 15px;
            background: var(--primary);
            color: white;
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
            z-index: 2;
        }

        .product-content {
            padding: 25px;
        }

        .product-category {
            display: inline-block;
            color: var(--accent);
            font-size: 12px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 1px;
            margin-bottom: 8px;
        }

        .product-title {
            font-family: 'Playfair Display', serif;
            font-size: 18px;
            font-weight: 600;
            margin-bottom: 10px;
            color: var(--dark);
            line-height: 1.4;
        }

        .product-price {
            font-size: 20px;
            font-weight: 700;
            color: var(--primary);
            margin-bottom: 15px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .product-price .old-price {
            font-size: 16px;
            color: var(--gray-600);
            text-decoration: line-through;
            font-weight: 400;
        }

        .product-actions {
            display: flex;
            gap: 10px;
            margin-top: 15px;
        }

        .product-btn {
            flex: 1;
            padding: 12px;
            border-radius: var(--radius);
            border: none;
            font-weight: 500;
            cursor: pointer;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
        }

        .add-to-cart {
            background: linear-gradient(135deg, var(--primary), var(--accent));
            color: white;
        }

        .add-to-cart:hover {
            background: linear-gradient(135deg, var(--accent), var(--primary));
            transform: translateY(-2px);
        }

        .view-details {
            background: transparent;
            color: var(--secondary);
            border: 1px solid var(--secondary);
        }

        .view-details:hover {
            background: var(--secondary);
            color: white;
            transform: translateY(-2px);
        }

        /* FOOTER MODERNE */
        .footer {
            background: linear-gradient(135deg, var(--secondary), #5D536B);
            color: white;
            padding: 80px 80px 30px;
            position: relative;
        }

        .footer::before {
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
            grid-template-columns: repeat(4, 1fr);
            gap: 40px;
            max-width: 1200px;
            margin: 0 auto;
        }

        .footer-section h4 {
            font-family: 'Playfair Display', serif;
            font-size: 20px;
            font-weight: 600;
            margin-bottom: 25px;
            color: var(--gold);
            position: relative;
            padding-bottom: 15px;
        }

        .footer-section h4::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            width: 40px;
            height: 2px;
            background: var(--primary);
        }

        .footer-section p, .footer-section a {
            color: rgba(255, 255, 255, 0.8);
            margin-bottom: 12px;
            display: block;
            text-decoration: none;
            transition: all 0.3s ease;
            line-height: 1.6;
        }

        .footer-section a:hover {
            color: white;
            transform: translateX(5px);
        }

        .footer-section i {
            margin-right: 10px;
            color: var(--gold);
            width: 20px;
            text-align: center;
        }

        .social-links {
            display: flex;
            gap: 15px;
            margin-top: 20px;
        }

        .social-link {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.1);
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            transition: all 0.3s ease;
            text-decoration: none;
        }

        .social-link:hover {
            background: var(--primary);
            transform: translateY(-3px);
        }

        .newsletter-form {
            margin-top: 20px;
        }

        .newsletter-input {
            width: 100%;
            padding: 12px 15px;
            border: none;
            border-radius: 25px;
            background: rgba(255, 255, 255, 0.1);
            color: white;
            margin-bottom: 10px;
        }

        .newsletter-input::placeholder {
            color: rgba(255, 255, 255, 0.6);
        }

        .newsletter-btn {
            width: 100%;
            padding: 12px;
            background: linear-gradient(135deg, var(--primary), var(--accent));
            color: white;
            border: none;
            border-radius: 25px;
            font-weight: 500;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .newsletter-btn:hover {
            background: linear-gradient(135deg, var(--accent), var(--primary));
            transform: translateY(-2px);
        }

        .footer-bottom {
            text-align: center;
            margin-top: 60px;
            padding-top: 30px;
            border-top: 1px solid rgba(255, 255, 255, 0.1);
            color: rgba(255, 255, 255, 0.6);
            font-size: 14px;
            max-width: 1200px;
            margin: 60px auto 0;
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
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            color: var(--dark);
            font-size: 20px;
            box-shadow: var(--shadow-sm);
        }

        .theme-btn:hover {
            transform: scale(1.1) rotate(180deg);
            background: var(--primary);
            color: white;
            box-shadow: var(--shadow-md);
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

        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes floatImage {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-20px); }
        }

        @keyframes gradientShift {
            0%, 100% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
        }

        /* Responsive */
        @media (max-width: 1200px) {
            .hero-content {
                grid-template-columns: 1fr;
                gap: 50px;
                text-align: center;
            }
            
            .hero-text p {
                margin: 0 auto 40px;
            }
            
            .hero-buttons {
                justify-content: center;
            }
            
            .features-grid,
            .categories-grid,
            .products-grid,
            .footer-content {
                grid-template-columns: repeat(2, 1fr);
            }
            
            .hero-image {
                height: 400px;
            }
        }

        @media (max-width: 992px) {
            header, .hero, .features, .categories-section, .products-section, .footer {
                padding-left: 40px;
                padding-right: 40px;
            }
            
            .hero-text h1 {
                font-size: 48px;
            }
            
            .section-title h2 {
                font-size: 36px;
            }
        }

        @media (max-width: 768px) {
            header {
                padding: 20px;
                flex-direction: column;
                gap: 20px;
            }
            
            header.scrolled {
                padding: 15px 20px;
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
                padding: 0 20px;
                min-height: auto;
                padding-top: 40px;
                padding-bottom: 40px;
            }
            
            .hero-text h1 {
                font-size: 36px;
            }
            
            .hero-image {
                height: 300px;
            }
            
            .features, .categories-section, .products-section {
                padding: 60px 20px;
            }
            
            .features-grid,
            .categories-grid,
            .products-grid,
            .footer-content {
                grid-template-columns: 1fr;
                gap: 30px;
            }
            
            .footer {
                padding: 60px 20px 30px;
            }
            
            .hero-buttons {
                flex-direction: column;
                align-items: center;
            }
            
            .hero-btn {
                width: 100%;
                max-width: 300px;
                justify-content: center;
            }
        }

        @media (max-width: 480px) {
            .hero-text h1 {
                font-size: 28px;
            }
            
            .section-title h2 {
                font-size: 28px;
            }
            
            .feature-card {
                padding: 30px 20px;
            }
            
            .category-card {
                height: 250px;
            }
            
            .product-actions {
                flex-direction: column;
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

    <!-- Geometric pattern overlay -->
    <div class="geometric-pattern"></div>

    <!-- Theme Toggle -->
    <div class="theme-toggle">
        <button class="theme-btn" id="themeToggle" aria-label="Toggle dark mode">
            <i class="fas fa-moon"></i>
        </button>
    </div>

    <!-- NAVBAR MODERNE -->
    <header>
        <div class="logo">NovaWear</div>
        
        
            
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

    <!-- HERO MODERNE -->
    <section class="hero">
        <div class="hero-background"></div>
        <div class="hero-content">
            <div class="hero-text">
                <h1>L'Élégance Redéfinie</h1>
                <p>Découvrez la collection NovaWear, où chaque pièce raconte une histoire d'élégance moderne et de confiance retrouvée.</p>
                <div class="hero-buttons">
                    <a href="{{ route('login') }}" class="hero-btn hero-btn-primary">
                        <i class="fas fa-store"></i> Explorer la Collection
                    </a>
                    
                </div>
            </div>
            <div class="hero-image-container">
                <div class="hero-image">
                    <img src="{{ asset('assets/images/aa.jpg') }}" alt="Collection NovaWear">
                </div>
            </div>
        </div>
    </section>

   

    <!-- CATEGORIES MODERNES -->
    <section class="categories-section">
        <div class="section-title">
            <h2>Nos Collections</h2>
            <p>Découvrez nos différentes collections pour chaque occasion</p>
        </div>
        
        <div class="categories-grid">
            <div class="category-card" onclick="window.location.href='{{ route('login') }}?category=nouveautes'">
                <div class="category-image">
                    <img src="https://images.unsplash.com/photo-1445205170230-053b83016050?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80" alt="Nouveautés">
                </div>
                <div class="category-content">
                    <h3>Nouveautés</h3>
                    <p>Découvrez les dernières tendances de la saison</p>
                    <a href="{{ route('login') }}?category=nouveautes" class="category-link">
                        Voir la collection <i class="fas fa-arrow-right"></i>
                    </a>
                </div>
            </div>
            
            <div class="category-card" onclick="window.location.href='{{ route('login') }}?category=pulls'">
                <div class="category-image">
                    <img src="https://images.unsplash.com/photo-1576566588028-4147f3842f27?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80" alt="Pulls & Cardigans">
                </div>
                <div class="category-content">
                    <h3>Pulls & Cardigans</h3>
                    <p>Des pièces chaleureuses et élégantes pour l'hiver</p>
                    <a href="{{ route('login') }}?category=pulls" class="category-link">
                        Voir la collection <i class="fas fa-arrow-right"></i>
                    </a>
                </div>
            </div>
            
            <div class="category-card" onclick="window.location.href='{{ route('login') }}?category=chaussures'">
                <div class="category-image">
                    <img src="https://images.unsplash.com/photo-1543163521-1bf539c55dd2?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80" alt="Chaussures">
                </div>
                <div class="category-content">
                    <h3>Chaussures</h3>
                    <p>Des modèles confortables et tendance pour toutes les occasions</p>
                    <a href="{{ route('login') }}?category=chaussures" class="category-link">
                        Voir la collection <i class="fas fa-arrow-right"></i>
                    </a>
                </div>
            </div>

            
            
            <div class="category-card" onclick="window.location.href='{{ route('login') }}?category=accessoires'">
                <div class="category-image">
                    <img src="assets/images/asse.jpg" alt="Accessoires">
                </div>
                <div class="category-content">
                    <h3>Accessoires</h3>
                    <p>Des pièces uniques pour compléter votre style</p>
                    <a href="{{ route('login') }}?category=accessoires" class="category-link">
                        Voir la collection <i class="fas fa-arrow-right"></i>
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- PRODUCTS MODERNES -->
    <section class="products-section">
        <div class="products-header">
            <div class="section-title" style="text-align: left;">
                <h2>Produits Phares</h2>
                <p>Nos best-sellers de la saison</p>
            </div>
            <a href="{{ route('login') }}" class="hero-btn hero-btn-secondary">
                <i class="fas fa-store"></i> Voir tous les produits
            </a>
        </div>
        
        <div class="products-grid">
            <div class="product-card">
                <div class="product-image">
                    <img src="{{ asset('assets/images/aviator.jpg') }}" alt="Veste Cuir">
                    <span class="product-badge">Best-seller</span>
                </div>
                <div class="product-content">
                    <span class="product-category">Vestes</span>
                    <h3 class="product-title">Veste Cuir Aviator</h3>
                    <div class="product-price">
                        150dt
                        <span class="old-price">180dt</span>
                    </div>
                    
                </div>
            </div>
            
            <div class="product-card">
                <div class="product-image">
                    <img src="{{ asset('assets/images/nike.jpg') }}" alt="Nike Jordan">
                    <span class="product-badge">Nouveau</span>
                </div>
                <div class="product-content">
                    <span class="product-category">Chaussures</span>
                    <h3 class="product-title">Nike Jordan Edition Limitée</h3>
                    <div class="product-price">
                        170dt
                    </div>
                  
                    
                </div>
            </div>
            
            <div class="product-card">
                <div class="product-image">
                    <img src="{{ asset('assets/images/set.jpg') }}" alt="Set Marron">
                    <span class="product-badge">Promotion</span>
                </div>
                <div class="product-content">
                    <span class="product-category">Ensembles</span>
                    <h3 class="product-title">Set Marron Élégant</h3>
                    <div class="product-price">
                        120dt
                        <span class="old-price">150dt</span>
                    </div>
                    
                </div>
            </div>

             <div class="product-card">
                <div class="product-image">
                    <img src="{{ asset('assets/images/blue.jpg') }}" alt="Set Marron">
                    <span class="product-badge">Promotion</span>
                </div>
                <div class="product-content">
                    <span class="product-category">pull</span>
                    <h3 class="product-title">pull bleu</h3>
                    <div class="product-price">
                       50dt
                        <span class="old-price">100dt</span>
                    </div>
                    
                </div>
            </div>

             <div class="product-card">
                <div class="product-image">
                    <img src="{{ asset('assets/images/robe.jpg') }}" alt="Set Marron">
                    <span class="product-badge">Promotion</span>
                </div>
                <div class="product-content">
                    <span class="product-category">Robe</span>
                    <h3 class="product-title">Robe Rouge</h3>
                    <div class="product-price">
                        120dt
                        <span class="old-price">150dt</span>
                    </div>
                    
                </div>
            </div>
            
            <div class="product-card">
                <div class="product-image">
                    <img src="{{ asset('assets/images/manteau.jpg') }}" alt="Manteau Beige">
                </div>
                <div class="product-content">
                    <span class="product-category">Manteaux</span>
                    <h3 class="product-title">Manteau Beige d'Hiver</h3>
                    <div class="product-price">
                        90dt
                    </div>
                    <div class="product-actions">
                        
                </div>
            </div>

        </div>
    </section>

    <!-- FOOTER MODERNE -->
    <footer class="footer">
        <div class="footer-content">
            <div class="footer-section">
                <h4>NovaWear</h4>
                <p>Mode élégante et moderne pour la femme contemporaine. Des collections uniques pour chaque occasion.</p>
               
            </div>
            
            <div class="footer-section">
                <h4>Liens rapides</h4>
                <a href="{{ route('login') }}><i class="fas fa-home"></i> Accueil</a>
                <a href="{{ route('login') }}"><i class="fas fa-store"></i> Boutique</a>
                <a href="{{ route('about') }}"><i class="fas fa-info-circle"></i> À propos</a>
                <a href="/contact"><i class="fas fa-envelope"></i> Contact</a>
            </div>
            
            
            
            <div class="footer-section">
                <h4>Contact</h4>
                <p><i class="fas fa-map-marker-alt"></i> 123 Avenue de la Mode, 75001 Paris</p>
                <p><i class="fas fa-phone"></i> +33 1 23 45 67 89</p>
                <p><i class="fas fa-envelope"></i> novawear@gmail.com</p>
                
            </div>
        </div>
        
        <div class="footer-bottom">
            <p>&copy; NovaWear. Tous droits réservés. | Conçu avec <i class="fas fa-heart" style="color: var(--primary);"></i> pour l'élégance moderne</p>
        </div>
    </footer>

    <script>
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
                document.documentElement.style.setProperty('--gray-100', '#1A1A1A');
                document.documentElement.style.setProperty('--gray-200', '#2D2D2D');
                document.documentElement.style.setProperty('--gray-600', '#A0A0A0');
                
                document.body.style.background = 'var(--gray-100)';
            } else {
                document.documentElement.style.setProperty('--primary', '#FF6B8B');
                document.documentElement.style.setProperty('--primary-light', '#FFE4E9');
                document.documentElement.style.setProperty('--secondary', '#6D5D6B');
                document.documentElement.style.setProperty('--accent', '#4ECDC4');
                document.documentElement.style.setProperty('--gold', '#FFD166');
                document.documentElement.style.setProperty('--dark', '#2A2A2A');
                document.documentElement.style.setProperty('--light', '#FFFFFF');
                document.documentElement.style.setProperty('--gray-100', '#F8F9FA');
                document.documentElement.style.setProperty('--gray-200', '#F0F0F0');
                document.documentElement.style.setProperty('--gray-600', '#666666');
                
                document.body.style.background = 'var(--gray-100)';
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

        // Gestion du panier
        let cart = JSON.parse(localStorage.getItem('novaWearCart')) || [];
        
        function updateCartCount() {
            const totalItems = cart.reduce((sum, item) => sum + (item.quantity || 1), 0);
            document.getElementById('cartCount').textContent = totalItems;
        }
        
        function addToCart(productId) {
            const productName = getProductName(productId);
            const productPrice = getProductPrice(productId);
            
            const existingItem = cart.find(item => item.id === productId);
            
            if (existingItem) {
                existingItem.quantity = (existingItem.quantity || 1) + 1;
            } else {
                cart.push({
                    id: productId,
                    name: productName,
                    price: productPrice,
                    quantity: 1
                });
            }
            
            localStorage.setItem('novaWearCart', JSON.stringify(cart));
            updateCartCount();
            
            // Animation d'ajout
            const btn = event.target.closest('.add-to-cart');
            const originalHTML = btn.innerHTML;
            btn.innerHTML = '<i class="fas fa-check"></i> Ajouté !';
            btn.style.background = 'linear-gradient(135deg, var(--accent), var(--primary))';
            
            setTimeout(() => {
                btn.innerHTML = originalHTML;
                btn.style.background = 'linear-gradient(135deg, var(--primary), var(--accent))';
            }, 1500);
            
            // Notification
            showNotification(`${productName} a été ajouté au panier !`);
        }
        
        function getProductName(productId) {
            const names = {
                'aviator': 'Veste Cuir Aviator',
                'nike': 'Nike Jordan Edition Limitée',
                'set': 'Set Marron Élégant',
                'manteau': 'Manteau Beige d\'Hiver'
            };
            return names[productId] || 'Produit';
        }
        
        function getProductPrice(productId) {
            const prices = {
                'aviator': 150,
                'nike': 170,
                'set': 120,
                'manteau': 90
            };
            return prices[productId] || 0;
        }
        
        function viewCart() {
            if (cart.length === 0) {
                alert('Votre panier est vide. Ajoutez des produits pour commencer vos achats !');
            } else {
                const total = cart.reduce((sum, item) => sum + (item.price * (item.quantity || 1)), 0);
                const itemsCount = cart.reduce((sum, item) => sum + (item.quantity || 1), 0);
                alert(`Vous avez ${itemsCount} article(s) dans votre panier.\nTotal: ${total.toFixed(2)} €`);
            }
        }
        
        function viewProduct(productId) {
            window.location.href = `{{ route('shop') }}#product-${productId}`;
        }
        
        function openSearch() {
            const searchTerm = prompt('Que cherchez-vous ?');
            if (searchTerm) {
                window.location.href = `{{ route('shop') }}?search=${encodeURIComponent(searchTerm)}`;
            }
        }
        
        function showNotification(message) {
            const notification = document.createElement('div');
            notification.style.cssText = `
                position: fixed;
                top: 20px;
                right: 20px;
                background: linear-gradient(135deg, var(--primary), var(--accent));
                color: white;
                padding: 1rem 1.5rem;
                border-radius: var(--radius);
                box-shadow: var(--shadow-lg);
                z-index: 10000;
                animation: slideIn 0.3s ease;
                display: flex;
                align-items: center;
                gap: 10px;
                max-width: 350px;
            `;
            notification.innerHTML = `
                <i class="fas fa-check-circle"></i>
                <span>${message}</span>
            `;
            document.body.appendChild(notification);
            
            setTimeout(() => {
                notification.style.animation = 'slideOut 0.3s ease';
                setTimeout(() => notification.remove(), 300);
            }, 3000);
        }
        
        // Confirmation avant déconnexion
        document.querySelector('.logout-form')?.addEventListener('submit', function(e) {
            if (!confirm('Êtes-vous sûr de vouloir vous déconnecter?')) {
                e.preventDefault();
            }
        });
        
        // Header scroll effect
        window.addEventListener('scroll', () => {
            const header = document.querySelector('header');
            if (window.scrollY > 50) {
                header.classList.add('scrolled');
            } else {
                header.classList.remove('scrolled');
            }
        });
        
        // Initialize everything
        document.addEventListener('DOMContentLoaded', function() {
            loadThemePreference();
            updateCartCount();
            
            // Animate elements on scroll
            const observerOptions = {
                threshold: 0.1,
                rootMargin: '0px 0px -50px 0px'
            };
            
            const observer = new IntersectionObserver((entries) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        entry.target.style.opacity = '1';
                        entry.target.style.transform = 'translateY(0)';
                    }
                });
            }, observerOptions);
            
            // Observe elements
            document.querySelectorAll('.feature-card, .category-card, .product-card').forEach(el => {
                el.style.opacity = '0';
                el.style.transform = 'translateY(20px)';
                el.style.transition = 'all 0.6s ease-out';
                observer.observe(el);
            });
            
            // Newsletter form
            document.querySelector('.newsletter-btn').addEventListener('click', function() {
                const email = document.querySelector('.newsletter-input').value;
                if (email && email.includes('@')) {
                    alert('Merci de vous être abonné à notre newsletter !');
                    document.querySelector('.newsletter-input').value = '';
                } else {
                    alert('Veuillez entrer une adresse email valide.');
                }
            });
        });
    </script>
    
    <style>
        @keyframes slideIn {
            from {
                transform: translateX(100%);
                opacity: 0;
            }
            to {
                transform: translateX(0);
                opacity: 1;
            }
        }
        
        @keyframes slideOut {
            from {
                transform: translateX(0);
                opacity: 1;
            }
            to {
                transform: translateX(100%);
                opacity: 0;
            }
        }
    </style>
</body>
</html>