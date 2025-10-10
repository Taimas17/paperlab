@extends('front/layouts/master') 
@section('content')
<main id="content" class="wrapper layout-page">
    <section>
      <div class="bg-body-secondary py-5">
        <nav aria-label="breadcrumb">
          <ol class="breadcrumb breadcrumb-site py-0 d-flex justify-content-center">
            <li class="breadcrumb-item">
              <a class="text-decoration-none text-body" href="#">Accueil</a>
            </li>
            <li class="breadcrumb-item active pl-0 d-flex align-items-center" aria-current="page">Contactez-nous</li>
          </ol>
        </nav>
      </div>
      <div class="container pt-13">
        <div class="text-center">
          <div class="text-center">
            <h2 class="fs-36px mb-9">Restez en Contact avec Nous</h2>
            <p class="fs-18px mb-14 w-lg-60 w-xl-50 mx-md-12 mx-lg-auto">Nous sommes ravis de vous offrir nos sacs en papier élégants et écologiques. Pour toute question, suggestion ou demande d'information, n'hésitez pas à nous contacter.</p>
          </div>
        </div>
        <div class="row">
          <div class="col-md-4 mb-12 mb-md-0">
            <div class="d-flex align-items-start">
              <div class="pe-lg-9 pe-8 text-primary">
                <svg class="icon fs-2">
                  <use xlink:href="#icon-box-07">
                  </use>
                </svg>
              </div>
              <div>
                <h3 class="fs-5 mb-6">Adresse</h3>
                <div class="fs-6">
                  <p class="mb-2 pb-4 fs-6">Ayidjèdo –<br>Cotonou, Bénin</p>
                  <p>Non loin du commissariat</p>
                </div>
                <a href="#" class="text-decoration-none border-bottom border-currentColor fw-semibold fs-6">Obtenez les directions</a>
              </div>
            </div>
          </div>
          <div class="col-md-4 mb-12 mb-md-0">
            <div class="d-flex align-items-start">
              <div class="pe-lg-9 pe-8 text-primary">
                <svg class="icon fs-2">
                  <use xlink:href="#icon-box-05">
                  </use>
                </svg>
              </div>
              <div>
                <h3 class="fs-5 mb-6">Contact</h3>
                <div class="fs-6">
                  <p class="mb-3 fs-6">Mobile: <span class="text-body-emphasis">0229 64076939</span></p>
                    <p class="mb-0 fs-6">
                        E-mail: <a href="mailto:Paperlabbenin@gmail.com">Paperlabbenin@gmail.com</a>
                      </p>
                </div>
              </div>
            </div>
          </div>
          <div class="col-md-4 mb-12 mb-md-0">
            <div class="d-flex align-items-start">
              <div class="pe-lg-9 pe-8 text-primary">
                <svg class="icon fs-2">
                  <use xlink:href="#icon-box-06">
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
    </section>
    <section class="pt-9 pt-md-16 pt-lg-18">
      <div class="container">
        <div id="map" class="mapbox-gl map-point-animate map-box-has-effect" style="height:530px" data-mapbox-access-token="pk.eyJ1IjoiZzVvbmxpbmUiLCJhIjoiY2t1bWY4NzBiMWNycDMzbzZwMnI5ZThpaiJ9.ZifefVtp4anluFUbAMxAXg" data-mapbox-options="{&#34;center&#34;:[-106.53671888774004,35.12362056187368],&#34;setLngLat&#34;:[-106.53671888774004,35.12362056187368],&#34;style&#34;:&#34;mapbox://styles/mapbox/light-v10&#34;,&#34;zoom&#34;:5}" data-mapbox-marker="[{&#34;backgroundImage&#34;:&#34;/assets/images/others/marker.png&#34;,&#34;backgroundRepeat&#34;:&#34;no-repeat&#34;,&#34;className&#34;:&#34;marker&#34;,&#34;height&#34;:&#34;70px&#34;,&#34;position&#34;:[-102.53671888774004,38.12362056187368],&#34;width&#34;:&#34;70px&#34;},{&#34;backgroundImage&#34;:&#34;/assets/images/others/marker.png&#34;,&#34;backgroundRepeat&#34;:&#34;no-repeat&#34;,&#34;className&#34;:&#34;marker&#34;,&#34;height&#34;:&#34;70px&#34;,&#34;position&#34;:[-109.03671888774004,33.02362056187368],&#34;width&#34;:&#34;70px&#34;}]">
        </div>
      </div>
    </section>
    <section class="pt-15 pb-16 pt-lg-17 pb-lg-18 mx-auto" style="max-width: 750px">
      <div class="container text-center">
        <h2 class="mb-10 fs-3">Envoyez-nous un Message</h2>
        <form class="contact-form" method="post" action="{{route('contact.store')}}">
          @csrf
          <div class="row mb-8 mb-md-10">
            <!-- Ligne pour le nom -->
            <div class="col-12 mb-8 mb-md-0">
              <input type="text" class="form-control input-focus" name="name" required placeholder="Nom">
            </div>
            <!-- Ligne pour le téléphone -->
            <div class="col-12 mb-8 mb-md-0">
              <input type="number" class="form-control input-focus" name="phone" placeholder="Téléphone">
            </div>
            <!-- Ligne pour l'email -->
            <div class="col-12 mb-8 mb-md-0">
              <input type="email" class="form-control input-focus" name="email" required placeholder="Email">
            </div>
          </div>
          <textarea class="form-control mb-6 input-focus" name="message" required placeholder="Message" rows="7"></textarea>
          <div class="form-check mb-9 text-start">
            <input class="form-check-input rounded-0" type="checkbox" value id="flexCheckDefault">
            <label class="form-check-label" for="flexCheckDefault">Enregistrez mon nom, mon email dans ce navigateur pour la prochaine fois que je commenterai</label>
          </div>
          <button type="submit" class="btn btn-dark btn-hover-bg-primary btn-hover-border-primary px-11">Envoyer</button>
        </form>
      </div>
    </section>
  </main>
@endsection
