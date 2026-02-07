<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    use HasFactory;

    // Champs qui peuvent être remplis massivement
    protected $fillable = [
        'user_id',
        'montant'
    ];

    // Relation avec l'utilisateur
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Formater le montant pour l'affichage
    public function getFormattedMontantAttribute()
    {
        return number_format($this->montant, 2, ',', ' ') . ' dt';
    }

    // Formater la date
    public function getFormattedDateAttribute()
    {
        return $this->created_at->format('d/m/Y à H:i');
    }
}