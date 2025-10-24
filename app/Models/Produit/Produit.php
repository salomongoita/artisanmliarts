<?php

namespace App\Models\Produit;
use Illuminate\Database\Eloquent\Factories\HasFactory;

use Illuminate\Database\Eloquent\Model;

class Produit extends Model
{
    use HasFactory;


    protected $table = "produits";

    protected $fillable = [
        "libelleproduit",
        "image",
        "description",
        "prix",
        "categorie_id",
        
    ];

    public $timestamps = true;
}
