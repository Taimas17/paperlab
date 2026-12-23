@extends('front/layouts/master')
@section('content')
<main id="content" class="wrapper layout-page">
<section class="z-index-2 position-relative pb-2 mb-12">
  <div class="bg-body-secondary mb-3">
    <div class="container">
      <nav class="py-4 lh-30px" aria-label="breadcrumb">
        <ol class="breadcrumb justify-content-center py-1 mb-0">
          <li class="breadcrumb-item">
            <a title="Accueil" href="{{route('accueil')}}">Accueil</a>
          </li>
          <li class="breadcrumb-item active" aria-current="page">Sacs en papier</li>
        </ol>
      </nav>
    </div>
  </div>
</section>
<section class="container pt-6 pb-13 pb-lg-20">
  <div class="row">
    <div class="col-md-6 pe-lg-13">
    <div class="row">
    <div class="col-xl-2 pe-xl-0 order-1 order-xl-0 mt-5 mt-xl-0">
        <div id="vertical-slider-thumb" class="slick-slider slick-slider-thumb ps-1 ms-n3 me-n4 mx-xl-0" data-slick-options="{&quot;arrows&quot;:false,&quot;asNavFor&quot;:&quot;#vertical-slider-slides&quot;,&quot;dots&quot;:false,&quot;focusOnSelect&quot;:true,&quot;responsive&quot;:[{&quot;breakpoint&quot;:1260,&quot;settings&quot;:{&quot;vertical&quot;:false}}],&quot;slidesToShow&quot;:4,&quot;vertical&quot;:true}">
            <img src="{{ asset('storage/' . trim(explode(',', $vedette->image)[0])) }}" data-src="{{ asset('storage/' . trim(explode(',', $vedette->image)[0])) }}" class="cursor-pointer lazy-image mx-3 mx-xl-0 px-0 mb-xl-7" width="75" height="100" alt="Image Sac en Papier 1">
            <img src="{{ asset('storage/' . trim(explode(',', $vedette->image)[1] ?? $vedette->image)) }}" data-src="{{ asset('storage/' . trim(explode(',', $vedette->image)[1] ?? $vedette->image)) }}" class="cursor-pointer lazy-image mx-3 mx-xl-0 px-0 mb-xl-7" width="75" height="100" alt="Image Sac en Papier 2">
            <img src="{{ asset('storage/' . trim(explode(',', $vedette->image)[2] ?? $vedette->image)) }}" data-src="{{ asset('storage/' . trim(explode(',', $vedette->image)[2] ?? $vedette->image)) }}" class="cursor-pointer lazy-image mx-3 mx-xl-0 px-0 mb-xl-7" width="75" height="100" alt="Image Sac en Papier 3">
            <div class="position-relative cursor-pointer mx-3 mx-xl-0 px-0 mb-xl-7">
                <img src="#" data-src="../assets/images/shop/product-gallery-08-154x205.jpg" class="w-100 lazy-image" alt="Image Sac en Papier 4" width="75" height="100">
                <div class="card-img-overlay d-inline-flex flex-column align-items-center justify-content-center">
                    <div class="d-flex justify-content-center align-items-center rounded-circle product-gallery-video-thumb text-body-emphasis bg-body">
                        <i class="fas fa-play"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-xl-10 ps-xl-8 pe-xl-0 order-0 order-xl-1">
        <div id="vertical-slider-slides" class="slick-slider slick-slider-arrow-inside slick-slider-dots-inside slick-slider-dots-light g-0" data-slick-options="{&quot;arrows&quot;:false,&quot;asNavFor&quot;:&quot;#vertical-slider-thumb&quot;,&quot;dots&quot;:false,&quot;slidesToShow&quot;:1,&quot;vertical&quot;:true}">
            <a href="{{ asset('storage/' . trim(explode(',', $vedette->image)[0])) }}" data-gallery="product-gallery" data-thumb-src="{{ asset('storage/' . trim(explode(',', $vedette->image)[0])) }}">
                <img src="{{ asset('storage/' . trim(explode(',', $vedette->image)[0])) }}" data-src="{{ asset('storage/' . trim(explode(',', $vedette->image)[0])) }}" width="540" height="720" alt="Sac en Papier Image 1" class="h-auto lazy-image">
            </a>
            <a href="{{ asset('storage/' . trim(explode(',', $vedette->image)[1] ?? $vedette->image)) }}" data-gallery="product-gallery" data-thumb-src="{{ asset('storage/' . trim(explode(',', $vedette->image)[1] ?? $vedette->image)) }}">
                <img src="{{ asset('storage/' . trim(explode(',', $vedette->image)[1] ?? $vedette->image)) }}" data-src="{{ asset('storage/' . trim(explode(',', $vedette->image)[1] ?? $vedette->image)) }}" width="540" height="720" alt="Sac en Papier Image 2" class="h-auto lazy-image">
            </a>
            <a href="{{ asset('storage/' . trim(explode(',', $vedette->image)[2] ?? $vedette->image)) }}" data-gallery="product-gallery" data-thumb-src="{{ asset('storage/' . trim(explode(',', $vedette->image)[2] ?? $vedette->image)) }}">
                <img src="{{ asset('storage/' . trim(explode(',', $vedette->image)[2] ?? $vedette->image)) }}" data-src="{{ asset('storage/' . trim(explode(',', $vedette->image)[2] ?? $vedette->image)) }}" width="540" height="720" alt="Sac en Papier Image 3" class="h-auto lazy-image">
            </a>
        </div>
    </div>
