@extends('dashbord/layouts/master')

@section('content')
<main id="content" class="bg-body-tertiary-01 d-flex flex-column main-content">
    <div class="dashboard-page-content">
        <div class="row mb-9 align-items-center justify-content-between">
            <div class="col-md-6 mb-8 mb-md-0">
                <h2 class="fs-4 mb-0">Ajouter une Promotion</h2>
            </div>
            <div class="col-md-6 d-flex flex-wrap justify-content-md-end">
                <a href="{{ route('promotion.index') }}" class="btn btn-outline-primary btn-hover-bg-primary me-4">Retour à la liste</a>
            </div>
        </div>
        <div class="card mb-4 rounded-4 p-7">
            <div class="card-header bg-transparent px-0 pt-0 pb-7">
                <h3 class="fs-5 mb-0">Formulaire d'ajout</h3>
            </div>
            <div class="card-body px-0 pt-7 pb-0">
                <form action="{{ route('promotion.store') }}" method="POST">
                    @csrf
                    <div class="row">
                        <!-- Champ Description -->
                        <div class="col-md-6 mb-4">
                            <label for="description" class="form-label">Description</label>
                            <input type="text" class="form-control @error('description') is-invalid @enderror" id="description" name="description" value="{{ old('description') }}" required>
                            @error('description')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                
                        <!-- Champ Code Promo -->
                        <div class="col-md-6 mb-4">
                            <label for="code_promo" class="form-label">Code Promo</label>
                            <input type="text" class="form-control @error('code_promo') is-invalid @enderror" id="code_promo" name="code_promo" value="{{ old('code_promo') }}" required>
                            @error('code_promo')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                
                        <!-- Champ Pourcentage -->
                        <div class="col-md-6 mb-4">
                            <label for="pourcentage" class="form-label">Pourcentage</label>
                            <input type="number" class="form-control @error('purcent') is-invalid @enderror" id="pourcentage" name="purcent" value="{{ old('purcent') }}" step="1" min="1" required>
                            @error('purcent')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                
                        <!-- Champ Date de Début -->
                        <div class="col-md-6 mb-4">
                            <label for="date_deb" class="form-label">Date de Début</label>
                            <input type="date" class="form-control @error('date_deb') is-invalid @enderror" id="date_deb" name="date_deb" value="{{ old('date_deb') }}" required>
                            @error('date_deb')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                
                        <!-- Champ Date de Fin -->
                        <div class="col-md-6 mb-4">
                            <label for="date_fin" class="form-label">Date de Fin</label>
                            <input type="date" class="form-control @error('date_fin') is-invalid @enderror" id="date_fin" name="date_fin" value="{{ old('date_fin') }}" required>
                            @error('date_fin')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                
                        <!-- Champ Sélection du Produit -->
                        <div class="col-md-6 mb-4">
                            <label for="produit_id" class="form-label">Produit</label>
                            <select class="form-control @error('produit_id') is-invalid @enderror" id="produit_id" name="produit_id" required>
                                <option value="" disabled selected>Choisissez un produit</option>
                                @foreach($produits as $produit)
                                    <option value="{{ $produit->id }}" {{ old('produit_id') == $produit->id ? 'selected' : '' }}>
                                        {{ $produit->nom }} <!-- Supposons que le modèle Produit a un attribut 'nom' -->
                                    </option>
                                @endforeach
                            </select>
                            @error('produit_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    <div class="d-flex justify-content-end">
                        <button type="submit" class="btn btn-primary">Enregistrer</button>
                    </div>
                </form>
                
            </div>
        </div>
    </div>
</main>
@endsection
