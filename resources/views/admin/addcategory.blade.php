<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>NovaWear - Gestion Catégories</title>

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@300;400;500;600;700&family=Playfair+Display:wght@400;500;600;700&display=swap" rel="stylesheet">
    
    <style>
        :root {
            --primary: #FF6B8B;
            --primary-light: #FFE4E9;
            --secondary: #6D5D6B;
            --accent: #4ECDC4;
            --gold: #FFD166;
            --dark: #2A2A2A;
            --light: #FFFFFF;
            --beige: #FFF8F0;
            --gray-100: #F9F9F9;
            --gray-200: #F0F0F0;
            --gray-600: #666666;
            --success: #10b981;
            --danger: #ef4444;
            --radius: 12px;
            --radius-lg: 20px;
            --shadow-sm: 0 4px 12px rgba(0, 0, 0, 0.08);
            --shadow-md: 0 8px 24px rgba(0, 0, 0, 0.12);
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Montserrat', sans-serif;
            background: linear-gradient(135deg, #FFE4E9 0%, #FFF8F0 30%, #F0F9FF 100%);
            color: var(--dark);
            min-height: 100vh;
        }

        /* Colorful background shapes */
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
            opacity: 0.08;
            filter: blur(40px);
        }

        .shape-1 {
            width: 400px;
            height: 400px;
            background: var(--primary);
            top: -100px;
            right: -100px;
        }

        .shape-2 {
            width: 300px;
            height: 300px;
            background: var(--accent);
            bottom: -50px;
            left: -50px;
        }

        .shape-3 {
            width: 200px;
            height: 200px;
            background: var(--gold);
            top: 50%;
            left: 10%;
        }

        /* Geometric pattern overlay */
        .geometric-pattern {
            position: fixed;
            width: 100%;
            height: 100%;
            background-image: 
                linear-gradient(45deg, var(--primary-light) 25%, transparent 25%),
                linear-gradient(-45deg, var(--primary-light) 25%, transparent 25%),
                linear-gradient(45deg, transparent 75%, var(--primary-light) 75%),
                linear-gradient(-45deg, transparent 75%, var(--primary-light) 75%);
            background-size: 60px 60px;
            background-position: 0 0, 0 30px, 30px -30px, -30px 0px;
            opacity: 0.05;
            z-index: -1;
        }

        .dashboard-container {
            display: flex;
            min-height: 100vh;
        }

        .sidebar {
            width: 280px;
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            position: fixed;
            height: 100vh;
            box-shadow: var(--shadow-sm);
            border-right: 1px solid rgba(255, 107, 139, 0.1);
            z-index: 100;
        }

        .main-content {
            margin-left: 280px;
            min-height: 100vh;
            width: calc(100% - 280px);
        }

        .sidebar-header {
            padding: 2rem 1.5rem;
            border-bottom: 1px solid var(--gray-200);
        }

        .logo {
            display: flex;
            align-items: center;
            gap: 1rem;
        }

        .logo-circle {
            width: 50px;
            height: 50px;
            background: linear-gradient(135deg, var(--primary), var(--accent));
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: 700;
            font-family: 'Playfair Display', serif;
            font-size: 1.5rem;
            box-shadow: 0 4px 12px rgba(255, 107, 139, 0.3);
        }

        .logo-text {
            font-family: 'Playfair Display', serif;
            font-size: 1.5rem;
            font-weight: 700;
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .store-info {
            font-size: 0.75rem;
            color: var(--secondary);
            margin-top: 0.25rem;
            font-weight: 500;
        }

        .nav-menu {
            padding: 1.5rem 1rem;
        }

        .nav-link {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            padding: 1rem 1rem;
            color: var(--gray-600);
            text-decoration: none;
            border-radius: var(--radius);
            margin-bottom: 0.5rem;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            font-weight: 500;
            border: 1px solid transparent;
        }

        .nav-link:hover {
            background: var(--primary-light);
            color: var(--primary);
            border-color: rgba(255, 107, 139, 0.2);
            transform: translateX(5px);
        }

        .nav-link.active {
            background: linear-gradient(135deg, var(--primary), #FF8FA3);
            color: white;
            box-shadow: 0 4px 12px rgba(255, 107, 139, 0.3);
            border-color: transparent;
        }

        .nav-link.active:hover {
            transform: translateX(5px);
        }

        .sidebar-footer {
            padding: 1.5rem;
            border-top: 1px solid var(--gray-200);
            position: absolute;
            bottom: 0;
            width: 100%;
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
        }

        .logout-btn:hover {
            background: var(--secondary);
            color: white;
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(109, 93, 107, 0.3);
        }

        .header {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            padding: 1.5rem 2rem;
            border-bottom: 1px solid rgba(255, 107, 139, 0.1);
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .header-left h1 {
            font-family: 'Playfair Display', serif;
            font-size: 2rem;
            font-weight: 700;
            margin-bottom: 0.25rem;
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .header-subtitle {
            color: var(--secondary);
            font-size: 0.875rem;
            font-weight: 500;
        }

        .add-btn {
            background: linear-gradient(135deg, var(--primary), #FF8FA3);
            color: white;
            border: none;
            padding: 1rem 2rem;
            border-radius: 50px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            display: flex;
            align-items: center;
            gap: 10px;
            box-shadow: 0 8px 25px rgba(255, 107, 139, 0.3);
        }

        .add-btn:hover {
            transform: translateY(-3px) scale(1.05);
            box-shadow: 0 12px 30px rgba(255, 107, 139, 0.4);
        }

        .content-center {
            padding: 2rem;
            min-height: calc(100vh - 120px);
        }

        .category-table {
            background: white;
            border-radius: var(--radius-lg);
            box-shadow: var(--shadow-sm);
            overflow: hidden;
            border: 1px solid var(--gray-200);
            transition: all 0.3s ease;
        }

        .category-table:hover {
            box-shadow: var(--shadow-md);
        }

        .category-table table {
            width: 100%;
            border-collapse: collapse;
        }

        .category-table th {
            background: var(--primary-light);
            padding: 1.25rem 1.5rem;
            text-align: left;
            font-weight: 600;
            color: var(--secondary);
            border-bottom: 2px solid rgba(255, 107, 139, 0.1);
            font-family: 'Playfair Display', serif;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            font-size: 0.875rem;
        }

        .category-table td {
            padding: 1.5rem 1.5rem;
            border-bottom: 1px solid var(--gray-200);
            vertical-align: middle;
            font-weight: 500;
        }

        .category-table tr:hover {
            background: var(--primary-light);
        }

        .action-btn {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            border: none;
            background: var(--gray-100);
            cursor: pointer;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            display: inline-flex;
            align-items: center;
            justify-content: center;
        }

        .action-btn:hover {
            transform: scale(1.1) rotate(5deg);
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
        }

        .btn-edit {
            color: var(--accent);
            background: rgba(78, 205, 196, 0.1);
        }

        .btn-edit:hover {
            background: var(--accent);
            color: white;
        }

        .btn-delete {
            color: var(--danger);
            background: rgba(239, 68, 68, 0.1);
        }

        .btn-delete:hover {
            background: var(--danger);
            color: white;
        }

        .no-categories {
            text-align: center;
            padding: 4rem;
            color: var(--secondary);
        }

        .no-categories i {
            font-size: 4rem;
            margin-bottom: 1.5rem;
            color: var(--primary);
            opacity: 0.7;
        }

        .no-categories h3 {
            font-family: 'Playfair Display', serif;
            font-size: 1.75rem;
            margin-bottom: 1rem;
            color: var(--dark);
        }

        .no-categories p {
            font-size: 1rem;
            color: var(--gray-600);
            max-width: 400px;
            margin: 0 auto;
        }

        .alert-container {
            position: fixed;
            top: 20px;
            right: 20px;
            z-index: 9999;
            min-width: 300px;
        }

        .alert-success {
            background: linear-gradient(135deg, var(--accent), #3bbcb4);
            color: white;
            border: none;
            border-radius: var(--radius);
            box-shadow: var(--shadow-sm);
        }

        .alert-danger {
            background: linear-gradient(135deg, var(--danger), #dc2626);
            color: white;
            border: none;
            border-radius: var(--radius);
            box-shadow: var(--shadow-sm);
        }

        .modal-header {
            background: linear-gradient(135deg, var(--primary), var(--accent));
            color: white;
            border-radius: var(--radius) var(--radius) 0 0 !important;
        }

        .modal-title {
            font-family: 'Playfair Display', serif;
            font-weight: 600;
        }

        .modal-content {
            border-radius: var(--radius-lg) !important;
            border: none;
            box-shadow: var(--shadow-md);
        }

        .btn-primary {
            background: linear-gradient(135deg, var(--primary), #FF8FA3);
            border: none;
            border-radius: 50px;
            padding: 0.75rem 2rem;
            font-weight: 600;
            transition: all 0.3s ease;
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(255, 107, 139, 0.3);
        }

        .btn-secondary {
            border-radius: 50px;
            padding: 0.75rem 2rem;
            font-weight: 500;
        }

        .btn-danger {
            background: linear-gradient(135deg, var(--danger), #dc2626);
            border: none;
            border-radius: 50px;
            padding: 0.75rem 2rem;
            font-weight: 600;
        }

        .form-control {
            border-radius: var(--radius);
            border: 1px solid var(--gray-200);
            padding: 0.75rem 1rem;
            font-family: 'Montserrat', sans-serif;
        }

        .form-control:focus {
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(255, 107, 139, 0.1);
        }

        .form-label {
            font-weight: 600;
            color: var(--secondary);
            margin-bottom: 0.5rem;
        }

        /* Modern scrollbar */
        ::-webkit-scrollbar {
            width: 8px;
        }

        ::-webkit-scrollbar-track {
            background: var(--gray-100);
        }

        ::-webkit-scrollbar-thumb {
            background: linear-gradient(135deg, var(--primary), var(--accent));
            border-radius: 4px;
        }

        ::-webkit-scrollbar-thumb:hover {
            background: linear-gradient(135deg, #FF8FA3, #3bbcb4);
        }

        /* Category badge */
        .category-badge {
            display: inline-block;
            padding: 0.5rem 1rem;
            background: linear-gradient(135deg, var(--primary-light), #FFE4E9);
            color: var(--primary);
            border-radius: 20px;
            font-weight: 600;
            font-size: 0.875rem;
        }

        /* Mobile responsive */
        @media (max-width: 768px) {
            .sidebar {
                transform: translateX(-100%);
                z-index: 1000;
            }
            
            .main-content {
                margin-left: 0;
                width: 100%;
            }
            
            .content-center {
                padding: 1rem;
            }
            
            .header {
                flex-direction: column;
                gap: 1rem;
                text-align: center;
                padding: 1rem;
            }
            
            .add-btn {
                width: 100%;
                justify-content: center;
            }
            
            .category-table {
                overflow-x: auto;
            }
        }
    </style>
</head>
<body>
    <!-- Colorful background shapes -->
    <div class="color-shapes">
        <div class="shape shape-1"></div>
        <div class="shape shape-2"></div>
        <div class="shape shape-3"></div>
    </div>

    <!-- Geometric pattern -->
    <div class="geometric-pattern"></div>

    <div class="dashboard-container">
        <!-- Sidebar -->
        <aside class="sidebar">
            <div class="sidebar-header">
                <div class="logo">
                    <div class="logo-circle">NW</div>
                    <div>
                        <div class="logo-text">NovaWear</div>
                        <small class="store-info">Admin Dashboard</small>
                    </div>
                </div>
            </div>
            
            <nav class="nav-menu">
                <a href="/dashboard" class="nav-link">
                    <i class="fas fa-home"></i>
                    Dashboard
                </a>
                
                <a href="{{ route('admin.addcategory') }}" class="nav-link active">
                    <i class="fas fa-tags"></i>
                    Catégories
                </a>
                
                <a href="addproducts" class="nav-link">
                    <i class="fas fa-tshirt"></i>
                    Produits
                </a>
            </nav>

            <div class="sidebar-footer">
                <form method="POST" action="{{ route('logout') }}">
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
            <div class="header">
                <div class="header-left">
                    <h1>Gestion des Catégories</h1>
                    <p class="header-subtitle">Organisez votre collection avec élégance</p>
                </div>
                <button type="button" class="add-btn" onclick="showAddCategoryModal()">
                    <i class="fas fa-plus"></i> Nouvelle Catégorie
                </button>
            </div>

            <!-- Alert Container -->
            <div class="alert-container">
                <div id="liveAlert" class="alert alert-dismissible fade d-none" role="alert">
                    <span id="alertMessage"></span>
                    <button type="button" class="btn-close" onclick="closeAlert()"></button>
                </div>
            </div>

            <!-- Contenu principal -->
            <div class="content-center">
                @if($categories->isEmpty())
                <div class="no-categories">
                    <i class="fas fa-tags"></i>
                    <h3>Aucune catégorie créée</h3>
                    <p>Organisez votre collection en créant des catégories pour vos produits</p>
                    <button type="button" class="add-btn mt-3" onclick="showAddCategoryModal()">
                        <i class="fas fa-plus"></i> Créer la première catégorie
                    </button>
                </div>
                @else
                <div class="category-table">
                    <table>
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Catégorie</th>
                                <th>Créée le</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody id="categoriesTableBody">
                            @foreach($categories as $index => $category)
                            <tr id="categoryRow{{ $category->id }}">
                                <td class="fw-bold">{{ $loop->iteration }}</td>
                                <td>
                                    <div class="d-flex align-items-center gap-2">
                                        <div class="category-badge">
                                            {{ $category->name }}
                                        </div>
                                    </div>
                                </td>
                                <td>{{ $category->created_at->format('d/m/Y') }}</td>
                                <td>
                                    <div class="d-flex gap-2">
                                        <button class="action-btn btn-edit" onclick="editCategory({{ $category->id }})" title="Modifier">
                                            <i class="fas fa-edit"></i>
                                        </button>
                                        <button class="action-btn btn-delete" onclick="deleteCategory({{ $category->id }})" title="Supprimer">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                @endif
            </div>
        </main>
    </div>

    <!-- Modal d'ajout/modification de catégorie -->
    <div class="modal fade" id="addCategoryModal" tabindex="-1" aria-labelledby="addCategoryModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="modalTitle">Nouvelle Catégorie</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form id="addCategoryForm">
                        @csrf
                        <div class="mb-4">
                            <label for="categoryName" class="form-label">Nom de la catégorie *</label>
                            <input type="text" class="form-control" id="categoryName" name="name" required 
                                   placeholder="Ex: Robes, Accessoires, Jupes...">
                            <div class="invalid-feedback" id="nameError"></div>
                            <div class="form-text mt-2">
                                <i class="fas fa-lightbulb text-warning"></i>
                                Choisissez un nom descriptif pour votre collection
                            </div>
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                    <button type="button" class="btn btn-primary" id="submitBtn" onclick="submitCategoryForm()">
                        <span id="submitBtnText">Créer la catégorie</span>
                        <span id="submitSpinner" class="spinner-border spinner-border-sm d-none" role="status"></span>
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal de confirmation de suppression -->
    <div class="modal fade" id="confirmDeleteModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title text-danger">
                        <i class="fas fa-exclamation-triangle me-2"></i> Confirmer la suppression
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body text-center">
                    <div class="mb-3">
                        <i class="fas fa-trash-alt fa-3x text-danger mb-3" style="opacity: 0.7;"></i>
                    </div>
                    <h5 class="mb-2">Êtes-vous sûr ?</h5>
                    <p class="text-muted">Cette catégorie sera définitivement supprimée.</p>
                    <p class="text-danger small"><i class="fas fa-info-circle"></i> Les produits associés ne seront pas supprimés</p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                    <button type="button" class="btn btn-danger" onclick="confirmDelete()">
                        <i class="fas fa-trash me-2"></i> Supprimer définitivement
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Scripts -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <script>
        let categoryToDelete = null;
        const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

        // Animation des formes au mouvement de la souris
        document.addEventListener('mousemove', (e) => {
            const shapes = document.querySelectorAll('.shape');
            const mouseX = e.clientX / window.innerWidth;
            const mouseY = e.clientY / window.innerHeight;
            
            shapes.forEach((shape, index) => {
                const speed = index * 0.3 + 0.5;
                const x = (mouseX - 0.5) * 30 * speed;
                const y = (mouseY - 0.5) * 30 * speed;
                
                shape.style.transform = `translate(${x}px, ${y}px)`;
            });
        });

        // Afficher le modal d'ajout/modification
        function showAddCategoryModal(editId = null) {
            const modal = new bootstrap.Modal(document.getElementById('addCategoryModal'));
            
            // Réinitialiser le formulaire
            document.getElementById('addCategoryForm').reset();
            document.getElementById('categoryName').classList.remove('is-invalid');
            document.getElementById('nameError').textContent = '';
            
            if (editId) {
                // Mode édition
                document.getElementById('modalTitle').textContent = 'Modifier la catégorie';
                document.getElementById('submitBtnText').textContent = 'Modifier';
                
                // Charger les données existantes
                fetch(`/categories/${editId}/edit`, {
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest',
                        'X-CSRF-TOKEN': csrfToken
                    }
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        document.getElementById('categoryName').value = data.category.name;
                        document.getElementById('addCategoryForm').dataset.editId = editId;
                    } else {
                        showAlert('danger', 'Erreur lors du chargement des données');
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    showAlert('danger', 'Erreur de connexion');
                });
            } else {
                // Mode ajout
                document.getElementById('modalTitle').textContent = 'Nouvelle Catégorie';
                document.getElementById('submitBtnText').textContent = 'Créer la catégorie';
                delete document.getElementById('addCategoryForm').dataset.editId;
            }
            
            modal.show();
        }

        // Soumettre le formulaire
        function submitCategoryForm() {
            const nameInput = document.getElementById('categoryName');
            const submitBtn = document.getElementById('submitBtn');
            const submitText = document.getElementById('submitBtnText');
            const submitSpinner = document.getElementById('submitSpinner');
            const form = document.getElementById('addCategoryForm');
            const editId = form.dataset.editId;
            
            // Validation
            if (!nameInput.value.trim()) {
                nameInput.classList.add('is-invalid');
                document.getElementById('nameError').textContent = 'Le nom est obligatoire';
                nameInput.focus();
                return;
            }
            
            nameInput.classList.remove('is-invalid');
            document.getElementById('nameError').textContent = '';
            
            // Afficher le spinner
            submitText.classList.add('d-none');
            submitSpinner.classList.remove('d-none');
            submitBtn.disabled = true;
            
            // Préparer les données
            const formData = new FormData();
            formData.append('name', nameInput.value);
            formData.append('_token', csrfToken);
            
            let url, method;
            if (editId) {
                url = `/categories/${editId}`;
                method = 'POST';
                formData.append('_method', 'PUT');
            } else {
                url = '/categories';
                method = 'POST';
            }
            
            // Envoyer la requête
            fetch(url, {
                method: method,
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'X-CSRF-TOKEN': csrfToken
                },
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    // Fermer le modal
                    const modal = bootstrap.Modal.getInstance(document.getElementById('addCategoryModal'));
                    modal.hide();
                    
                    // Afficher message de succès
                    showAlert('success', data.message);
                    
                    // Mettre à jour l'interface
                    if (editId) {
                        // Mettre à jour la ligne existante
                        const row = document.getElementById(`categoryRow${editId}`);
                        if (row) {
                            const badge = row.querySelector('.category-badge');
                            if (badge) {
                                badge.textContent = nameInput.value;
                                badge.style.animation = 'pulse 0.5s ease-in-out';
                                setTimeout(() => {
                                    badge.style.animation = '';
                                }, 500);
                            }
                        }
                    } else {
                        // Ajouter une nouvelle ligne
                        const tableBody = document.getElementById('categoriesTableBody');
                        if (tableBody) {
                            const newRow = document.createElement('tr');
                            newRow.id = `categoryRow${data.category.id}`;
                            newRow.innerHTML = `
                                <td class="fw-bold">${tableBody.children.length + 1}</td>
                                <td>
                                    <div class="d-flex align-items-center gap-2">
                                        <div class="category-badge" style="animation: fadeIn 0.5s ease-in-out;">
                                            ${data.category.name}
                                        </div>
                                    </div>
                                </td>
                                <td>${new Date().toLocaleDateString('fr-FR')}</td>
                                <td>
                                    <div class="d-flex gap-2">
                                        <button class="action-btn btn-edit" onclick="editCategory(${data.category.id})" title="Modifier">
                                            <i class="fas fa-edit"></i>
                                        </button>
                                        <button class="action-btn btn-delete" onclick="deleteCategory(${data.category.id})" title="Supprimer">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </div>
                                </td>
                            `;
                            tableBody.appendChild(newRow);
                            newRow.style.animation = 'fadeIn 0.5s ease-in-out';
                        } else {
                            // Recharger si première catégorie
                            setTimeout(() => location.reload(), 1000);
                        }
                    }
                    
                    // Animation de succès
                    const addBtn = document.querySelector('.add-btn');
                    addBtn.style.transform = 'scale(0.95)';
                    setTimeout(() => {
                        addBtn.style.transform = '';
                    }, 300);
                } else {
                    // Afficher les erreurs
                    if (data.errors && data.errors.name) {
                        nameInput.classList.add('is-invalid');
                        document.getElementById('nameError').textContent = data.errors.name[0];
                    }
                    showAlert('danger', data.message || 'Erreur lors de l\'opération');
                }
            })
            .catch(error => {
                console.error('Error:', error);
                showAlert('danger', 'Erreur de connexion');
            })
            .finally(() => {
                // Réinitialiser le bouton
                submitText.classList.remove('d-none');
                submitSpinner.classList.add('d-none');
                submitBtn.disabled = false;
            });
        }

        // Éditer une catégorie
        function editCategory(id) {
            showAddCategoryModal(id);
        }

        // Supprimer une catégorie
        function deleteCategory(id) {
            categoryToDelete = id;
            const modal = new bootstrap.Modal(document.getElementById('confirmDeleteModal'));
            modal.show();
        }

        // Confirmer la suppression
        function confirmDelete() {
            if (!categoryToDelete) return;
            
            fetch(`/categories/${categoryToDelete}`, {
                method: 'DELETE',
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'X-CSRF-TOKEN': csrfToken
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    // Animation de suppression
                    const row = document.getElementById(`categoryRow${categoryToDelete}`);
                    if (row) {
                        row.style.animation = 'fadeOut 0.3s ease-in-out';
                        setTimeout(() => {
                            row.remove();
                            
                            // Mettre à jour la numérotation
                            const rows = document.querySelectorAll('#categoriesTableBody tr');
                            rows.forEach((row, index) => {
                                row.querySelector('td:first-child').textContent = index + 1;
                            });
                            
                            // Vérifier si tableau vide
                            if (rows.length === 0) {
                                setTimeout(() => location.reload(), 500);
                            }
                        }, 300);
                    }
                    
                    // Fermer le modal
                    const modal = bootstrap.Modal.getInstance(document.getElementById('confirmDeleteModal'));
                    modal.hide();
                    
                    // Afficher message
                    showAlert('success', data.message);
                } else {
                    showAlert('danger', data.message);
                }
            })
            .catch(error => {
                console.error('Error:', error);
                showAlert('danger', 'Erreur lors de la suppression');
            });
        }

        // Afficher une alerte
        function showAlert(type, message) {
            const alertDiv = document.getElementById('liveAlert');
            const alertMessage = document.getElementById('alertMessage');
            
            alertDiv.className = `alert alert-${type} alert-dismissible fade show`;
            alertMessage.textContent = message;
            
            // Animation d'entrée
            alertDiv.style.transform = 'translateX(100%)';
            alertDiv.style.opacity = '0';
            setTimeout(() => {
                alertDiv.style.transition = 'all 0.3s ease';
                alertDiv.style.transform = 'translateX(0)';
                alertDiv.style.opacity = '1';
            }, 10);
            
            setTimeout(() => closeAlert(), 5000);
        }

        // Fermer l'alerte
        function closeAlert() {
            const alertDiv = document.getElementById('liveAlert');
            alertDiv.style.transform = 'translateX(100%)';
            alertDiv.style.opacity = '0';
            setTimeout(() => {
                alertDiv.classList.remove('show');
                alertDiv.classList.add('d-none');
                alertDiv.style.transform = '';
                alertDiv.style.opacity = '';
            }, 300);
        }

        // Validation en temps réel
        document.getElementById('categoryName').addEventListener('input', function() {
            if (this.value.trim()) {
                this.classList.remove('is-invalid');
                document.getElementById('nameError').textContent = '';
            }
        });

        // Entrée pour soumettre
        document.getElementById('categoryName').addEventListener('keypress', function(e) {
            if (e.key === 'Enter') {
                e.preventDefault();
                submitCategoryForm();
            }
        });

        // Réinitialiser le modal à la fermeture
        document.getElementById('addCategoryModal').addEventListener('hidden.bs.modal', function() {
            const form = document.getElementById('addCategoryForm');
            form.reset();
            delete form.dataset.editId;
            document.getElementById('modalTitle').textContent = 'Nouvelle Catégorie';
            document.getElementById('submitBtnText').textContent = 'Créer la catégorie';
            document.getElementById('categoryName').classList.remove('is-invalid');
            document.getElementById('nameError').textContent = '';
        });

        // Ajout d'animations CSS
        const style = document.createElement('style');
        style.textContent = `
            @keyframes fadeIn {
                from { opacity: 0; transform: translateY(20px); }
                to { opacity: 1; transform: translateY(0); }
            }
            
            @keyframes fadeOut {
                from { opacity: 1; transform: translateX(0); }
                to { opacity: 0; transform: translateX(100%); }
            }
            
            @keyframes pulse {
                0%, 100% { transform: scale(1); }
                50% { transform: scale(1.05); }
            }
        `;
        document.head.appendChild(style);
    </script>
</body>
</html>