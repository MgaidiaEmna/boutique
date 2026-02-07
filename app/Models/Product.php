<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Category;

class Product extends Model
{
    use HasFactory;

    /**
     * Les attributs qui peuvent être assignés en masse.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'image',
        'name',
        'description',  // Note: votre HTML a une faute "decriptions"
        'price',
        'category_id',
        'quantity',
    ];

    /**
     * Les attributs qui doivent être castés.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'price' => 'decimal:2',
        'quantity' => 'integer',
    ];

    /**
     * Les attributs par défaut pour les nouvelles instances.
     *
     * @var array<string, mixed>
     */
    protected $attributes = [
        'image' => null,
        'description' => null,
    ];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }
}