<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Produit\Categorie;

class HomeController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
  //  public function __construct()
   // {
    //    $this->middleware('auth');
   // }

    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function index()
    {

        $categories = Categorie::select()->orderBy('id', 'desc')->get();
        return view('home',compact('categories'));
    }
    public function apropos(){

        return view('pages.apropos');

    }
     public function contact(){

        return view('pages.contact');

    }
}
