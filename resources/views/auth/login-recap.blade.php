@extends('front/layouts/master') 
@section('content')
<main id="content" class="wrapper layout-page">
    <section class="z-index-2 position-relative pb-2 mb-12">
      <div class="bg-body-secondary mb-3">
        <div class="container">
          <nav class="py-4 lh-30px" aria-label="breadcrumb">
            <ol class="breadcrumb justify-content-center py-1 mb-0">
              <li class="breadcrumb-item">
                <a title="Accueil" href="{{route('accueil')}}">Accueil</a>
              </li>
              
              <li class="breadcrumb-item active" aria-current="page">Commande</li>
            </ol>
          </nav>
        </div>
      </div>
    </section>
    <section class="container pb-14 pb-lg-19">
      <div class="text-center">
        <h2 class="mb-6">Vérifiez votre commande</h2>
      </div>
      
        <div class="row">
          <div class="col-lg-4 pb-lg-0 pb-14 order-lg-last">
            <div class="card border-0 rounded-0 shadow">
              <div class="card-header px-0 mx-10 bg-transparent py-8">
                <h4 class="fs-4 mb-8">Récapitulatif de la commande</h4>
                @foreach ($content as $item)
                <div class="d-flex w-100 mb-7">
                <div class="me-6">
                        @php
                            // Si les images sont un tableau, affiche la première image par défaut
                            $images = $item->attributes['images'] ?? [];
                            $imageSrc = isset($images[0]) ? asset('storage/' . $images[0]) : asset('default-image.png');
                        @endphp
                        <img src="{{ $imageSrc }}" data-src="{{ $imageSrc }}" class="lazy-image" width="60" height="80" alt="{{ $item->name }}">
                      </div>
                  <div class="d-flex flex-grow-1">
                    <div class="pe-6">
                      <a href="#" class>{{ $item->name }}
                        <span class="text-body">x{{ $item->quantity }}</span>
                      </a>
                      
                      @if (isset($item->attributes->color))
                      <p class="fs-14px text-body-emphasis mb-0 mt-1">Couleur:
                        <span class="text-body">{{ $item->attributes->color }}</span>
                      </p>
                      @endif
                    </div>
                    <div class="ms-auto">
                      <p class="fs-14px text-body-emphasis mb-0 fw-bold">${{ $item->price * $item->quantity }}</p>
                    </div>
                  </div>
                </div>
                @endforeach
              </div>
              <div class="card-body px-10 py-8">
                <div class="d-flex align-items-center mb-2">
                  <span>Sous-total:</span>
                  <span class="d-block ms-auto text-body-emphasis fw-bold">${{ Cart::getSubTotal() }}</span>
                </div>
                <div class="d-flex align-items-center">
                  <span>Expédition:</span>
                  <span class="d-block ms-auto text-body-emphasis fw-bold">$0</span>
                </div>
              </div>
              <div class="card-footer bg-transparent py-5 px-0 mx-10">
                <div class="d-flex align-items-center fw-bold mb-6">
                  <span class="text-body-emphasis p-0">Prix total:</span>
                  <span class="d-block ms-auto text-body-emphasis fs-4 fw-bold">${{ Cart::getTotal() }}</span>
                </div>
              </div>
            </div>
          </div>
          <div class="col-lg-8 order-lg-first pe-xl-20 pe-lg-6">
            <div class="checkout">
                <form method="POST" action="{{ route('login.stor') }}">
                    @csrf
                    @if(session('danger'))
                        <div class="alert alert-danger">{{ session('danger') }}</div>
                    @endif
                    
                    @if ($errors->any())
                        <div class="alert alert-danger">
                            <ul>
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif
                    
                    <div class="form-group mb-6">
                        <label for="email" class="visually-hidden">Adresse e-mail</label>
                        <input type="email" class="form-control" id="email" name="email" placeholder="Adresse e-mail" required>
                    </div>
                    <div class="form-group mb-6">
                        <label for="password" class="visually-hidden">Mot de passe</label>
                        <input type="password" class="form-control" id="password" placeholder="Mot de passe" name="password" required>
                    </div>
                    <a href="#" class="d-inline-block fs-15 lh-12 mb-7">Mot de passe oublié ?</a>
                    <button type="submit" class="btn btn-primary w-100 mb-7">Envoyer</button>
                    
                    <div class="mb-3">
                        <span>Pas encore de compte ?</span>
                        <a href="{{ route('register') }}" class="text-primary">S'inscrire</a>
                    </div>
        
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
        </div>
        
        </div>
      </form>
    </section>
</main>
@endsection
