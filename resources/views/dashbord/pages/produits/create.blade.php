@extends('dashbord/layouts/master')

@section('content')
<main id="content" class="bg-body-tertiary-01 d-flex flex-column main-content">
    <div class="dashboard-page-content">
        <div class="row mb-9 align-items-center">
            <div class="col-xxl-6">
                <div class="row">
                    <div class="col-sm-6 mb-8 mb-sm-0">
                        <h2 class="fs-4 mb-0">Ajouter un nouveau produit</h2>
                    </div>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-xxl-6">
                <div class="card mb-4">
                    <form action="{{ route('produit.store') }}" method="post" enctype="multipart/form-data">
                        @csrf
                        <div class="card-body p-7">
                            @if ($errors->any())
                                <div class="alert alert-danger">
                                    <ul>
                                        @foreach ($errors->all() as $error)
                                            <li>{{ $error }}</li>
                                        @endforeach
                                    </ul>
                                </div>
                            @endif
                            <div class="row">
                                <div class="col-md-3">
                                    <h6 class="fs-6 fw-500">1. Informations Générales</h6>
                                </div>
                                <div class="col-md-9">
                                    <div class="mb-7">
                                        <label class="mb-4 fs-13px ls-1 fw-semibold text-uppercase" for="product-images">Images du Produit</label>
                                        <input type="file" class="form-control" id="product-images" name="images[]" multiple>
                                    </div>
                                    <div class="mb-7">
                                        <label class="mb-4 fs-13px ls-1 fw-semibold text-uppercase" for="product-name">Nom du Produit</label>
                                        <input type="text" placeholder="Écrivez ici" class="form-control" id="product-name" name="nom" required>
                                    </div>
                                    <div class="mb-7">
                                        <label class="mb-4 fs-13px ls-1 fw-semibold text-uppercase" for="description">Description</label>
                                        <textarea placeholder="Écrivez ici" class="form-control" rows="4" id="description" name="description" required></textarea>
                                    </div>
                                    <div class="mb-7">
                                        <label class="mb-4 fs-13px ls-1 fw-semibold text-uppercase" for="features">Caractéristiques</label>
                                        <textarea placeholder="Écrivez ici" class="form-control" rows="4" id="features" name="feature"></textarea>
                                    </div>
                                </div>
                            </div>
                            <hr class="mb-7 mt-0">
                            <div class="row">
                                <div class="col-md-3">
                                    <h6 class="fs-6 fw-500">2. Prix</h6>
                                </div>
                                <div class="col-md-9">
                                    <div class="mb-7">
                                        <label class="mb-4 fs-13px ls-1 fw-semibold text-uppercase" for="price">Prix</label>
                                        <input type="number" placeholder="0.00 F CFA" class="form-control" id="price" name="prix" step="0.01" required>
                                    </div>
                                </div>
                            </div>
                            <hr class="mb-7 mt-0">
                            <div class="row">
                                <div class="col-md-3">
                                    <h6 class="fs-6 fw-500">3. Catégorie</h6>
                                </div>
                                <div class="col-md-9">
                                    <div class="mb-7">
                                        <label class="mb-4 fs-13px ls-1 fw-semibold text-uppercase" for="category">Catégorie</label>
                                        <select class="form-select" id="category" name="categorie_id" required>
                                            @foreach ($categories as $category)
                                                <option value="{{ $category->id }}">{{ $category->label }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                            </div>
                            <hr class="mb-7 mt-0">
                            <div class="d-flex justify-content-end">
                                <button type="submit" class="btn btn-primary me-2">Envoyer</button>
                                <a href="{{ route('produit.index') }}" class="btn btn-secondary">Annuler</a>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</main>
@endsection
