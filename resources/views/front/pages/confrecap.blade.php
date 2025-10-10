@extends('front/layouts/master')
@section('content')
<main id="content" class="wrapper layout-page">
    <section class="container pb-14 pb-lg-19">
        <div class="text-center">
            <h2 class="mb-6">Récapitulatif de la commande</h2>
        </div>
        <div class="card border-0 rounded-0 shadow mb-4">
            <div class="card-header bg-transparent">
                <h4 class="fs-4">Détails de la commande</h4>
            </div>
            <div class="card-body">
                <h5>Informations de livraison</h5>
                <p><strong>Prénom:</strong> {{ $data['prenom'] }}</p>
                <p><strong>Nom:</strong> {{ $data['nom'] }}</p>
                <p><strong>Adresse:</strong> {{ $data['adresse'] }}</p>
                <p><strong>Pays:</strong> {{ $data['pays'] }}</p>
                <p><strong>Ville:</strong> {{ $data['ville'] }}</p>
                <p><strong>Téléphone:</strong> {{ $data['phone'] }}</p>
                <p><strong>Montant</strong> {{ $data['amount'] }}</p>
            </div>
        </div>

        <div class="card border-0 rounded-0 shadow mb-4">
            <div class="card-header bg-transparent">
                <h4 class="fs-4">Produits commandés</h4>
            </div>
            <div class="card-body">
                @foreach ($content as $item)
                    <div class="d-flex justify-content-between mb-3">
                        <div>
                            <strong>{{ $item->name }}</strong>
                            <p>Taille: {{ $item->attributes->size ?? 'Non spécifié' }}</p>
                            @if (isset($item->attributes->color))
                                <p>Couleur: {{ $item->attributes->color }}</p>
                            @endif
                            <p>Quantité: {{ $item->quantity }}</p>
                        </div>
                        <div>
                            <p>F CFA{{ $item->price * $item->quantity }}</p>
                        </div>
                    </div>
                @endforeach
            </div>
            <div class="card-footer bg-transparent">
                <p class="fw-bold">Total: F CFA{{ Cart::getTotal() }}</p>
            </div>
        </div>

        <div class="text-center mt-5">
            <kkiapay-widget amount="{{ Cart::getTotal() }}" 
            key="0194c2e0652011efbf02478c5adba4b8"
            position="center"
            sandbox="true"
            data=""
            callback="{{route('donnee')}}">
            </kkiapay-widget>
        </div>
    </section>
</main>
@endsection
