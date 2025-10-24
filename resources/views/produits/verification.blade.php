@extends('layouts.app')

@section('content')
<div id="page-content" class="page-content">
        <div class="banner">
            <div class="jumbotron jumbotron-bg text-center rounded-0" style="margin-top: -25px; background-image: url('{{asset('assets/img/bg-header.jpeg')}}');">
                <div class="container">
                    <h1 class="pt-5">
                        Verification
                    </h1>
                    <p class="lead">
                        Gagnez du temps et confiez-nous les courses.
                    </p>
                </div>
            </div>
        </div>

        <section id="checkout">
            <div class="container">
                <div class="row">
                    <div class="col-xs-12 col-sm-7">
                        <h5 class="mb-3">Details Facture</h5>
                        <!-- Bill Detail of the Page -->
                        <form action="{{ route('produits.passer.commande')}}" method="post" class="bill-detail">
                            @csrf
                            <fieldset>
                                <div class="form-group row">
                                    <div class="col">
                                        <input class="form-control" name="nom" placeholder="Nom" type="text">
                                    </div>
                                    <div class="col">
                                        <input class="form-control" name="prenom" placeholder="Prenom" type="text">
                                    </div>
                                </div>
                               <!-- <div class="form-group">
                                    <input class="form-control" placeholder="Company Name" type="text">
                                </div>-->
                                <div class="form-group">
                                    <input class="form-control" name="adresse" placeholder="Adresse" type="text">
                                </div>
                                <div class="form-group">
                                    <input class="form-control" name="ville" placeholder="Ville" type="text">
                                </div>
                                <div class="form-group">
                                    <input class="form-control" name="pays" placeholder="Pays" type="text">
                                </div>
                                <div class="form-group">
                                    <input class="form-control" name="code_postal" placeholder="Code Postal" type="text">
                                </div>
                                <div class="form-group row">
                                    <div class="col">
                                        <input class="form-control" name="email" placeholder="Email" type="email">
                                    </div>
                                    <div class="col">
                                        <input class="form-control" name="telephone" placeholder="Téléphone" type="tel">
                                    </div>
                                </div>
                                <div class="form-group row">
                                    <div class="col">
                                        <input class="form-control" name="user_id" value="{{Auth::user()->id}}" placeholder="user_id" type="text">
                                    </div>
                                    <div class="col">
                                        <input class="form-control" name="prix" value="{{$verifieSoustotal + 20}}" type="text">
                                    </div>
                                </div>
                              
                                <div class="form-group">
                                    <textarea class="form-control" name="commentaire" placeholder="Commentaire"></textarea>
                                </div>

                                
                            </fieldset>
                            <div class="form-group">
                                <button type="submit" name="submit" class="mt-3 btn btn-primary btn-lg">
                                     Passer Commande
                                </button>
                                </div>
                                
                        </form>
                        <!-- Bill Detail of the Page end -->
                    </div>
                    <div class="col-xs-12 col-sm-5">
                        <div class="holder">
                            <h5 class="mb-3">Votre Commande</h5>
                            <div class="table-responsive">
                                <table class="table">
                                    <thead>
                                        <tr>
                                            <th>Produits</th>
                                            <th class="text-right">Soustotal</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach( $articlePanier as $produit)
                                            <tr>
                                                <td>
                                                    {{$produit->libelleproduit}} x {{$produit->quantite}}
                                                </td>
                                                <td class="text-right">
                                                {{$produit->soustotal}}.F CFA
                                                </td>
                                            </tr>

                                        @endforeach
                                        
                                       
                                    </tbody>
                                    <tfooter>
                                        <tr>
                                            <td>
                                                <strong>SousTotal Panier</strong>
                                            </td>
                                            <td class="text-right">
                                                {{$verifieSoustotal}}.F CFA
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>
                                                <strong>Shipping</strong>
                                            </td>
                                            <td class="text-right">
                                                Rp 20.000
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>
                                                <strong>ORDER TOTAL</strong>
                                            </td>
                                            <td class="text-right">
                                                <strong>{{$verifieSoustotal + 20}}.F CFA</strong>
                                            </td>
                                        </tr>
                                    </tfooter>
                                </table>
                            </div>

                         
                        </div>
                       <!-- <p class="text-right mt-3">
                            <input checked="" type="checkbox"> I’ve read &amp; accept the <a href="#">terms &amp; conditions</a>
                        </p>
                        <a href="#" class="btn btn-primary float-right">Passer au Paiement <i class="fa fa-check"></i></a>-->
                        <div class="clearfix">
                    </div>
                </div>
            </div>
        </section>
    </div>
    @endsection