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


              <h5 class="card-title mb-4 d-inline">Admins</h5>
             <a  href="{{route('admins.ajouter')}}" class="btn btn-primary mb-4 text-center float-right">Ajouter un Admin</a>
              <table class="table">
                <thead>
                  <tr>
                    <th scope="col">#</th>
                    <th scope="col">Nom d'Utilisateur</th>
                    <th scope="col">email</th>
                  </tr>
                </thead>
                <tbody>
                    @foreach($allAdmins as $admin)

                     <tr>
                    <th scope="row">{{$admin->id}}</th>
                    <td>{{$admin->name}}</td>
                    <td>{{$admin->email}}</td>
                   
                  </tr>

                    @endforeach
                 
                  
                </tbody>
              </table> 
            </div>
          </div>
        </div>
      </div>
@endsection