@extends('dashbord/layouts/master')
@section('content')
<main id="content" class="bg-body-tertiary-01 d-flex flex-column main-content">
    <div class="dashboard-page-content">
      <div class="row mb-9 align-items-center justify-content-between">
        <div class="col-sm-6 mb-8 mb-sm-0">
          <h2 class="fs-4 mb-0">Ajouter un Administrateur</h2>
        </div>
        <div class="col-sm-6 d-flex flex-wrap justify-content-sm-end">
          
        </div>
      </div>
      <div class="card mb-4 rounded-4 p-7">
        <form action="{{ route('admins.store')}}" method="POST">
            {{ csrf_field() }}
            <div class="row gy-4">
            <div class="col-xxl-3 col-md-12">
                <div>
                    <label for="basiInput" class="form-label">Nom d'Utilisateur</label>
                    <input type="text" name="name" class="form-control" id="basiInput">
                </div>
            </div>
                <div class="col-xxl-3 col-md-12">
                    <div>
                        <label for="basiInput" class="form-label">Email</label>
                        <input type="text" name="email" class="form-control" id="basiInput">
                    </div>
                </div>
                
                
                <br>
                
                <button class="btn btn-warning" type="reset">Annuler</button>
                <button class="btn btn-primary" type="submit">Continuer</button>
                
                
                <!--end col-->
            </div>
        </form>
      </div>
     
    </div>
</main>

@endsection      