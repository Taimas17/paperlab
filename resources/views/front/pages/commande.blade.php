@extends('front/layouts/master')
@section('content')
{{-- Vue provisoire : la mise en forme arrive à l'étape 6. --}}
<main id="content" class="wrapper layout-page">
    <section class="container py-10">
        <h1>Votre commande</h1>
        <ul>
            @foreach ($lignes as $ligne)
                <li>{{ $ligne['produit']->nom }} × {{ $ligne['quantite'] }} : {{ number_format($ligne['total'], 0, ',', ' ') }} F CFA</li>
            @endforeach
        </ul>
        <p><strong>Total : {{ number_format($total, 0, ',', ' ') }} F CFA</strong></p>

        <form action="{{ route('commande.enregistrer') }}" method="POST">
            @csrf
            <div class="mb-6">
                <label for="prenom">Prénom</label>
                <input class="form-control" id="prenom" name="prenom" value="{{ old('prenom') }}" autocomplete="given-name" required>
                @error('prenom') <p class="text-danger">{{ $message }}</p> @enderror
            </div>
            <div class="mb-6">
                <label for="nom">Nom</label>
                <input class="form-control" id="nom" name="nom" value="{{ old('nom') }}" autocomplete="family-name" required>
                @error('nom') <p class="text-danger">{{ $message }}</p> @enderror
            </div>
            <div class="mb-6">
                <label for="phone">Téléphone</label>
                <input class="form-control" id="phone" name="phone" value="{{ old('phone') }}" autocomplete="tel" required>
                @error('phone') <p class="text-danger">{{ $message }}</p> @enderror
            </div>
            <div class="mb-6">
                <label for="adresse">Adresse</label>
                <input class="form-control" id="adresse" name="adresse" value="{{ old('adresse') }}" autocomplete="street-address" required>
                @error('adresse') <p class="text-danger">{{ $message }}</p> @enderror
            </div>
            <div class="mb-6">
                <label for="ville">Ville</label>
                <input class="form-control" id="ville" name="ville" value="{{ old('ville') }}" autocomplete="address-level2" required>
                @error('ville') <p class="text-danger">{{ $message }}</p> @enderror
            </div>
            <div class="mb-6">
                <label for="pays">Pays</label>
                <input class="form-control" id="pays" name="pays" value="{{ old('pays', 'Bénin') }}" autocomplete="country-name" required>
                @error('pays') <p class="text-danger">{{ $message }}</p> @enderror
            </div>
            <fieldset class="mb-6">
                <legend>Paiement</legend>
                @foreach (App\Models\Commande::MODES as $valeur => $libelle)
                    <label class="d-block">
                        <input type="radio" name="mode_paiement" value="{{ $valeur }}" @checked(old('mode_paiement') === $valeur) required>
                        {{ $libelle }}
                    </label>
                @endforeach
                @error('mode_paiement') <p class="text-danger">{{ $message }}</p> @enderror
            </fieldset>
            <button type="submit" class="btn btn-dark">Valider la commande</button>
        </form>
    </section>
</main>
@endsection
