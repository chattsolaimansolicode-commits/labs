# Interface

## Objectif

Définir un contrat qui garantit qu'une classe d'annonce dispose d'une opération de publication.

## Fichier et exécution

Fichier : `exemple.php`

Depuis le répertoire `lab-poo` :

```powershell
php .\examples.poo\interface\exemple.php
```

Résultat attendu :

```text
Annonce publiée : Appartement lumineux
```

## Parcours du code

1. `declare(strict_types=1)` demande des types stricts pour les arguments et retours scalaires de ce fichier.
2. `interface Publiable` déclare un contrat. Sa méthode `publier(): string` indique le nom de l'opération et le type de sa valeur de retour, sans fournir son code.
3. `class AnnonceImmobiliere implements Publiable` s'engage à respecter ce contrat. PHP signale une erreur si la classe n'implémente pas la méthode requise.
4. Le constructeur reçoit le titre et le stocke dans la propriété `private $titre`, accessible seulement depuis la classe.
5. La méthode `publier()` applique le comportement concret et renvoie un texte contenant le titre.
6. Le code instancie la classe, appelle la méthode, puis affiche la chaîne renvoyée.

## Lien avec le projet

Un contrat comme `Publiable` pourrait uniformiser l'action de publication pour plusieurs classes métier. Ici, l'opération est simulée par un message : rien n'est réellement enregistré ou publié.

## Limite / exercice

Créer une seconde classe qui implémente `Publiable` et adapter son message. Vérifier que les deux classes offrent la même méthode, même si leurs implémentations diffèrent.
