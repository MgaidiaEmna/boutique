[file name]: resources/views/user/order-details.blade.php
[file content begin]
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Commande #{{ str_pad($order->id, 6, '0', STR_PAD_LEFT) }} - NovaWear</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
        /* Utiliser le même style que commande-confirmation.blade.php */
        /* Ou copier le style CSS de votre commande-confirmation.blade.php */
    </style>
</head>
<body>
    <div class="confirmation-container">
        <!-- Copier le contenu de commande-confirmation.blade.php en l'adaptant -->
        <h1>Détails de la commande #{{ str_pad($order->id, 6, '0', STR_PAD_LEFT) }}</h1>
        
        <!-- Afficher les mêmes informations que dans commande-confirmation.blade.php -->
        
        <div class="action-buttons">
            <a href="{{ route('user.orders') }}" class="action-btn primary-btn">
                <i class="fas fa-arrow-left"></i> Retour aux commandes
            </a>
            <a href="{{ route('shop') }}" class="action-btn secondary-btn">
                <i class="fas fa-store"></i> Nouvelle commande
            </a>
            <button onclick="window.print()" class="action-btn outline-btn">
                <i class="fas fa-print"></i> Imprimer
            </button>
        </div>
    </div>
</body>
</html>
[file content end]