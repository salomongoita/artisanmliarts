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
                @if (\Session::has('update'))
                    <div class="alert alert-success">
                        <p>{!! \Session::get('update') !!}</p>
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



              <h5 class="card-title mb-4 d-inline">Categories</h5>
             <a  href="{{route('categories.ajouter')}}" class="btn btn-primary mb-4 text-center float-right">Create Categories</a>
              <table class="table">
                <thead>
                  <tr>
                    <th scope="col">#</th>
                    <th scope="col">Nom</th>
                    <th scope="col">Miseajour</th>
                    <th scope="col">Supprimer</th>
                  </tr>
                </thead>
                <tbody>
                    @foreach($allCategories as $categorie)
                  <tr>
                    <th scope="row">{{$categorie->id}}</th>
                    <td>{{$categorie->nom}}</td>
                    <td><a  href="{{ route('categories.modifier', $categorie->id)}}" class="btn btn-warning text-white text-center ">Update </a></td>
                    <td><a href="{{ route('categories.supprimer', $categorie->id)}}" class="btn btn-danger  text-center ">Delete </a></td>
                  </tr>
                   @endforeach
                  
                </tbody>
              </table> 
            </div>
          </div>
        </div>
      </div>

@endsection