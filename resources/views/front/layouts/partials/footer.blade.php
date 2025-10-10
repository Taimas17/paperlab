<footer class="pt-15 pt-lg-20 pb-16 footer bg-section-4">
  <div class="container container-xxl pt-4">
    <div class="row">
      <div class="col-lg col-md-4 col-12 mb-11 mb-lg-0 fs-14px">
        <h3 class="fs-5 mb-6">Entreprise</h3>
        <p class="pe-xl-18 lh-2">Nos Magasins: Voir
          <a href="#" style="text-decoration: none; font-weight: 500;">
            <span>Ayidjèdo, à 200m du Commissariat</span>
        </a>
        
        
        </p>
        <p class="mb-0 lh-2">
          <strong class="text-body-emphasis">+229 64076939</strong>
          <br><a href="mailto:Paperlabbenin@gmail.com">Paperlabbenin@gmail.com</a></p>
      </div>
      <div class="col-lg col-md-4 col-12 mb-11 mb-lg-0">
        <h3 class="fs-5 mb-6">Liens Utiles</h3>
        <ul class="list-unstyled mb-0 fw-medium">
          <li class="pt-3 mb-4">
            <a href="{{ route('accueil') }}" title="Nouveaux Produits" class="text-body">Nouveaux Produits</a>
          </li>
          <li class="pt-3 mb-4">
            <a href="{{ route('produit') }}" title="Démarrer un Retour" class="text-body">Acheter Maintenant</a>
          </li>
        </ul>
      </div>
      <div class="col-lg col-md-4 col-12 mb-11 mb-lg-0">
        <h3 class="fs-5 mb-6">Informations</h3>
        <ul class="list-unstyled mb-0 fw-medium">
          <li class="pt-3 mb-4">
            <a href="{{ route('contact') }}" title="Contactez-Nous" class="text-body">Contactez-Nous</a>
          </li>
          <li class="pt-3 mb-4">
            <a href="{{ route('about') }}" title="Offres Spéciales" class="text-body">A propos</a>
          </li>
          <li class="pt-3 mb-4">
            <a href="#" title="FAQ Livraison" class="text-body">FAQ Livraison</a>
          </li>
         
        </ul>
      </div>
      <div class="col-lg-5 col-12 mb-11 mb-lg-0">
        <h3 class="mb-4">Des emails intéressants.</h3>
        <p class="lh-2">Entrez votre email ci-dessous pour être le premier à découvrir nos nouvelles collections et lancements de produits.</p>
        <form class="pt-8">
          <div class="input-group position-relative">
            <input type="email" class="form-control bg-body rounded-left" placeholder="Entrez votre adresse e-mail">
            <button type="submit" class="btn btn-dark btn-hover-bg-primary btn-hover-border-primary ms-0">S'abonner</button>
          </div>
        </form>
      </div>
    </div>
    <div class="row align-items-center mt-0 mt-lg-20 pt-lg-4">
      <div class="col-sm-12 col-md-6 col-lg-4 d-flex align-items-center order-2 order-lg-1 fs-6 mt-8 mt-lg-0">
        <p class="mb-0">© Paperlab <?php echo date("Y"); ?></p>
        <ul class="list-inline fs-18px ms-6 mb-0">
          <li class="list-inline-item me-8">
            <a href="#">
              <i class="fab fa-twitter"></i>
            </a>
          </li>
          <li class="list-inline-item me-8">
            <a href="#">
              <i class="fab fa-facebook-f"></i>
            </a>
          </li>
          <li class="list-inline-item me-8">
            <a href="#">
              <i class="fab fa-instagram"></i>
            </a>
          </li>
          <li class="list-inline-item">
            <a href="#">
              <i class="fab fa-youtube"></i>
            </a>
          </li>
        </ul>
      </div>
      <div class="col-sm-12 col-lg-4 text-md-center order-1 order-lg-2">
        <a class="d-inline-block" href="index-2.html">
          <img class="lazy-image img-fluid light-mode-img" src="#" data-src="{{ asset('storage/assets/images/others/logo.png') }}" width="179" height="26" alt="Glowing - Modèles HTML Bootstrap 5">
          <img class="lazy-image dark-mode-img img-fluid" src="#" data-src="{{ asset('storage/assets/images/others/logo-white.png') }}" width="179" height="26" alt="Glowing - Modèles HTML Bootstrap 5">
        </a>
      </div>
      <div class="col-sm-12 col-md-6 col-lg-4 order-3 text-sm-start text-lg-end mt-8 mt-lg-0">
        <img src="#" data-src="{{ asset('storage/assets/images/footer/img_1.png') }}" width="313" height="28" alt="Paypal" class="img-fluid lazy-image">
      </div>
    </div>
  </div>
</footer>
