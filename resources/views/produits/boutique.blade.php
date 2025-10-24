@extends('layouts.app')

@section('content')
<div id="page-content" class="page-content">
        <div class="banner">
            <div class="jumbotron jumbotron-bg text-center rounded-0" style="margin-top: -25px; background-image: url('{{ asset('assets/img/bg-header.jpeg')}}');">
                <div class="container">                                                                            
                    <h1 class="pt-5">
                        Page d'achat
                    </h1>
                    <p class="lead">
                       Gagnez du temps et confiez-nous les courses.
                    </p>
                </div>
            </div>
        </div>

        <div class="container">
            <div class="row">
                <div class="col-md-12">
                    <div class="shop-categories owl-carousel mt-5">
                        @foreach($categories as $categorie)
                            <div class="item">
                                <a href="{{route('unique.categorie', $categorie->id)}}">
                                    <div class="media d-flex align-items-center justify-content-center">
                                        <span class="d-flex mr-2"><i class="fa fa-bag-heart-fill"></i></span>
                                        <div class="media-body">
                                            <h5>{{$categorie->nom}}</h5>
                                            <p>Produits locaux reçu auprès des artitisans locaux</p>
                                        </div>
                                    </div>
                                </a>
                            </div>

                        @endforeach
                        
                       
                    </div>
                </div>
            </div>
        </div>

        <section id="most-wanted">
            <div class="container">
                <div class="row">
                    <div class="col-md-12">
                        <h2 class="title">Les plus recherchés</h2>
                        <div class="product-carousel owl-carousel">
                            @foreach ($mostWanted as $most)
                            <div class="item">
                                <div class="card card-product">
                                    <div class="card-ribbon">
                                        <div class="card-ribbon-container right">
                                            <span class="ribbon ribbon-primary">SPECIAL</span>
                                        </div>
                                    </div>
                                    <div class="card-badge">
                                        <div class="card-badge-container left">
                                            
                                           <!-- <span class="badge badge-primary">
                                                20% OFF
                                            </span>-->
                                        </div>
                                        <img src="{{ asset('assets/img/'.$most->image.'')}}" alt="Card image 2" class="card-img-top">
                                    </div>
                                    <div class="card-body">
                                        <h4 class="card-title">
                                            <a href="{{ route('unique.produit', $most->id)}}">{{$most->libelleproduit}}</a>
                                        </h4>
                                        <div class="card-price">
                                           <!-- <span class="discount">Rp. 300.000</span>-->
                                            <span class="reguler">{{$most->prix}}.F CFA</span>
                                        </div>
                                        <a href="{{ route('unique.produit', $most->id)}}" class="btn btn-block btn-primary">
                                            Voir Details
                                        </a>

                                    </div>
                                </div>
                            </div>

                            @endforeach
                            
                            
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <section id="fruits">
            <div class="container">
                <div class="row">
                    <div class="col-md-12">
                        <h2 class="title">Masques</h2>
                        <div class="product-carousel owl-carousel">
                            @foreach( $accessoires as $produit)
                            
                            <div class="item">
                                <div class="card card-product">
                                    <div class="card-ribbon">
                                        <div class="card-ribbon-container right">
                                            <span class="ribbon ribbon-primary">SPECIAL</span>
                                        </div>
                                    </div>
                                    <div class="card-badge">
                                        <div class="card-badge-container left">
                                            
                                            <!-- <span class="badge badge-primary">
                                                20% OFF
                                            </span>-->
                                        </div>
                                        <img src="{{asset('assets/img/'.$produit->image.'')}}" alt="Card image 2" class="card-img-top">
                                    </div>
                                    <div class="card-body">
                                        <h4 class="card-title">
                                            <a href="{{ route('unique.produit', $produit->id)}}">{{$produit->libelleproduit}}</a>
                                        </h4>
                                        <div class="card-price">
                                           <!-- <span class="discount">Rp. 300.000</span>-->
                                            <span class="reguler">{{$produit->prix}}</span>
                                        </div>
                                        <a href="{{ route('unique.produit', $produit->id)}}" class="btn btn-block btn-primary">
                                            voir details
                                        </a>

                                    </div>
                                </div>
                            </div>

                            @endforeach

                        </div>
                    </div>
                </div>
            </div>
        </section>

       

        <section id="meats">
          <div class="container">
                <div class="row">
                    <div class="col-md-12">
                        <h2 class="title">Bijoux</h2>
                        
                        <div class="product-carousel owl-carousel">
                            @foreach( $perlesfemmes as $produit)
                            <div class="item">
    
                                <div class="card card-product">
                                    <div class="card-ribbon">
                                        <div class="card-ribbon-container right">
                                            <span class="ribbon ribbon-primary">SPECIAL</span>
                                        </div>
                                    </div>
                                    <div class="card-badge">
                                        <div class="card-badge-container left">
                                            
                                            <!-- <span class="badge badge-primary">
                                                20% OFF
                                            </span>-->

                                        </div>
                                        <img src="{{asset('assets/img/'.$produit->image.'')}}" alt="Card image 2" class="card-img-top">
                                    </div>
                                    <div class="card-body">
                                        <h4 class="card-title">
                                            <a href="{{ route('unique.produit', $produit->id)}}">{{$produit->libelleproduit}}</a>
                                        </h4>
                                        <div class="card-price">
                                           <!-- <span class="discount">Rp. 300.000</span>-->
                                            <span class="reguler">{{$produit->prix}} .F CFA</span>
                                        </div>
                                        <a href="{{ route('unique.produit', $produit->id)}}" class="btn btn-block btn-primary">
                                            Voir detail
                                        </a>

                                    </div>
                                </div>
                            </div>

                            @endforeach

                        </div>
                    </div>
                </div>
            </div>
        </section>


        <section id="fishes" class="gray-bg">
            <div class="container">
                <div class="row">
                    <div class="col-md-12">
                        <h2 class="title">Habits Artisanaux</h2>
                        <div class="product-carousel owl-carousel">
                            @foreach($habits as $produit)
                            
                            <div class="item">
                                <div class="card card-product">
                                    <div class="card-ribbon">
                                        <div class="card-ribbon-container right">
                                            <span class="ribbon ribbon-primary">SPECIAL</span>
                                        </div>
                                    </div>
                                    <div class="card-badge">
                                        <div class="card-badge-container left">
                                            
                                            <!-- <span class="badge badge-primary">
                                                20% OFF
                                            </span>-->
                                        </div>
                                        <img src="{{asset('assets/img/'.$produit->image.'')}}" alt="Card image 2" class="card-img-top">
                                    </div>
                                    <div class="card-body">
                                        <h4 class="card-title">
                                            <a href="{{ route('unique.produit', $produit->id)}}">{{$produit->libelleproduit}}</a>
                                        </h4>
                                        <div class="card-price">
                                            <!-- <span class="discount">Rp. 300.000</span>-->
                                            <span class="reguler">{{$produit->prix}}.F CFA</span>
                                        </div>
                                        <a href="{{ route('unique.produit', $produit->id)}}" class="btn btn-block btn-primary">
                                            voir detail
                                        </a>

                                    </div>
                                </div>
                            </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section id="vegetables" class="gray-bg">
            <div class="container">
                <div class="row">
                    <div class="col-md-12">
                        <h2 class="title">Accessoires</h2>
                        <div class="product-carousel owl-carousel">
                            @foreach($masques as $produit)
                            <div class="item">
                                <div class="card card-product">
                                    <div class="card-ribbon">
                                        <div class="card-ribbon-container right">
                                            <span class="ribbon ribbon-primary">SPECIAL</span>
                                        </div>
                                    </div>
                                    <div class="card-badge">
                                        <div class="card-badge-container left">
                                            
                                             <!-- <span class="badge badge-primary">
                                                20% OFF
                                            </span>-->
                                        </div>
                                        <img src="{{asset('assets/img/'.$produit->image.'')}}" alt="Card image 2" class="card-img-top">
                                    </div>
                                    <div class="card-body">
                                        <h4 class="card-title">
                                            <a href="{{ route('unique.produit', $produit->id)}}">{{$produit->libelleproduit}}</a>
                                        </h4>
                                        <div class="card-price">
                                           <!-- <span class="discount">Rp. 300.000</span>-->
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
                    </div>
                </div>
            </div>
        </section>

        
    </div>


@endsection