# Héritage

## Objectif

Réutiliser les informations et la méthode communes à un utilisateur dans une classe plus spécialisée représentant un agent immobilier.

## Fichier et exécution

Fichier : `exemple.php`

Depuis le répertoire `lab-poo` :

```powershell
php .\examples.poo\heritage\exemple.php
```

Résultat attendu :

```text
Samira El Amrani (samira@example.test) - Tél. 0600000000
```

## Parcours du code

1. `declare(strict_types=1)` active les vérifications strictes des types dans le fichier.
2. `Utilisateur` est la classe parent. Son constructeur reçoit le nom et l'adresse e-mail, qu'il stocke dans des propriétés `protected`.
3. `afficherIdentite()` assemble ces données et renvoie une chaîne. La méthode est publique : elle peut être appelée depuis l'extérieur de l'objet.
4. `Agent extends Utilisateur` déclare une classe enfant qui hérite des propriétés protégées et de la méthode publique du parent.
5. Le constructeur d'`Agent` reçoit également un téléphone privé. `parent::__construct($nom, $email)` délègue au constructeur parent l'initialisation des données communes.
6. `afficherContactAgent()` réutilise `afficherIdentite()` et ajoute le téléphone de l'agent.
7. Le dernier bloc crée un agent puis affiche le résultat de sa méthode spécialisée.

## Lien avec le projet

Dans une application immobilière, un agent peut partager des informations de base avec d'autres types d'utilisateurs. Cet exemple utilise des données fictives et ne représente pas une fonctionnalité intégrée.

## Limite / exercice

Ajouter une classe `Administrateur` qui étend `Utilisateur` et fournit une méthode d'affichage adaptée à son rôle. Si les classes enfants deviennent trop différentes, réévaluer si l'héritage reste approprié.
