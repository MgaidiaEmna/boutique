<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>ShopAdmin - Commandes</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --primary: #FF6B8B;
            --primary-light: #FFE4E9;
            --secondary: #6D5D6B;
            --dark: #2A2A2A;
            --radius: 12px;
            --danger: #ef4444;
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
            display: flex;
            flex-direction: column;
            height: 100vh;
            position: fixed;
            width: 280px;
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
            border-right: 1px solid rgba(255, 107, 139, 0.1);
            z-index: 100;
            padding: 2rem 1.5rem;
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
            background: transparent;
            color: var(--secondary);
            border: 2px solid var(--secondary);
            border-radius: 50px;
            padding: 0.75rem 1.5rem;
            font-weight: 500;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            width: 100%;
            cursor: pointer;
            font-size: 1rem;
            text-decoration: none;
        }

        .logout-btn:hover {
            background: var(--secondary);
            color: white;
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(109, 93, 107, 0.3);
        }

        .logout-form {
            width: 100%;
        }

        .main-content {
            flex: 1;
            margin-left: 280px;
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

        /* Styles pour le tableau */
        .card {
            background: white;
            border-radius: 20px;
            box-shadow: 0 8px 30px rgba(0, 0, 0, 0.1);
            border: none;
            margin-top: 1rem;
        }

        .card-header {
            background: transparent;
            border-bottom: 2px solid #f0f0f0;
            padding: 1.5rem;
        }

        .card-header h5 {
            margin: 0;
            color: var(--dark);
            font-weight: 600;
        }

        .table-responsive {
            border-radius: 20px;
            overflow: hidden;
        }

        .table {
            margin-bottom: 0;
        }

        .table thead th {
            background: #f8f9fa;
            color: var(--secondary);
            font-weight: 600;
            border-bottom: 2px solid #dee2e6;
            padding: 1rem;
        }

        .table tbody td {
            padding: 1rem;
            vertical-align: middle;
        }

        .table tbody tr:hover {
            background: #f8f9fa;
        }

        .badge-success {
            background: #d4edda;
            color: #155724;
            padding: 0.5rem 1rem;
            border-radius: 20px;
            font-size: 0.85rem;
            font-weight: 600;
        }

        .no-orders {
            text-align: center;
            padding: 4rem 2rem;
            color: var(--secondary);
        }

        .no-orders i {
            font-size: 4rem;
            margin-bottom: 1rem;
            color: var(--primary);
            opacity: 0.5;
        }

        /* Bouton d'action */
        .action-btn {
            width: 36px;
            height: 36px;
            border-radius: 8px;
            border: none;
            cursor: pointer;
            transition: all 0.3s ease;
            display: inline-flex;
            align-items: center;
            justify-content: center;
        }

        .btn-delete {
            background: #fee;
            color: var(--danger);
        }

        .btn-delete:hover {
            background: var(--danger);
            color: white;
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(239, 68, 68, 0.3);
        }

        /* Animation */
        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(10px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        @keyframes fadeOut {
            from {
                opacity: 1;
                transform: translateX(0);
            }
            to {
                opacity: 0;
                transform: translateX(100%);
            }
        }
        
        #ordersTable tbody tr {
            opacity: 0;
            animation: fadeInUp 0.3s ease-out forwards;
        }

        /* Mobile responsive */
        @media (max-width: 768px) {
            .sidebar {
                transform: translateX(-100%);
                transition: transform 0.3s ease;
            }
            
            .sidebar.active {
                transform: translateX(0);
            }
            
            .main-content {
                margin-left: 0;
                width: 100%;
                padding: 1rem;
            }
            
            .header {
                flex-direction: column;
                gap: 1rem;
                text-align: center;
            }
            
            .table-responsive {
                overflow-x: auto;
            }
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
                <a href="/dashboard" class="nav-link">
                    <i class="fas fa-home"></i>
                    Dashboard
                </a>

                <a href="/addproduct" class="nav-link">
                    <i class="fas fa-tshirt"></i>
                    Produits
                </a>

                <a href="/addcategory" class="nav-link">
                    <i class="fas fa-tags"></i>
                    Catégories
                </a>

                <a href="/admin/commandes" class="nav-link active">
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
                        <i class="fas fa-sign-out-alt"></i> Déconnexion
                    </button>
                </form>
            </div>
        </aside>

        <!-- Main Content -->
        <main class="main-content">
            <!-- Header -->
            <header class="header">
                <h1>Liste des Commandes</h1>
            </header>

            <!-- Orders Table -->
            <div class="card">
                <div class="card-header">
                    <h5>Liste des commandes</h5>
                </div>
                <div class="card-body">
                    <!-- Table -->
                    <div class="table-responsive">
                        <table class="table table-hover" id="ordersTable">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>User ID</th>
                                    <th>Client</th>
                                    <th>Montant</th>
                                    <th>Date création</th>
                                    <th>Dernière mise à jour</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($orders as $order)
                                <tr id="orderRow{{ $order->id }}">
                                    <td>{{ $order->id }}</td>
                                    <td>{{ $order->user_id }}</td>
                                    <td>
                                        @if($order->user)
                                            {{ $order->user->name }}
                                            <br>
                                            <small class="text-muted">{{ $order->user->email }}</small>
                                        @else
                                            <span class="text-muted">Utilisateur inconnu</span>
                                        @endif
                                    </td>
                                    <td>
                                        <span class="badge-success">{{ number_format($order->montant, 2) }} dt</span>
                                    </td>
                                    <td>{{ \Carbon\Carbon::parse($order->created_at)->format('d/m/Y H:i') }}</td>
                                    <td>{{ \Carbon\Carbon::parse($order->updated_at)->format('d/m/Y H:i') }}</td>
                                    <td>
                                        <button type="button" 
                                                onclick="deleteFromList({{ $order->id }})" 
                                                class="action-btn btn-delete" 
                                                title="Supprimer de la liste">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="7" class="no-orders">
                                        <i class="fas fa-shopping-cart"></i>
                                        <h3>Aucune commande trouvée</h3>
                                        <p>Les commandes apparaîtront ici une fois que des clients auront effectué des achats.</p>
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <!-- Pagination -->
                    @if(isset($orders) && method_exists($orders, 'links'))
                    <div class="mt-4">
                        {{ $orders->links() }}
                    </div>
                    @endif
                </div>
            </div>
        </main>
    </div>

    <!-- Scripts -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    
    <script>
        // Animation au chargement
        document.addEventListener('DOMContentLoaded', function() {
            const rows = document.querySelectorAll('#ordersTable tbody tr');
            rows.forEach((row, index) => {
                row.style.animationDelay = `${index * 0.05}s`;
                row.style.animation = 'fadeInUp 0.3s ease-out forwards';
            });
        });

        // Fonction de suppression UNIQUEMENT dans la liste
        function deleteFromList(orderId) {
            if (!confirm('Supprimer cette commande de la liste ?')) return;

            const row = document.getElementById(`orderRow${orderId}`);
            
            // Animation de suppression
            row.style.transition = 'all 0.5s ease';
            row.style.opacity = '0';
            row.style.transform = 'translateX(100%)';
            
            setTimeout(() => {
                row.remove();
                
                // Vérifier si le tableau est vide
                const remainingRows = document.querySelectorAll('#ordersTable tbody tr');
                if (remainingRows.length === 0) {
                    document.querySelector('#ordersTable tbody').innerHTML = `
                        <tr>
                            <td colspan="7" class="no-orders">
                                <i class="fas fa-shopping-cart"></i>
                                <h3>Aucune commande dans la liste</h3>
                                <p>Toutes les commandes ont été supprimées de l'affichage.</p>
                            </td>
                        </tr>
                    `;
                }
            }, 500);
        }
    </script>
</body>
</html>