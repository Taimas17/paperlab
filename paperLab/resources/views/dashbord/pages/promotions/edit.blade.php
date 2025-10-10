@extends('dashbord.layouts.master')

@section('content')
<main id="content" class="bg-body-tertiary-01 d-flex flex-column main-content">
    <div class="dashboard-page-content">
        <div class="row mb-9 align-items-center justify-content-between">
            <div class="col-md-6 mb-8 mb-md-0">
                <h2 class="fs-4 mb-0">Modifier la Promotion</h2>
            </div>
            <div class="col-md-6 d-flex flex-wrap justify-content-md-end">
                <a href="{{ route('promotion.index') }}" class="btn btn-outline-primary btn-hover-bg-primary me-4">Retour à la liste</a>
            </div>
        </div>
        <div class="card mb-4 rounded-4 p-7">
            <div class="card-body px-0 pt-7 pb-0">
                <!-- Formulaire de modification de la promotion -->
                <form action="{{ route('promotion.update', $promotion->id) }}" method="POST">
                    @csrf
                    @method('PUT')
                    
                    <div class="mb-3">
                        <label for="description" class="form-label">Description</label>
                        <input type="text" class="form-control @error('description') is-invalid @enderror" id="description" name="description" value="{{ old('description', $promotion->description) }}" required>
                        @error('description')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="code_promo" class="form-label">Code Promo</label>
                        <input type="text" class="form-control @error('code_promo') is-invalid @enderror" id="code_promo" name="code_promo" value="{{ old('code_promo', $promotion->code_promo) }}" required>
                        @error('code_promo')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="purcent" class="form-label">Pourcentage</label>
                        <input type="number" class="form-control @error('purcent') is-invalid @enderror" id="purcent" name="purcent" value="{{ old('purcent', $promotion->purcent) }}" required min="0" max="100">
                        @error('purcent')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="date_deb" class="form-label">Date de Début</label>
                        <input type="date" class="form-control @error('date_deb') is-invalid @enderror" id="date_deb" name="date_deb" value="{{ old('date_deb', $promotion->date_deb->format('Y-m-d')) }}" required>
                        @error('date_deb')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="date_fin" class="form-label">Date de Fin</label>
                        <input type="date" class="form-control @error('date_fin') is-invalid @enderror" id="date_fin" name="date_fin" value="{{ old('date_fin', $promotion->date_fin->format('Y-m-d')) }}" required>
                        @error('date_fin')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                        @enderror
                    </div>

                    <button type="submit" class="btn btn-primary">Enregistrer les modifications</button>
                </form>
            </div>
        </div>
    </div>
</main>
@endsection
