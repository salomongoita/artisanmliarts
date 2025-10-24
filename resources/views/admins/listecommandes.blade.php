@extends('layouts.admin')

@section('content')

<div class="row">
        <div class="col">
          <div class="card">
            <div class="card-body">

                <div class="container mt-5">
                    @if (\Session::has('update'))
                        <div class="alert alert-success">
                            <p>{!! \Session::get('update') !!}</p>
                        </div>
                    @endif
                </div>

              <h5 class="card-title mb-4 d-inline">Orders</h5>
              <table class="table">
                <thead>
                  <tr>
                    <th scope="col">#</th>
                    <th scope="col">nom</th>
                    <th scope="col">prenom</th>
                    <th scope="col">adresse</th>
                    <th scope="col">email</th>
                    <th scope="col">Téléphone</th>
                    <th scope="col">Ville</th>
                    <th scope="col">prix</th>
                    <th scope="col">status</th>
                    
                    
                    <th scope="col">actions</th>
                  </tr>
                </thead>
                <tbody>
                    @foreach( $listeCommandes as $commande)
                  <tr>
                    <th scope="row">{{$commande->id}}</th>
                    <td>{{$commande->nom}}</td>
                    <td>{{$commande->prenom}}</td>
                    <td>{{$commande->adresse}}</td>
                    <td>{{$commande->email}}</td>
                    <td>{{$commande->telephone}}</td>
                    <td>{{$commande->ville}}</td>
                    
                    <td>{{$commande->prix}}</td>
                    <td>{{$commande->status}}</td>
                   
                    <td>                
                        <a href="{{ route('commandes.modifier', $commande->id)}}" class="btn btn-warning text-white mb-4 text-center">Mise à jour status</a>
                    </td>
                   
                  </tr>
                  @endforeach
                </tbody>
              </table> 
            </div>
          </div>
        </div>
      </div>
@endsection