</div>

    </div>
    <div class="col-md-6 pt-md-0 pt-10">
      <p class="d-flex align-items-center mb-6">
        <span class="fs-18px text-body-emphasis ps-6 fw-bold">F CFA{{$vedette->prix}}</span>
      </p><br><br>
      <h1 class="mb-4 pb-2 fs-4">{{$vedette->nom}}</h1>
      <h2 class="fs-15px">{{$vedette->description}}</h2>
      <form class="product-info-custom">
        
        <form class="mb-9 pb-2">
          <div class="row align-items-end">
            <div class="form-group col-sm-4">
              <label class=" text-body-emphasis fw-semibold fs-15px pb-6" for="number">Quantité:</label>
              <div class="input-group position-relative w-100 input-group-lg">
                <a href="#" class="shop-down position-absolute translate-middle-y top-50 start-0 ps-7 product-info-2-minus">
                  <i class="far fa-minus"></i>
                </a>
                <input name="number" type="number" id="number" class="product-info-2-quantity form-control w-100 px-6 text-center" value="1" required>
                <a href="#" class="shop-up position-absolute translate-middle-y top-50 end-0 pe-7 product-info-2-plus">
                  <i class="far fa-plus"></i>
                </a>
              </div>
            </div>
          </div> <br><br>
          <div class="col-sm-8 pt-9 mt-2 mt-sm-0 pt-sm-0">
            <button type="submit" class="btn-hover-bg-primary btn-hover-border-primary btn btn-lg btn-dark w-100">Ajouter au panier</button>
          </div>
        </form>
        
      </form>
      <ul class="single-product-meta list-unstyled border-top pt-7 mt-7">
        <li class="d-flex mb-4 pb-2 align-items-center">
          <span class="text-body-emphasis fw-semibold fs-14px">Réf. :</span>
          <span class="ps-4">PB12345</span>
        </li><br><br>
        <li class="d-flex mb-4 pb-2 align-items-center">
          <span class="text-body-emphasis fw-semibold fs-14px">Partager :</span>
          <ul class="list-inline d-flex align-items-center mb-0 col-8 col-lg-10 ps-4">
            <li class="list-inline-item me-7">
              <a href="#" class="fs-14px text-body product-info-share" data-bs-toggle="tooltip" data-bs-title="Twitter">
                <i class="fab fa-twitter"></i>
              </a>
            </li>
            <li class="list-inline-item me-7">
              <a href="#" class="fs-14px text-body product-info-share" data-bs-toggle="tooltip" data-bs-title="Facebook">
                <i class="fab fa-facebook-f"></i>
              </a>
            </li>
            <li class="list-inline-item me-7">
              <a href="#" class="fs-14px text-body product-info-share" data-bs-toggle="tooltip" data-bs-title="Instagram">
                <i class="fab fa-instagram"></i>
              </a>
            </li>
            <li class="list-inline-item">
              <a href="#" class="fs-14px text-body product-info-share" data-bs-toggle="tooltip" data-bs-title="YouTube">
                <i class="fab fa-youtube"></i>
              </a>
            </li>
          </ul>
        </li>
      </ul>
    </div>
  </div>
