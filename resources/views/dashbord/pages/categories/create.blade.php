@extends('dashbord/layouts/master')

@section('content')
<main id="content" class="bg-body-tertiary-01 d-flex flex-column main-content">
    <div class="dashboard-page-content">
        <div class="row mb-9 align-items-center">
            <div class="col-xxl-6">
                <div class="row">
                    <div class="col-sm-6 mb-8 mb-sm-0">
                        <h2 class="fs-4 mb-0">Ajouter une nouvelle catégorie</h2>
                    </div>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-xxl-6">
                <div class="card mb-4">
                    <form action="{{ route('categorie.store') }}" method="post" enctype="multipart/form-data">
                        @csrf
                        <div class="card-body p-7">
                            <div class="row">
                                <div class="col-md-3">
                                    <h6 class="fs-6 fw-500">Informations Générales</h6>
                                </div>
                                <div class="col-md-9">
                                    <div class="mb-7">
                                        <label class="mb-4 fs-13px ls-1 fw-semibold text-uppercase" for="categorie-label">Libellé</label>
                                        <input type="text" placeholder="Écrivez ici" class="form-control" id="categorie-label" name="label" required>
                                    </div>
                                    <div class="mb-7">
                                        <label class="mb-4 fs-13px ls-1 fw-semibold text-uppercase" for="categorie-image">Image</label>
                                        <input type="file" class="form-control" id="categorie-image" name="image" accept="image/*">
                                    </div>
                                </div>
                            </div>
                            <hr class="mb-7 mt-0">
                            <div class="d-flex justify-content-end">
                                <button type="submit" class="btn btn-primary me-2">Envoyer</button>
                                <a href="{{ route('categorie.index') }}" class="btn btn-secondary">Annuler</a>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</main>
@endsection
