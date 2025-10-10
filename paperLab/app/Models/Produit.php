<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Produit extends Model
{
    use HasFactory;
    protected $fillable = [
        'nom',
        'description',
        'feature',
        'prix',
        'categorie_id', 
        'image', // Inclure ce champ dans les attributs fillable
      ];
  
      protected $casts = [
          'image' => 'array', // Convertir automatiquement le champ image en tableau
      ];
      public function commande()
      {
         return $this->belongsToMany(Commande::class);
      }
      public function categorie()  
      {
        return $this->belongsTo(Categorie::class);
      }
      public function promotion()  
      {
        return $this->belongsTo(Promotion::class);
      }
}
