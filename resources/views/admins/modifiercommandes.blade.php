@extends('layouts.admin')

@section('content')

 <div class="row">
        <div class="col">
          <div class="card">
            <div class="card-body">
              <h5 class="card-title mb-5 d-inline">Modifier status de Commandes</h5>
              <form method="POST" action="{{ route('commandes.miseajour', $commande->id)}}">
                @csrf
                <!-- Email input -->
                <br> <br>
                <p>L'etat actuel du status est <b> {{$commande->status}} </b></p>
                <div class="form-group">
                    <label for="exampleFormControlSelect1">Selectionnez status</label>
                    <select name="status" class="form-control" id="exampleFormControlSelect1">
                        <option>Select un status </option>
                        
                        <option value="En traitement">En traitement</option>
                        <option value="Livrée">Livrée</option>
                        <option value="Non Disponible">Non Disponible</option>

                     
                    </select>
                </div>

      
                <!-- Submit button -->
                <button type="submit" name="submit" class="btn btn-primary  mb-4 text-center">mise à jour</button>

          
              </form>

            </div>
          </div>
        </div>
      </div>
@endsection