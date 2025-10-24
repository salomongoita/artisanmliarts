@extends('layouts.app')

@section('content')
<div id="page-content" class="page-content">
        <div class="banner">
            <div class="jumbotron jumbotron-bg text-center rounded-0" style="margin-top: -25px; background-image: url('{{ asset('assets/img/bg-header.jpeg')}}');">
                <div class="container">
                    <h1 class="pt-5">
                        Page d'Achat
                    </h1>
                    <p class="lead">
                        Gagnez du temps et confiez-nous les courses.
                    </p>
                </div>
            </div>
        </div>
         <section id="most-wanted">
            <div class="container">
                <div class="row">
                    <div class="col-md-12">
                        <h2 class="title">Les produits de la Categorie</h2>
                        @if($produits->count() > 0)
                        <div class="product-carousel owl-carousel">
                            
                                @foreach ($produits as $produit)
                                    <div class="item">
                                    <div class="card card-product">
                                        <div class="card-ribbon">
                                            <div class="card-ribbon-container right">
                                                <span class="ribbon ribbon-primary">SPECIAL</span>
                                            </div>
                                        </div>
                                        <div class="card-badge">
                                            <div class="card-badge-container left">
                                                <span class="badge badge-primary">
                                                    20% OFF
                                                </span>
                                            </div>
                                            <img src="{{ asset('assets/img/'.$produit->image.'')}} " alt="Card image 2" class="card-img-top">
                                        </div>
                                        <div class="card-body">
                                            <h4 class="card-title">
                                                <a href="detail-product.html">{{$produit->libelleproduit}}</a>
                                            </h4>
                                            <div class="card-price">
                                                
                                                <span class="reguler">{{$produit->prix}}.F CFA</span>
                                            </div>
                                            <a href="{{ route('unique.produit', $produit->id)}}" class="btn btn-block btn-primary">
                                                Voir Details
                                            </a>

                                        </div>
                                    </div>
                                </div>
                                @endforeach
                           

                        </div>
                         @else

                            <p class="alert alert-success">Aucun produit trouvé pour cette categorie</p>
                         @endif
                    </div>
                </div>
            </div>
        </section>
</div>
@endsection