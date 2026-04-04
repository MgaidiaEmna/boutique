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
        $products = Product::with('category')->orderBy('created_at', 'asc')->get();

        return view('admin.addproduct', compact('categories', 'products'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name'        => 'required|string|max:255',
            'description' => 'nullable|string',
            'price'       => 'required|numeric|min:0',
            'category_id' => 'nullable|exists:categories,id',
            'quantity'    => 'required|integer|min:0',
            'image'       => 'nullable|image|max:5120',
        ]);

        if ($request->hasFile('image')) {
            $path = $request->file('image')->store('products', 'public');
            $data['image'] = $path;
        }

        // Forcer l'auto-increment au bon ID
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        $nextId = (DB::table('products')->max('id') ?? 0) + 1;
        DB::statement('ALTER TABLE products AUTO_INCREMENT = ' . $nextId . ';');
        DB::statement('SET FOREIGN_KEY_CHECKS=1;');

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
            'name'        => 'required|string|max:255',
            'description' => 'nullable|string',
            'price'       => 'required|numeric|min:0',
            'category_id' => 'nullable|exists:categories,id',
            'quantity'    => 'required|integer|min:0',
            'image'       => 'nullable|image|max:5120',
        ]);

        // Gérer la suppression de l'image
        if ($request->has('remove_image') && $request->remove_image == '1') {
            if ($product->image) {
                Storage::disk('public')->delete($product->image);
                $data['image'] = null;
            }
        }
        // Gérer le téléchargement d'une nouvelle image
        elseif ($request->hasFile('image')) {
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

    public function destroy($id)
    {
        try {
            $product = Product::findOrFail($id);
            $productName = $product->name;

            if ($product->image) {
                Storage::disk('public')->delete($product->image);
            }

            $product->delete();

            // Réorganiser les IDs après suppression
            $this->reorganizeIds();

            if (request()->ajax() || request()->wantsJson()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Produit "' . $productName . '" supprimé avec succès.'
                ]);
            }

            return redirect()->route('admin.addproduct')->with('success', 'Produit "' . $productName . '" supprimé avec succès.');

        } catch (\Exception $e) {
            if (request()->ajax() || request()->wantsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Erreur: ' . $e->getMessage()
                ], 500);
            }

            return redirect()->route('admin.addproduct')->with('error', 'Erreur lors de la suppression.');
        }
    }

    private function reorganizeIds()
    {
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');

        $products = DB::table('products')->orderBy('id', 'asc')->get();

        $newId = 1;
        foreach ($products as $product) {
            DB::table('products')
                ->where('id', $product->id)
                ->update(['id' => $newId]);
            $newId++;
        }

        // Remettre AUTO_INCREMENT au bon endroit
        $total = DB::table('products')->count();
        DB::statement('ALTER TABLE products AUTO_INCREMENT = ' . ($total + 1) . ';');

        DB::statement('SET FOREIGN_KEY_CHECKS=1;');
    }
}