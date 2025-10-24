@extends('layouts.app')

@section('content')
<!--<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">{{ __('Dashboard') }}</div>

                <div class="card-body">
                    @if (session('status'))
                        <div class="alert alert-success" role="alert">
                            {{ session('status') }}
                        </div>
                    @endif

                    {{ __('You are logged in!') }}
                </div>
            </div>
        </div>
    </div>
</div>-->

<div id="page-content" class="page-content" style="margin-top: -25px;">
        <div class="banner">
            <div class="jumbotron jumbotron-video text-center bg-dark mb-0 rounded-0">
                <video width="100%" preload="auto" loop autoplay muted>
                    <source src='assets/media/explore.mp4' type='video/mp4' />
                    <source src='assets/media/explore.webm' type='video/webm' />
                </video>
                <div class="container">
                    <h1 class="pt-5">
                        Gagnez du temps et <br>
                        confiez-nous les courses.
                    </h1>
                    <p class="lead">
                        Toujours pret pour vous servir.
                    </p>

                     <div class="row">
                        <div class="col-md-4">
                            <div class="card border-0 text-center">
                                <div class="card-icon">
                                    <div class="card-icon-i">
                                        <i class="fa fa-shopping-basket"></i>
                                    </div>
                                </div>
                                <div class="card-body">
                                    <h4 class="card-title">
                                        Buy
                                    </h4>
                                    <p class="card-text">
                                        Simply click-to-buy on the product you want and submit your order when you're done.
                                    </p>

                                </div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="card border-0 text-center">
                                <div class="card-icon">
                                    <div class="card-icon-i">
                                        <i class="fas fa-leaf"></i>
                                    </div>
                                </div>
                                <div class="card-body">
                                    <h4 class="card-title">
                                        Mali artisanat
                                    </h4>
                                    <p class="card-text">
                                        Notre equipe est disponible pour repondre à vos besoins.
                                    </p>

                                </div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="card border-0 text-center">
                                <div class="card-icon">
                                    <div class="card-icon-i">
                                        <i class="fa fa-truck"></i>
                                    </div>
                                </div>
                                <div class="card-body">
                                    <h4 class="card-title">
                                        Delivery
                                    </h4>
                                    <p class="card-text">
                                        hhhhhh ghgjgs.
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <section id="why">
            <h2 class="title">Pourquoi notre Site</h2>
            <div class="container">
                <div class="row">
                    <div class="col-md-4">
                        <div class="card border-0 text-center gray-bg">
                            <div class="card-icon">
                                <div class="card-icon-i text-success">
                                    <i class="fas fa-leaf"></i>
                                </div>
                            </div>
                            <div class="card-body">
                                <h4 class="card-title">
                                    Directement de l'artisans à vous
                                </h4>
                                <p class="card-text">
                                    Notre concept de la ferme à la table met l'accent
                                     sur l'acheminement des produits frais directement des
                                      fermes locales jusqu'à vos tables en une journée, vous savez donc 
                                      que vous obtenez les produits les plus frais directement après la récolte.
                                </p>

                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="card border-0 text-center gray-bg">
                            <div class="card-icon">
                                <div class="card-icon-i text-success">
                                    <i class="fa fa-question"></i>
                                </div>
                            </div>
                            <div class="card-body">
                                <h4 class="card-title">
                                    Connaissez vos Produits certifiés
                                </h4>
                                <p class="card-text">
                                    Nous voulons que vous sachiez précisément qui cultive
                                    vos aliments grâce au profil des agriculteurs sur 
                                    chaque article et sur leur page. N'hésitez pas à visiter les fermes et à 
                                    constater l'amour qu'ils mettent à cultiver vos aliments.
                                </p>

                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="card border-0 text-center gray-bg">
                            <div class="card-icon">
                                <div class="card-icon-i text-success">
                                    <i class="fas fa-smile"></i>
                                </div>
                            </div>
                            <div class="card-body">
                                <h4 class="card-title">
                                    Améliorer les moyens de subsistance des artisans
                                </h4>
                                <p class="card-text">
                                    Lentement mais sûrement, en réduisant la complexité de 
                                    la chaîne d’approvisionnement et du système alimentaire, 
                                    nous espérons améliorer le bien-être des agriculteurs en leur 
                                    donnant les récompenses qu’ils méritent pour leur dur labeur.
                                </p>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-12 mt-5 text-center">
                        <a href="{{ route('produits.boutique') }}" class="btn btn-primary btn-lg">ACHETEZ MAINTENANT</a>
                    </div>
                </div>
            </div>
        </section>

        <section id="categories" class="pb-0 gray-bg">
            <h2 class="title">Categories</h2>
            <div class="landing-categories owl-carousel">
                @foreach($categories as $categorie)
                    <div class="item">
                        <div class="card rounded-0 border-0 text-center">
                            <img style="width: 250px;" src="{{asset('assets/img/'.$categorie->image.'')}}">
                            <div class="card-img-overlay d-flex align-items-center justify-content-center">
                                <!-- <h4 class="card-title">Vegetables</h4> -->
                                <a href="{{ route('unique.categorie', $categorie->id)}}" class="btn btn-primary btn-lg">{{$categorie->nom}}</a>
                            </div>
                        </div>
                    </div>
                @endforeach
                
                
            </div>
        </section>    
@endsection
