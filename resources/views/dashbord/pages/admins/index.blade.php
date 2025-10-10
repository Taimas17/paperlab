@extends('dashbord/layouts/master')

@section('content')
<main id="content" class="bg-body-tertiary-01 d-flex flex-column main-content">
    <div class="dashboard-page-content">
        <div class="row mb-9 align-items-center justify-content-between">
            <div class="col-sm-6 mb-8 mb-sm-0">
                <h2 class="fs-4 mb-0">PaperLab Admins</h2>
            </div>
            <div class="col-sm-6 d-flex flex-wrap justify-content-sm-end">
                <a href="{{ route('admins.create') }}" class="btn btn-primary">
                    <i class="far fa-plus"></i>
                    <span class="d-inline-block ml-1">Ajouter</span>
                </a>
            </div>
        </div>
        <div class="card mb-4 rounded-4 p-7">
            <div class="card-header bg-transparent px-0 pt-0 pb-7">
                <div class="row align-items-center justify-content-between">
                    <div class="col-md-4 col-12 mr-auto mb-md-0 mb-6">
                        <input type="text" placeholder="Search..." class="form-control bg-input border-0">
                    </div>
                </div>
            </div>
            <div class="card-body px-0 pt-7 pb-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle table-nowrap mb-0 table-borderless">
                        <thead class="table-light">
                            <tr>
                                <th class="align-middle" scope="col">Noms</th>
                                <th class="align-middle" scope="col">Email</th>
                                <th class="align-middle" scope="col">Date de création</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($admins as $admin)
                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center flex-nowrap">
                                            <img src="#" data-src="../assets/images/dashboard/avatar-1.png" alt="{{ $admin->username }}" width="60" height="60" class="lazy-image rounded-pill">
                                            <div class="ms-5">
                                                <a href="{{ route('admin.show', $admin->id) }}" title="{{ $admin->username }}">{{ $admin->username }}</a>
                                                <span class="d-block fs-13px text-muted">Seller ID#{{ $admin->id }}</span>
                                            </div>
                                        </div>
                                    </td>
                                    <td>{{ $admin->email }}</td>
                                    <td>{{ $admin->created_at->format('d.m.Y') }}</td>
                                    {{-- <td class="text-center">
                                        <a href="{{ route('admin.show', $admin->id) }}" class="btn btn-primary fs-13px btn-xs py-4">Détails</a>
                                    </td> --}}
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        <nav aria-label="Page navigation example" class="mt-6 mb-4">
            <ul class="pagination justify-content-start">
                <li class="page-item active mx-3">
                    <a class="page-link" href="#">01</a>
                </li>
                
                <li class="page-item mx-3">
                    <a class="page-link dot" href="#">...</a>
                </li>
                
                <li class="page-item mx-3">
                    <a class="page-link" href="#">
                        <i class="far fa-chevron-right"></i>
                    </a>
                </li>
            </ul>
        </nav>
    </div>
</main>
@endsection
