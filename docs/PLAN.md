# PaperLab : plan de conception

## Règles

1. **On ne travaille pas en production.** Le workflow `deploy.yml` déploie à chaque push sur `master` ou `main`. Rien n'est donc fusionné avant l'étape 8.
2. **Les étapes se suivent dans l'ordre.** On n'ouvre pas une étape tant que la précédente n'est pas validée.
3. **Une idée nouvelle va dans « Idées pour plus tard »**, pas dans l'étape en cours.
4. **Paiement en mode test (sandbox)** et e-mails non envoyés jusqu'à l'étape 8.

5. **Refonte de zéro :** aucun reste des anciens thèmes. Rien qui ressemble à un site généré par IA : pas de dégradés, pas d'icônes décoratives, des micro-animations utiles.
6. **L'identité PaperLab ne change pas :** logo et couleurs d'origine (voir `DIRECTION.md`).

## Suivi

| Étape | Contenu | État |
|---|---|---|
| 1 | Base de travail saine | Terminé |
| 2 | Sécurité | Terminé |
| 3 | Parcours d'achat réparé | Terminé |
| 4 | Direction visuelle | Terminé (accueil validé le 23/12/2026) |
| 5 | Maquettes | En cours : pages à valider |
| 6 | Intégration | À faire |
| 7 | Recette | À faire |
| 8 | Mise en ligne | À faire |

## Étape 1 : Base de travail saine

- [x] Isoler la base de test : lancer les tests vidait la base de travail (`phpunit.xml`).
- [x] Remettre les tests au vert (9 échecs sur 25 au départ).
- [x] Comparer puis supprimer la copie `paperLab/` et `routes/txt.php`.
- [x] ~~Récupérer les fichiers du thème.~~ Abandonné : refonte de zéro, sans l'ancien thème (23/12/2026).
- [x] Remplacer le README par les instructions d'installation du projet.

**Terminé quand :** le projet s'installe depuis zéro, démarre et tous les tests passent.

## Étape 2 : Sécurité

- [x] Ajouter un rôle administrateur et protéger toutes les routes `dashbord/*`.
- [x] Passer en POST ou DELETE les actions faites en GET : suppressions, déconnexion, création de commande.
- [x] Contrôler les fichiers envoyés (noms d'origine conservés, donc écrasement possible).

**Terminé quand :** des tests prouvent qu'un visiteur et un client n'accèdent à aucune page d'administration.

## Étape 3 : Parcours d'achat réparé

- [x] Corriger les erreurs 500 : page catégorie, `/recap` et `/livrecap` pour un visiteur.
- [x] Calculer le montant côté serveur et vérifier le paiement KKiaPay avant d'enregistrer la commande.
- [x] Unifier les deux parcours (paiement en ligne, paiement à la livraison).
- [x] Fixer la monnaie : prix de démonstration à décimales, colonne `price` des commandes en entier.
- [x] Remplacer l'adresse fixe `user@gmail.com` qui reçoit les notifications de commande.

**Terminé quand :** une commande de test aboutit dans chacun des deux modes, du catalogue au tableau de bord.

## Étape 4 : Direction visuelle

- [ ] Réunir logo, couleurs, photos et textes. Couleurs et textes repris du site ; **logo et photos en bonne qualité toujours attendus**, nécessaires à l'étape 6.
- [x] Définir palette, typographies, boutons, cartes produit et ton.
- [x] Arrêter la liste des pages et la navigation.

**Terminé quand :** la direction visuelle est validée.

## Étape 5 : Maquettes

- [x] Accueil, en mobile et en ordinateur : [`maquettes/accueil.html`](maquettes/accueil.html), validé.

Dessinés dans [`maquettes/pages.html`](maquettes/pages.html), à valider :

- [ ] Catalogue et fiche produit.
- [ ] Panier, commande et confirmation.
- [ ] À propos, contact, connexion et inscription.
- [ ] Paiement, mot de passe oublié, compte et page introuvable.

À décider avant l'étape 6 : garder ou non la liste de souhaits (absente des maquettes), et la TVA (les prix sont affichés HT, le site encaisse ce même montant).

**Terminé quand :** chaque maquette est validée. Aucune intégration avant.

## Étape 6 : Intégration

- [ ] Gabarit commun, en-tête et pied de page.
- [ ] Pages, dans l'ordre des maquettes.
- [ ] Vedettes : les relier à de vrais produits (aujourd'hui, ce sont des fiches à part qu'on ne peut pas acheter).
- [ ] Retrait des restes de l'ancien thème, dont `routes/txt*`, et des restes d'un autre projet (« Restaurant Chez Chiro » en accueil).
- [ ] Tableau de bord : harmonisation légère.

**Terminé quand :** les pages correspondent aux maquettes et les tests passent.

## Étape 7 : Recette

- [ ] Parcours complet sur mobile et ordinateur.
- [ ] Accessibilité, vitesse, référencement de base.
- [ ] Vrais produits, prix et textes relus.

**Terminé quand :** la recette est validée, sans défaut bloquant.

## Étape 8 : Mise en ligne

Uniquement sur accord explicite.

- [ ] Sauvegarder la base et les fichiers en ligne.
- [ ] Tester un paiement complet avec les vraies clés de test KKiaPay (jusqu'ici, réponses simulées).
- [ ] Passer KKiaPay et les e-mails en réel, lancer les migrations, promouvoir un administrateur.
- [ ] Fusionner, déployer, puis contrôler une commande réelle.

## Idées pour plus tard

- Liste « Mes commandes » dans le compte client (n'existe pas aujourd'hui).
- Minimum de 100 pièces à faire respecter par le serveur, pas seulement par l'écran : à faire à l'étape 6.
- Enregistrer avec la commande le sac composé et le fichier du logo (la maquette les montre, le site ne sait pas encore les recevoir). À arbitrer avant l'étape 6.
