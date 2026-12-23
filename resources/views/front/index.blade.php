@extends('front/layouts/master')
@section('content')
<main id="content" class="wrapper layout-page">
  <div class="container-xxl py-5 bg-dark hero-header mb-5">
    <div class="container my-5 py-5">
      <div class="row align-items-center g-5">
        <div class="col-lg-6 text-center text-lg-start">
          <h1 class="display-3 text-white animated slideInLeft">Bienvenue au
            <br>Restaurant Chez Chiro</h1>
          <p class="text-white animated slideInLeft mb-4 pb-2">Nous sommes un restaurant en ligne, nous livrons partout sur Cotonou et Calavi, livraison très rapide</p>
          <a href="#commande" class="btn btn-primary py-sm-3 px-sm-5 me-3 animated slideInLeft">Commander</a>
          <a href="#menu" class="btn btn-primary py-sm-3 px-sm-5 me-3 animated slideInRight">Voir le menu</a>
        </div>
        <div class="col-lg-6 text-center text-lg-end overflow-hidden">
          <img class="img-fluid" src="{{ asset('storage/assets/images/others/logo.png') }}" alt="">
        </div>
      </div>
    </div>
  </div>
  
  <section>
    <div class="slick-slider hero hero-header-01" data-slick-options="{&quot;arrows&quot;:false,&quot;autoplay&quot;:true,&quot;cssEase&quot;:&quot;ease-in-out&quot;,&quot;dots&quot;:false,&quot;fade&quot;:true,&quot;infinite&quot;:true,&quot;slidesToShow&quot;:1,&quot;speed&quot;:600}">
        <div class="vh-100 d-flex align-items-center">
            <div class="z-index-2 container container-xxl py-21 pt-xl-10 pb-xl-11">
                <div class="hero-content text-start">
                    <div data-animate="fadeInDown">
                        <p class="text-body-emphasis mb-8 text-uppercase fw-semibold fs-15px">Articles essentiels</p>
                        <h1 class="mb-7 hero-title">Sacs en Papier
                            <br>Écologiques et Élégants</h1>
                        <p class="hero-desc text-body-calculate fs-18px mb-11">Fabriqués à partir de matériaux durables, nos sacs sont conçus pour être à la fois pratiques et respectueux de l'environnement.</p>
                    </div>
                    <a href="#" data-animate="fadeInUp" class="btn btn-lg btn-dark btn-hover-bg-primary btn-hover-border-primary">Achetez Maintenant</a>
                </div>
            </div>
            <picture>
                <source media="(max-width: 768px)" srcset="{{ asset('storage/assets/images/hero-slider/02-mobile.png') }}">
                <img src="{{ asset('storage/assets/images/hero-slider/hero-slider-01.png') }}" alt="Sacs en Papier Écologiques" class="lazy-bg bg-overlay position-absolute z-index-1 w-100 h-100">
            </picture>
        </div>
        <div class="vh-100 d-flex align-items-center">
            <div class="z-index-2 container container-xxl py-21 pt-xl-10 pb-xl-11">
                <div class="hero-content text-start">
                    <div data-animate="fadeInDown">
                        <p class="text-body-emphasis mb-8 text-uppercase fw-semibold fs-15px">Nouvelle Collection</p>
                        <h1 class="mb-7 hero-title">Des Sacs Parfaits
                            <br>Pour Chaque Occasion</h1>
                        <p class="hero-desc text-body-calculate fs-18px mb-11">Nos sacs en papier sont parfaits pour les événements spéciaux ou pour une utilisation quotidienne, alliant style et fonctionnalité.</p>
                    </div>
                    <a href="#" data-animate="fadeInUp" class="btn btn-lg btn-dark btn-hover-bg-primary btn-hover-border-primary">Achetez Maintenant</a>
                </div>
            </div>
            <picture>
                <source media="(max-width: 768px)" srcset="{{ asset('storage/assets/images/hero-slider/02-mobile.png') }}">
                <img src="{{ asset('storage/assets/images/hero-slider/hero-slider-02.png') }}" alt="Nouvelle Collection" class="lazy-bg bg-overlay position-absolute z-index-1 w-100 h-100">
            </picture>
        </div>
        <div class="vh-100 d-flex align-items-center">
            <div class="z-index-2 container container-xxl py-21 pt-xl-10 pb-xl-11">
                <div class="hero-content text-start">
                    <div data-animate="fadeInDown">
                        <p class="text-body-emphasis mb-8 text-uppercase fw-semibold fs-15px">Sublimez Votre Style</p>
                        <h1 class="mb-7 hero-title">Des Sacs Qui Font
                            <br>La Différence</h1>
                        <p class="hero-desc text-body-calculate fs-18px mb-11">Découvrez nos sacs en papier conçus pour ajouter une touche d'élégance à vos achats tout en étant respectueux de l'environnement.</p>
                    </div>
                    <a href="#" data-animate="fadeInUp" class="btn btn-lg btn-dark btn-hover-bg-primary btn-hover-border-primary">Achetez Maintenant</a>
                </div>
            </div>
            <picture>
                <source media="(max-width: 768px)" srcset="{{ asset('storage/assets/images/hero-slider/02-mobile.png') }}">
                <img src="{{ asset('storage/assets/images/hero-slider/hero-slider-03.png') }}" alt="Des Sacs Qui Font La Différence" class="lazy-bg bg-overlay position-absolute z-index-1 w-100 h-100">
            </picture>
        </div>
    </div>
