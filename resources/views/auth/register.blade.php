@extends('front/layouts/master')
@section('content')
<main id="content" class="wrapper layout-page">
    <section class="pb-lg-20 pb-16">
      <div class="bg-body-secondary py-5">
        <nav aria-label="breadcrumb">
          <ol class="breadcrumb breadcrumb-site py-0 d-flex justify-content-center">
            <li class="breadcrumb-item">
              <a class="text-decoration-none text-body" href="{{ route('accueil') }}">Accueil</a>
            </li>
            <li class="breadcrumb-item active pl-0 d-flex align-items-center" aria-current="page">Inscription</li>
          </ol>
        </nav>
      </div>
      <div class="container">
        <div class="text-center pt-13 mb-12 mb-lg-15">
          <h2 class="fs-36px mb-11 mb-lg-14">Inscription</h2>
        </div>

        @if ($errors->any())
            <div class="alert alert-danger">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif
                    
        <div class="col-lg-5 col-md-8 mx-auto">
          <form method="POST" action="{{ route('register.store') }}" class="card card-soft-primary shadow-sm">
            @csrf
            <div class="mb-6">
              <label for="name" class="visually-hidden">Nom Utilisateur</label>
              <input name="name" id="name" type="text" class="form-control" placeholder="Nom Utilisateur" required>
            </div>
            
            <div class="mb-6">
              <label for="email" class="visually-hidden">Adresse e-mail</label>
              <input name="email" id="email" type="email" class="form-control" placeholder="Votre e-mail" required>
            </div>
            
            <div class="mb-7">
              <label for="password" class="visually-hidden">Mot de passe</label>
              <input name="password" id="password" type="password" class="form-control" placeholder="Mot de passe" required>
            </div>
            
            <div class="mb-7">
              <label for="password_confirmation" class="visually-hidden">Confirmer Mot de Passe</label>
              <input name="password_confirmation" id="password_confirmation" type="password" class="form-control" placeholder="Confirmer Mot de passe" required>
            </div>
            
            <div class="form-check mb-7">
              <input name="agree" type="checkbox" class="form-check-input rounded-0" id="agree_terms" required>
              <label class="form-check-label text-secondary" for="agree_terms">Oui, j'accepte la 
                <a href="#" class="text-decoration-underline">Politique de Confidentialité</a> et les
                <a href="#" class="text-decoration-underline">Conditions d'Utilisation</a>
              </label>
            </div>

            <button type="submit" class="btn btn-primary w-100">S'inscrire</button>

            <div class="border-bottom mt-10"></div>
            <div class="text-center mt-n4 lh-1 mb-7">
              <span class="fs-14 bg-body lh-1 px-4">ou inscrivez-vous avec</span>
            </div>
            <div class="d-flex">
              <a href="#" class="btn btn-outline-primary w-100 px-2 font-weight-500 me-5">
                <i class="fab fa-facebook-f me-4" style="color: #2E58B2"></i>Facebook</a>
              <a href="#" class="btn btn-outline-primary w-100 px-2 font-weight-500 mt-0">
                <i class="fab fa-google me-4" style="color: #DD4B39"></i>Google</a>
            </div>
          </form>
        </div>
      </div>
    </section>
</main>
@endsection  
