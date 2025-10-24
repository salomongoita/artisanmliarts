<?php

namespace App\Models\Produit;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Paiement extends Model
{
    use HasFactory;


    protected $table = "paiements";

    protected $fillable = [
        "libelleproduit",
        "image",
        "prix",
        "quantite",
        "produit_id",
        "user_id",
        "soustotal",
        
    ];

    public $timestamps = true;
}
