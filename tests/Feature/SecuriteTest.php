<?php

use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Storage;

function admin(): User
{
    return tap(User::factory()->create(), fn ($u) => $u->forceFill(['is_admin' => true])->save());
}

/** Toutes les routes d'administration, avec un identifiant factice. */
function routesAdmin(): array
{
    return collect(Route::getRoutes()->getRoutes())
        ->filter(fn ($r) => str_starts_with($r->uri(), 'dashbord'))
        ->map(fn ($r) => [$r->methods()[0], '/'.preg_replace('/\{[^}]+\}/', '1', $r->uri())])
        ->values()->all();
}

it("ferme toute l'administration aux visiteurs et aux clients", function () {
    $routes = routesAdmin();
    expect(count($routes))->toBeGreaterThan(30);

    foreach ($routes as [$methode, $uri]) {
        $this->call($methode, $uri)->assertRedirect(route('login'));
    }

    $this->actingAs(User::factory()->create());
    foreach ($routes as [$methode, $uri]) {
        expect($this->call($methode, $uri)->status())->toBe(403, "$methode $uri");
    }
});

it("ouvre l'administration aux administrateurs", function () {
    $this->seed();
    $this->actingAs(User::where('is_admin', true)->first());

    foreach (['home', 'admins', 'admins.create', 'categorie.index', 'categorie.create', 'promotion.index', 'promotion.create', 'produit.index', 'produit.create', 'vedette.index', 'vedette.create', 'commande.index', 'client.index'] as $nom) {
        expect($this->get(route($nom))->status())->toBe(200, $nom);
    }
    foreach (['categorie.edit', 'produit.edit', 'vedette.edit'] as $nom) {
        expect($this->get(route($nom, 1))->status())->toBe(200, $nom);
    }
});

it("n'accepte pas is_admin à l'inscription", function () {
    $this->post('/register', ['name' => 'X', 'email' => 'x@example.com', 'password' => 'password', 'password_confirmation' => 'password', 'is_admin' => 1]);

    expect(User::where('email', 'x@example.com')->first()->is_admin)->toBeFalse();
});

it('invite un nouvel administrateur par lien', function () {
    Notification::fake();
    $this->actingAs(admin())->post(route('admins.store'), ['name' => 'Ada', 'email' => 'ada@example.com'])->assertRedirect(route('admins'));

    $ada = User::where('email', 'ada@example.com')->first();
    expect($ada->is_admin)->toBeTrue();
    Notification::assertSentTo($ada, Illuminate\Auth\Notifications\ResetPassword::class);
});

it('empêche un administrateur de se supprimer lui-même', function () {
    $admin = admin();
    $this->actingAs($admin)->delete(route('admins.destroy', $admin));

    expect($admin->fresh())->not->toBeNull();
});

it('refuse la déconnexion par simple lien', function () {
    $this->actingAs(User::factory()->create())->get('/logout')->assertStatus(405);
    $this->assertAuthenticated();
});

it("n'écrase pas une image existante du même nom", function () {
    Storage::fake('public');
    Storage::disk('public')->put('assets/images/sac.jpg', 'original');
    $this->seed();

    $this->actingAs(admin())->post(route('produit.store'), [
        'nom' => 'Sac', 'description' => 'Test', 'prix' => 200, 'categorie_id' => 1,
        'images' => [UploadedFile::fake()->create('sac.jpg', 10, 'image/jpeg')],
    ])->assertSessionHasNoErrors()->assertRedirect(route('produit.index'));

    expect(Storage::disk('public')->get('assets/images/sac.jpg'))->toBe('original');
});

it('bloque les tentatives de connexion répétées', function () {
    $user = User::factory()->create();
    foreach (range(1, 6) as $_) {
        $this->post('/login', ['email' => $user->email, 'password' => 'faux']);
    }
    $this->post('/login', ['email' => $user->email, 'password' => 'password']);
    $this->assertGuest();
});
