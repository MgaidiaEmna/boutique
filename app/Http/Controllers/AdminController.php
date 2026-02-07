<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class AdminController extends Controller
{
    // Afficher la page d'ajout de catégorie
    public function addCategory()
    {
        $categories = Category::orderBy('created_at', 'desc')->get();
        return view('admin.addcategory', compact('categories'));
    }

    // Enregistrer une nouvelle catégorie
    public function storeCategory(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255|unique:categories,name'
        ], [
            'name.required' => 'Le nom de la catégorie est obligatoire.',
            'name.max' => 'Le nom ne doit pas dépasser 255 caractères.',
            'name.unique' => 'Cette catégorie existe déjà.'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Erreur de validation',
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            $category = Category::create([
                'name' => $request->name
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Catégorie ajoutée avec succès!',
                'category' => [
                    'id' => $category->id,
                    'name' => $category->name,
                    'created_at' => $category->created_at
                ]
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de l\'ajout: ' . $e->getMessage()
            ], 500);
        }
    }

    // Récupérer une catégorie pour édition
    public function editCategory($id)
    {
        try {
            $category = Category::findOrFail($id);
            
            return response()->json([
                'success' => true,
                'category' => $category
            ]);
            
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Catégorie non trouvée'
            ], 404);
        }
    }

    // Mettre à jour une catégorie
    public function updateCategory(Request $request, $id)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255|unique:categories,name,' . $id
        ], [
            'name.required' => 'Le nom de la catégorie est obligatoire.',
            'name.max' => 'Le nom ne doit pas dépasser 255 caractères.',
            'name.unique' => 'Cette catégorie existe déjà.'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Erreur de validation',
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            $category = Category::findOrFail($id);
            $category->update([
                'name' => $request->name
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Catégorie modifiée avec succès!',
                'category' => $category
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la modification: ' . $e->getMessage()
            ], 500);
        }
    }

    // Supprimer une catégorie
    public function deleteCategory(Request $request, $id)
    {
        try {
            $category = Category::findOrFail($id);
            $category->delete();
            
            return response()->json([
                'success' => true,
                'message' => 'Catégorie supprimée avec succès!'
            ]);
            
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la suppression: ' . $e->getMessage()
            ], 500);
        }
    }

    // Méthode pour réinitialiser les IDs (optionnelle)
    public function resetIds()
    {
        try {
            // Récupérer toutes les catégories triées par date
            $categories = Category::orderBy('created_at', 'asc')->get();
            
            // Désactiver les contraintes de clé étrangère
            \Illuminate\Support\Facades\DB::statement('SET FOREIGN_KEY_CHECKS=0');
            
            // Vider la table
            Category::truncate();
            
            // Réinsérer avec de nouveaux IDs
            $newId = 1;
            foreach ($categories as $cat) {
                Category::create([
                    'id' => $newId,
                    'name' => $cat->name,
                    'created_at' => $cat->created_at,
                    'updated_at' => now()
                ]);
                $newId++;
            }
            
            // Réactiver les contraintes
            \Illuminate\Support\Facades\DB::statement('SET FOREIGN_KEY_CHECKS=1');
            
            return response()->json([
                'success' => true,
                'message' => 'IDs réinitialisés avec succès!'
            ]);
            
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la réinitialisation: ' . $e->getMessage()
            ], 500);
        }
    }
}