</section>
  
  
<section>
    <div class="container container-xxl py-lg-17 pt-14 pb-16">
    <div class="mb-13 pb-3 text-center" data-animate="fadeInUp">
      <h2 class="mb-5">Nos Produits Vedettes</h2>
      <p class="fs-18px mb-0">Découvrez nos sacs en papier élégants</p>
    </div>
    <div class="slick-slider" data-slick-options="{&#34;arrows&#34;:true,&#34;dots&#34;:false,&#34;responsive&#34;:[{&#34;breakpoint&#34;:1560,&#34;settings&#34;:{&#34;arrows&#34;:false,&#34;dots&#34;:true}},{&#34;breakpoint&#34;:1200,&#34;settings&#34;:{&#34;arrows&#34;:false,&#34;dots&#34;:true,&#34;slidesToShow&#34;:3}},{&#34;breakpoint&#34;:992,&#34;settings&#34;:{&#34;arrows&#34;:false,&#34;dots&#34;:true,&#34;slidesToShow&#34;:2}},{&#34;breakpoint&#34;:576,&#34;settings&#34;:{&#34;arrows&#34;:false,&#34;dots&#34;:true,&#34;slidesToShow&#34;:1}}],&#34;slidesToShow&#34;:4}">
    @foreach($vedettes as $vedette)
      <div class="card card-product grid-1 bg-transparent border-0" data-animate="fadeInUp">
        <figure class="card-img-top position-relative mb-7 overflow-hidden ">
          <a href="{{route('vedette.detail', $vedette)}}" class="hover-zoom-in d-block" title="Sac Emballage Cadeau">
            <img src="{{ asset('storage/'. $vedette->image) }}" data-src="{{ asset('storage/'. $vedette->image) }}" class="img-fluid lazy-image w-100" alt="Gel Douche Enrichi" width="330" height="440">
          </a>
          <div class="position-absolute product-flash z-index-2 ">
            <span class="badge badge-product-flash on-new">Nouveau</span>
          </div>
          <div class="position-absolute d-flex z-index-2 product-actions horizontal">
            <a class="text-body-emphasis bg-body bg-dark-hover text-light-hover rounded-circle square product-action shadow-sm" href="{{ route('vedette.detail', $vedette) }}" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-title="Voir en détails">
              <span class="d-flex align-items-center justify-content-center">
                  <svg class="icon icon-eye-light">
                      <use xlink:href="#icon-eye-light"></use>
                  </svg>
                </span>
            </a>
            
        </div>
        
        
        
        </figure>
        <div class="card-body text-center p-0">
          <span class="d-flex align-items-center price text-body-emphasis fw-bold justify-content-center mb-3 fs-6">{{$vedette->prix}}</span>
          <h4 class="product-title card-title text-primary-hover text-body-emphasis fs-15px fw-500 mb-3">
            <a class="text-decoration-none text-reset" href="{{ route('vedette.detail', $vedette) }}">{{$vedette->nom}}</a>
          </h4>
        </div>
      </div>
    @endforeach
    </div>
  </div>
