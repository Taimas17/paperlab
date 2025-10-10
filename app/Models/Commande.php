<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Commande extends Model
{
    use HasFactory;
    protected $fillable = [
        'transaction_id',
        'nom',
        'prenom',
        'phone',
        'pays',
        'ville',
        'adresse',
        'amount',
    ];
    
    public function produit()
    {
        return $this->belongsToMany(Produit::class);
    }
    public function produits()
    {
        return $this->belongsToMany(Produit::class, 'commande_produit')->withPivot('price', 'qty');
    }

    public function user() {
        return $this->belongsTo(User::class);
    }
}
