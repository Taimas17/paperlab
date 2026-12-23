<?php

use App\Mail\CommandeNotification;
use App\Models\Commande;
use App\Models\Produit;
use App\Models\User;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Mail;

beforeEach(function () {
    $this->seed();
    Http::preventStrayRequests();
    config([
        'services.kkiapay.public_key' => 'pub', 'services.kkiapay.private_key' => 'priv',
        'services.kkiapay.secret' => 'sec', 'mail.commandes' => 'boutique@example.com',
    ]);
    Mail::fake();
    $this->produit = Produit::first();
    $this->total = $this->produit->prix * 3;
    $this->client = User::factory()->create();
});

function livraison(string $mode): array
{
    return ['prenom' => 'Ada', 'nom' => 'Test', 'adresse' => 'Rue 1', 'ville' => 'Cotonou', 'pays' => 'Bénin', 'phone' => '0100000000', 'mode_paiement' => $mode];
}

function commander($test, string $mode)
{
    $test->actingAs($test->client)->post(route('cart_add', $test->produit->id), ['quantity' => 3])->assertRedirect(route('cart_index'));
    $test->get(route('commande'))->assertOk()->assertSee(number_format($test->total, 0, ',', ' '));

    return $test->post(route('commande.enregistrer'), livraison($mode) + ['amount' => 1]);
}

function kkiapay(string $statut, int $montant): void
{
    Http::fake(['api-sandbox.kkiapay.me/*' => Http::response(['status' => $statut, 'amount' => $montant])]);
}

it('affiche toutes les pages publiques', function () {
    foreach ([route('accueil'), route('produit'), route('about'), route('contact'), route('cart_index'), route('wishlist.index'), route('merci'), route('login'), route('register'),
        route('details', 1), route('vedette.detail', 1), route('detaille', 1)] as $url) {
        expect($this->get($url)->status())->toBe(200, $url);
    }
    foreach ([route('details', 999), route('vedette.detail', 999), route('detaille', 999)] as $url) {
        $this->get($url)->assertNotFound();
    }
});

it('ramène un visiteur à sa commande après connexion, panier intact', function () {
    $this->post(route('cart_add', 1), ['quantity' => 2]);
    $this->get(route('commande'))->assertRedirect(route('login'));
    $this->post('/login', ['email' => $this->client->email, 'password' => 'password'])->assertRedirect(route('commande'));
    $this->get(route('commande'))->assertOk()->assertSee($this->produit->nom);
});

it('aboutit avec paiement à la livraison, jusqu’au tableau de bord', function () {
    commander($this, 'livraison')->assertRedirect(route('merci'));

    $commande = Commande::with('produits')->sole();
    expect($commande->amount)->toBe($this->total)
        ->and($commande->status)->toBe('confirmee')
        ->and($commande->paye_le)->toBeNull()
        ->and($commande->produits->sole()->pivot->qty)->toBe(3);
    Mail::assertSent(CommandeNotification::class, fn ($m) => $m->hasTo('boutique@example.com') && str_contains($m->render(), $this->produit->nom));
    $this->get(route('commande'))->assertRedirect(route('cart_index'));

    $this->actingAs(User::where('is_admin', true)->first());
    $this->get(route('commande.index'))->assertOk()->assertSee('Confirmée');
    $this->put(route('commande.update', $commande), ['status' => 'expediee']);
    $this->get(route('commandes.show', $commande))->assertOk()->assertSee('Paiement à la livraison');
    expect($commande->fresh()->status)->toBe('expediee');
});

it('aboutit avec paiement en ligne vérifié auprès de KKiaPay', function () {
    kkiapay('SUCCESS', $this->total);
    $reponse = commander($this, 'en_ligne');
    $commande = Commande::sole();
    $reponse->assertRedirect(route('commande.paiement', $commande));
    $this->get(route('commande.paiement', $commande))->assertOk();
    expect($commande->status)->toBe('attente_paiement');
    Mail::assertNothingSent();

    $this->get(route('commande.retour', $commande).'?transaction_id=T1')->assertRedirect(route('merci'));
    $this->get(route('commande.retour', $commande).'?transaction_id=T1')->assertRedirect(route('merci'));

    expect($commande->fresh()->status)->toBe('confirmee')->and($commande->fresh()->paye_le)->not->toBeNull();
    Mail::assertSentCount(1);
});

it('refuse un paiement échoué, incomplet ou invérifiable', function (string $statut, int $ecart, bool $cles) {
    if (! $cles) {
        config(['services.kkiapay.private_key' => null]);
    }
    kkiapay($statut, $this->total + $ecart);
    commander($this, 'en_ligne');
    $commande = Commande::sole();

    $this->get(route('commande.retour', $commande).'?transaction_id=T1')->assertRedirect(route('commande.paiement', $commande));

    expect($commande->fresh()->status)->toBe('attente_paiement');
    Mail::assertNothingSent();
})->with([
    'échoué' => ['FAILED', 0, true],
    'montant trop faible' => ['SUCCESS', -1, true],
    'clés absentes' => ['SUCCESS', 0, false],
]);

it('refuse une transaction déjà utilisée', function () {
    kkiapay('SUCCESS', $this->total);
    commander($this, 'en_ligne');
    $this->get(route('commande.retour', Commande::first()).'?transaction_id=T1');
    commander($this, 'en_ligne');
    $seconde = Commande::latest('id')->first();
    $this->get(route('commande.retour', $seconde).'?transaction_id=T1');

    expect($seconde->fresh()->status)->toBe('attente_paiement');
});

it("cache la commande d'un autre client", function () {
    commander($this, 'en_ligne');
    $this->actingAs(User::factory()->create())->get(route('commande.paiement', Commande::sole()))->assertNotFound();
});

it('modifie et retire les articles du panier et des favoris', function () {
    $this->post(route('cart_add', 1), ['quantity' => 2]);
    $this->get(route('addquantity', 1).'?quantity=5')->assertJson(['total' => $this->produit->prix * 5]);
    $this->get(route('removequantity', 1))->assertJson(['total' => $this->produit->prix * 4]);
    $this->delete(route('cart_remove', 1));
    $this->get(route('cart_index'))->assertDontSee($this->produit->nom);

    $this->post(route('wishlist.add'), ['id' => 1, 'quantity' => 1]);
    $this->get(route('wishlist.index'))->assertSee($this->produit->nom);
    $this->delete(route('wishlist.remove', 1));
    $this->get(route('wishlist.index'))->assertDontSee($this->produit->nom);
});
