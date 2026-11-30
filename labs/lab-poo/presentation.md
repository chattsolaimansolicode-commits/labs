---
marp: true
theme: default
paginate: true
size: 16:9
---

# lab-poo
## Approfondir la POO en PHP

**Étudiant :** [Nom de l'étudiant]

**Encadrant :** [Nom de l'encadrant]

---

# Plan

1. Introduction & stack technique
2. Définitions des notions clés
3. Problème réel
4. Solution et démonstrations
5. Quick Start et Hello World
6. Livrable attendu

---

# Introduction & Stack Technique

Ce lab vise à approfondir les notions de la programmation orientée objet en PHP qui ne sont pas toujours abordées dans les tutoriels classiques.

Les sujets étudiés sont :

- Classe abstraite
- Interface
- Héritage
- Polymorphisme
- Encapsulation
- Méthodes et propriétés statiques

**Stack technique :**
- PHP 8.x
- CLI PHP
- Exemple simple de classes et objets

Le but est de comprendre le rôle de chaque mécanisme et d'en illustrer l'usage dans un exemple concret.

---

# Définitions des notions clés

## Classe abstraite

Une classe abstraite sert de modèle pour d'autres classes.

- Elle peut contenir des méthodes concrètes.
- Elle peut aussi déclarer des méthodes abstraites.
- Les classes enfants doivent les implémenter.

Exemple : `Vehicule` définit un comportement général ; `Voiture` ou `Moto` apportent des détails spécifiques.

## Interface

Une interface décrit un contrat : elle définit des méthodes que les classes doivent implémenter.

- Elle impose une structure commune.
- Elle ne contient pas d’implémentation.
- Une classe peut implémenter plusieurs interfaces.

---

# Définitions des notions clés (suite)

## Héritage

L’héritage permet à une classe d’obtenir les propriétés et méthodes d’une autre classe.

- La classe enfant étend la classe parent.
- On évite ainsi la duplication de code.
- L’enfant peut enrichir ou redéfinir le comportement.

## Polymorphisme

Le polymorphisme permet d’utiliser la même méthode avec des comportements différents selon l’objet.

- La méthode peut être redéfinie dans les classes enfants.
- Le même appel peut produire un résultat adapté à chaque type d’objet.

## Encapsulation

L’encapsulation protège les données de la classe.

- `public` : accessible partout.
- `protected` : accessible dans la classe et ses enfants.
- `private` : accessible uniquement dans la classe.

---

# Définitions des notions clés (fin)

## Méthodes et propriétés statiques

Un élément statique est lié à la classe, pas à une instance.

- `static` permet d’appeler un membre sans créer d’objet.
- Utile pour des constantes de configuration, compteurs ou utilitaires.

Exemple : `Vehicule::$nombreVehicules` ou `Vehicule::compter()`.

---

<!-- _class: light -->

# Exemple pratique

```php
<?php

abstract class Vehicule
{
    protected string $marque;

    public function __construct(string $marque)
    {
        $this->marque = $marque;
    }

    abstract public function demarrer(): string;

    public function afficherMarque(): string
    {
        return $this->marque;
    }
}

interface Loggable
{
    public function enregistrer(): string;
}

class Voiture extends Vehicule implements Loggable
{
    public function demarrer(): string
    {
        return "La voiture démarre.";
    }

    public function enregistrer(): string
    {
        return "Voiture enregistrée dans le système.";
    }
}

class Moto extends Vehicule implements Loggable
{
    public function demarrer(): string
    {
        return "La moto démarre.";
    }

    public function enregistrer(): string
    {
        return "Moto enregistrée dans le système.";
    }
}

$vehicules = [new Voiture("Toyota"), new Moto("Yamaha")];

foreach ($vehicules as $vehicule) {
    echo $vehicule->demarrer() . PHP_EOL;
    echo $vehicule->enregistrer() . PHP_EOL;
}
```

Ce code montre plusieurs notions à la fois : héritage, abstraction, interface, polymorphisme et encapsulation.

---

# Problème réel

**Problème concret :** [À compléter par l’étudiant]

Expliquer la situation réelle ou le besoin métier qui justifie l’utilisation de la POO.

Par exemple, on peut décrire :
- la gestion de plusieurs objets similaires,
- la réduction de la duplication de code,
- la nécessité d’un comportement partagé entre classes,
- la protection des données internes.

**À compléter :** Décrire le contexte réel du projet, l’objectif métier et la raison pour laquelle ces notions sont utiles.

---

# Solution proposée

**Solution proposée :** [À compléter par l’étudiant]

La solution consiste à :

- utiliser une classe abstraite comme base commune,
- imposer une structure via des interfaces,
- réutiliser les comportements avec l’héritage,
- personnaliser le comportement grâce au polymorphisme,
- protéger les données avec l’encapsulation,
- exploiter les méthodes et propriétés statiques lorsque le contexte le nécessite.

Cette approche permet de mieux organiser le code, de le rendre extensible et de faciliter la maintenance.

---

# Quick Start

## Vérification de l’environnement

```bash
cd lab-poo
php -v
```

## Hello World avec PHP

```bash
php -r "echo 'Hello, POO with PHP!', PHP_EOL;"
```

Résultat attendu :

```text
Hello, POO with PHP!
```

## Exemple de validation

Pour tester un exemple PHP simple, on peut exécuter :

```bash
php -r "class Personne { public function saluer() { return 'Bonjour'; } } echo (new Personne())->saluer();"
```

Le résultat attendu est :

```text
Bonjour
```

---

# Livrable attendu

Le livrable doit démontrer clairement les notions suivantes :

- classe abstraite : modèle de base
- interface : contrat à respecter
- héritage : réutilisation de code
- polymorphisme : comportement adapté selon l’objet
- encapsulation : données protégées
- méthodes/propriétés statiques : logique partagée au niveau de la classe

Le code final doit être expliqué et testé en PHP avec des exemples simples et compréhensibles.
