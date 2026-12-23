@extends('dashbord/layouts/master')

@section('content')
<main id="content" class="bg-body-tertiary-01 d-flex flex-column main-content">
    <div class="dashboard-page-content">
        <div class="row mb-9 align-items-center">
            <div class="col-xxl-6">
                <div class="row">
                    <div class="col-sm-6 mb-8 mb-sm-0">
                        <h2 class="fs-4 mb-0">Modifier le vedette</h2>
                    </div>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-xxl-6">
                <div class="card mb-4">
                    <form action="{{ route('vedette.update', $vedette->id) }}" method="post" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')
                        <div class="card-body p-7">
                            <div class="row">
                                <div class="col-md-3">
                                    <h6 class="fs-6 fw-500">1. Informations Générales</h6>
                                </div>
                                <div class="col-md-9">
                                    <div class="mb-7">
                                        <label class="mb-4 fs-13px ls-1 fw-semibold text-uppercase" for="product-image">Image du vedette</label>
                                        <input type="file" class="form-control" id="product-image" name="image">
                                        @if($vedette->image)
                                            <img src="{{ asset('storage/' . $vedette->image) }}" alt="Image du vedette" class="mt-2" style="max-width: 150px;">
                                        @endif
                                    </div>
                                    <div class="mb-7">
                                        <label class="mb-4 fs-13px ls-1 fw-semibold text-uppercase" for="product-name">Nom du vedette</label>
                                        <input type="text" placeholder="Écrivez ici" class="form-control" id="product-name" name="nom" value="{{ old('nom', $vedette->nom) }}" required>
                                    </div>
                                    <div class="mb-7">
                                        <label class="mb-4 fs-13px ls-1 fw-semibold text-uppercase" for="description">Description</label>
                                        <textarea placeholder="Écrivez ici" class="form-control" rows="4" id="description" name="description" required>{{ old('description', $vedette->description) }}</textarea>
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
                                        <input type="number" step="1" min="1" placeholder="150" class="form-control" id="price" name="prix" value="{{ old('prix', $vedette->prix) }}" required>
                                    </div>
                                </div>
                            </div>
                            <hr class="mb-7 mt-0">
                            
                            <hr class="mb-7 mt-0">
                            <div class="d-flex justify-content-end">
                                <button type="submit" class="btn btn-primary me-2">Mettre à jour</button>
                                <a href="{{ route('vedette.index') }}" class="btn btn-secondary">Annuler</a>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</main>
@endsection
