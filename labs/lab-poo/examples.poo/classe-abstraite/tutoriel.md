# Classe abstraite

## Objectif

Créer un modèle commun pour une annonce immobilière, tout en obligeant chaque type d'annonce à préciser son propre type.

## Fichier et exécution

Fichier : `exemple.php`

Depuis le répertoire `lab-poo` :

```powershell
php .\examples.poo\classe-abstraite\exemple.php
```

Résultat attendu :

```text
Maison : Maison avec jardin - 950000 MAD
```

## Parcours du code

1. `declare(strict_types=1)` active la vérification stricte des types scalaires dans ce fichier.
2. `abstract class Annonce` déclare une classe abstraite. On ne peut pas créer directement une instance de `Annonce`.
3. Le constructeur reçoit le titre et le prix. Les propriétés `protected` sont accessibles dans `Annonce` et ses classes enfants, mais pas directement depuis le code extérieur.
4. `abstract public function typeAnnonce(): string` est une méthode sans corps : toute classe concrète qui étend `Annonce` doit l'implémenter et renvoyer une chaîne.
5. `afficherResume()` est une méthode concrète partagée. Elle appelle `typeAnnonce()` puis assemble les informations pour produire le résumé.
6. `Maison extends Annonce` hérite du constructeur et de `afficherResume()`. Elle fournit sa version de `typeAnnonce()`.
7. `new Maison(...)` crée l'objet, puis l'appel à `afficherResume()` affiche le texte attendu.

## Lien avec le projet

Une classe abstraite peut représenter les données et comportements partagés par différents types d'annonces. Cet exemple est une démonstration autonome : il n'est pas branché à un portail immobilier ni à une base de données.

## Limite / exercice

Ajouter une classe `Appartement` qui étend `Annonce` et renvoie `Appartement` depuis `typeAnnonce()`. Créer ensuite une annonce de chaque type.