</section>
              
<section class="container container-xxl">
    <div class="row gy-30px">
        
        @foreach ($promotions->take(2) as $promotion)
                <div class="col-lg-6" data-animate="fadeInUp">
                    <div class="card border-0 rounded-0 banner-01 hover-zoom-in hover-shine">
                    @php
                      // Décoder le JSON des images
                      $images = json_decode($promotion->produit->image);
                  @endphp
                  @if($images && is_array($images) && count($images) > 0)
                      @php
                          // Obtenir la première image du tableau
                          $firstImage = $images[0];
                      @endphp
                      <img src="{{ asset('storage/' . $firstImage) }}"
                           data-src="{{ asset('storage/' . $firstImage) }}"
                           class="lazy-image object-fit-cover card-img light-mode-img"
                           alt="{{ $promotion->produit->nom }}"
                           width="690" height="420">
                  @else
                      <img src="#" alt="{{ $promotion->produit->nom }}" class="img-fluid lazy-image w-100" width="330" height="440">
                  @endif

                  @if($images && is_array($images) && count($images) > 0)
                  @php
                      // Obtenir la première image du tableau
                      $firstImage = $images[0];
                  @endphp
                  <img src="{{ asset('storage/' . $firstImage) }}"
                       data-src="{{ asset('storage/' . $firstImage) }}"
                       class="lazy-image dark-mode-img object-fit-cover card-img"
                       alt="{{ $promotion->produit->nom }}"
                       width="690" height="420">
                    @else
                        <img src="#" alt="{{ $promotion->produit->nom }}" class="img-fluid lazy-image w-100" width="330" height="440">
                    @endif
                        <div class="card-img-overlay d-inline-flex flex-column p-md-12 m-md-2 p-8">
                            <h3 class="card-title lh-45px fs-3 pe-15">{{ $promotion->description }}</h3>
                            <p class="card-text fs-15px text-body-emphasis mw-md-60 pe-xl-20">
                                Code Promo : {{ $promotion->code_promo }}<br>
                                Valable du {{ $promotion->date_deb->format('d/m/Y') }} au {{ $promotion->date_fin->format('d/m/Y') }}
                            </p>
                            <div class="mt-7">
                                <a href="{{route('details',  $promotion->produit)}}" class="btn btn-white shadow-sm">Achetez Maintenant</a>
                            </div>
                        </div>
                    </div>
                </div>
        @endforeach  
         
    </div>  
