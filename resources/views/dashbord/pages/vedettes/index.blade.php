@extends('dashbord/layouts/master')

@section('content')
<main id="content" class="bg-body-tertiary-01 d-flex flex-column main-content">
    <div class="dashboard-page-content">
        @if(session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div class="alert alert-danger">
                {{ session('error') }}
            </div>
        @endif
        
        <div class="row mb-9 align-items-center justify-content-between">
            <div class="col-md-6 mb-8 mb-md-0">
                <h2 class="fs-4 mb-0">Liste des Produits Vedettes</h2>
            </div>
            <div class="col-md-6 d-flex flex-wrap justify-content-md-end">
                <a href="#" class="btn btn-outline-primary btn-hover-bg-primary me-4">Exporter</a>
                <a href="#" class="btn btn-outline-primary btn-hover-bg-primary me-4">Importer</a>
                <a href="{{ route('vedette.create') }}" class="btn btn-primary">Ajouter</a>
            </div>
        </div>

        <div class="card mb-4 rounded-4 p-7">
            <div class="card-header bg-transparent px-0 pt-0 pb-7">
                <div class="row align-items-center justify-content-between">
                    <div class="col-md-4 col-12 mr-auto mb-md-0 mb-6">
                        <select class="form-select">
                            <option selected>toutes les Catégories</option>
                            <!-- Add category options dynamically if needed -->
                        </select>
                    </div>
                    <div class="col-md-8">
                        <div class="row justify-content-end flex-nowrap d-flex">
                            <div class="col-lg-4 col-md-6 col-6">
                                <input type="date" class="form-control bg-input border-0">
                            </div>
                            <div class="col-lg-4 col-md-6 col-6">
                                <select class="form-select">
                                    <option>Status</option>
                                    <option>All</option>
                                    <option>Paid</option>
                                    <option>Chargeback</option>
                                    <option>Refund</option>
                                </select>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card-body px-0 pt-7 pb-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle table-nowrap mb-0">
                        <thead>
                            <tr>
                                <th class="text-center">Select</th>
                                <th>Image</th>
                                <th>Noms</th>
                                <th>Prix</th>
                                <th>Descriptions</th>
                                <th class="text-center">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($vedettes as $vedette)
                                <tr>
                                    <td class="text-center">
                                        <div class="form-check">
                                            <input class="form-check-input rounded-0 ms-0" type="checkbox" id="transactionCheck-{{ $vedette->id }}">
                                            <label class="form-check-label" for="transactionCheck-{{ $vedette->id }}"></label>
                                        </div>
                                    </td>
                                    <td>
                                        @php
                                            $images = explode(',', $vedette->image);
                                        @endphp
                                        @if($images && count($images) > 0)
                                            @foreach($images as $image)
                                                <img src="{{ asset('storage/' . trim($image)) }}" alt="{{ $vedette->nom }}" class="lazy-image" width="15" height="15">
                                            @endforeach
                                        @else
                                            <img src="{{ asset('path/to/default/image.jpg') }}" alt="{{ $vedette->nom }}" class="lazy-image" width="30" height="30">
                                        @endif
                                    </td>
                                    <td>
                                        <a href="#" title="{{ $vedette->nom }}">
                                            <p class="fw-semibold text-body-emphasis mb-0">{{ $vedette->nom }}</p>
                                        </a>
                                    </td>
                                    <td>{{ number_format($vedette->prix, 2) }} F CFA</td>
                                    
                                    <td>{{ $vedette->description }}</td>
                                    <td class="text-center">
                                        <div class="d-flex flex-nowrap justify-content-center">
                                            <a href="{{ route('vedette.edit', $vedette->id) }}" class="btn btn-primary py-4 px-5 btn-xs fs-13px me-4">
                                                <i class="far fa-pen me-2"></i>Modifier
                                            </a>
                                            <form action="{{ route('vedette.destroy', $vedette) }}" method="POST" style="display:inline;">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-outline-primary btn-hover-bg-danger btn-hover-border-danger btn-hover-text-light py-4 px-5 fs-13px btn-xs me-4">
                                                    <i class="far fa-trash me-2"></i>Supprimer
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <nav aria-label="Page navigation example" class="mt-6 mb-4">
        </nav>
    </div>
</main>
@endsection
