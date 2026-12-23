<?php

namespace App\Http\Controllers\Shop;

use App\Http\Controllers\Controller;
use App\Mail\CommandeNotification;
use App\Models\Commande;
use App\Models\Produit;
use App\Services\Kkiapay;
use Cart;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Validation\Rule;

class CheckoutController extends Controller
{
    public function create()
    {
        $lignes = $this->lignes();

        if ($lignes->isEmpty()) {
            return redirect()->route('cart_index');
        }

        return view('front.pages.commande', ['lignes' => $lignes, 'total' => $lignes->sum('total')]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'prenom' => 'required|string|max:255',
            'nom' => 'required|string|max:255',
            'adresse' => 'required|string|max:255',
            'pays' => 'required|string|max:255',
            'ville' => 'required|string|max:255',
            'phone' => 'required|string|max:20',
            'mode_paiement' => ['required', Rule::in(array_keys(Commande::MODES))],
        ]);

        $lignes = $this->lignes();

        if ($lignes->isEmpty()) {
            return redirect()->route('cart_index');
        }

        $enLigne = $data['mode_paiement'] === Commande::EN_LIGNE;

        $commande = DB::transaction(function () use ($request, $data, $lignes, $enLigne) {
            $commande = new Commande($data);
            $commande->forceFill([
                'amount' => $lignes->sum('total'),
                'mode_paiement' => $data['mode_paiement'],
                'status' => $enLigne ? 'attente_paiement' : 'confirmee',
                'user_id' => $request->user()->id,
                'user_name' => $request->user()->name,
                'user_email' => $request->user()->email,
            ])->save();

            $commande->produits()->attach($lignes->mapWithKeys(fn ($l) => [
                $l['produit']->id => ['qty' => $l['quantite'], 'price' => $l['produit']->prix],
            ])->all());

            return $commande;
        });

        if ($enLigne) {
            return redirect()->route('commande.paiement', $commande);
        }

        return $this->terminer($commande);
    }

    public function paiement(Request $request, Commande $commande)
    {
        $this->verifierProprietaire($request, $commande);

        if ($commande->status !== 'attente_paiement') {
            return redirect()->route('merci');
        }

        return view('front.pages.paiement', compact('commande'));
    }

    /**
     * Retour de KKiaPay. L'identifiant reçu ne prouve rien : on interroge KKiaPay.
     */
    public function retour(Request $request, Commande $commande, Kkiapay $kkiapay)
    {
        $this->verifierProprietaire($request, $commande);

        if ($commande->status !== 'attente_paiement') {
            return redirect()->route('merci');
        }

        $transaction = $request->validate(['transaction_id' => 'required|string|max:255'])['transaction_id'];

        $dejaUtilisee = Commande::where('transaction_id', $transaction)->exists();

        if ($dejaUtilisee || ! $kkiapay->estPayee($transaction, $commande->amount)) {
            return redirect()->route('commande.paiement', $commande)
                ->with('danger', "Nous n'avons pas pu confirmer ce paiement. Si vous avez été débité, contactez-nous avec la référence {$transaction}.");
        }

        // Une seule confirmation, même si le retour est appelé deux fois en même temps
        $confirmee = Commande::whereKey($commande->id)->where('status', 'attente_paiement')->update([
            'status' => 'confirmee',
            'transaction_id' => $transaction,
            'paye_le' => now(),
        ]);

        return $confirmee ? $this->terminer($commande->refresh()) : redirect()->route('merci');
    }

    private function terminer(Commande $commande)
    {
        Cart::clear();

        if ($destinataire = config('mail.commandes')) {
            // La commande est enregistrée : une panne d'e-mail ne doit pas la faire échouer
            rescue(fn () => Mail::to($destinataire)->send(new CommandeNotification($commande)));
        }

        return redirect()->route('merci');
    }

    private function verifierProprietaire(Request $request, Commande $commande): void
    {
        abort_unless((int) $commande->user_id === $request->user()->id, 404);
    }

    /**
     * Contenu du panier aux prix actuels de la base, jamais à ceux de la session.
     */
    private function lignes(): Collection
    {
        $panier = Cart::getContent();

        return Produit::findMany($panier->pluck('id'))->map(fn ($produit) => [
            'produit' => $produit,
            'quantite' => (int) $panier->get($produit->id)->quantity,
            'total' => $produit->prix * (int) $panier->get($produit->id)->quantity,
        ])->toBase();
    }
}
