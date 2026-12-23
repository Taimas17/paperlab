@extends('front/layouts/master')
@section('content')
{{-- Vue provisoire : la mise en forme arrive à l'étape 6. --}}
<main id="content" class="wrapper layout-page">
    <section class="container py-10">
        <h1>Payer la commande n° {{ $commande->id }}</h1>
        @if (session('danger')) <div class="alert alert-danger" role="alert">{{ session('danger') }}</div> @endif
        <p>Montant : <strong>{{ number_format($commande->amount, 0, ',', ' ') }} F CFA</strong></p>
        <kkiapay-widget amount="{{ $commande->amount }}"
            key="{{ config('services.kkiapay.public_key') }}"
            position="center"
            sandbox="{{ config('services.kkiapay.sandbox') ? 'true' : 'false' }}"
            data=""
            callback="{{ route('commande.retour', $commande) }}">
        </kkiapay-widget>
    </section>
</main>
@endsection
