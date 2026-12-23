<?php

it('redirige la racine vers l\'accueil', function () {
    $this->get('/')->assertRedirect(route('accueil'));
});

it('affiche l\'accueil', function () {
    $this->get(route('accueil'))->assertOk();
});
