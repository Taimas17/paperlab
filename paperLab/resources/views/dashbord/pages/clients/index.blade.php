@extends('dashbord/layouts/master')
@section('content')
<main id="content" class="bg-body-tertiary-01 d-flex flex-column main-content">
    <div class="dashboard-page-content">
      <div class="row mb-9 align-items-center justify-content-between">
        <div class="col-sm-6 mb-8 mb-sm-0">
          <h2 class="fs-4 mb-0">Liste des bclients</h2>
        </div>
        {{-- <div class="col-sm-6 d-flex flex-wrap justify-content-sm-end">
          <a href="#" class="btn btn-primary">
            <i class="far fa-plus"></i>
            <span class="d-inline-block ml-1">Create new</span>
          </a>
        </div> --}}
      </div>
      <div class="card mb-4 rounded-4 p-7">
        <div class="card-header bg-transparent px-0 pt-0 pb-7">
          <div class="row align-items-center justify-content-between">
            <div class="col-md-4 col-12 mr-auto mb-md-0 mb-6">
              <input type="text" placeholder="Search..." class="form-control bg-input border-0">
            </div>
            <div class="col-md-8">
              <div class="row justify-content-end flex-nowrap d-flex">
                {{-- <div class="col-lg-3 col-md-6 col-6">
                  <select class="form-select">
                    <option>Show 20</option>
                    <option>Show 30</option>
                    <option>Show 40</option>
                  </select>
                </div> --}}
                <div class="col-lg-3 col-md-6 col-6">
                  <select class="form-select">
                    <option>Status: all</option>
                    <option>Active</option>
                    <option>Disabled</option>
                    <option>Show all</option>
                  </select>
                </div>
              </div>
            </div>
          </div>
        </div>
        <div class="card-body px-0 pt-7 pb-0">
          <div class="table-responsive">
            <table class="table table-hover align-middle table-nowrap mb-0 table-borderless">
              <thead class="table-light">
                <tr>
                  <th class="align-middle" scope="col">#</th>
                  <th class="align-middle" scope="col">Clients</th>
                  <th class="align-middle" scope="col">Status</th>
                  <th class="align-middle" scope="col">Dates d'enrégistrement</th>
                  <th class="align-middle text-center" scope="col">Action</th>
                </tr>
              </thead>
              <tbody>
                @foreach ($users as $user)
                  <tr>
                      <td>
                          <div class="d-flex align-items-center flex-nowrap">
                              <div class="ms-5">
                                  <span class="d-block fs-13px text-muted">{{ $user->id }}</span>
                              </div>
                          </div>
                      </td>
                      <td>{{ $user->name }}</td>
                      <td>
                          <span class="badge rounded-lg rounded-pill alert py-3 px-4 mb-0 alert-success border-0 text-capitalize fs-12">Active</span>
                      </td>
                      <td>{{ $user->created_at->format('d.m.Y') }}</td>
                      <td class="text-center">
                          @if ($user->commandes->isNotEmpty())
                                  <a href="{{ route('client.profil', $user->id)}}" class="btn btn-primary fs-13px btn-xs py-4">Détails</a>
                          @else
                              <span class="text-muted">0 commande </span> 
                          @endif
                          {{-- <form action="{{ route('client.destroy', $user->id) }}" method="POST" style="display: inline;">
                            @csrf
                            @method('DELETE')
                              <button type="submit" class="btn btn-danger btn-xs py-4" onclick="return confirm('Êtes-vous sûr de vouloir supprimer ce client ?')">Supprimer le client</button>
                        </form> --}}
                      </td>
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
            <a class="page-link" href="#">02</a>
          </li>
          <li class="page-item mx-3">
            <a class="page-link" href="#">03</a>
          </li>
          <li class="page-item mx-3">
            <a class="page-link dot" href="#">...</a>
          </li>
          <li class="page-item mx-3">
            <a class="page-link" href="#">16</a>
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