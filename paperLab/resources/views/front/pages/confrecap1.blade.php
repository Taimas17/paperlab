@extends('front/layouts/master') 
@section('content')
<main id="content" class="wrapper layout-page">
    <section class="z-index-2 position-relative pb-2 mb-12">
        <div class="bg-body-secondary mb-3">
            <div class="container">
                <nav class="py-4 lh-30px" aria-label="breadcrumb">
                    <ol class="breadcrumb justify-content-center py-1 mb-0">
                        <li class="breadcrumb-item">
                            <a title="Accueil" href="{{ route('accueil') }}">Accueil</a>
                        </li>
                        <li class="breadcrumb-item active" aria-current="page">Récapitulatif de la commande</li>
                    </ol>
                </nav>
            </div>
        </div>
    </section>
    <section class="container pb-14 pb-lg-19">
        <div class="text-center">
            <h2 class="mb-6">Récapitulatif de votre commande</h2>
        </div>
        <div class="card border-0 rounded-0 shadow mb-4">
            <div class="card-header px-0 mx-10 bg-transparent py-8">
                <h4 class="fs-4 mb-8">Détails de la commande</h4>
                @foreach ($content as $item)
                <div class="d-flex w-100 mb-7">
                    <div class="me-6">
                        <img src="#" data-src="{{ $item->attributes->image ?? '../assets/images/products/default.jpg' }}" class="lazy-image" width="60" height="80" alt="{{ $item->name }}">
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
        
        <h4 class="fs-4 pt-4 mb-7">Informations de livraison</h4>
        <div class="mb-7">
            <div class="row">
                <div class="col-md-6 mb-md-0 mb-7">
                <label class="col-md-6 mb-md-0 mb-7">Nom</label>
                    <p class="form-control">{{ $data['nom'] }}</p>
                </div>
                <div class="col-md-6 mb-md-0 mb-7">
                    <label class="col-md-6 mb-md-0 mb-7">Prénoms</label>
                    <p class="form-control">{{ $data['prenom'] }}</p>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-md-6 mb-md-0 mb-7">
                <label class="col-md-6 mb-md-0 mb-7">Adresse</label>
                <p class="form-control">{{ $data['adresse'] }}</p>
            </div>
            <div class="col-md-6 mb-md-0 mb-7">
                <label class="mb-5 fs-13px letter-spacing-01 fw-semibold text-uppercase">Pays</label>
                <p class="form-control">{{ $data['pays'] }}</p>
            </div>
     </div>
     <div class="row">
        
            <div class="col-md-6 mb-md-0 mb-7">
                <label class="mb-5 fs-13px letter-spacing-01 fw-semibold text-uppercase">Ville</label>
                <p class="form-control">{{ $data['ville'] }}</p>
            </div>
            <div class="col-md-6 mb-md-0 mb-7">
                <label class="mb-5 fs-13px letter-spacing-01 fw-semibold text-uppercase">Téléphone</label>
                <p class="form-control">{{ $data['phone'] }}</p>
            </div>
            <div class="col-md-6 mb-md-0 mb-7">
                <label class="mb-5 fs-13px letter-spacing-01 fw-semibold text-uppercase">Montant Total</label>
                <p class="form-control">{{ $data['amount'] }}F CFA</p>
            </div>
            
    </div>
        
        <div class="text-center mt-5">
            <kkiapay-widget amount="{{ Cart::getTotal() }}" 
            key="0194c2e0652011efbf02478c5adba4b8"
            position="center"
            sandbox="true"
            data=""
            callback="{{ route ('donnee')}}">
            </kkiapay-widget>
        </div>
    </section>
    
</main>

@endsection
