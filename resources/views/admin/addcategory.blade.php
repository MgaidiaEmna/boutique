<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>NovaWear - Gestion Catégories</title>

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    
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
            margin-bottom: 2rem;
            padding-bottom: 1rem;
            border-bottom: 1px solid #eee;
        }

        .header h1 {
            color: var(--dark);
            font-weight: 700;
            margin: 0;
            font-size: 2rem;
        }

        .add-btn {
            background: linear-gradient(135deg, var(--primary), #FF8FA3);
            color: white;
            border: none;
            padding: 0.75rem 1.5rem;
            border-radius: 50px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            gap: 8px;
            box-shadow: 0 4px 12px rgba(255, 107, 139, 0.2);
        }

        .add-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(255, 107, 139, 0.3);
        }

        /* Card et tableau */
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

        .category-badge {
            display: inline-block;
            padding: 0.5rem 1rem;
            background: linear-gradient(135deg, var(--primary-light), #FFE4E9);
            color: var(--primary);
            border-radius: 20px;
            font-weight: 600;
            font-size: 0.875rem;
        }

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
            margin: 0 3px;
        }

        .btn-edit {
            background: #e3f2fd;
            color: #0d6efd;
        }

        .btn-edit:hover {
            background: #0d6efd;
            color: white;
            transform: translateY(-2px);
        }

        .btn-delete {
            background: #fee;
            color: #dc3545;
        }

        .btn-delete:hover {
            background: #dc3545;
            color: white;
            transform: translateY(-2px);
        }

        .no-categories {
            text-align: center;
            padding: 4rem 2rem;
            color: var(--secondary);
        }

        .no-categories i {
            font-size: 4rem;
            margin-bottom: 1rem;
            color: var(--primary);
            opacity: 0.5;
        }

        .no-categories h3 {
            margin-bottom: 1rem;
            color: var(--dark);
        }

        /* Alert */
        .alert-container {
            position: fixed;
            top: 20px;
            right: 20px;
            z-index: 9999;
            min-width: 300px;
        }

        .alert-success {
            background: linear-gradient(135deg, #10b981, #0f9e7a);
            color: white;
            border: none;
            border-radius: var(--radius);
        }

        .alert-danger {
            background: linear-gradient(135deg, #ef4444, #dc2626);
            color: white;
            border: none;
            border-radius: var(--radius);
        }

        /* Modal */
        .modal-header {
            background: linear-gradient(135deg, var(--primary), #FF8FA3);
            color: white;
        }

        .modal-title {
            font-weight: 600;
        }

        .modal-content {
            border-radius: var(--radius) !important;
            border: none;
            box-shadow: 0 10px 40px rgba(0,0,0,0.2);
        }

        .btn-primary {
            background: linear-gradient(135deg, var(--primary), #FF8FA3);
            border: none;
            border-radius: 50px;
            padding: 0.5rem 1.5rem;
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(255, 107, 139, 0.3);
        }

        .btn-secondary {
            border-radius: 50px;
            padding: 0.5rem 1.5rem;
        }

        .btn-danger {
            background: linear-gradient(135deg, #ef4444, #dc2626);
            border: none;
            border-radius: 50px;
            padding: 0.5rem 1.5rem;
        }

        .form-control {
            border-radius: var(--radius);
            border: 1px solid #dee2e6;
            padding: 0.75rem 1rem;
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

        /* Pagination */
        .mt-4 nav {
            display: flex;
            justify-content: flex-end;
        }

        .pagination {
            gap: 5px;
        }

        .page-link {
            border-radius: 8px;
            color: var(--secondary);
            border: 1px solid #dee2e6;
        }

        .page-link:hover {
            background: var(--primary-light);
            color: var(--primary);
            border-color: var(--primary);
        }

        .page-item.active .page-link {
            background: linear-gradient(135deg, var(--primary), #FF8FA3);
            border-color: var(--primary);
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
        
        #categoriesTableBody tr {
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
            
            .add-btn {
                width: 100%;
                justify-content: center;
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

                <a href="/addcategory" class="nav-link active">
                    <i class="fas fa-tags"></i>
                    Catégories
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
                        <i class="fas fa-sign-out-alt"></i> Déconnexion
                    </button>
                </form>
            </div>
        </aside>

        <!-- Main Content -->
        <main class="main-content">
            <!-- Header -->
            <header class="header">
                <h1>Gestion des Catégories</h1>
                <button type="button" class="add-btn" onclick="showAddCategoryModal()">
                    <i class="fas fa-plus"></i> Nouvelle Catégorie
                </button>
            </header>

            <!-- Alert Container -->
            <div class="alert-container">
                <div id="liveAlert" class="alert alert-dismissible fade d-none" role="alert">
                    <span id="alertMessage"></span>
                    <button type="button" class="btn-close" onclick="closeAlert()"></button>
                </div>
            </div>

            <!-- Categories Table -->
            <div class="card">
                <div class="card-header">
                    <h5>Liste des catégories</h5>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Catégorie</th>
                                    <th>Créée le</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                           <tbody id="categoriesTableBody">
    @forelse($categories as $index => $category)
    <tr id="categoryRow{{ $category->id }}">
        <td>#{{ $category->id }}</td>  <!-- Affiche le vrai ID avec # devant -->
        <td>
            <span class="category-badge">{{ $category->name }}</span>
        </td>
        <td>{{ $category->created_at->format('d/m/Y') }}</td>
        <td>
            <button class="action-btn btn-edit" onclick="editCategory({{ $category->id }})" title="Modifier">
                <i class="fas fa-edit"></i>
            </button>
            <button class="action-btn btn-delete" onclick="deleteCategory({{ $category->id }})" title="Supprimer">
                <i class="fas fa-trash"></i>
            </button>
        </td>
    </tr>
    @empty
    <tr>
        <td colspan="4" class="no-categories">
            <i class="fas fa-tags"></i>
            <h3>Aucune catégorie créée</h3>
            <p>Cliquez sur "Nouvelle Catégorie" pour commencer</p>
        </td>
    </tr>
    @endforelse
</tbody>
                        </table>
                    </div>

                    <!-- Pagination -->
                    @if(isset($categories) && method_exists($categories, 'links'))
                    <div class="mt-4">
                        {{ $categories->links() }}
                    </div>
                    @endif
                </div>
            </div>
        </main>
    </div>

    <!-- Modal d'ajout/modification -->
    <div class="modal fade" id="addCategoryModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="modalTitle">Nouvelle Catégorie</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <form id="addCategoryForm">
                        @csrf
                        <div class="mb-3">
                            <label for="categoryName" class="form-label">Nom de la catégorie *</label>
                            <input type="text" class="form-control" id="categoryName" name="name" required 
                                   placeholder="Ex: Robes, Accessoires...">
                            <div class="invalid-feedback" id="nameError"></div>
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                    <button type="button" class="btn btn-primary" id="submitBtn" onclick="submitCategoryForm()">
                        <span id="submitBtnText">Créer</span>
                        <span id="submitSpinner" class="spinner-border spinner-border-sm d-none"></span>
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal de confirmation de suppression -->
    <div class="modal fade" id="confirmDeleteModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title text-danger">Confirmer la suppression</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body text-center">
                    <i class="fas fa-trash-alt fa-3x text-danger mb-3"></i>
                    <h5 class="mb-2">Êtes-vous sûr ?</h5>
                    <p class="text-muted">Cette catégorie sera définitivement supprimée.</p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                    <button type="button" class="btn btn-danger" onclick="confirmDelete()">
                        <i class="fas fa-trash me-2"></i> Supprimer
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Scripts -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    
    <script>
        let categoryToDelete = null;
        const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

        // Animation au chargement
        document.addEventListener('DOMContentLoaded', function() {
            const rows = document.querySelectorAll('#categoriesTableBody tr');
            rows.forEach((row, index) => {
                row.style.animationDelay = `${index * 0.05}s`;
            });
        });

        function showAddCategoryModal(editId = null) {
            const modal = new bootstrap.Modal(document.getElementById('addCategoryModal'));
            
            document.getElementById('addCategoryForm').reset();
            document.getElementById('categoryName').classList.remove('is-invalid');
            document.getElementById('nameError').textContent = '';
            
            if (editId) {
                document.getElementById('modalTitle').textContent = 'Modifier la catégorie';
                document.getElementById('submitBtnText').textContent = 'Modifier';
                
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
                        showAlert('danger', 'Erreur de chargement');
                    }
                })
                .catch(() => showAlert('danger', 'Erreur de connexion'));
            } else {
                document.getElementById('modalTitle').textContent = 'Nouvelle Catégorie';
                document.getElementById('submitBtnText').textContent = 'Créer';
                delete document.getElementById('addCategoryForm').dataset.editId;
            }
            
            modal.show();
        }

        function submitCategoryForm() {
            const nameInput = document.getElementById('categoryName');
            const submitBtn = document.getElementById('submitBtn');
            const submitText = document.getElementById('submitBtnText');
            const submitSpinner = document.getElementById('submitSpinner');
            const form = document.getElementById('addCategoryForm');
            const editId = form.dataset.editId;
            
            if (!nameInput.value.trim()) {
                nameInput.classList.add('is-invalid');
                document.getElementById('nameError').textContent = 'Le nom est obligatoire';
                return;
            }
            
            submitText.classList.add('d-none');
            submitSpinner.classList.remove('d-none');
            submitBtn.disabled = true;
            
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
            
            fetch(url, {
                method: method,
                headers: { 'X-Requested-With': 'XMLHttpRequest', 'X-CSRF-TOKEN': csrfToken },
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    bootstrap.Modal.getInstance(document.getElementById('addCategoryModal')).hide();
                    showAlert('success', data.message);
                    setTimeout(() => location.reload(), 500);
                } else {
                    if (data.errors?.name) {
                        nameInput.classList.add('is-invalid');
                        document.getElementById('nameError').textContent = data.errors.name[0];
                    }
                    showAlert('danger', data.message || 'Erreur');
                }
            })
            .catch(() => showAlert('danger', 'Erreur de connexion'))
            .finally(() => {
                submitText.classList.remove('d-none');
                submitSpinner.classList.add('d-none');
                submitBtn.disabled = false;
            });
        }

        function editCategory(id) {
            showAddCategoryModal(id);
        }

        function deleteCategory(id) {
            categoryToDelete = id;
            new bootstrap.Modal(document.getElementById('confirmDeleteModal')).show();
        }

        function confirmDelete() {
            if (!categoryToDelete) return;
            
            fetch(`/categories/${categoryToDelete}`, {
                method: 'DELETE',
                headers: { 'X-Requested-With': 'XMLHttpRequest', 'X-CSRF-TOKEN': csrfToken }
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    bootstrap.Modal.getInstance(document.getElementById('confirmDeleteModal')).hide();
                    showAlert('success', data.message);
                    setTimeout(() => location.reload(), 500);
                } else {
                    showAlert('danger', data.message);
                }
            })
            .catch(() => showAlert('danger', 'Erreur de suppression'));
        }

        function showAlert(type, message) {
            const alertDiv = document.getElementById('liveAlert');
            document.getElementById('alertMessage').textContent = message;
            alertDiv.className = `alert alert-${type} alert-dismissible fade show`;
            alertDiv.classList.remove('d-none');
            
            setTimeout(() => closeAlert(), 3000);
        }

        function closeAlert() {
            const alertDiv = document.getElementById('liveAlert');
            alertDiv.classList.remove('show');
            alertDiv.classList.add('d-none');
        }

        document.getElementById('categoryName').addEventListener('input', function() {
            this.classList.remove('is-invalid');
            document.getElementById('nameError').textContent = '';
        });

        document.getElementById('categoryName').addEventListener('keypress', function(e) {
            if (e.key === 'Enter') {
                e.preventDefault();
                submitCategoryForm();
            }
        });

        document.getElementById('addCategoryModal').addEventListener('hidden.bs.modal', function() {
            const form = document.getElementById('addCategoryForm');
            form.reset();
            delete form.dataset.editId;
            document.getElementById('modalTitle').textContent = 'Nouvelle Catégorie';
            document.getElementById('submitBtnText').textContent = 'Créer';
            document.getElementById('categoryName').classList.remove('is-invalid');
            document.getElementById('nameError').textContent = '';
        });
    </script>
</body>
</html>