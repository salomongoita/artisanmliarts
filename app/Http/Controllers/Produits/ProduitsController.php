<?php

namespace App\Http\Controllers\Produits;

use Illuminate\Http\Request;
use App\Models\Produit\Panier;
use App\Models\Produit\Produit;
use App\Models\Produit\Commande;
use App\Models\Produit\Paiement;

use App\Models\Produit\Categorie;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Redirect;

class ProduitsController extends Controller
{
    public function uniqueCategorie($id){

        $produits = Produit::select()->orderBy('id', 'desc')
        ->where('categorie_id', $id)->get();

        return view('produits.uniquecategorie', compact('produits'));
    }
    public function uniqueProduit($id){

        $produit = Produit::find( $id);

        $produitsAssocie = Produit::where('categorie_id', $produit->categorie_id)
        ->where('id', '!=', $id)->get();

        $verifierPanier = Panier::where('produit_id', $id)->where('user_id', Auth::user()->id)->count();

        return view('produits.uniqueproduit', compact('produit','produitsAssocie', 'verifierPanier'));
    }
    public function boutique(){
        $categories = Categorie::select()->orderBy('id','desc')->get();

        $mostWanted = Produit::select()->orderBy('libelleproduit', 'desc')->take(2)->get();

        $masques = Produit::select()->where('categorie_id', "=", 2)->orderBy('id', 'desc')->take(2)->get();

        $perlesfemmes = Produit::select()->where('categorie_id', "=", 4)->orderBy('id', 'desc')->take(4)->get();

        $habits = Produit::select()->where('categorie_id', "=", 1)->orderBy('id', 'desc')->take(1)->get();

        $accessoires = Produit::select()->where('categorie_id', "=", 3)->orderBy('id', 'desc')->take(3)->get();

        return view('produits.boutique', compact('categories', 'mostWanted', 'masques', 'perlesfemmes', 'habits', 'accessoires'));
    }
    public function ajouterAuPanier(Request $request){
        $ajouterPanier = Panier::create([
            "libelleproduit" => $request->libelleproduit,
            "prix" => $request->prix,
            "quantite" => $request->quantite,
            "image" => $request->image,
            "produit_id" => $request->produit_id,
            "user_id" => Auth::user()->id,
            "soustotal" => $request->quantite * $request->prix
        ]);
        
        if ($ajouterPanier){
          // <!--return Redirect::route("unique.produit", $request->produit_id)->with('success'; 'Article ajouté au panier')-->
            return redirect()->back()->with('success','Produit ajouté au panier');
        }

    }
    public function panier(){
        $panierProduits = Panier::select()->where('user_id', Auth::user()->id)->get();

        $soustotal = Panier::where('user_id', Auth::user()->id)->sum('soustotal');

        return view('produits.panier', compact('panierProduits', 'soustotal'));
    }
    public function supprimerDuPanier($id){
        $supprimerPanier = Panier::find($id);
        $supprimerPanier->delete();

         if ($supprimerPanier){
            return redirect()->back()->with('delete','Produit supprimer du panier');
        }
    }
    public function prepareVerification(Request $request){
        $prix = $request->prix;

        $value = Session::put('value', $prix);
        $nouveauPrix = Session::get($value);

        if ($nouveauPrix > 0){
            //return view("produits.verification");
            return redirect()->route('produits.verification');
        }
    }
    public function verification(){
        $articlePanier = Panier::select()->where('user_id', Auth::user()->id)->get();
        $verifieSoustotal = Panier::select()->where('user_id', Auth::user()->id)->sum('soustotal');

        return view('produits.verification', compact('articlePanier', 'verifieSoustotal'));
    }
    public function passerCommande(Request $request){
        $verification = Commande::create([
            "nom" => $request->nom,
            "prenom" => $request->prenom,
            "adresse" => $request->adresse,
            "ville" => $request->ville,
            "pays" => $request->pays,
            "code_postal" => $request->code_postal,
            "email" => $request->email,
            "telephone" => $request->telephone,
            "prix" => $request->prix,
            "user_id" => $request->user_id,
            "commentaire" => $request->commentaire,
            


        ]);
        
        if ($verification){
          // <!--return Redirect::route("unique.produit", $request->produit_id)->with('success'; 'Article ajouté au panier')-->
             return redirect()->route('produits.paiement');
        }
    }
    public function passerAuPaiement(){
        //echo "Passer au Paiement";
         //$paiement = Paiement::select()->where('user_id', Auth::user()->id)->get();

        
        return view('produits.paiement');
    }
}
