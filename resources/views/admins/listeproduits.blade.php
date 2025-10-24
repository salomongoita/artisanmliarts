@extends('layouts.admin')

@section('content')

<div class="row">
        <div class="col">
          <div class="card">
            <div class="card-body">

                <div class="container mt-5">
                    @if (\Session::has('success'))
                        <div class="alert alert-success">
                            <p>{!! \Session::get('success') !!}</p>
                        </div>
                    @endif
                </div>

                <div class="container mt-5">
                    @if (\Session::has('delete'))
                        <div class="alert alert-success">
                            <p>{!! \Session::get('delete') !!}</p>
                        </div>
                    @endif
                 </div>
                <div class="row">
                  <div class="col">
                    <h2 class="card-title mb-4 d-inline">Produits</h2>
                  </div>

                  <div class="col">
                    <form class="d-flex" name="search" role="search" action="{{ route('produits.rechercheproduit')}}" method="post">
                      <input class="form-control me-1" type="search" placeholder="Search" aria-label="Search"/>
                      <button class="btn btn-outline-success" type="submit">Rechercher</button>
                    </form>
                  </div>

                  <div class="col">
                    <a  href="{{route('produits.ajouter')}}" class="btn btn-secondary mb-4 text-center float-right">Ajouter Produits</a>
                  </div>
              </div>
              <table class="table">
                <thead>
                  <tr>
                    <th scope="col">#</th>
                    <th scope="col">Designation</th>
                    <th scope="col">images</th>
                    <th scope="col">Prix</th>
                    
                    <th scope="col">Actions</th>
                  </tr>
                </thead>
                <tbody>
                    @foreach( $listeProduits as $produit)
                        <tr>
                            <th scope="row">{{$produit->id}}</th>
                            <td>{{$produit->libelleproduit}}</td>
                            <td style="padding: 12px;">
                                <img style="width: 50px;" src="{{asset('assets/img/'.$produit->image.'')}}" alt="Img">     
                            </td>                               
                            
                            <td>{{$produit->prix}}</td>
                            
                            <td><a href="{{ route('produits.supprimer', $produit->id)}}" class="btn btn-danger  text-center ">delete</a></td>
                        </tr>
                    @endforeach
                    
                    
                </tbody>
              </table> 
                {{$listeProduits->links() }}
            </div>
          </div>
        </div>
      </div>

@endsection