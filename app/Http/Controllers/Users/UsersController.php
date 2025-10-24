<?php

namespace App\Http\Controllers\Users;

use App\Models\User;
use Illuminate\Http\Request;
use App\Models\Produit\Commande;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;

class UsersController extends Controller
{
    public function mesCommandes() {
        $commandes = Commande::select()->where('user_id', Auth::user()->id)->get();

        return view('users.mescommandes', compact('commandes'));
    }

    public function parametres() {
        $user = User::find(Auth::user()->id);

        return view('users.parametres', compact('user'));
    }

    public function miseajourUserParametres(Request $request, $id){

        Request()->validate([
            "email" => "required|max:50",
            "name" => "required|max:50",
        ]);

        $user = User::find($id);

        $user->update($request->all());

        if ($user){
          // <!--return Redirect::route("unique.produit", $request->produit_id)->with('success'; 'Article ajouté au panier')-->
            // return redirect()->route('users.parametres')->with(['update','Utilisateur mise à Jour avec succès']);
             return redirect()->back()->with('update','Utilisateur mise à Jour avec succès');
        }


    }
}
