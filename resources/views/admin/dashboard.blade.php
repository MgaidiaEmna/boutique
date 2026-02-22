<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ShopAdmin - Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --primary: #FF6B8B;
            --primary-light: #FFE4E9;
            --secondary: #6D5D6B;
            --dark: #2A2A2A;
            --radius: 12px;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #FFE4E9 0%, #FFF8F0 100%);
            min-height: 100vh;
            margin: 0;
            padding: 0;
        }

        .dashboard-container {
            display: flex;
            min-height: 100vh;
        }

        .sidebar {
            width: 250px;
            background: white;
            padding: 2rem 1.5rem;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
            display: flex;
            flex-direction: column;
        }

        .logo {
            text-align: center;
            margin-bottom: 3rem;
            padding-bottom: 1.5rem;
            border-bottom: 1px solid #eee;
        }

        .logo h2 {
            color: var(--primary);
            font-weight: 700;
            margin: 0;
        }

        .logo p {
            color: var(--secondary);
            font-size: 0.9rem;
            margin: 0.5rem 0 0 0;
        }

        .nav-links {
            flex: 1;
            display: flex;
            flex-direction: column;
        }

        .nav-link {
            display: flex;
            align-items: center;
            gap: 1rem;
            padding: 1rem 1.5rem;
            color: var(--secondary);
            text-decoration: none;
            border-radius: var(--radius);
            margin-bottom: 0.5rem;
            transition: all 0.3s ease;
            border: 1px solid transparent;
        }

        .nav-link:hover {
            background: var(--primary-light);
            color: var(--primary);
            border-color: rgba(255, 107, 139, 0.2);
        }

        .nav-link.active {
            background: linear-gradient(135deg, var(--primary), #FF8FA3);
            color: white;
            box-shadow: 0 4px 12px rgba(255, 107, 139, 0.3);
        }

        .logout-section {
            margin-top: auto;
            padding-top: 1rem;
        }

        .logout-btn {
            background: #f8f9fa;
            border: 1px solid #dee2e6;
            border-radius: var(--radius);
            padding: 0.75rem 1.5rem;
            color: #dc3545;
            text-decoration: none;
            display: flex;
            align-items: center;
            gap: 1rem;
            transition: all 0.3s ease;
            width: 100%;
            cursor: pointer;
        }

        .logout-btn:hover {
            background: #dc3545;
            color: white;
        }

        .logout-form {
            width: 100%;
        }

        .main-content {
            flex: 1;
            padding: 2rem;
            display: flex;
            flex-direction: column;
        }

        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 3rem;
            padding-bottom: 1rem;
            border-bottom: 1px solid #eee;
        }

        .header h1 {
            color: var(--dark);
            font-weight: 700;
            margin: 0;
        }

        .user-info {
            display: flex;
            align-items: center;
            gap: 1rem;
        }

        .user-avatar {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
        }

        .center-container {
            flex: 1;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .management-buttons {
            text-align: center;
            background: white;
            padding: 3rem;
            border-radius: 20px;
            box-shadow: 0 8px 30px rgba(0, 0, 0, 0.1);
            width: 100%;
            max-width: 800px;
        }

        .management-title {
            color: var(--secondary);
            margin-bottom: 2.5rem;
            font-weight: 600;
            font-size: 1.2rem;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .buttons-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 2rem;
            margin-bottom: 2rem;
        }

        @media (max-width: 768px) {
            .buttons-grid {
                grid-template-columns: 1fr;
            }
        }

        .btn-card {
            background: white;
            border: 2px solid #e9ecef;
            border-radius: 15px;
            padding: 2rem;
            text-decoration: none;
            color: var(--dark);
            transition: all 0.3s ease;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            gap: 1rem;
            min-height: 200px;
        }

        .btn-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(255, 107, 139, 0.2);
            border-color: var(--primary);
            text-decoration: none;
            color: var(--primary);
        }

        .btn-icon {
            width: 70px;
            height: 70px;
            border-radius: 18px;
            background: var(--primary-light);
            color: var(--primary);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 2rem;
            transition: all 0.3s ease;
        }

        .btn-card:hover .btn-icon {
            background: var(--primary);
            color: white;
            transform: scale(1.1);
        }

        .btn-label {
            font-weight: 600;
            font-size: 1.1rem;
            text-align: center;
        }

        .btn-description {
            color: var(--secondary);
            font-size: 0.9rem;
            text-align: center;
            margin-top: 0.5rem;
        }

        .welcome-message {
            text-align: center;
            margin-top: 3rem;
            padding-top: 2rem;
            border-top: 1px solid #eee;
            color: var(--secondary);
            font-size: 0.95rem;
        }

        .footer {
            text-align: center;
            color: var(--secondary);
            font-size: 0.9rem;
            padding-top: 2rem;
            margin-top: 3rem;
            border-top: 1px solid #eee;
        }
    </style>