</section>
        
        <section class="pt-12 pb-lg-13 pb-13">
          <div class="container container-xxl">
            <div class="row">
              <div class="col-xl-3 col-md-6" data-animate="fadeInUp">
                <div class="icon-box icon-box-style-1 card border-0 text-center">
                  <div class="icon-box-icon card-img fs-70px text-primary">
                    <svg class="icon">
                      <use xlink:href="#icon-box-01">
                      </use>
                    </svg>
                  </div>
                  <div class="icon-box-content card-body pt-4">
                    <h3 class="icon-box-title card-title fs-5 mb-4 pb-2">Livraison Gratuite</h3>
                    <p class="icon-box-desc card-text fs-18px mb-0">Pour les commandes de plus de 130€</p>
                  </div>
                </div>
              </div>
              <div class="col-xl-3 col-md-6" data-animate="fadeInUp">
                <div class="icon-box icon-box-style-1 card border-0 text-center">
                  <div class="icon-box-icon card-img fs-70px text-primary">
                    <svg class="icon">
                      <use xlink:href="#icon-box-02">
                      </use>
                    </svg>
                  </div>
                  <div class="icon-box-content card-body pt-4">
                    <h3 class="icon-box-title card-title fs-5 mb-4 pb-2">Retours</h3>
                    <p class="icon-box-desc card-text fs-18px mb-0">Sous 30 jours pour un échange.</p>
                  </div>
                </div>
              </div>
              <div class="col-xl-3 col-md-6" data-animate="fadeInUp">
                <div class="icon-box icon-box-style-1 card border-0 text-center">
                  <div class="icon-box-icon card-img fs-70px text-primary">
                    <svg class="icon">
                      <use xlink:href="#icon-box-03">
                      </use>
                    </svg>
                  </div>
                  <div class="icon-box-content card-body pt-4">
                    <h3 class="icon-box-title card-title fs-5 mb-4 pb-2">Support en Ligne</h3>
                    <p class="icon-box-desc card-text fs-18px mb-0">24 heures sur 24, 7 jours sur 7</p>
                  </div>
                </div>
              </div>
              <div class="col-xl-3 col-md-6" data-animate="fadeInUp">
                <div class="icon-box icon-box-style-1 card border-0 text-center">
                  <div class="icon-box-icon card-img fs-70px text-primary">
                    <svg class="icon">
                      <use xlink:href="#icon-box-04">
                      </use>
                    </svg>
                  </div>
                  <div class="icon-box-content card-body pt-4">
                    <h3 class="icon-box-title card-title fs-5 mb-4 pb-2">Paiement Flexible</h3>
                    <p class="icon-box-desc card-text fs-18px mb-0">Payez avec plusieurs cartes de crédit</p>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </section>
            
            <section>
              <div class="container container-xxl pt-lg-19 pt-14 mb-2">
                <div class="mb-11 mt-2 pt-1 pb-3 text-center" data-animate="fadeInUp">
                  <h2 class="mb-5">Favoris des Clients : Sacs en Papier</h2>
                  <p class="fs-18px mb-0 mw-xl-30 mw-lg-50 mw-md-75 ms-auto me-auto">Fabriqués à partir de matériaux recyclés et respectueux de l'environnement, nos sacs en papier sont parfaits pour tous vos besoins de transport.</p>
                </div>
                
                <div class="row">
                  <div class="col-lg-5 mb-10 mb-lg-0" data-animate="fadeInUp">
                    <div class="card border-0 rounded-0 hover-zoom-in hover-shine">
                        <!-- Les images ici sont des placeholders, vous pouvez les changer selon les besoins -->
                        <img class="lazy-image w-100 img-fluid card-img object-fit-cover banner-02 light-mode-img" src="#" data-src="{{ asset('storage/assets/images/banner/fav.jpg') }}" width="570" height="913" alt="Sacs en Papier Écologiques">
                        <img class="lazy-image dark-mode-img w-100 img-fluid card-img object-fit-cover banner-02" src="#" data-src="{{ asset('storage/assets/images/banner/fav.jpg') }}" width="570" height="913" alt="Sacs en Papier Écologiques"><br><br><br><br><br><br>
                        <div class="card-img-overlay p-12 m-2 d-inline-flex flex-column justify-content-end">
                            <div class="mt-10 pt-2">
                                <a  href="{{route('produit')}}" class="btn btn-black">Découvrir Plus</a>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="col-lg-7">
    <div class="row gy-11">
        @foreach($produits->take(6) as $produit)
            <div class="col-md-4 col-sm-6 col-12">
                <div class="card card-product grid-2 bg-transparent border-0" data-animate="fadeInUp">
                    <figure class="card-img-top position-relative mb-7 overflow-hidden">
                        <a href="{{ route('details', $produit) }}" class="hover-zoom-in d-block" title="{{ $produit->nom }}">
                            @php
                                // Récupérer les chemins des images
                                $images = explode(',', $produit->image);
                            @endphp
                            @if($images && count($images) > 0)
                                @php
                                    // Obtenir la première image du tableau
                                    $firstImage = trim($images[0]);
                                @endphp
                                <img src="{{ asset('storage/' . $firstImage) }}"
                                     data-src="{{ asset('storage/' . $firstImage) }}"
                                     class="img-fluid lazy-image w-100"
                                     alt="{{ $produit->nom }}"
                                     width="330" height="440">
                            @else
                                <img src="{{ asset('path/to/default/image.jpg') }}" alt="{{ $produit->nom }}" class="img-fluid lazy-image w-100" width="330" height="440">
                            @endif
                        </a>
                        <div class="position-absolute d-flex z-index-2 product-actions vertical">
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
                        <span class="d-flex align-items-center price text-body-emphasis fw-bold justify-content-center mb-3">{{ $produit->prix }} XOF</span>
                        <h4 class="product-title card-title text-primary-hover text-body-emphasis fs-15px fw-500 mb-3">
                            {{ $produit->nom }}
                        </h4>
                        <div class="d-flex align-items-center fs-12px justify-content-center">
                            <span class="reviews ms-4 pt-3 fs-14px"><a href="{{ route('details', $produit) }}">Détails</a></span>
                        </div>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
