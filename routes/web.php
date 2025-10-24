<?php

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

// Route::get('/', function () {
//    return view('welcome');
//});

Auth::routes();

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');

Route::get('/', [App\Http\Controllers\HomeController::class, 'index'])->name('home');
Route::get('/apropos', [App\Http\Controllers\HomeController::class, 'apropos'])->name('apropos');
Route::get('/contact', [App\Http\Controllers\HomeController::class, 'contact'])->name('contact');


    //Les routes de Produit

    Route::get('produits/categorie/{id}', [App\Http\Controllers\Produits\ProduitsController::class, 'uniqueCategorie'])->name('unique.categorie');
    Route::get('produits/unique-produit/{id}', [App\Http\Controllers\Produits\ProduitsController::class, 'uniqueProduit'])->name('unique.produit');
    Route::get('produits/boutique', [App\Http\Controllers\Produits\ProduitsController::class, 'boutique'])->name('produits.boutique');

    // Les routes de Panier
    Route::post('produits/ajouter-panier', [App\Http\Controllers\Produits\ProduitsController::class, 'ajouterAuPanier'])->name('produits.ajouter.panier');
    Route::get('produits/panier', [App\Http\Controllers\Produits\ProduitsController::class, 'panier'])->name('produits.panier');
    Route::get('produits/supprimer-panier/{id}', [App\Http\Controllers\Produits\ProduitsController::class, 'supprimerDuPanier'])->name('produits.supprimer.panier');

    // Les route de la Verification et de paiement
    Route::post('produits/prepare-verification', [App\Http\Controllers\Produits\ProduitsController::class, 'prepareVerification'])->name('produits.prepare.verification');
    Route::get('produits/verification', [App\Http\Controllers\Produits\ProduitsController::class, 'verification'])->name('produits.verification');
    Route::post('produits/verification', [App\Http\Controllers\Produits\ProduitsController::class, 'passerCommande'])->name('produits.passer.commande');
    Route::get('produits/paiement', [App\Http\Controllers\Produits\ProduitsController::class, 'passerAuPaiement'])->name('produits.paiement');




// Les Routes des utilisateurs
    Route::get('users/mes-commandes', [App\Http\Controllers\Users\UsersController::class, 'mesCommandes'])->name('users.commandes');
    Route::get('users/parametres', [App\Http\Controllers\Users\UsersController::class, 'parametres'])->name('users.parametres');
    Route::post('users/parametres/{id}', [App\Http\Controllers\Users\UsersController::class, 'miseajourUserParametres'])->name('users.parametres.miseajour');


//Les Routes de L'admin
Route::get('admin/login', [App\Http\Controllers\Admins\AdminsController::class, 'afficheLogin'])->name('affiche.login');
Route::post('admin/login', [App\Http\Controllers\Admins\AdminsController::class, 'verifieLogin'])->name('verifie.login');


Route::get('admin/index', [App\Http\Controllers\Admins\AdminsController::class, 'index'])->name('admins.dashboard');
Route::get('admin/all-admins', [App\Http\Controllers\Admins\AdminsController::class, 'adminsAll'])->name('admins.all');
Route::get('admin/ajouter-admins', [App\Http\Controllers\Admins\AdminsController::class, 'ajouterAdmins'])->name('admins.ajouter');
Route::post('admin/ajouter-admins', [App\Http\Controllers\Admins\AdminsController::class, 'storeAdmins'])->name('admins.store');

//Routes de la categorie
Route::get('admin/all-categories', [App\Http\Controllers\Admins\AdminsController::class, 'categoriesAll'])->name('categories.all');
Route::get('admin/ajouter-categories', [App\Http\Controllers\Admins\AdminsController::class, 'ajouterCategories'])->name('categories.ajouter');
Route::post('admin/ajouter-categories', [App\Http\Controllers\Admins\AdminsController::class, 'storeCategories'])->name('categories.store');
Route::get('admin/modifier-categories/{id}', [App\Http\Controllers\Admins\AdminsController::class, 'modifierCategories'])->name('categories.modifier');
Route::post('admin/miseajour-categories/{id}', [App\Http\Controllers\Admins\AdminsController::class, 'miseajourCategories'])->name('categories.miseajour');
Route::get('admin/supprimer-categories/{id}', [App\Http\Controllers\Admins\AdminsController::class, 'supprimerCategories'])->name('categories.supprimer');

//Routes de Produits
Route::get('admin/liste-produit', [App\Http\Controllers\Admins\AdminsController::class, 'listeProduits'])->name('produits.liste');
Route::get('admin/ajouter-produits', [App\Http\Controllers\Admins\AdminsController::class, 'ajouterProduits'])->name('produits.ajouter');
Route::post('admin/ajouter-produits', [App\Http\Controllers\Admins\AdminsController::class, 'storeProduits'])->name('produits.store');
Route::get('admin/supprimer-produits/{id}', [App\Http\Controllers\Admins\AdminsController::class, 'supprimerProduits'])->name('produits.supprimer');
Route::post('admin/', [App\Http\Controllers\Admins\AdminsController::class, 'rechercherProduits'])->name('produits.rechercheproduit');


//Routes des Commandes
Route::get('admin/liste-commandes', [App\Http\Controllers\Admins\AdminsController::class, 'listeCommandes'])->name('commandes.liste');
Route::get('admin/modifier-commandes/{id}', [App\Http\Controllers\Admins\AdminsController::class, 'modifierCommandes'])->name('commandes.modifier');
Route::post('admin/miseajour-commandes/{id}', [App\Http\Controllers\Admins\AdminsController::class, 'miseajourCommandes'])->name('commandes.miseajour');