</section>
    
    <div class="border-top w-100">
    </div>
    <section class="container pt-15 pb-15 pt-lg-17 pb-lg-20">
        <div class="text-center my-5">
            <h1 class="fs-4 fw-bold mb-4 text-primary">Avis des Clients</h1>
            <p class="fs-6 text-muted">Découvrez ce que nos clients pensent de nos produits !</p>
        </div>
      <div class="product-filter-review">
        <h3 class="fs-5">Filtrer les avis</h3>
        <ul class="list-inline mb-8 mx-n3 filter-review">
            <li class="list-inline-item spacing">
                <a href="#" class="btn btn-outline btn-hove-border-body-emphasis-color btn-border-1 py-4 px-6 fw-500">Taille</a>
            </li>
            <li class="list-inline-item spacing">
                <a href="#" class="btn btn-outline btn-hove-border-body-emphasis-color btn-border-1 py-4 px-6 fw-500">Couleur</a>
            </li>
            <li class="list-inline-item spacing">
                <a href="#" class="btn btn-outline btn-hove-border-body-emphasis-color btn-border-1 py-4 px-6 fw-500">Type de poignée</a>
            </li>
            <li class="list-inline-item spacing">
                <a href="#" class="btn btn-outline btn-hove-border-body-emphasis-color btn-border-1 py-4 px-6 fw-500">Matériau</a>
            </li>
            <li class="list-inline-item spacing">
                <a href="#" class="btn btn-outline btn-hove-border-body-emphasis-color btn-border-1 py-4 px-6 fw-500">Écologique</a>
            </li>
            <li class="list-inline-item spacing">
                <a href="#" class="btn btn-outline btn-hove-border-body-emphasis-color btn-border-1 py-4 px-6 fw-500">Recyclable</a>
            </li>
            <li class="list-inline-item spacing">
                <a href="#" class="btn btn-outline btn-hove-border-body-emphasis-color btn-border-1 py-4 px-6 fw-500">Personnalisable</a>
            </li>
            <li class="list-inline-item spacing">
                <a href="#" class="btn btn-outline btn-hove-border-body-emphasis-color btn-border-1 py-4 px-6 fw-500">Marque</a>
            </li>
            <li class="list-inline-item spacing">
                <a href="#" class="btn btn-outline btn-hove-border-body-emphasis-color btn-border-1 py-4 px-6 fw-500">Prix</a>
            </li>
            <li class="list-inline-item spacing">
                <a href="#" class="btn btn-outline btn-hove-border-body-emphasis-color btn-border-1 py-4 px-6 fw-500">Quantité</a>
            </li>
            <li class="list-inline-item spacing">
                <a href="#" class="btn btn-outline btn-hove-border-body-emphasis-color btn-border-1 py-4 px-6 fw-500">Type</a>
            </li>
            <li class="list-inline-item">
                <a class="btn btn-outline btn-hove-border-body-emphasis-color btn-border-1 py-4 px-6 fw-500" data-bs-toggle="collapse" href="#collapseExample" role="button" aria-expanded="false" aria-controls="collapseExample">...</a>
            </li>
            <li class="collapse m-3 list-inline-item collapse" id="collapseExample">
                <ul class="list-inline list-inline-item">
                    <li class="list-inline-item">
                        <a href="#" class="btn btn-outline btn-hove-border-body-emphasis-color btn-border-1 py-4 px-6 fw-500">Bonne qualité</a>
                    </li>
                </ul>
                <ul class="list-inline list-inline-item">
                    <li class="list-inline-item">
                        <a href="#" class="btn btn-outline btn-hove-border-body-emphasis-color btn-border-1 py-4 px-6 fw-500">Durable</a>
                    </li>
                </ul>
                <ul class="list-inline list-inline-item">
                    <li class="list-inline-item">
                        <a href="#" class="btn btn-outline btn-hove-border-body-emphasis-color btn-border-1 py-4 px-6 fw-500">Stylé</a>
                    </li>
                </ul>
                <ul class="list-inline list-inline-item">
                    <li class="list-inline-item">
                        <a href="#" class="btn btn-outline btn-hove-border-body-emphasis-color btn-border-1 py-4 px-6 fw-500">Abordable</a>
                    </li>
                </ul>
            </li>
        </ul>
        <div class="row gy-15px align-items-center spacing-02">
            <div class="col-auto search-review w-100 px-4">
                <div class="form-group product-review-form">
                    <div class="input-group-prepend position-absolute z-index-10">
                        <button class="btn btn-link text-secondary fs-15px px-7" type="submit">
                            <i class="far fa-search"></i>
                        </button>
                    </div>
                    <input type="text" id="search_reviews" name="search_reviews" class="form-control fs-15px pe-7 ps-13 rounded" placeholder="Rechercher des avis">
                    <label for="search_reviews" class="visually-hidden">Rechercher des avis</label>
                </div>
            </div>
            <div class="col-auto dropdown skin-goal px-4">
                <label for="skin_goal" class="visually-hidden">Taille</label>
                <select name="skin_goal" id="skin_goal" class="form-select">
                    <option>Taille</option>
                    <option>Petit</option>
                    <option>Moyen</option>
                    <option>Grand</option>
                    <option>Très Grand</option>
                </select>
            </div>
            <div class="col-auto dropdown skin-goal px-4">
                <label for="image_video" class="visually-hidden">Couleur</label>
                <select name="image_video" id="image_video" class="form-select">
                    <option>Couleur</option>
                    <option>Plus récent</option>
                    <option>Plus ancien</option>
                </select>
            </div>
            <div class="col-auto dropdown skin-goal px-4">
                <label for="sort_by" class="visually-hidden">Trier par</label>
                <select name="sort_by" id="sort_by" class="form-select">
                    <option>Trier par</option>
                    <option>Plus récent</option>
                    <option>Plus ancien</option>
                    <option>Prix : Bas à Élevé</option>
                    <option>Prix : Élevé à Bas</option>
                </select>
            </div>
        </div>
    </div>    
    <div class="product-filter-review">
        <h3 class="fs-5">Critères de Filtrage</h3>
        <ul class="list-inline mb-8 mx-n3 filter-review">
            <li class="list-inline-item spacing">
                <a href="#" class="btn btn-outline btn-hove-border-body-emphasis-color btn-border-1 py-4 px-6 fw-500">Type de Sac</a>
            </li>
            <li class="list-inline-item spacing">
                <a href="#" class="btn btn-outline btn-hove-border-body-emphasis-color btn-border-1 py-4 px-6 fw-500">Taille</a>
            </li>
            <li class="list-inline-item spacing">
                <a href="#" class="btn btn-outline btn-hove-border-body-emphasis-color btn-border-1 py-4 px-6 fw-500">Couleur</a>
            </li>
            <li class="list-inline-item spacing">
                <a href="#" class="btn btn-outline btn-hove-border-body-emphasis-color btn-border-1 py-4 px-6 fw-500">Matériau</a>
            </li>
            <li class="list-inline-item spacing">
                <a href="#" class="btn btn-outline btn-hove-border-body-emphasis-color btn-border-1 py-4 px-6 fw-500">Prix</a>
            </li>
            <li class="list-inline-item spacing">
                <a href="#" class="btn btn-outline btn-hove-border-body-emphasis-color btn-border-1 py-4 px-6 fw-500">Marque</a>
            </li>
            <li class="list-inline-item spacing">
                <a href="#" class="btn btn-outline btn-hove-border-body-emphasis-color btn-border-1 py-4 px-6 fw-500">Écologique</a>
            </li>
            <li class="list-inline-item spacing">
                <a href="#" class="btn btn-outline btn-hove-border-body-emphasis-color btn-border-1 py-4 px-6 fw-500">Réutilisable</a>
            </li>
            <li class="list-inline-item spacing">
                <a href="#" class="btn btn-outline btn-hove-border-body-emphasis-color btn-border-1 py-4 px-6 fw-500">Personnalisable</a>
            </li>
            <li class="list-inline-item spacing">
                <a href="#" class="btn btn-outline btn-hove-border-body-emphasis-color btn-border-1 py-4 px-6 fw-500">Durabilité</a>
            </li>
            <li class="list-inline-item spacing">
                <a href="#" class="btn btn-outline btn-hove-border-body-emphasis-color btn-border-1 py-4 px-6 fw-500">Design</a>
            </li>
            <li class="list-inline-item">
                <a class="btn btn-outline btn-hove-border-body-emphasis-color btn-border-1 py-4 px-6 fw-500" data-bs-toggle="collapse" href="#collapseExample" role="button" aria-expanded="false" aria-controls="collapseExample">...</a>
            </li>
            <li class="collapse m-3 list-inline-item collapse" id="collapseExample">
                <ul class="list-inline list-inline-item">
                    <li class="list-inline-item">
                        <a href="#" class="btn btn-outline btn-hove-border-body-emphasis-color btn-border-1 py-4 px-6 fw-500">Bon Rapport Qualité/Prix</a>
                    </li>
                </ul>
                <ul class="list-inline list-inline-item">
                    <li class="list-inline-item">
                        <a href="#" class="btn btn-outline btn-hove-border-body-emphasis-color btn-border-1 py-4 px-6 fw-500">Léger</a>
                    </li>
                </ul>
                <ul class="list-inline list-inline-item">
                    <li class="list-inline-item">
                        <a href="#" class="btn btn-outline btn-hove-border-body-emphasis-color btn-border-1 py-4 px-6 fw-500">Bonne Odeur</a>
                    </li>
                </ul>
                <ul class="list-inline list-inline-item">
                    <li class="list-inline-item">
                        <a href="#" class="btn btn-outline btn-hove-border-body-emphasis-color btn-border-1 py-4 px-6 fw-500">Facile à Utiliser</a>
                    </li>
                </ul>
            </li>
        </ul>
        <div class="row gy-15px align-items-center spacing-02">
            <div class="col-auto search-review w-100 px-4">
                <div class="form-group product-review-form">
                    <div class="input-group-prepend position-absolute z-index-10">
                        <button class="btn btn-link text-secondary fs-15px px-7" type="submit">
                            <i class="far fa-search"></i>
                        </button>
                    </div>
                    <input type="text" id="search_reviews" name="search_reviews" class="form-control fs-15px pe-7 ps-13 rounded" placeholder="Rechercher des avis">
                    <label for="search_reviews" class="visually-hidden">Rechercher des avis</label>
                </div>
            </div>
            <div class="col-auto dropdown skin-goal px-4">
                <label for="skin_goal" class="visually-hidden">Objectif</label>
                <select name="skin_goal" id="skin_goal" class="form-select">
                    <option>Objectif</option>
                    <option>Petit</option>
                    <option>Moyen</option>
                    <option>Grand</option>
                    <option>Personnalisé</option>
                </select>
            </div>
            <div class="col-auto dropdown skin-goal px-4">
                <label for="image_video" class="visually-hidden">Image & Vidéo</label>
                <select name="image_video" id="image_video" class="form-select">
                    <option>Image & Vidéo</option>
                    <option>Dernier</option>
                    <option>Ancien</option>
                </select>
            </div>
            <div class="col-auto dropdown skin-goal px-4">
                <label for="sort_by" class="visually-hidden">Trier par</label>
                <select name="sort_by" id="sort_by" class="form-select">
                    <option>Trier par</option>
                    <option>Dernier</option>
                    <option>Ancien</option>
                </select>
            </div>
        </div>
    </div>
    
    <div class="mt-12">
        <h3 class="fs-5">2947 Reviews</h3>
        <div class="border-bottom pb-7 pt-10">
            <div class="d-flex align-items-center mb-6">
                <div class="d-flex align-items-center fs-15px ls-0">
                    <div class="rating">
                        <div class="empty-stars">
                            <span class="star">
                                <svg class="icon star-o">
                                    <use xlink:href="#star-o"></use>
                                </svg>
                            </span>
                            <!-- Répétez les balises <span> pour chaque étoile -->
                        </div>
                        <div class="filled-stars" style="width: 100%">
                            <span class="star">
                                <svg class="icon star text-primary">
                                    <use xlink:href="#star"></use>
                                </svg>
                            </span>
                            <!-- Répétez les balises <span> pour chaque étoile -->
                        </div>
                    </div>
                </div>
                <span class="fs-3px mx-5">
                    <i class="fas fa-circle"></i>
                </span>
                <span class="fs-14">5 days ago</span>
            </div>
            <div class="d-flex justify-content-start align-items-center mb-5">
                <img src="#" data-src="../assets/images/others/single-product-01.png" class="me-6 lazy-image rounded-circle" width="60" height="60" alt="Avatar">
                <div>
                    <h5 class="mt-0 mb-4 fs-14px text-uppercase ls-1">Emily R.</h5>
                    <p class="mb-0">/ Miami, FL</p>
                </div>
            </div>
            <p class="fw-semibold fs-6 text-body-emphasis mb-5">Best Foundation Ever</p>
            <p class="mb-10 fs-6">This foundation is amazing! The color match was perfect, and it lasts all day without needing touch-ups. However, I wish the sample size was larger.</p>
            <div class="d-flex justify-content-end align-items-center">
                <a href="#" class="fs-14px mb-0 text-secondary">Was This Review Helpful?</a>
                <p class="mb-0 ms-7 text-body-emphasis">
                    <svg class="icon icon-like align-baseline">
                        <use xlink:href="#icon-like"></use>
                    </svg>15
                </p>
                <p class="mb-0 ms-6 text-body-emphasis">
                    <svg class="icon icon-unlike align-baseline">
                        <use xlink:href="#icon-unlike"></use>
                    </svg>2
                </p>
            </div>
        </div>
        <!-- Répétez le bloc ci-dessus pour chaque avis -->
    </div>
    
      <nav class="d-flex mt-13 pt-3 justify-content-center" aria-label="pagination">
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
    </section>
</main>
@endsection