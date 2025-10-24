@extends('layouts.app')

@section('content')

<div id="page-content" class="page-content">
        <div class="banner">
            <div class="jumbotron jumbotron-bg text-center rounded-0" style="margin-top: -25px; background-image: url('{{ asset('assets/img/bg-header.jpeg')}}');">
                <div class="container">
                    <h1 class="pt-5">
                        Paramètres
                    </h1>
                    <p class="lead">
                        Mettez à jour les informations de votre compte
                    </p>
                </div>
            </div>
        </div>

            <div class="container mt-5">
                @if (\Session::has('update'))
                    <div class="alert alert-success">
                        <p>{!! \Session::get('update') !!}</p>
                    </div>
                @endif
            </div>

        <section id="checkout">
            <div class="container">
                <div class="row justify-content-center">
                    <div class="col-xs-12 col-sm-6">
                        <h5 class="mb-3">DÉTAILS DU COMPTE</h5>
                        <!-- Bill Detail of the Page -->
                        <form action="{{route('users.parametres.miseajour', $user->id)}}" method="post" class="bill-detail">
                            @csrf
                            <fieldset>
                                <div class="form-group row">
                                    <div class="col">
                                        <input class="form-control" name="name" value="{{$user->name}}" placeholder="Nom" type="text">
                                    </div>
                                   
                                </div>
                               
                                <div class="form-group">
                                    <textarea class="form-control" name="adresse" value="{{$user->adresse}}" placeholder="Adresse"></textarea>
                                </div>
                                <div class="form-group">
                                    <input class="form-control" name="ville" value="{{$user->ville}}" placeholder="Ville" type="text">
                                </div>
                                <div class="form-group">
                                    <input class="form-control" name="pays" value="{{$user->pays}}" placeholder="Pays" type="text">
                                </div>
                                <div class="form-group">
                                    <input class="form-control" name="code_postal" value="{{$user->code_postal}}" placeholder="Code Postal" type="text">
                                </div>
                                <div class="form-group row">
                                    <div class="col">
                                        <input class="form-control" name="email" value="{{$user->email}}" placeholder="Email" type="email">
                                    </div>
                                    <div class="col">
                                        <input class="form-control" name="telephone" value="{{$user->telephone}}" placeholder="Téléphone" type="tel">
                                    </div>
                                </div>
                                <!--<div class="form-group">
                                    <input class="form-control" name="password" value="{{$user->password}}" placeholder="Mot d Passe" type="password">
                                </div>-->
                                <div class="form-group text-right">
                                    <button type="submit" name="submit" class="btn btn-primary">Mise à Jour</button>
                                    <div class="clearfix">
                                </div>
                            </fieldset>
                        </form>
                        <!-- Bill Detail of the Page end -->
                    </div>
                </div>
            </div>
        </section>
    </div>
@endsection