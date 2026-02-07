<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
{
    Schema::create('products', function (Blueprint $table) {
        $table->id(); // Colonne ID
        $table->string('image')->nullable(); // Colonne Image
        $table->string('name'); // Colonne Name
        $table->text('description')->nullable(); // Colonne Description
        $table->decimal('price', 10, 2); // Colonne Prix
        // Référence vers la catégorie et quantité en stock attendues par la vue
        $table->foreignId('category_id')->nullable()->constrained()->nullOnDelete();
        $table->integer('quantity')->default(0);
        $table->timestamps(); // Colonnes created_at et updated_at automatiques
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
