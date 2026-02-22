<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>NovaWear - Gestion des Clients</title>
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

        .user-info {
            display: flex;
            align-items: center;
            gap: 1rem;
            background: white;
            padding: 0.5rem 1rem;
            border-radius: var(--radius);
            box-shadow: 0 2px 8px rgba(0,0,0,0.05);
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

        .user-details {
            line-height: 1.2;
        }

        .user-name {
            font-weight: 600;
            color: var(--dark);
        }

        .user-role {
            font-size: 0.8rem;
            color: var(--secondary);
        }

        /* Styles pour le tableau des clients */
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

        .table-controls {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 1.5rem;
            flex-wrap: wrap;
            gap: 1rem;
        }

        .rows-selector {
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .rows-selector select {
            border: 1px solid #dee2e6;
            border-radius: 8px;
            padding: 0.3rem 1rem;
            color: var(--dark);
        }

        .search-box {
            position: relative;
        }

        .search-box input {
            padding: 0.5rem 1rem 0.5rem 2.5rem;
            border: 1px solid #dee2e6;
            border-radius: 25px;
            width: 250px;
        }

        .search-box i {
            position: absolute;
            left: 1rem;
            top: 50%;
            transform: translateY(-50%);
            color: #adb5bd;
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

        .badge-role {
            padding: 0.5rem 1rem;
            border-radius: 20px;
            font-size: 0.85rem;
            font-weight: 500;
        }

        .badge-admin {
            background: #cff4fc;
            color: #055160;
        }

        .badge-user {
            background: #d1e7dd;
            color: #0a3622;
        }

        /* Bouton d'action - seulement suppression */
        .action-buttons {
            display: flex;
            gap: 0.5rem;
            justify-content: center;
        }

        .btn-action {
            width: 36px;
            height: 36px;
            border-radius: 10px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            transition: all 0.3s ease;
            border: 2px solid transparent;
            cursor: pointer;
            font-size: 0.9rem;
            background: white;
        }

        .btn-delete {
            background: #fee;
            color: #dc3545;
            border-color: rgba(220, 53, 69, 0.2);
        }

        .btn-delete:hover {
            background: #dc3545;
            color: white;
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(220, 53, 69, 0.3);
        }

        .stats-card {
            background: white;
            border-radius: 15px;
            padding: 1.5rem;
            margin-bottom: 1.5rem;
            box-shadow: 0 4px 15px rgba(0,0,0,0.05);
            display: flex;
            align-items: center;
            gap: 1rem;
        }

        .stats-icon {
            width: 50px;
            height: 50px;
            border-radius: 12px;
            background: var(--primary-light);
            color: var(--primary);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
        }

        .stats-info h3 {
            margin: 0;
            font-size: 1.8rem;
            font-weight: 700;
            color: var(--dark);
        }

        .stats-info p {
            margin: 0;
            color: var(--secondary);
            font-size: 0.9rem;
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

        .btn-action {
            opacity: 0;
            animation: fadeInUp 0.3s ease-out forwards;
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

                <a href="/admin/commandes" class="nav-link">
                    <i class="fas fa-shopping-cart"></i>
                    Commandes
                </a>

                <a href="/admin/clients" class="nav-link active">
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
                <h1>Gestion des Clients</h1>
            </header>

            <!-- Statistiques -->
            <div class="row mb-4">
                <div class="col-md-6">
                    <div class="stats-card">
                        <div class="stats-icon">
                            <i class="fas fa-users"></i>
                        </div>
                        <div class="stats-info">
                            <h3>{{ $clients->count() }}</h3>
                            <p>Total clients</p>
                        </div>
                    </div>
                </div>
               
                <div class="col-md-6">
                    <div class="stats-card">
                        <div class="stats-icon">
                            <i class="fas fa-clock"></i>
                        </div>
                        <div class="stats-info">
                            <h3>{{ $clients->where('created_at', '>=', now()->startOfDay())->count() }}</h3>
                            <p>Aujourd'hui</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Clients Table -->
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5>Liste des clients</h5>
                </div>
                <div class="card-body">
                    <!-- Table -->
                    <div class="table-responsive">
                        <table class="table table-hover" id="clientsTable">
                            <thead>
                                <tr>
                                    <th>Actions</th>
                                    <th>ID</th>
                                    <th>Nom du client</th>
                                    <th>Email</th>
                                    <th>Rôle</th>
                                    <th>Date d'inscription</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($clients as $client)
                                <tr>
                                    <td>
                                        @if($client->id !== Auth::id())
                                        <div class="action-buttons">
                                            <button class="btn-action btn-delete" onclick="confirmDelete({{ $client->id }}, '{{ $client->name }}')" title="Supprimer">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </div>
                                        @else
                                        <span class="text-muted">-</span>
                                        @endif
                                    </td>
                                    <td>#{{ $client->id }}</td>
                                    <td>
                                        <strong>{{ $client->name }}</strong>
                                        @if($client->id === Auth::id())
                                            <span class="badge bg-info ms-2">Vous</span>
                                        @endif
                                    </td>
                                    <td>{{ $client->email }}</td>
                                    <td>
                                        <span class="badge-role {{ $client->role === 'admin' ? 'badge-admin' : 'badge-user' }}">
                                            {{ $client->role ?? 'user' }}
                                        </span>
                                    </td>
                                    <td>{{ \Carbon\Carbon::parse($client->created_at)->format('d/m/Y') }}</td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="6" class="text-center py-5">
                                        <i class="fas fa-users fa-3x mb-3 text-muted"></i>
                                        <p class="text-muted">Aucun client trouvé</p>
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <!-- Pagination -->
                    @if(isset($clients) && method_exists($clients, 'links'))
                    <div class="mt-4">
                        {{ $clients->links() }}
                    </div>
                    @endif
                </div>
            </div>
        </main>
    </div>

    <!-- Scripts -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script>
        // Fonction de confirmation de suppression
        function confirmDelete(clientId, clientName) {
            if(confirm(`Êtes-vous sûr de vouloir supprimer le client "${clientName}" ?`)) {
                const btn = event.currentTarget;
                btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i>';
                btn.style.pointerEvents = 'none';
                
                $.ajax({
                    url: '/admin/clients/' + clientId,
                    type: 'DELETE',
                    data: {
                        _token: '{{ csrf_token() }}'
                    },
                    success: function(result) {
                        if(result.success) {
                            alert('Client supprimé avec succès');
                            location.reload();
                        } else {
                            alert(result.message);
                            btn.innerHTML = '<i class="fas fa-trash"></i>';
                            btn.style.pointerEvents = 'auto';
                        }
                    },
                    error: function(xhr) {
                        alert('Erreur lors de la suppression');
                        btn.innerHTML = '<i class="fas fa-trash"></i>';
                        btn.style.pointerEvents = 'auto';
                    }
                });
            }
        }

        // Animation au chargement
        document.addEventListener('DOMContentLoaded', function() {
            const actionButtons = document.querySelectorAll('.btn-action');
            actionButtons.forEach((button, index) => {
                button.style.animationDelay = `${index * 0.05}s`;
            });
        });
    </script>
</body>
</html>