@extends('front/layouts/master') 
@section('content')
<main id="content" class="wrapper layout-page">
  <section class="page-title z-index-2 position-relative">
    <div class="bg-body-secondary">
      <div class="container">
        <nav class="py-4 lh-30px" aria-label="breadcrumb">
          <ol class="breadcrumb justify-content-center py-1">
            <li class="breadcrumb-item">
              <a href="{{route('accueil')}}">Accueil</a>
            </li>
            <li class="breadcrumb-item active" aria-current="page">Disposition des sacs en papier</li>
          </ol>
        </nav>
      </div>
    </div>
    <div class="text-center py-13">
      <div class="container">
        <h2 class="mb-0">Disposition des sacs en papier</h2>
      </div>
    </div>
  </section>
  <section class="container container-xxl">
    <div class="tool-bar mb-11 align-items-center justify-content-between d-lg-flex">
      <div class="tool-bar-left mb-6 mb-lg-0 fs-18px">Produits
        <span class="text-body-emphasis fw-semibold"></span> disponibles pour vous</div>
      <div class="tool-bar-right align-items-center d-lg-flex">
        <ul class="list-unstyled d-flex align-items-center list-inline me-lg-7 me-0 mb-6 mb-lg-0">
          <li class="list-inline-item d-lg-none ms-auto">
            <a data-bs-toggle="offcanvas" href="#offcanvasExample" role="button" class="btn btn-hover-border-primary btn-hover-bg-primary btn-hover-text-light btn-dark">
              <svg class="icon icon-SlidersHorizontal fs-4 me-4">
                <use xlink:href="#icon-SlidersHorizontal">
                </use>
              </svg>Filtrer</a>
          </li>
        </ul>
        <ul class="list-unstyled d-flex align-items-center list-inline mb-0">
          <li class="list-inline-item me-0 w-100 w-lg-auto">
            <select class="form-select w-100 w-lg-auto" name="orderby">
              <option value="">Trier par Catégorie</option>             
              @foreach ($categories as $category)
                <option value="{{ $category->id }}">{{ $category->label }}</option>
              @endforeach
              
            </select>
          </li>
          <li class="list-inline-item d-none d-lg-block ms-7">
            <a data-bs-toggle="offcanvas" href="#offcanvasExample" role="button" class="btn btn-hover-border-primary btn-hover-bg-primary btn-hover-text-light btn-dark">
              <svg class="icon icon-SlidersHorizontal fs-4 me-4">
                <use xlink:href="#icon-SlidersHorizontal">
                </use>
              </svg>Filtrer</a>
          </li>
        </ul>
      </div>
    </div>
  </section>
  <div class="offcanvas offcanvas-start" tabindex="-1" id="offcanvasExample" aria-labelledby="offcanvasExampleLabel">
    <div class="offcanvas-header">
      <h5 class="offcanvas-title fs-3" id="offcanvasExampleLabel">Filtrer</h5>
      <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close">
      </button>
    </div>
    <div class="offcanvas-body">
      <aside class="primary-sidebar">
        <div class="widget widget-product-category">
          <h4 class="widget-title fs-5 mb-6">Catégorie</h4>
          <ul class="navbar-nav navbar-nav-cate" id="widget_product_category">
            <li class="nav-item">
              <a href="#" title="Sacs Kraft" class="text-reset position-relative d-block text-decoration-none text-body-emphasis-hover d-flex align-items-center text-uppercase fs-14px fw-semibold letter-spacing-5">
                <span class="text-hover-underline">Sacs Kraft</span>
              </a>
            </li>
            <li class="nav-item">
              <a href="#" title="Sacs en papier recyclé" class="text-reset position-relative d-block text-decoration-none text-body-emphasis-hover d-flex align-items-center text-uppercase fs-14px fw-semibold letter-spacing-5 active">
                <span class="text-hover-underline me-2">Sacs en papier recyclé</span>
                <span data-bs-toggle="collapse" data-bs-target="#cat_recycled-paper" class="caret flex-grow-1 d-flex align-items-center justify-content-end collapsed">
                  <svg class="icon">
                    <use xlink:href="#icon-plus">
                    </use>
                  </svg>
                </span>
              </a>
              <div id="cat_recycled-paper" class="collapse show" data-bs-parent="#widget_product_category">
                <ul class="navbar-nav nav-submenu ps-8">
                  <li class="nav-item">
                    <a class="text-reset position-relative d-block text-decoration-none text-body-emphasis-hover d-flex align-items-center" href="#">
                      <span class="text-hover-underline">Sacs à poignées</span>
                    </a>
                  </li>
                  <li class="nav-item">
                    <a class="text-reset position-relative d-block text-decoration-none text-body-emphasis-hover d-flex align-items-center" href="#">
                      <span class="text-hover-underline">Sacs à fond carré</span>
                    </a>
                  </li>
                  <li class="nav-item">
                    <a class="text-reset position-relative d-block text-decoration-none text-body-emphasis-hover d-flex align-items-center" href="#">
                      <span class="text-hover-underline">Sacs avec fenêtre</span>
                    </a>
                  </li>
                </ul>
              </div>
            </li>
            <li class="nav-item">
              <a href="#" title="Sacs en papier kraft" class="text-reset position-relative d-block text-decoration-none text-body-emphasis-hover d-flex align-items-center text-uppercase fs-14px fw-semibold letter-spacing-5">
                <span class="text-hover-underline">Sacs en papier kraft</span>
              </a>
            </li>
            <li class="nav-item">
              <a href="#" title="Sacs personnalisés" class="text-reset position-relative d-block text-decoration-none text-body-emphasis-hover d-flex align-items-center text-uppercase fs-14px fw-semibold letter-spacing-5">
                <span class="text-hover-underline">Sacs personnalisés</span>
              </a>
            </li>
          </ul>
        </div>
        <div class="widget widget-product-highlight">
          <h4 class="widget-title fs-5 mb-6">Mise en avant</h4>
          <ul class="navbar-nav navbar-nav-cate" id="widget_product_highlight">
            <li class="nav-item">
              <a href="#" title="Meilleures ventes" class="text-reset position-relative d-block text-decoration-none text-body-emphasis-hover d-flex align-items-center">
                <span class="text-hover-underline">Meilleures ventes</span>
              </a>
            </li>
            <li class="nav-item">
              <a href="#" title="Nouveautés" class="text-reset position-relative d-block text-decoration-none text-body-emphasis-hover d-flex align-items-center">
                <span class="text-hover-underline">Nouveautés</span>
              </a>
            </li>
            <li class="nav-item">
              <a href="#" title="Soldes" class="text-reset position-relative d-block text-decoration-none text-body-emphasis-hover d-flex align-items-center">
                <span class="text-hover-underline">Soldes</span>
              </a>
            </li>
            <li class="nav-item">
              <a href="#" title="Articles populaires" class="text-reset position-relative d-block text-decoration-none text-body-emphasis-hover d-flex align-items-center">
                <span class="text-hover-underline">Articles populaires</span>
              </a>
            </li>
          </ul>
        </div>
        <div class="widget widget-product-price">
          <h4 class="widget-title fs-5 mb-6">Prix</h4>
          <ul class="navbar-nav navbar-nav-cate" id="widget_product_price">
            <li class="nav-item">
              <a href="#" title="Tous" class="text-reset position-relative d-block text-decoration-none text-body-emphasis-hover d-flex align-items-center">
                <span class="text-hover-underline">Tous</span>
              </a>
            </li>
            <li class="nav-item">
              <a href="#" title="$10 - $50" class="text-reset position-relative d-block text-decoration-none text-body-emphasis-hover d-flex align-items-center">
                <span class="text-hover-underline">$10 - $50</span>
              </a>
            </li>
            <li class="nav-item">
              <a href="#" title="$50 - $100" class="text-reset position-relative d-block text-decoration-none text-body-emphasis-hover d-flex align-items-center">
                <span class="text-hover-underline">$50 - $100</span>
              </a>
            </li>
            <li class="nav-item">
              <a href="#" title="$100 - $200" class="text-reset position-relative d-block text-decoration-none text-body-emphasis-hover d-flex align-items-center">
                <span class="text-hover-underline">$100 - $200</span>
              </a>
            </li>
          </ul>
        </div>
        <div class="widget widget-product-size">
          <h4 class="widget-title fs-5 mb-6">Taille</h4>
          <ul class="navbar-nav navbar-nav-cate" id="widget_product_size">
            <li class="nav-item">
              <a href="#" title="Petit" class="text-reset position-relative d-block text-decoration-none text-body-emphasis-hover d-flex align-items-center">
                <span class="text-hover-underline">Petit</span>
              </a>
            </li>
            <li class="nav-item">
              <a href="#" title="Moyen" class="text-reset position-relative d-block text-decoration-none text-body-emphasis-hover d-flex align-items-center">
                <span class="text-hover-underline">Moyen</span>
              </a>
            </li>
            <li class="nav-item">
              <a href="#" title="Grand" class="text-reset position-relative d-block text-decoration-none text-body-emphasis-hover d-flex align-items-center">
                <span class="text-hover-underline">Grand</span>
              </a>
            </li>
            <li class="nav-item">
              <a href="#" title="Très grand" class="text-reset position-relative d-block text-decoration-none text-body-emphasis-hover d-flex align-items-center">
                <span class="text-hover-underline">Très grand</span>
              </a>
            </li>
          </ul>
        </div>
        <div class="widget widget-product-colors">
          <h4 class="widget-title fs-5 mb-6">Couleurs</h4>
          <ul class="navbar-nav navbar-nav-cate" id="widget_product_colors">
            <li class="nav-item">
              <a href="#" title="Marron" class="text-reset position-relative d-block text-decoration-none text-body-emphasis-hover d-flex align-items-center">
                <span class="square rounded-circle me-4" style="background-color: #8B4513">
                </span>
                <span class="text-hover-underline">Marron</span>
              </a>
            </li>
            <li class="nav-item">
              <a href="#" title="Beige" class="text-reset position-relative d-block text-decoration-none text-body-emphasis-hover d-flex align-items-center">
                <span class="square rounded-circle me-4" style="background-color: #F5F5DC">
                </span>
                <span class="text-hover-underline">Beige</span>
              </a>
            </li>
            <li class="nav-item">
              <a href="#" title="Noir" class="text-reset position-relative d-block text-decoration-none text-body-emphasis-hover d-flex align-items-center">
                <span class="square rounded-circle me-4" style="background-color: #000000">
                </span>
                <span class="text-hover-underline">Noir</span>
              </a>
            </li>
            <li class="nav-item">
              <a href="#" title="Blanc" class="text-reset position-relative d-block text-decoration-none text-body-emphasis-hover d-flex align-items-center">
                <span class="square rounded-circle me-4" style="background-color: #FFFFFF">
                </span>
                <span class="text-hover-underline">Blanc</span>
              </a>
            </li>
          </ul>
        </div>
        <div class="widget widget-tags">
          <h4 class="widget-title fs-5 mb-6">Étiquettes</h4>
          <ul class="w-100 mt-n4 list-unstyled d-flex flex-wrap mb-0">
            <li class="me-6 mt-4">
              <a href="#" title="Écologique" class="text-reset d-block text-decoration-none text-body-emphasis-hover text-hover-underline">Écologique</a>
            </li>
            <li class="me-6 mt-4">
              <a href="#" title="Personnalisable" class="text-reset d-block text-decoration-none text-body-emphasis-hover text-hover-underline">Personnalisable</a>
            </li>
            <li class="me-6 mt-4">
              <a href="#" title="Robuste" class="text-reset d-block text-decoration-none text-body-emphasis-hover text-hover-underline">Robuste</a>
            </li>
            <li class="me-6 mt-4">
              <a href="#" title="Économique" class="text-reset d-block text-decoration-none text-body-emphasis-hover text-hover-underline">Économique</a>
            </li>
          </ul>
        </div>
      </aside>
    </div>
  </div>
  <div class="container container-xxl pb-16 pb-lg-18 mb-lg-3">
    <div class="row gy-50px">
    @foreach ($produits as $produit)          
    <div class="col-sm-6 col-lg-4 col-xl-3">
        <div class="card card-product grid-1 bg-transparent border-0" data-animate="fadeInUp">
            <figure class="card-img-top position-relative mb-7 overflow-hidden">
                <a href="{{ route('details', $produit) }}" class="hover-zoom-in d-block" title="{{ $produit->nom }}">
                    @php
                        // Convertir la chaîne d'images en tableau
                        $images = explode(',', $produit->image);
                    @endphp
                    @if($images && is_array($images) && count($images) > 0)
                        @php
                            // Obtenir la première image du tableau
                            $firstImage = trim($images[0]); // Suppression des espaces éventuels
                        @endphp
                        <img src="{{ asset('storage/' . $firstImage) }}"
                             data-src="{{ asset('storage/' . $firstImage) }}"
                             class="img-fluid lazy-image w-100"
                             alt="{{ $produit->nom }}"
                             width="330" height="440">
                    @else
                        <img src="#" alt="{{ $produit->nom }}" class="img-fluid lazy-image w-100" width="330" height="440">
                    @endif
                </a>
                
                <div class="position-absolute d-flex z-index-2 product-actions horizontal">
                    <a class="text-body-emphasis bg-body bg-dark-hover text-light-hover rounded-circle square product-action shadow-sm " href="{{ route('details', $produit) }}" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-title="Ajouter au panier">
                        <svg class="icon icon-shopping-bag-open-light">
                            <use xlink:href="#icon-shopping-bag-open-light"></use>
                        </svg>
                    </a>
                    <a class="text-body-emphasis bg-body bg-dark-hover text-light-hover rounded-circle square product-action shadow-sm" href="{{ route('details', $produit) }}" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-title="Voir en détails">
                        <span class="d-flex align-items-center justify-content-center">
                            <svg class="icon icon-eye-light">
                                <use xlink:href="#icon-eye-light"></use>
                            </svg>
                        </span>
                    </a>
                    <form method="POST" action="{{route('wishlist.add')}}">
                      @csrf
                      <input type="hidden" name="id" value="{{$produit->id}}"/>
                      <input type="hidden" name="name" value="{{$produit->name}}"/>
                      <input type="hidden" name="price" value="{{$produit->price}}"/>
                      <input type="hidden" name="image" value="{{$produit->image}}"/>
                      <input type="hidden" name="quantity" value="1"/>
                      <button type="submit" class="text-body-emphasis bg-body bg-dark-hover text-light-hover rounded-circle square product-action shadow-sm"  data-bs-toggle="tooltip" data-bs-placement="top" data-bs-title="Ajouter à la liste de souhaits">
                        <svg class="icon icon-star-light">
                            <use href="#icon-star-light"></use>
                        </svg>
                    </button>
                    </form>
                </div>
            </figure>
            <div class="card-body text-center p-0">
                <span class="d-flex align-items-center price text-body-emphasis fw-bold justify-content-center mb-3 fs-6">
                    <del class="text-body fw-500 me-4 fs-13px">{{ $produit->prix }}</del>
                    <ins class="text-decoration-none">{{ $produit->prix }} XOF</ins>
                </span>
                <h4 class="product-title card-title text-primary-hover text-body-emphasis fs-15px fw-500 mb-3">
                    <a class="text-decoration-none text-reset" href="{{ route('details', $produit) }}">{{ $produit->nom }}</a>
                </h4>
            </div>
        </div>
    </div>
    @endforeach

    
          
  </div>
    <nav class="d-flex mt-13 pt-3 justify-content-center" aria-label="pagination" data-animate="fadeInUp">
      <ul class="pagination m-0">
        <li class="page-item">
          <a class="page-link rounded-circle d-flex align-items-center justify-content-center" href="#" aria-label="Previous">
            <svg class="icon">
              <use xlink:href="#icon-angle-double-left">
              </use>
            </svg>
          </a>
        </li>
        <li class="page-item">
          <a class="page-link" href="#">1</a>
        </li>
        <li class="page-item active">
          <a class="page-link" href="#">2</a>
        </li>
        <li class="page-item">
          <a class="page-link" href="#">3</a>
        </li>
        <li class="page-item">
          <a class="page-link" href="#">...</a>
        </li>
        <li class="page-item">
          <a class="page-link" href="#">6</a>
        </li>
        <li class="page-item">
          <a class="page-link rounded-circle d-flex align-items-center justify-content-center" href="#" aria-label="Next">
            <svg class="icon">
              <use xlink:href="#icon-angle-double-right">
              </use>
            </svg>
          </a>
        </li>
      </ul>
    </nav>
  </div>
</main>@endsection