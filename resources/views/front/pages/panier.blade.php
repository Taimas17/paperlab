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
            <li class="breadcrumb-item active" aria-current="page">Panier</li>
          </ol>
        </nav>
      </div>
    </div>
  </section>
  <section class="container">
    <div class="shopping-cart">
      <div class="row">
        @if(session()->has('success'))
          <div class="alert alert-success">
            {{ session()->get('success') }}
          </div>
        @endif
        <h2 class="text-center fs-2 mt-12 mb-13">Panier</h2>
        <!-- <form class="table-responsive-md pb-8 pb-lg-10" action="{{ route('cart_update') }}" method="post"> -->
        <!-- @csrf -->
        <table class="table border">
          <thead class="bg-body-secondary">
            <tr class="fs-15px letter-spacing-01 fw-semibold text-uppercase text-body-emphasis">
              <th scope="col" class="fw-semibold border-1 ps-11">Produits</th>
              <th scope="col" class="fw-semibold border-1">Quantité</th>
              <th colspan="2" class="fw-semibold border-1">Prix</th>
            </tr>
          </thead>
          <tbody>
            @foreach ($cartItems as $item)
            <tr class="position-relative">
              <th scope="row" class="pe-5 ps-8 py-7 shop-product">
                <div class="d-flex align-items-center">
                  <div class="form-check">
                    <input class="form-check-input rounded-0" type="checkbox" name="check-product[]" value="{{ $item->id }}">
                  </div>
                  <div class="ms-6 me-7">
                    @php 
                      // Si les images sont un tableau, affiche la première image par défaut 
                      $images = $item->attributes['images'] ?? []; 
                      $imageSrc = isset($images[0]) ? asset('storage/' . $images[0]) : asset('default-image.png'); 
                    @endphp
                    <img src="{{ $imageSrc }}" data-src="{{ $imageSrc }}" class="lazy-image" width="75" height="100" alt="{{ $item->name }}">
                  </div>
                  <div>
                    <p class="fw-500 mb-1 text-body-emphasis">{{ $item->name }}</p>
                    <p class="card-text">
                      <span class="fs-15px fw-bold text-body-emphasis">F CFA{{ $item->price }}</span>
                    </p>
                  </div>
                </div>
              </th>
              <td class="align-middle">
                <div class="input-group position-relative shop-quantity">
                    <!-- <a href="javascript:void(0);" class="shop-down position-absolute z-index-2" data-id="{{ $item->id }}">
                        <i class="far fa-minus"></i>
                    </a> -->
                    <input type="number" id="quantity-{{ $item->id }}" readonly class="form-control form-control-sm px-10 py-4 fs-6 text-center border-0" value="{{ $item->quantity }}" required min="0" data-id="{{ $item->id }}">
                    <!-- <a href="javascript:void(0);" class="shop-up position-absolute z-index-2" data-id="{{ $item->id }}">
                        <i class="far fa-plus"></i>
                    </a> -->
                </div>
              </td>
              <td class="align-middle text-end pe-8">
                <form action="{{ route('cart_remove', $item->id) }}" method="POST" class="d-inline">
                  @csrf
                  @method('DELETE')
                  <button type="submit" class="btn btn-link text-secondary p-0" aria-label="Retirer {{ $item->name }}">Retirer</button>
                </form>
              </td>
            </tr>
            @endforeach
            <tr>
              <td class="pt-5 pb-10 position-relative bg-body ps-0 left">
                <a href="{{ route('produit') }}" title="Continuer vos achats" class="btn btn-outline-dark me-8 text-nowrap my-5">Continuer vos achats</a>
                <form action="{{ route('cart_clear') }}" method="POST" class="d-inline">
                  @csrf
                  <button type="submit" class="btn btn-link p-0 border-0 border-bottom border-secondary text-decoration-none rounded-0 my-5 fw-semibold">
                    <i class="fa fa-times me-3"></i>Vider le panier
                  </button>
                </form>
              </td>
              <!-- <td colspan="3" class="text-end pt-5 pb-10 position-relative bg-body right pe-0">
            <button type="submit"  class="btn btn-outline-dark my-5">Mettre à jour le panier</button>
        </td> -->
            </tr>
          </tbody>
        </table>
        <!-- </form> -->
        <div class="row pt-8 pt-lg-11 pb-16 pb-lg-18">
          <div class="col-lg-4 pt-2">
            <h4 class="fs-24 mb-6">Réduction sur coupon</h4>
            <p class="mb-7">Entrez votre code de coupon si vous en avez un.</p>
            <form>
              <input type="text" class="form-control mb-7" placeholder="Entrez le code du coupon ici">
              <button type="submit" class="btn btn-dark btn-hover-bg-primary btn-hover-border-primary">Appliquer le coupon</button>
            </form>
          </div>
          <div class="col-lg-4 pt-lg-2 pt-10">
            <h4 class="fs-24 mb-6">Informations de livraison</h4>
            <form>
              <div class="d-flex mb-5">
              <div class="form-check me-6 me-lg-9">
                <a class="btn btn-outline-dark" href="{{ route('livrecap') }}">
                  Paiement à la livraison
                </a>
              </div>
                <div class="form-check">
                  <input class="form-check-input form-check-input-body-emphasis" type="radio" name="flexRadioDefault" id="flexRadioDefault2" checked>
                  <label class="form-check-label" for="flexRadioDefault2">Payement en ligne</label>
                </div>
              </div>
          </div>
          <div class="col-lg-4 pt-lg-0 pt-11">
            <div class="card border-0" style="box-shadow: 0 0 10px 0 rgba(0,0,0,0.1)">
              <div class="card-body px-9 pt-6">
                <div class="d-flex align-items-center justify-content-between mb-5">
                  <span>Sous-total :</span>
                  <span id="subtotal" class="d-block ml-auto text-body-emphasis fw-bold">F CFA{{ Cart::getSubTotal() }}</span>
                </div>
                <div class="d-flex align-items-center justify-content-between">
                  <span>Total :</span>
                  <span id="total" class="d-block ml-auto text-body-emphasis fw-bold">F CFA{{ Cart::getTotal() }}</span>
                </div>
                <a href="{{ route('recap') }}" class="btn w-100 btn-dark btn-hover-bg-primary btn-hover-border-primary" title="Passer à la caisse">Passer à la caisse</a>
              </div>
            </div>
          </div>
          </form>
        </div>
      </div>
  </section>
</main>


@endsection