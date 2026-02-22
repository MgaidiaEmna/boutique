<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Order;

class OrderController extends Controller
{
    /**
     * Afficher la page "Mes Commandes"
     */
    public function mesCommandes()
    {
        // Récupérer l'utilisateur connecté
        $user = Auth::user();
        
        // Récupérer ses commandes
        $orders = Order::where('user_id', $user->id)
            ->orderBy('created_at', 'desc')
            ->get();
        
        // CORRECTION : Vérifier que le dossier existe (resources/views/user/)
        // Si vous avez mis le fichier dans resources/views/orders/, changez en 'orders.mes-commandes'
        return view('user.mes-commandes', compact('orders'));
    }
     public function index()
    {
        // Vérifier si l'utilisateur est admin
        // Vous pouvez ajouter votre propre logique de vérification admin
        // if (Auth::user()->role !== 'admin') {
        //     return redirect()->route('dashboard')->with('error', 'Accès non autorisé');
        // }

        $orders = Order::with('user') // Charger les informations de l'utilisateur
            ->orderBy('created_at', 'desc')
            ->get();
        
        return view('admin.commandes', compact('orders'));
    }

    /**
     * Traiter une nouvelle commande
     */
    public function passerCommande(Request $request)
    {
        // Vérifier si l'utilisateur est connecté
        if (!Auth::check()) {
            return response()->json([
                'success' => false,
                'message' => 'Veuillez vous connecter pour passer commande.'
            ], 401);
        }

        // Validation simple du montant
        try {
            // CORRECTION : Valider manuellement pour éviter les erreurs 422
            $montant = $request->input('montant');
            
            if (!$montant || !is_numeric($montant) || $montant <= 0) {
                return response()->json([
                    'success' => false,
                    'message' => 'Montant invalide.'
                ], 422);
            }

            // Créer la commande
            $order = Order::create([
                'user_id' => Auth::id(),
                'montant' => $montant
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Commande passée avec succès!',
                'order_id' => $order->id
            ]);

        } catch (\Exception $e) {
            \Log::error('Erreur création commande: ' . $e->getMessage());
            
            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la création de la commande.'
            ], 500);
        }
    }
}