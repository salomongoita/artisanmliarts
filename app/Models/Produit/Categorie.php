<?php

namespace App\Models\Produit;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Categorie extends Model
{
    use HasFactory;


    protected $table = "categories";

    protected $fillable = [
        "nom",
        "image",
        
    ];

    public $timestamps = true;
}
