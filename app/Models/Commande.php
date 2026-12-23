<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Commande extends Model
{
    use HasFactory;

    public const EN_LIGNE = 'en_ligne';

    public const LIVRAISON = 'livraison';

    public const MODES = [
        self::EN_LIGNE => 'Paiement en ligne',
        self::LIVRAISON => 'Paiement à la livraison',
    ];

    public const STATUTS = [
        'attente_paiement' => 'En attente de paiement',
        'confirmee' => 'Confirmée',
        'expediee' => 'Expédiée',
        'livree' => 'Livrée',
        'annulee' => 'Annulée',
    ];

    protected $fillable = [
        'nom',
        'prenom',
        'phone',
        'pays',
        'ville',
        'adresse',
    ];

    protected $casts = [
        'amount' => 'integer',
        'paye_le' => 'datetime',
    ];

    public function produits()
    {
        return $this->belongsToMany(Produit::class, 'commande_produit')->withPivot('price', 'qty')->withTimestamps();
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function getStatutLibelleAttribute(): string
    {
        return self::STATUTS[$this->status] ?? 'Non renseigné';
    }

    public function getModeLibelleAttribute(): string
    {
        return self::MODES[$this->mode_paiement] ?? 'Non renseigné';
    }
}
