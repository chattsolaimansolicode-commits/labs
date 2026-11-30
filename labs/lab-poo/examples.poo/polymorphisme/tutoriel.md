# Polymorphisme

## Objectif

Appeler la même méthode sur différents objets et observer une description adaptée au type d'annonce.

## Fichier et exécution

Fichier : `exemple.php`

Depuis le répertoire `lab-poo` :

```powershell
php .\examples.poo\polymorphisme\exemple.php
```

Résultat attendu :

```text
Maison « Maison familiale » : 4 chambres.
Appartement « Studio centre-ville » : étage 3.
```

## Parcours du code

1. `declare(strict_types=1)` active les vérifications strictes des types scalaires du fichier.
2. L'interface `Annonce` déclare une méthode commune `afficherDescription(): string`.
3. `Maison` et `Appartement` implémentent cette interface. Chaque classe possède ses propres données privées et produit une description adaptée.
4. Le tableau `$annonces` contient un objet de chaque classe. Les deux objets peuvent être traités comme des annonces parce qu'ils respectent le même contrat.
5. La boucle `foreach` parcourt chaque objet et appelle `afficherDescription()` sans devoir tester son type. PHP exécute la méthode correspondant à la classe réelle de l'objet.
6. Les deux résultats différents rendent le polymorphisme observable.

## Lien avec le projet

Une liste de résultats immobiliers peut afficher chaque annonce au moyen d'une opération commune, tout en variant les détails selon qu'il s'agit d'une maison ou d'un appartement. Ici, les objets et descriptions sont uniquement pédagogiques.

## Limite / exercice

Ajouter une classe `Terrain` qui implémente `Annonce`, puis l'insérer dans le tableau. La boucle doit continuer à fonctionner sans modification.
