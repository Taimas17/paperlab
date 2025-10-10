<?php

namespace App\Models;
use Carbon\Carbon;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Promotion extends Model
{
    use HasFactory;
    protected $fillable = [
        'description',
        'code_promo',
        'purcent',
        'produit_id',
        'date_deb',
        'date_fin',
        ];

    public function getDateDebAttribute($value)
    {
        return Carbon::parse($value);
    }

    // Accesseur pour date_fin
    public function getDateFinAttribute($value)
    {
        return Carbon::parse($value);
    }
    public function produit()  
      {
        return $this->belongsTo(Produit::class);
      }
}