</div>

                </div>
              </div>
            </section>
          
          </main>
      </div>
    </div>
  
  </div>
</section>
  <br><br><br><br><br><br>
<section class="pb-10">
      <div class="container-fluid">
          <div class="text-center mb-5">
              <h2 class="fs-3 fw-semibold">Découvrez Nos Dernières Images</h2>
              <p class="fs-18px">Explorez notre galerie d'images pour voir nos derniers produits et inspirations.</p>
          </div>
          <div class="text-center mb-4">
              <ul class="nav nav-pills justify-content-center">
                <li class="nav-item">
                    <a class="nav-link active" id="all-images-tab" data-bs-toggle="pill" href="#all-images">Tout</a>
                </li>
                @foreach($categories->take(5) as $category)
                  <li class="nav-item">
                      <a class="nav-link" id="category1-tab"  href="">{{$category->label}}</a>
                  </li>
                @endforeach
              </ul>
          </div>
          <div class="px-md-6">
              <div class="mx-n6 slick-slider" data-slick-options="{&quot;slidesToShow&quot;: 5,&quot;infinite&quot;:false,&quot;autoplay&quot;:false,&quot;dots&quot;:false,&quot;arrows&quot;:false,&quot;responsive&quot;:[{&quot;breakpoint&quot;: 1366,&quot;settings&quot;: {&quot;slidesToShow&quot;:5 }},{&quot;breakpoint&quot;: 992,&quot;settings&quot;: {&quot;slidesToShow&quot;:2}},{&quot;breakpoint&quot;: 768,&quot;settings&quot;: {&quot;slidesToShow&quot;: 3}},{&quot;breakpoint&quot;: 576,&quot;settings&quot;: {&quot;slidesToShow&quot;: 2}}]}">
                @foreach($categories->take(5) as $category)
                  <div class="px-6" data-animate="fadeInUp">
                      <a href="{{ asset('storage/' . $category->image) }}" title="categorie-image" data-gallery="instagram" class="hover-zoom-in hover-shine d-block">
                          <img class="lazy-image img-fluid w-100" width="314" height="314" data-src="{{ asset('storage/' . $category->image) }}" alt="instagram-01" src="{{ asset('storage/' . $category->image) }}">
                          <!-- <span class="card-img-overlay bg-dark bg-opacity-30 "><a href="{{ route('detaille', $category) }}" >Détails</a></span> -->
                      </a>
                  </div>
                @endforeach  
              </div>
          </div>
      </div>
</section>
  
  </main>
  @endsection