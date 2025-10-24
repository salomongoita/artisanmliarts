<?php

namespace App\Models\Produit;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Commande extends Model
{
    use HasFactory;


    protected $table = "commandes";

    protected $fillable = [
        "nom",
        "prenom",
        "adresse",
        "ville",
        "pays",
        "code_postal",
        "email",
        "telephone",
        "prix",
        "user_id",
        "commentaire",
        "status",
        
    ];

    public $timestamps = true;
}
