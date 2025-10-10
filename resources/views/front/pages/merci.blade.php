@extends('front/layouts/master')
@section('content')
<main id="content" class="wrapper layout-page">
    <section class="container pb-14 pb-lg-19">
        <div class="text-center">
            <h2 class="mb-6">Merci pour votre commande !</h2>
            <p class="fs-5">Votre commande a été effectuée avec succès.</p>
            <p class="mt-4">Vous recevrez un e-mail de confirmation sous peu.</p>
            <p>Pour toute question concernant votre commande, n'hésitez pas à <a href="{{ route('contact') }}">nous contacter</a>.</p>
        </div>
        <br>
        <div class="d-flex justify-content-center mt-5">
            <a href="{{ route('produit') }}" class="btn btn-success btn-hover-bg-primary me-4">Continuer les achats</a>
            <a href="{{ route('accueil') }}" class="btn btn-dark btn-hover-bg-primary ">Retour à l'accueil</a>
        </div>

    </section>
</main>
@endsection
