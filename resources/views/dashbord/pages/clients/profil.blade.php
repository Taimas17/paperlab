@extends('dashbord/layouts/master')
@section('content')
<main id="content" class="bg-body-tertiary-01 d-flex flex-column main-content">
          <div class="dashboard-page-content">
            <div class="card mb-5 rounded-4 card-brand">
              <div class="card-header p-15" style="background-color: #B88539">
              </div>
              <div class="card-body p-7">
                <div class="row">
                  <div class="col-xl col-lg flex-grow-0 mb-xl-0 mb-7" style="flex-basis: 230px">
                    <div class="img-thumbnail shadow w-100 bg-body position-relative text-center mt-n20 py-3 px-4">
                      <img class="lazy-image img-fluid" src="#" data-src="../assets/images/dashboard/avatar-1.png" alt="Logo Brand" width="180" height="180">
                    </div>
                  </div>
                    <div class="col-xl col-lg">
                      <h3 class="fs-4 mb-0">{{ $user->email }}</h3>
                      <p>{{ $user->name }}</p>
                    </div>
            </div>
            <div class="card mb-4 rounded-4">
              <div class="card-body p-7">
                <h2 class="card-title fs-4 mb-6">Commandes effectuées</h2>
               
                <div class="table-responsive">
    <table class="table table-striped">
        <thead>
            <tr>
                <th>ID de la Commande</th>
                <th>Date</th>
                <th>Produits</th>
                {{-- <th>Total</th> --}}
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            @foreach($commandes as $commande)
                <tr>
                    <td>{{ $commande->id }}</td>
                    <td>{{ $commande->created_at->format('d/m/Y') }}</td>
                    <td>
                        @foreach($commande->produits as $produit)
                            <div>
                              {{ $produit->nom }} 
                            </div>
                        @endforeach
                    </td>
                    {{-- <td>
                        ${{ $commande->produits->sum(function($produit) {
                            return $produit->pivot->quantity * $produit->pivot->price;
                        }) }}
                    </td> --}}
                    <td>
                        <a href="{{ route('commandes.show', $commande->id) }}" class="btn btn-info">Voir Détails</a>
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
