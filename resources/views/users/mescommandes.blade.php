@extends('layouts.app')

@section('content')
 
 <div id="page-content" class="page-content">
        <div class="banner">
            <div class="jumbotron jumbotron-bg text-center rounded-0" style="margin-top: -25px; background-image: url('{{asset('assets/img/bg-header.jpg')}}');">
                <div class="container">
                    <h1 class="pt-5">
                        Vos Commandes
                    </h1>
                    <p class="lead">
                        Save time and leave the groceries to us.
                    </p>
                </div>
            </div>
        </div>

        <section id="cart">
            <div class="container">
                <div class="row">
                    <div class="col-md-12">
                        <div class="table-responsive">
                            <table class="table">
                                <thead>
                                    <tr>
                                        <th width="5%"></th>
                                        <th>Nom</th>
                                        <th>Prenom</th>
                                        <th>Adresse</th>
                                        <th>Téléphone</th>
                                        <th>Email</th>
                                        <th>Ville</th>
                                        <th>Pays</th>
                                        
                                        <th>Status</th>
                                        <th></th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @if($commandes->count() > 0)

                                        @foreach ($commandes as $commande)
                                        <tr>
                                            <td>{{ $commande->id}}</td>
                                            <td>
                                                {{ $commande->nom}}
                                            </td>
                                            <td>
                                                {{ $commande->prenom}}
                                            </td>
                                            <td>
                                                {{ $commande->adresse}}
                                            </td>
                                            <td>
                                                {{ $commande->telephone}}
                                            </td>
                                            <td>
                                                {{ $commande->email}}
                                            </td>
                                            <td>
                                                {{ $commande->ville}}
                                            </td>
                                            <td>
                                                {{ $commande->pays}}
                                            </td>
                                            <td>
                                                {{ $commande->status}}
                                            </td>
                                            
                                        </tr>

                                        @endforeach
                                    @else

                                    <p class="alert alert-success"> Vous n'avez de commandes</p>

                                    @endif
                                    
                                </tbody>
                            </table>
                        </div>

                      
                    </div>
                </div>
            </div>
        </section>

       
    </div>
@endsection