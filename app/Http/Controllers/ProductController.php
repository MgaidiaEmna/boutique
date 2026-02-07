<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Category;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;

class ProductController extends Controller
{
    public function addproduct()
    {
        $categories = Category::all();
        $products = Product::with('category')->orderBy('created_at', 'desc')->get();

        return view('admin.addproduct', compact('categories', 'products'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'category_id' => 'nullable|exists:categories,id',
            'quantity' => 'required|integer|min:0',
            'image' => 'nullable|image|max:5120',
        ]);

        if ($request->hasFile('image')) {
            $path = $request->file('image')->store('products', 'public');
            $data['image'] = $path;
        }

        Product::create($data);

        return redirect()->route('admin.addproduct')->with('success', 'Produit créé avec succès.');
    }

    public function edit($id)
    {
        $product = Product::findOrFail($id);
        $categories = Category::all();
        
        return view('admin.editproduct', compact('product', 'categories'));
    }

    public function update(Request $request, $id)
    {
        $product = Product::findOrFail($id);
        
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'category_id' => 'nullable|exists:categories,id',
            'quantity' => 'required|integer|min:0',
            'image' => 'nullable|image|max:5120',
        ]);

        // Gérer la suppression de l'image
        if ($request->has('remove_image') && $request->remove_image == '1') {
            if ($product->image) {
                Storage::disk('public')->delete($product->image);
                $data['image'] = null;
            }
        }
        // Gérer le téléchargement d'une nouvelle image
        else if ($request->hasFile('image')) {
            // Supprimer l'ancienne image si elle existe
            if ($product->image) {
                Storage::disk('public')->delete($product->image);
            }
            
            $path = $request->file('image')->store('products', 'public');
            $data['image'] = $path;
        }
        // Conserver l'image existante
        else {
            $data['image'] = $product->image;
        }

        $product->update($data);

        return redirect()->route('admin.addproduct')->with('success', 'Produit modifié avec succès.');
    }

   // Dans ProductController.php, modifiez la méthode destroy() :
public function destroy($id)
{
    try {
        $product = Product::findOrFail($id);
        $productName = $product->name;
        
        // Supprimer l'image si elle existe
        if ($product->image) {
            Storage::disk('public')->delete($product->image);
        }
        
        // Supprimer le produit
        $product->delete();
        
        // Si c'est une requête AJAX, retourner JSON
        if (request()->ajax() || request()->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Produit "' . $productName . '" supprimé avec succès.'
            ]);
        }

        return redirect()->route('admin.addproduct')->with('success', 'Produit "' . $productName . '" supprimé avec succès.');
        
    } catch (\Exception $e) {
        // Si c'est une requête AJAX, retourner JSON
        if (request()->ajax() || request()->wantsJson()) {
            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la suppression: ' . $e->getMessage()
            ], 500);
        }

        return redirect()->route('admin.addproduct')->with('error', 'Erreur lors de la suppression.');
    }
}

// SUPPRIMEZ COMPLÈTEMENT la méthode reorganizeProductIds() et son appel
}