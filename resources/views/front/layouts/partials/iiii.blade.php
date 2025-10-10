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
      </div><br><br><br><br>
        <div class="container container-xxl">
          <div class="row">
            <div class="col-lg-6">
              <div class="card border-0 hover-zoom-in">
                <div class="image-box-4">
                  <img class="lazy-image img-fluid lazy-image" src="#" data-src="{{ asset((!\App::environment('local') ? 'public/' : '') .'storage/assets/images/background/about.jpg') }}" width="960" height="640" alt>
                </div>
                <div class>
                </div> 
              </div>
            </div>
            <div class="col-lg-6 px-xxl-18 mt-12 mt-lg-0">
              <h2 class="mb-8">À propos de Paperlab</h2>
              <p>Créée en 2020, de la collaboration de jeunes passionnés, 
                Paperlab est une entreprise béninoise spécialisée dans le secteur des emballages papiers au bénin.  
                Le packaging joue un rôle important dans la manière dont vos produits sont perçus par vos clients  
                et futurs clients. Un emballage séduisant retient tout de suite l'attention et incite à l'achat.
              </p<br>
              <p>Qu'il s'agisse de l'agroalimentaire, de l'e-commerce ou des cosmétiques.
                Notre credo est donc de vulgariser auprès de tous les consommateurs  
                (particuliers et entreprises) l'usage d'emballage (sacs, boîtes et poches) en papier. 
                Nous intervenons auprès de restaurants; supermarchés; bijouteries; prêt à porter;  
                au sein de toute entreprise où il faut livrer un produit et auprès des particuliers.
              </p>
              <div class="row">
                <div class="col-md-6">
                  <div class="d-flex align-items-start">
                    <div class="d-none">
                      <svg class="icon fs-2">
                        <use xlink:href="#">
                        </use>
                      </svg>
                    </div>
                    <div>
                      <h3 class="fs-5 mb-6">Contactez-nous</h3>
                      <div class="fs-6">
                        <p class="mb-6 fs-15px">Envoyez-nous un message et un de nos conseillers vous répondra dès que possible.</p>
                        <p class="m-0 fs-6 fw-bold text-primary">+229 64076939</p>
                      </div>
                    </div>
                  </div>
                </div>
                <div class="col-md-6 pt-9 pt-md-0">
                  <div class="d-flex align-items-start">
                    <div class="d-none">
                      <svg class="icon fs-2">
                        <use xlink:href="#">
                        </use>
                      </svg>
                    </div>
                    <div>
                      <h3 class="fs-5 mb-6">Heures d'ouverture</h3>
                      <div class="fs-6">
                        <dl class="d-flex mb-0">
                          <dt class="pe-3 fs-6 text-body-emphasis fw-500" style="width: 110px">Lun – Ven:</dt>
                          <dd class="mb-0">09:00 – 19:00</dd>
                        </dl>
                        <dl class="d-flex mb-0">
                          <dt class="pe-3 fs-6 text-body-emphasis fw-500" style="width: 110px">Sam</dt>
                          <dd class="mb-0">09:00 – 16:00</dd>
                        </dl>
                        <dl class="d-flex mb-0">
                            <dt class="pe-3 fs-6 text-body-emphasis fw-500" style="width: 110px">Dim</dt>
                            <dd class="mb-0">Fermé</dd>
                          </dl>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </section>
      <br><br>
      <section>
        <div class="container container-xxl">
          <div class="text-center pb-11 pb-lg-14">
            <h2 class="fs-3 w-lg-40 w-auto mx-auto pb-7">Pourquoi nous choisir ?</h2>
            <p class="mw-lg-50 mx-auto">Nous fidélisons ainsi notre clientèle en proposant des articles de grandes qualités, 
              une matière de grande résistance, un système de personnalisation impeccable à des coûts défiants 
              toutes concurrences. <br>
              Nous sommes équipe de jeunes très talentueux, ambitieux, travailleurs qui sont 
              rompus à la tâche 24h/24h afin de garantir une grande productivité et ainsi un délai de livraison ultra 
              court.</p>
          </div>
          <div class="row gy-30px">
            <div class="col-md-4">
              <div class>
                <div class="d-flex justify-content-center">
                  <img class="lazy-image img-fluid light-mode-img" src="#" data-src="{{ asset((!\App::environment('local') ? 'public/' : '') .'storage/assets/images/background/recyclabe.png') }}" width="102" height="118" alt="100% Recyclable">
                  <img class="lazy-image dark-mode-img img-fluid" src="#" data-src="{{ asset((!\App::environment('local') ? 'public/' : '') .'storage/assets/images/background/recyclabe.png') }}" width="102" height="118" alt="100% Recyclable">
                </div>
                <div class="card-body text-center pt-7 mt-3">
                  <h3 class="fs-4 mb-6">100% Recyclable</h3>
                  <p class="mb-0 px-lg-6">Nos sacs en papier sont entièrement recyclables, contribuant à une économie circulaire et réduisant les déchets.</p>
                </div>
              </div>
            </div>
            <div class="col-md-4">
              <div class>
                <div class="d-flex justify-content-center">
                  <img class="lazy-image img-fluid light-mode-img" src="{{ asset((!\App::environment('local') ? 'public/' : '') .'storage/assets/images/background/eco.png') }}" width="102" height="118" alt="Éthique de Fabrication">
                  <img class="lazy-image dark-mode-img img-fluid" src="#" data-src="{{ asset((!\App::environment('local') ? 'public/' : '') .'storage/assets/images/background/eco.png') }}" width="102" height="118" alt="Éthique de Fabrication">
                </div>
                <div class="card-body text-center pt-7 mt-3">
                  <h3 class="fs-4 mb-6">Éthique de Fabrication</h3>
                  <p class="mb-0 px-lg-6">Nous garantissons que la fabrication de nos sacs respecte des conditions de travail justes et éthiques.</p>
                </div>
              </div>
            </div>
            <div class="col-md-4">
              <div class>
                <div class="d-flex justify-content-center">
                  <img class="lazy-image img-fluid light-mode-img" src="#" data-src="{{ asset((!\App::environment('local') ? 'public/' : '') .'storage/assets/images/background/durable.png')}}" width="102" height="118" alt="Durabilité">
                  <img class="lazy-image dark-mode-img img-fluid" src="#" data-src="{{ asset((!\App::environment('local') ? 'public/' : '') .'storage/assets/images/background/durable.png')}}" width="102" height="118" alt="Durabilité">
                </div>
                <div class="card-body text-center pt-7 mt-3">
                  <h3 class="fs-4 mb-6">Durabilité</h3>
                  <p class="mb-0 px-lg-6">Conçus pour durer, nos sacs en papier offrent une résistance exceptionnelle et sont idéaux pour une utilisation quotidienne.</p>
                </div>
              </div>
            </div>
          </div>
        </div>
      </section>
      <section class="py-lg-18 pt-15 pb-16">
  <div class="container container-xxl">
    <div class="text-center mb-13">
      <h3 class="fs-3 mx-auto mb-9" style="max-width: 483px">Notre Engagement</h3>
      <p class="mx-auto" style="max-width: 608px">
        Nos collaborateurs font la difference. Ce sont des employés extraordinaires et sans limites. Che Paperlab, 
        nous voulons soutenir et développer activement l'extraordinaire-talent qui anime notre organisation, 
        en favorisant son dévellopement et son employabilité dans le but d'être prêts pour le changement, la croissance et la diversification. 
        Nous avons construit une culture centrée sur la croissance personnelle et professionnelle, en embrassant la diversité,
        la coopération, le travail d'équipe et l'amélioration
      </p>
    </div>
    <div class="row gy-30px">
      <div class="col-md-4">
        <div class="card border-0 text-center">
          <div class="card-body">
            <h4 class="fs-4 mb-6">Soutien à l'Environnement</h4>
            <p>Nous nous engageons à utiliser des matériaux recyclés et recyclables, afin de réduire le gaspillage et de favoriser un avenir plus vert.</p>
          </div>
        </div>
      </div>
      <div class="col-md-4">
        <div class="card border-0 text-center">
          <div class="card-body">
            <h4 class="fs-4 mb-6">Transparence et Éthique</h4>
            <p>Nous garantissons une transparence totale dans nos méthodes de production et nous travaillons uniquement avec des partenaires qui partagent nos valeurs éthiques.</p>
          </div>
        </div>
      </div>
      <div class="col-md-4">
        <div class="card border-0 text-center">
          <div class="card-body">
            <h4 class="fs-4 mb-6">Innovation Continue</h4>
            <p>Nous investissons dans la recherche et le développement pour améliorer constamment nos produits et processus, tout en respectant l'environnement.</p>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

      <section class="py-lg-18 pt-15 pb-16">
        <div class="container container-xxl">
          <div class="text-center mb-13">
            <h3 class="fs-3 mx-auto mb-9" style="max-width: 483px">Notre équipe est fière de ses sacs en papier</h3>
            <p class="mx-auto" style="max-width: 608px">Nos sacs en papier allient qualité, fonctionnalité et respect de l'environnement. Découvrez notre équipe passionnée qui travaille dur pour offrir des produits élégants et durables, tout en minimisant notre impact écologique.</p>
          </div>
          <div class="slick-slider" data-slick-options="{&quot;slidesToShow&quot;: 4,&quot;dots&quot;:false,&quot;arrows&quot;:false,&quot;responsive&quot;:[{&quot;breakpoint&quot;: 1200,&quot;settings&quot;: {&quot;slidesToShow&quot;: 3,&quot;arrows&quot;:false,&quot;dots&quot;:true}},{&quot;breakpoint&quot;: 768,&quot;settings&quot;: {&quot;slidesToShow&quot;: 2,&quot;arrows&quot;:false,&quot;dots&quot;:true}},{&quot;breakpoint&quot;: 576,&quot;settings&quot;: {&quot;slidesToShow&quot;: 1,&quot;arrows&quot;:false,&quot;dots&quot;:true}}]}">
            <div>
              <div class="card border-0 hover-change-image">
                <div class="position-relative overflow-hidden">
                  <img class="card-img img-fluid lazy-image" src="#" data-src="{{ asset((!\App::environment('local') ? 'public/' : '') .'storage/assets/images/others/our-team-01.jpg') }}" width="330" height="437" alt="Équipe de Design de Sacs">
                  <div class="card-img-overlay border-0 d-flex flex-column p-0 justify-content-end align-items-center">
                    <ul class="list-inline text-center bg-body-tertiary w-100 hover-image hover-bottom-to-top m-0 px-7 py-5">
                      <li class="list-inline-item mx-6">
                        <a href="#" class="fs-18px" tabindex="0">
                          <i class="fab fa-twitter"></i>
                        </a>
                      </li>
                      <li class="list-inline-item mx-6">
                        <a href="#" class="fs-18px" tabindex="0">
                          <i class="fab fa-facebook"></i>
                        </a>
                      </li>
                      <li class="list-inline-item mx-6">
                        <a href="#" class="fs-18px" tabindex="0">
                          <i class="fab fa-instagram"></i>
                        </a>
                      </li>
                      <li class="list-inline-item mx-6">
                        <a href="#" class="fs-18px" tabindex="0">
                          <i class="fab fa-youtube"></i>
                        </a>
                      </li>
                    </ul>
                  </div>
                </div>
                <div class="card-body px-0 py-7 text-center">
                  <h4 class>
                    <a href="#" class="text-decoration-none">Équipe Design</a>
                  </h4>
                  <p class="card-text">Responsable de la création et du design de nos sacs en papier.</p>
                </div>
              </div>
            </div>
            <div>
              <div class="card border-0 hover-change-image">
                <div class="position-relative overflow-hidden">
                  <img class="card-img img-fluid lazy-image" src="#" data-src="{{ asset((!\App::environment('local') ? 'public/' : '') .'storage/assets/images/others/our-team-02.jpg') }}" width="330" height="437" alt="Équipe de Production">
                  <div class="card-img-overlay border-0 d-flex flex-column p-0 justify-content-end align-items-center">
                    <ul class="list-inline text-center bg-body-tertiary w-100 hover-image hover-bottom-to-top m-0 px-7 py-5">
                      <li class="list-inline-item mx-6">
                        <a href="#" class="fs-18px" tabindex="0">
                          <i class="fab fa-twitter"></i>
                        </a>
                      </li>
                      <li class="list-inline-item mx-6">
                        <a href="#" class="fs-18px" tabindex="0">
                          <i class="fab fa-facebook"></i>
                        </a>
                      </li>
                      <li class="list-inline-item mx-6">
                        <a href="#" class="fs-18px" tabindex="0">
                          <i class="fab fa-instagram"></i>
                        </a>
                      </li>
                      <li class="list-inline-item mx-6">
                        <a href="#" class="fs-18px" tabindex="0">
                          <i class="fab fa-youtube"></i>
                        </a>
                      </li>
                    </ul>
                  </div>
                </div>
                <div class="card-body px-0 py-7 text-center">
                  <h4 class>
                    <a href="#" class="text-decoration-none">Équipe Production</a>
                  </h4>
                  <p class="card-text">En charge de la fabrication et du contrôle qualité de nos sacs.</p>
                </div>
              </div>
            </div>
            <div>
              <div class="card border-0 hover-change-image">
                <div class="position-relative overflow-hidden">
                  <img class="card-img img-fluid lazy-image" src="#" data-src="{{ asset((!\App::environment('local') ? 'public/' : '') .'storage/assets/images/others/our-team-03.jpg') }}" width="330" height="437" alt="Équipe Marketing">
                  <div class="card-img-overlay border-0 d-flex flex-column p-0 justify-content-end align-items-center">
                    <ul class="list-inline text-center bg-body-tertiary w-100 hover-image hover-bottom-to-top m-0 px-7 py-5">
                      <li class="list-inline-item mx-6">
                        <a href="#" class="fs-18px" tabindex="0">
                          <i class="fab fa-twitter"></i>
                        </a>
                      </li>
                      <li class="list-inline-item mx-6">
                        <a href="#" class="fs-18px" tabindex="0">
                          <i class="fab fa-facebook"></i>
                        </a>
                      </li>
                      <li class="list-inline-item mx-6">
                        <a href="#" class="fs-18px" tabindex="0">
                          <i class="fab fa-instagram"></i>
                        </a>
                      </li>
                      <li class="list-inline-item mx-6">
                        <a href="#" class="fs-18px" tabindex="0">
                          <i class="fab fa-youtube"></i>
                        </a>
                      </li>
                    </ul>
                  </div>
                </div>
                <div class="card-body px-0 py-7 text-center">
                  <h4 class>
                    <a href="#" class="text-decoration-none">Équipe Marketing</a>
                  </h4>
                  <p class="card-text">Chargée de promouvoir nos sacs en papier et d'assurer leur visibilité sur le marché.</p>
                </div>
              </div>
            </div>
            <div>
              <div class="card border-0 hover-change-image">
                <div class="position-relative overflow-hidden">
                  <img class="card-img img-fluid lazy-image" src="#" data-src="{{ asset((!\App::environment('local') ? 'public/' : '') .'storage/assets/images/others/our-team-04.jpg') }}" width="330" height="437" alt="Équipe Service Client">
                  <div class="card-img-overlay border-0 d-flex flex-column p-0 justify-content-end align-items-center">
                    <ul class="list-inline text-center bg-body-tertiary w-100 hover-image hover-bottom-to-top m-0 px-7 py-5">
                      <li class="list-inline-item mx-6">
                        <a href="#" class="fs-18px" tabindex="0">
                          <i class="fab fa-twitter"></i>
                        </a>
                      </li>
                      <li class="list-inline-item mx-6">
                        <a href="#" class="fs-18px" tabindex="0">
                          <i class="fab fa-facebook"></i>
                        </a>
                      </li>
                      <li class="list-inline-item mx-6">
                        <a href="#" class="fs-18px" tabindex="0">
                          <i class="fab fa-instagram"></i>
                        </a>
                      </li>
                      <li class="list-inline-item mx-6">
                        <a href="#" class="fs-18px" tabindex="0">
                          <i class="fab fa-youtube"></i>
                        </a>
                      </li>
                    </ul>
                  </div>
                </div>
                <div class="card-body px-0 py-7 text-center">
                  <h4 class>
                    <a href="#" class="text-decoration-none">Équipe Service Client</a>
                  </h4>
                  <p class="card-text">Assure un service client exceptionnel et répond à toutes vos questions sur nos sacs.</p>
                </div>
              </div>
            </div>
          </div>
        </div>
      </section>      
  </main>
@endsection