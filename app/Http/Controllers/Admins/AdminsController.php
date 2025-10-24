<?php

namespace App\Http\Controllers\Admins;

use App\Models\Admin\Admin;
use Illuminate\Http\Request;
use App\Models\Produit\Produit;
use App\Models\Produit\Commande;
use App\Models\Produit\Categorie;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Redirect;

class AdminsController extends Controller
{
    public function afficheLogin(){

        return view('admins.login');
    }
    public function  verifieLogin(Request $request ){

        $me_rappeler = $request->has('me_rappeler') ? true : false;
        if (auth()->guard('admin')->attempt(['email' => $request->input("email"), 'password' => $request->input("password")], $me_rappeler)) {
            return redirect() -> route('admins.dashboard');
        };
         return redirect()->back()->with(['error' => 'erreur de connexion']);   

    }
    public function index(){

        $produitsCount = Produit::select()->count();
        $commandesCount = Commande::select()->count();
        $categoriesCount = Categorie::select()->count();
        $adminsCount = Admin::select()->count();

        return view('admins.index', compact('produitsCount', 'commandesCount', 'categoriesCount', 'adminsCount'));
    }
    public function adminsAll(){

        $allAdmins = Admin::all();

        return view('admins.alladmins', compact('allAdmins'));

    }
    public function ajouterAdmins(){

        return view('admins.ajouteradmins');
    }
    public function storeAdmins(Request $request){

        $storeAdmins = Admin::create($request->all());


    if ($storeAdmins){
            return redirect()->back()->with('success','Admin ajouté avec succès');
        }   
    }
    public function categoriesAll(){

        $allCategories = Categorie::select()->orderBy('id', 'desc')->get();

        return view('admins.allcatgories', compact('allCategories'));


    }
    public function ajouterCategories(){

        return view('admins.ajoutercategories');

    }
    public function storeCategories(Request $request){

        $destinationPath = 'assets/img/';
        $myimage = $request->image->getClientOriginalName();
        $request->image->move(public_path($destinationPath), $myimage);


         $storeCategories = Categorie::create([
            "nom" => $request->nom,
            "image" => $myimage,
            
         ]);


    if ($storeCategories){
            return redirect()->back()->with('success','Categorie ajoutée avec succès');
        }   

    }
    public function modifierCategories($id){
        $categorie = Categorie::find($id);

        return view('admins.modifiercategories', compact('categorie'));
    }
    public function miseajourCategories(Request $request, $id){
        $categorie = Categorie::find($id);
        $categorie->update($request->all());

        if($categorie){
            return Redirect::route("categories.all")->with(['update' => 'Categorie mise à jour avec succès']);
        }

    }
    public function supprimerCategories($id){
        $categorie = Categorie::find($id);
        if(File::exists(public_path('assets/img/'. $categorie->image))){
            File::delete(public_path('assets/img/'. $categorie->image));
        }else{

        }
        $categorie->delete();
        if($categorie){
            return Redirect::route("categories.all")->with(['delete' => 'Categorie supprimée avec succès']);
        }

    }
    public function listeProduits(Request $request){
      // $listeProduits = Produit::select()->orderBy('id', 'desc')->get();

        $query = Produit::query();
        if(request()->has("search") && $request->search){
            $query = $query->where("name", "like", "%".$request->search."%")
                ->orWhere('description', 'like', "%".$request->search."%");
        }
        //$produits = $query->paginate(2);
       $listeProduits = Produit::paginate(5);

        return view('admins.listeproduits', compact('listeProduits'));
    }
    public function ajouterProduits(){
        $allCategories = Categorie::all();
         return view('admins.ajouterproduits', compact('allCategories'));
    }
    public function storeProduits(Request $request){
        $destinationPath = 'assets/img/';
        $myimage = $request->image->getClientOriginalName();
        $request->image->move(public_path($destinationPath), $myimage);


         $storeProduits = Produit::create([
            "libelleproduit" => $request->libelleproduit,
            "prix" => $request->prix,
            "description" => $request->description,
            "prix" => $request->prix,
            "categorie_id" => $request->categorie_id,
            "image" => $myimage,
            
         ]);


        if ($storeProduits){
                //return redirect()->back()->with('success','Produit ajouté avec succès');
                return Redirect::route("produits.liste")->with(['success' => 'Produit ajouté avec succès']);
            }   

    }
    public function supprimerProduits($id){
        $produit = Produit::find($id);
        if(File::exists(public_path('assets/img/'. $produit->image))){
            File::delete(public_path('assets/img/'. $produit->image));
        }else{

        }
        $produit->delete();
        if($produit){
            return Redirect::route("produits.liste")->with(['delete' => 'Produit supprimé avec succès']);
        }

    }
    public function rechercherProduits(Request $request){
        $listeProduits=Produit::where('libelleproduit','LIKE','%'.$request->search.'%')->paginator(2);

        return view('admins.listeproduits', compact('listeProduits'));

    }


    public function listeCommandes(){
        $listeCommandes = Commande::select()->orderBy('id', 'desc')->get();

        return view('admins.listecommandes', compact('listeCommandes'));

    }
    public function modifierCommandes($id){
        $commande = Commande::find($id);

        return view('admins.modifiercommandes', compact('commande'));
    }
    public function miseajourCommandes(Request $request, $id){
        $commande = Commande::find($id);
        $commande->update($request->all());

        if($commande){
            return Redirect::route("commandes.liste")->with(['update' => 'Status mise à jour avec succès']);
        }

    }
    
}
