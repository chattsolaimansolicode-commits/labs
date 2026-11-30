# Encapsulation

## Objectif

Protéger l'état d'une annonce et garantir qu'une modification du prix passe par une validation.

## Fichier et exécution

Fichier : `exemple.php`

Depuis le répertoire `lab-poo` :

```powershell
php .\examples.poo\encapsulation\exemple.php
```

Résultat attendu :

```text
Appartement lumineux : 720000 MAD
Erreur : Le prix doit être supérieur à zéro.
```

## Parcours du code

1. `declare(strict_types=1)` active les vérifications strictes des types du fichier.
2. Les propriétés `private $titre` et `private $prix` ne sont pas accessibles directement depuis le code qui utilise l'objet.
3. Le constructeur affecte les valeurs aux propriétés, puis appelle `modifierPrix()` pour soumettre le prix initial à la même règle de validation que les changements ultérieurs.
4. `modifierPrix(float $nouveauPrix): void` accepte un prix numérique et ne renvoie pas de valeur.
5. Si le prix est inférieur ou égal à zéro, `throw new InvalidArgumentException(...)` interrompt l'opération en signalant une entrée invalide. Sinon, le prix privé est mis à jour.
6. `afficherPrix()` expose une représentation lisible du titre et du prix plutôt que la propriété elle-même.
7. Le premier appel affiche le prix valide. Le bloc `try` tente ensuite de fixer un prix invalide; `catch` intercepte l'exception et affiche son message.

## Lien avec le projet

Dans une application immobilière, valider le prix avant de modifier une annonce évite qu'un état invalide soit accepté par l'objet. La démonstration ne valide que le prix et ne remplace pas une validation métier complète.

## Limite / exercice

Ajouter une méthode `modifierTitre()` qui refuse un titre vide. Tester un titre valide et un titre invalide avec une exception appropriée.
