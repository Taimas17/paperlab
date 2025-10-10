<!DOCTYPE html>
<html>
<head>
    <title>Commande Notification</title>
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
        <li>Montant : {{ $commande->amount }}</li>
        <li>ID de transaction : {{ $commande->transaction_id }}</li>
    </ul>

    <h2>Produits commandés :</h2>
    <ul>
        @foreach ($items as $item)
            <li>
                Nom : {{ $item->nom }} <br>
                Quantité : {{ $item->qty }} <br>
            </li>
        @endforeach
    </ul>
</body>
</html>

