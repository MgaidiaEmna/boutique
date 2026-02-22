<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User; // N'oubliez pas d'importer le modèle User

class UserController extends Controller
{
    public function index() 
    {
        if(Auth::check()) {
            if(Auth::user()->role == "user"){
                return view('dashboard');
            }
            else if(Auth::user()->role == "admin"){
                return view('admin.dashboard');
            }
        }
    } 
    
    public function list()
    {
        // Récupérer tous les utilisateurs (clients)
        // Vous pouvez filtrer pour n'avoir que les users normaux (pas les admins)
        $clients = User::where('role', 'user') // Si vous avez un champ 'role'
                    ->orWhereNull('role') // Au cas où certains n'ont pas de rôle défini
                    ->orderBy('created_at', 'desc')
                    ->get();
        
        // Ou si vous voulez tous les utilisateurs (admins inclus)
        // $clients = User::orderBy('created_at', 'desc')->get();
        
        return view('admin.client', compact('clients'));
    }
    
    // Ajoutez cette méthode pour supprimer un client
    public function destroy($id)
    {
        try {
            $user = User::findOrFail($id);
            
            // Empêcher la suppression de son propre compte
            if($user->id == Auth::id()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Vous ne pouvez pas supprimer votre propre compte'
                ], 403);
            }
            
            $user->delete();
            
            return response()->json([
                'success' => true,
                'message' => 'Client supprimé avec succès'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la suppression'
            ], 500);
        }
    }
    
    // Ajoutez cette méthode pour les détails d'un client
    public function show($id)
    {
        $client = User::with('orders')->findOrFail($id); // Si vous avez une relation orders
        return view('admin.client-details', compact('client'));
    }
    
    // Ajoutez cette méthode pour éditer un client
    public function edit($id)
    {
        $client = User::findOrFail($id);
        return view('admin.client-edit', compact('client'));
    }
    
    // Ajoutez cette méthode pour mettre à jour un client
    public function update(Request $request, $id)
    {
        $client = User::findOrFail($id);
        
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $id,
            'role' => 'sometimes|string'
        ]);
        
        $client->update($request->all());
        
        return redirect()->route('admin.client')->with('success', 'Client mis à jour avec succès');
    }
}