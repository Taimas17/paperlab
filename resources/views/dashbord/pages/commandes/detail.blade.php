@extends('dashbord/layouts/master')
@section('content')
<main id="content" class="bg-body-tertiary-01 d-flex flex-column main-content">
    <div class="dashboard-page-content">
      <div class="row mb-9 align-items-center justify-content-between">
        <div class="col-sm-6 mb-8 mb-sm-0">
          <h2 class="fs-4 mb-0">Détails des commandes</h2>
        </div>
      </div>
      <div class="card rounded-4">
        <header class="card-header bg-transparent p-7">
          <div class="row align-items-center">
            <div class="col-md-6 mb-lg-0 mb-6">
              <span class="d-inline-block">
                <i class="far fa-calendar me-3"></i>Mer, 13 août 2020, 16h34</span>
              <br>
              <small class="text-muted">ID de transaction :{{ $commande->transaction_id }}</small>
            </div>
            <div class="col-md-6 ml-auto d-flex justify-content-md-end flex-wrap">
              <div class="mw-210 me-5 my-3">
                <select class="form-select">
                  <option>Changer le statut</option>
                  <option>En attente de paiement</option>
                  <option>Confirmé</option>
                  <option>Expédié</option>
                  <option>Livré</option>
                </select>
              </div>
              <a class="btn btn-primary my-3" href="#">Enregistrer</a>
              <a class="btn btn-dark print ms-5 my-3" href="#">
                <i class="far fa-print"></i>
              </a>
            </div>
          </div>
        </header>
        <div class="card-body p-7">
          <div class="row mb-8 mt-4 order-info-wrap">
            <div class="col-md-4 mb-md-0 mb-7">
                <div class="d-flex flex-nowrap">
                  <div class="icon-wrap">
                    <span class="rounded-circle px-6 py-5 bg-green-light me-6 text-green d-inline-block">
                      <i class="fas fa-user px-1"></i>
                    </span>
                  </div>
                  <div class="media-body">
                    <h6 class="mb-4">Client</h6>
                    <p class="mb-4">{{ $commande->user_name }}<br>
                        {{ $commande->user_email }}
                  </div>
                </div>
              </div>
            <div class="col-md-4 mb-md-0 mb-7">
              <div class="d-flex flex-nowrap">
                <div class="icon-wrap">
                  <span class="rounded-circle p-5 bg-green-light me-6 text-green d-inline-block">
                    <i class="fas fa-truck px-2"></i>
                  </span>
                </div>
                <div class="media-body">
                  <h6 class="mb-4">Informations sur la commande</h6>
                  <p class="mb-4">Expédition : Fargo express
                    <br>Méthode de paiement : carte
                    <br>Statut : nouveau</p>
                  <a href="#" class="btn-link-custom">Télécharger les informations</a>
                </div>
              </div>
            </div>
            <div class="col-md-4">
              <div class="d-flex flex-nowrap">
                <div class="icon-wrap">
                  <span class="rounded-circle p-5 bg-green-light me-6 text-green d-inline-block">
                    <i class="fas fa-truck px-2"></i>
                  </span>
                </div>
                <div class="media-body">
                  <h6 class="mb-4">Livrer à</h6>
                  <p class="mb-4">{{ $commande->nom }} {{ $commande->prenom }}<br>{{ $commande->pays }}, {{ $commande->ville }}
                    <br>{{ $commande->adresse }}
                    <br>{{ $commande->phone }}</p>
                </div>
              </div>
            </div>
        </div>
        <div class="row">
          <div class="col-lg-7">
              <div class="table-responsive">
                  <table class="table table-borderless">
                      <thead>
                          <tr>
                              <th>Produit</th>
                              <th>Prix unitaire</th>
                              <th>Quantité</th>
                              <th class="text-end">Sous-Total</th>
                          </tr>
                      </thead>
                      <tbody>
                          @php
                              $total = 0; // Initialisation du total
                          @endphp
                          @foreach($commande->produits as $produit)
                          <tr>
                              <td>{{ $produit->nom }}</td>
                              <td>{{ $produit->pivot->price }}</td>
                              <td>{{ $produit->pivot->qty }}</td>
                              <td>{{ $produit->pivot->price * $produit->pivot->qty }}</td>
                          </tr>
                          @php
                              $total += $produit->pivot->price * $produit->pivot->qty; // Ajout au total
                          @endphp
                          @endforeach
                      </tbody>
                      <tfoot>
                          <tr>
                              <td colspan="3" class="text-end"><strong>Total</strong></td>
                              <td><strong>{{ $total }}</strong></td>
                          </tr>
                      </tfoot>
                  </table>
              </div>
          </div>
      </div>
      
    <!-- Reste du code pour les informations de paiement etc. -->
        </div>
      </div>
    </div>
</main>
@endsection
