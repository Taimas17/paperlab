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
              <li class="breadcrumb-item">
                <a title="Boutique" href="shop-layout-v2.html">Boutique</a>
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
      <form class="pt-12" action="{{ route('livraison.store') }}" method="POST">
        @csrf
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
                              <p class="fs-14px text-body-emphasis mb-0 mt-1">Taille:
                                  <span class="text-body">{{ $item->attributes->size ?? 'Non spécifié' }}</span>
                              </p>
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
            <span class="d-block ms-auto text-body-emphasis fw-bold">F CFA{{ Cart::getSubTotal() }}</span>
        </div>
        <div class="d-flex align-items-center">
            <span>Expédition:</span>
            <span class="d-block ms-auto text-body-emphasis fw-bold">F CFA0</span>
        </div>
    </div>
    <div class="card-footer bg-transparent py-5 px-0 mx-10">
        <div class="d-flex align-items-center fw-bold mb-6">
            <span class="text-body-emphasis p-0">Prix total:</span>
            <span class="d-block ms-auto text-body-emphasis fs-4 fw-bold">F CFA{{ Cart::getTotal() }}</span>
        </div>
    </div>
</div>

          </div>
          <div class="col-lg-8 order-lg-first pe-xl-20 pe-lg-6">
            <div class="checkout">
              <p class="mb-5">Client régulier ?
                <a href="#" data-bs-toggle="modal" data-bs-target="#signInModal">Cliquez ici pour vous connecter</a>
              </p>
              <p>Avez-vous un coupon ?
                <a data-bs-toggle="collapse" href="#collapsecoupon" role="button" aria-expanded="false" aria-controls="collapsecoupon">Cliquez ici pour entrer votre code</a>
              </p>
              <div class="collapse" id="collapsecoupon">
                <div class="card mw-60 border-0">
                  <div class="card-body py-10 px-8 my-10 border">
                    <p class="card-text text-body-emphasis mb-8">Si vous avez un code de coupon, veuillez l'appliquer ci-dessous.</p>
                    <div class="input-group position-relative">
                      <input type="text" class="form-control bg-body rounded-end" name="coupon_code" placeholder="Votre code coupon*">
                      <button type="submit" class="btn btn-dark btn-hover-bg-primary btn-hover-border-primary">Appliquer le coupon</button>
                    </div>
                  </div>
                </div>
              </div>
              <h4 class="fs-4 pt-4 mb-7">Informations de livraison</h4>
              <div class="mb-7">
                <label class="mb-5 fs-13px letter-spacing-01 fw-semibold text-uppercase">Noms et Prénoms</label>
                <div class="row">
                  <div class="col-md-6 mb-md-0 mb-7">
                    <input type="text" class="form-control" id="prenom" name="prenom" placeholder="Prénom" required>
                  </div>
                  <div class="col-md-6">
                    <input type="text" class="form-control" id="nom" name="nom" placeholder="Nom de famille" required>
                  </div>
                </div>
              </div>
              <div class="mb-7">
                <label class="mb-5 fs-13px letter-spacing-01 fw-semibold text-uppercase">Adresse</label>
                <input type="text" class="form-control" id="adresse" name="adresse" required>
              </div>
              <div class="mb-7">
                <label class="mb-5 fs-13px letter-spacing-01 fw-semibold text-uppercase">Pays</label>
                <input type="text" class="form-control" id="pays" name="pays" required>
              </div>
              <div class="mb-7">
                <label class="mb-5 fs-13px letter-spacing-01 fw-semibold text-uppercase">Ville</label>
                <input type="text" class="form-control" id="ville" name="ville" required>
              </div>
              <div class="mb-7">
                <label class="mb-5 fs-13px letter-spacing-01 fw-semibold text-uppercase">Téléphone</label>
                <input type="text" class="form-control" id="phone" name="phone" required>
              </div>
              <div class="mb-7">
                <label class="mb-5 fs-13px letter-spacing-01 fw-semibold text-uppercase">Total du Panier </label>
                <input type="text" value="{{ Cart::getTotal() }} F CFA" class="form-control" id="phone" name="amount" readonly>
              </div>
              <!-- <div class="mb-7">
                <label class="mb-5 fs-13px letter-spacing-01 fw-semibold text-uppercase">Produit</label>
                <input type="text" value="{{ $item->id}}" class="form-control" id="phone" name="product-id" readonly>
              </div> -->
              <button type="submit" class="btn btn-dark btn-hover-bg-primary btn-hover-border-primary">Confirmer la commande</button>
            </div>
          </div>
        </div>
      </form>
    </section>
</main>
@endsection