</head>
<body>
    <div class="dashboard-container">
        <!-- Sidebar -->
        <aside class="sidebar">
            <div class="logo">
                <h2>NovaWear</h2>
                <p>Tableau de bord</p>
            </div>

            <div class="nav-links">
                <a href="/dashboard" class="nav-link active">
                    <i class="fas fa-home"></i>
                    Dashboard
                </a>

                <a href="/admin/commandes" class="nav-link">
                    <i class="fas fa-shopping-cart"></i>
                    Commandes
                </a>

                <a href="/admin/clients" class="nav-link">
                    <i class="fas fa-users"></i>
                    Clients
                </a>
            </div>

            <!-- Bouton de déconnexion en bas -->
            <div class="logout-section">
                <form method="POST" action="{{ route('logout') }}" class="logout-form">
                    @csrf
                    <button type="submit" class="logout-btn">
                        <i class="fas fa-sign-out-alt"></i>
                        Déconnexion
                    </button>
                </form>
            </div>
        </aside>

        <!-- Main Content -->
        <main class="main-content">
            <!-- Header -->
            <header class="header">
                <h1>Tableau de bord</h1>
                <div class="user-info">
                   
                </div>
            </header>

            <!-- Centre de la page -->
            <div class="center-container">
                <div class="management-buttons">
                    <div class="management-title">Gestion du Boutique</div>
                    
                    <div class="buttons-grid">
                        <!-- Bouton Catégories -->
                        <a href="/addcategory" class="btn-card">
                            <div class="btn-icon">
                                <i class="fas fa-tags"></i>
                            </div>
                            <div class="btn-label">Gérer les Catégories</div>
                            <div class="btn-description">
                                Ajouter, modifier ou supprimer des catégories de produits
                            </div>
                        </a>

                        <!-- Bouton Produits -->
                        <a href="/addproduct" class="btn-card">
                            <div class="btn-icon">
                                <i class="fas fa-tshirt"></i>
                            </div>
                            <div class="btn-label">Gérer les Produits</div>
                            <div class="btn-description">
                                Ajouter, modifier ou supprimer des produits
                            </div>
                        </a>
                    </div>

                    
                </div>
            </div>
        </main>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    
    <script>
        // Animation simple au chargement
        document.addEventListener('DOMContentLoaded', function() {
            const btnCards = document.querySelectorAll('.btn-card');
            btnCards.forEach((card, index) => {
                card.style.animationDelay = `${index * 0.1}s`;
                card.style.animation = 'fadeInUp 0.5s ease-out forwards';
            });
        });

        // Ajouter le CSS pour l'animation
        const style = document.createElement('style');
        style.textContent = `
            @keyframes fadeInUp {
                from {
                    opacity: 0;
                    transform: translateY(20px);
                }
                to {
                    opacity: 1;
                    transform: translateY(0);
                }
            }
            
            .btn-card {
                opacity: 0;
            }
        `;
        document.head.appendChild(style);
    </script>
</body>
</html>