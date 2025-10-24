@extends('layouts.app')

@section('content')
<div id="page-content" class="page-content">
        <div class="banner">
            <div class="jumbotron jumbotron-bg text-center rounded-0" style="margin-top: -25px; background-image: url('{{ asset('assets/img/bg-header.jpeg')}}');">
                <div class="container">                                                                           
                    <h1 class="pt-5">
                        {{$produit->libelleproduit}}
                    </h1>
                    <p class="lead">
                        Gagnez du temps et confiez-nous les courses.
                    </p>
                </div>
            </div>
        </div>
            <div class="container">
                @if (\Session::has('success'))
                    <div class="alert alert-success">
                        <p>{!! \Session::get('success') !!}</p>
                    </div>
                @endif
            </div>
        <div class="product-detail">
            <div class="container">
                <div class="row">
                    <div class="col-sm-6">
                        <div class="slider-zoom">
                            <a href="{{ asset('assets/img/'.$produit->image.'')}} " class="cloud-zoom" rel="transparentImage: 'data:image/gif;base64,R0lGODlhAQABAID/AMDAwAAAACH5BAEAAAAALAAAAAABAAEAAAICRAEAOw==', useWrapper: false, showTitle: false, zoomWidth:'500', zoomHeight:'500', adjustY:0, adjustX:10" id="cloudZoom">
                                <img alt="Detail Zoom thumbs image" src="{{ asset('assets/img/'.$produit->image.'')}}" style="width: 100%;">
                            </a>
                        </div>
                    </div>
                    <div class="col-sm-6">
                        <p>
                            <strong>Description</strong><br>
                            {{$produit->description}}
                        </p>
                        <div class="row">
                            <div class="col-sm-6">
                                <p>
                                    <strong>prix</strong> (/unité)<br>
                                    <span class="price">{{$produit->prix}}.F CFA</span>
                                   <!-- <span class="old-price">Rp 150.000</span>-->
                                </p>
                            </div>
                           
                        </div>
                        <p class="mb-1">
                            <strong>Quantité</strong>
                        </p>
                        <form action="{{route('produits.ajouter.panier')}}" method="post">
                            @csrf
                            <div class="row">
                                <div class="col-sm-5">
                                    <input name="quantite" class="form-control" type="number" min="1" data-bts-button-down-class="btn btn-primary" data-bts-button-up-class="btn btn-primary" value="1" name="vertical-spin">
                                </div>
                                <div class="col-sm-6"><span class="pt-1 d-inline-block">unité(s)</span></div>
                            </div>
                                
                                <input type="hidden" name="libelleproduit" value="{{$produit->libelleproduit}}">
                                <input type="hidden" name="prix" value="{{$produit->prix}}">
                                <input type="hidden" name="produit_id" value="{{$produit->id}}">
                                <input type="hidden" name="image" value="{{$produit->image}}">
                                
                            @if($verifierPanier > 0)
                                <button disabled class="mt-3 btn btn-primary btn-lg">
                                    <i class="fa fa-shopping-basket"></i> Ajouté au Panier
                                </button>
                            @else
                                <button type="submit" name="submit" class="mt-3 btn btn-primary btn-lg">
                                    <i class="fa fa-shopping-basket"></i> Ajouter au Panier
                                </button>
                            @endif
                        </form>
                    </div>
                </div>
            </div>
        </div>

        <section id="related-product">
            <div class="container">
                <div class="row">
                    <div class="col-md-12">
                        <h2 class="title"> Produits Associés</h2>
                        @if($produitsAssocie->count() > 0)
                        <div class="product-carousel owl-carousel">
                            
                            @foreach($produitsAssocie as $produitsAssocie)
                                <div class="item">
                                <div class="card card-product">
                                    <div class="card-ribbon">
                                        <div class="card-ribbon-container right">
                                            <span class="ribbon ribbon-primary">SPECIAL</span>
                                        </div>
                                    </div>
                                    <div class="card-badge">
                                        <div class="card-badge-container left">
                                            
                                            <!--<span class="badge badge-primary">
                                                20% OFF
                                            </span>-->
                                        </div>
                                        <img src="{{asset('assets/img/'.$produitsAssocie->image.'')}}" alt="Card image 2" class="card-img-top">
                                    </div>
                                    <div class="card-body">
                                        <h4 class="card-title">
                                            <a href="{{route('unique.produit', $produitsAssocie->id)}}">{{$produitsAssocie->libelleproduit}}</a>
                                        </h4>
                                        <div class="card-price">
                                            <!--<span class="discount">Rp. 300.000</span>-->
                                            <span class="reguler">{{$produitsAssocie->prix}}.F CFA</span>
                                        </div>
                                        <a href="{{route('unique.produit', $produitsAssocie->id)}}" class="btn btn-block btn-primary">
                                            Voir Details
                                        </a>

                                    </div>
                                </div>
                            </div>

                            @endforeach
                            
                            
                        </div>
                        @else

                            <p class="alert alert-success">Aucun produit associé à cette categorie</p>
                         @endif
                    </div>
                </div>
            </div>
        </section>
    </div>
@endsection