@extends('layouts.app')

@section('content')
<div id="page-content" class="page-content">
        <div class="banner">
            <div class="jumbotron jumbotron-bg text-center rounded-0" style="margin-top: -25px; background-image: url('{{asset('assets/img/bg-header.jpeg')}}');">
                <div class="container">
                    <h1 class="pt-5">
                        Le Panier
                    </h1>
                    <p class="lead">
                        voir le contenu de votre panier.
                    </p>
                </div>
            </div>
        </div>

            <div class="container mt-5">
                @if (\Session::has('delete'))
                    <div class="alert alert-success">
                        <p>{!! \Session::get('delete') !!}</p>
                    </div>
                @endif
            </div>

        <section id="cart">
            <div class="container">
                <div class="row">
                    <div class="col-md-12">
                        <div class="table-responsive">
                            <table class="table">
                                <thead>
                                    <tr>
                                        <th width="10%">Image</th>
                                        <th>Produits</th>
                                        <th>Prix</th>
                                        <th width="15%">Quantité</th>
                                        
                                        <th>Sous Total</th>
                                        <th>Supprimer</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($panierProduits as $produit)

                                     <tr>
                                        <td>
                                            <img src="{{ asset('assets/img/'.$produit->image.'')}} " width="60">
                                        </td>
                                        <td>
                                            {{$produit->libelleproduit}}<br>
                                            <small>1000g</small>
                                        </td>
                                        <td>
                                            {{$produit->prix}}.F CFA
                                        </td>
                                        <td>
                                            {{$produit->quantite}}
                                        </td>
                                        
                                        <td>
                                            {{$produit->prix * $produit->quantite}}.F CFA
                                        </td>
                                        <td>
                                            <a href="{{ route('produits.supprimer.panier', $produit->id)}}" class="text-danger"><i class="fa fa-times"></i>Supprimer</a>
                                        </td>
                                    </tr>

                                    @endforeach
                                   
                                    
                                </tbody>
                            </table>
                        </div>
                    </div>
                    <div class="col">
                        <a href="{{ route('produits.boutique')}}" class="btn btn-default">Continue Shopping</a>
                    </div>
                    <div class="col text-right">
                   
                        <div class="clearfix"></div>
                        <h6 class="mt-3">Total: {{$soustotal}}.F CFA</h6>
                        @if($soustotal > 0)
                        <form action="{{ route('produits.prepare.verification')}}" method="post">
                            @csrf
                        <input type="hidden" name="prix" value="{{$soustotal}}">
                        <button type="submit" name="submit" class="btn btn-lg btn-primary">Soumettre <i class="fa fa-long-arrow-right"></i></button>
                        </form>
                        @else
                            <p class="alerte alerte-success">Vous n'avez pas de produit das le panier</p>

                        @endif
                    </div>
                </div>
            </div>
        </section>
    </div>

    @endsection