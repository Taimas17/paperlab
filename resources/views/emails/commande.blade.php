<!DOCTYPE html>
<html>
<head>
    <title>Nouvelle commande</title>
</head>
<body>
    <h1>Vous avez une nouvelle commande!</h1>
    <p>Détails de la commande :</p>
    <ul>
        <li>Prénom : {{ $commande->prenom }}</li>
        <li>Nom : {{ $commande->nom }}</li>
        <li>Adresse : {{ $commande->adresse }}</li>
        <li>Pays : {{ $commande->pays }}</li>
        <li>Ville : {{ $commande->ville }}</li>
        <li>Téléphone : {{ $commande->phone }}</li>
        <li>Montant : {{ number_format($commande->amount, 0, ',', ' ') }} F CFA</li>
        <li>Paiement : {{ $commande->mode_libelle }}</li>
        <li>ID de transaction : {{ $commande->transaction_id }}</li>
    </ul>

    <h2>Produits commandés :</h2>
    <ul>
        @foreach ($commande->produits as $item)
            <li>
                Nom : {{ $item->nom }} <br>
                Quantité : {{ $item->pivot->qty }} <br>
            </li>
        @endforeach
    </ul>
</body>
</html>

