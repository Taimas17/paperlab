@extends('front/layouts/master')
@section('content')

<main id="content" class="wrapper layout-page">
    <section class="pb-lg-20 pb-16">
      <div class="bg-body-secondary py-5">
        <nav aria-label="breadcrumb">
          <ol class="breadcrumb breadcrumb-site py-0 d-flex justify-content-center">
            <li class="breadcrumb-item">
              <a class="text-decoration-none text-body" href="#">Accueil</a>
            </li>
            <li class="breadcrumb-item active pl-0 d-flex align-items-center" aria-current="page">Connexion</li>
          </ol>
        </nav>
      </div>
      <div class="container">
        <div class=" text-center pt-13 mb-12 mb-lg-15">
          <div class="text-center">
            <h2 class="fs-36px mb-11 mb-lg-14">Mon Compte</h2>
          </div>
        </div>
        <div class="row no-gutters">
          <div class="col-lg-10 mx-auto">
            <div class="row no-gutters">
              <div class="col-lg-6 mb-15 mb-lg-0 pe-xl-2">
                <h3 class="fs-4 mb-10">Se connecter</h3>
                <form method="POST" action="{{route('login.store')}}" class>
                  @csrf
									@if ($errors->any())
                    <div class="alert alert-danger" role="alert">{{ $errors->first() }}</div>
                  @endif
                  <div class="form-group mb-6">
                    <label for="email" class="visually-hidden">Adresse e-mail</label>
                    <input type="email" class="form-control" id="email" name="email" value="{{ old('email') }}" placeholder="Adresse e-mail">
                  </div>
                  <div class="form-group mb-6">
                    <label for="password" class="visually-hidden">Mot de passe</label>
                    <input type="password" class="form-control" id="password" placeholder="Mot de passe" name="password">
                  </div>
                  <a href="{{ route('password.request') }}" class="d-inline-block fs-15 lh-12 mb-7">Mot de passe oublié ?</a>
                  <button type="submit" class="btn btn-primary w-100 mb-7">Envoyer</button>
                  <div class="form-check mb-7 d-flex">
                    <input type="checkbox" class="form-check-input rounded-0" id="customCheck1" name="remember">
                    <label class="form-check-label fs-15 ps-4 text-body-emphasis" for="customCheck1">Me garder connecté.</label>
                  </div>
                  <div class="row no-gutters mx-n5">
                    <div class="col-sm-6 mb-4 mb-sm-0 px-5">
                      <a href="#" class="btn btn-outline-primary w-100 px-2 fw-500">
                        <span class="d-inline-block me-4">
                          <i class="fab fa-facebook-f"></i>
                        </span>Continuer avec Facebook</a>
                    </div>
                    <div class="col-sm-6 mb-4 mb-sm-0 px-5">
                      <a href="#" class="btn btn-outline-primary w-100 px-2 fw-500">
                        <span class="d-inline-block me-4">
                          <i class="fab fa-google"></i>
                        </span>Continuer avec Google</a>
                    </div>
                  </div>
                </form>
              </div>
              <div class="col-lg-6 ps-lg-6 ps-xl-12">
                <h3 class="fs-4 mb-8">Nouveau Client</h3>
                <p class="mb-8">En créant un compte dans notre boutique, vous pourrez passer plus rapidement au processus de paiement, stocker plusieurs adresses de livraison, consulter et suivre vos commandes dans votre compte, et bien plus encore.</p>
                <a href="{{route('register')}}" class="btn btn-primary">S'inscrire</a>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>
  </main>
@endsection  
