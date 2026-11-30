# Méthodes et propriétés statiques

## Objectif

Compter les instances d'annonces créées avec une propriété et une méthode liées à la classe.

## Fichier et exécution

Fichier : `exemple.php`

Depuis le répertoire `lab-poo` :

```powershell
php .\examples.poo\statique\exemple.php
```

Résultat attendu :

```text
Annonces créées : 2
```

## Parcours du code

1. `declare(strict_types=1)` active les vérifications strictes des types scalaires de ce fichier.
2. `private static int $nombreAnnonces = 0` déclare un compteur partagé par la classe, et non une valeur propre à chaque objet.
3. Le constructeur reçoit le titre de l'annonce et incrémente le compteur avec `self::$nombreAnnonces++`. `self` désigne la classe où la propriété statique est déclarée.
4. `public static function nombreCree(): int` est une méthode statique : elle peut être appelée sans instance et renvoie le compteur.
5. `afficherTitre()` montre en contraste une méthode ordinaire, appelée sur un objet et utilisant son titre.
6. Deux objets sont créés. L'appel `AnnonceImmobiliere::nombreCree()` utilise l'opérateur `::` pour appeler la méthode au niveau de la classe, puis le résultat est affiché.

## Lien avec le projet

Une propriété statique peut servir à partager un état simple entre instances au cours d'une même exécution. Ce compteur est uniquement démonstratif : une application réelle ne doit pas s'en servir comme compteur persistant en base de données.

## Limite / exercice

Ajouter une méthode d'instance qui affiche le titre d'une des annonces. Comparer son appel (`$annonce->afficherTitre()`) à l'appel statique (`AnnonceImmobiliere::nombreCree()`).
