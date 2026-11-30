---
marp: true
theme: default
paginate: true
lang: fr-FR
title: Gestion du temps — Projet Real Estate Portal
style: |
  section {
    font-family: "Aptos", "Arial", sans-serif;
    color: #17233b;
    background: linear-gradient(135deg, #f7f9fc 0%, #edf3fb 100%);
    padding: 52px 64px;
  }
  h1, h2 { color: #123b68; }
  h1 { font-size: 1.75em; }
  h2 { border-bottom: 3px solid #21a6a1; padding-bottom: 8px; }
  strong { color: #087e79; }
  table { font-size: 0.78em; }
  th { background: #123b68; color: white; }
  td, th { padding: 8px 12px; }
  blockquote { border-left: 5px solid #21a6a1; color: #34445d; }
  .logos img { height: 78px; }
---

<!-- _paginate: false -->
<!-- Note: Bonjour à tous. Aujourd'hui, je vais vous présenter notre travail sur la gestion du temps et son importance dans la réalisation de notre projet Real Estate Portal. -->

<div class="logos" style="display:flex;justify-content:space-between;align-items:center;margin-bottom:32px">
<img src="images/ofppt-logo.png"><img src="images/solicode.png">
</div>

# Gérer son temps pour réussir un projet

### Organiser, prioriser et suivre le travail

**Présenté par** : solaiman chatt

**Encadré par** : ES-SARRAJ FOUAD

*Lab de gestion du temps · Projet Real Estate Portal*

---

<!-- Note: Voici les différentes étapes que nous allons suivre pour comprendre comment organiser et suivre le travail dans notre projet immobilier. -->

## Parcours de la présentation

1. Comprendre la gestion du temps et ses notions clés
2. Découper le projet Real Estate Portal en tâches
3. Estimer les durées et construire un planning
4. Suivre le travail et gérer les imprévus
5. Retenir les bonnes pratiques pour respecter les délais

---

<!-- Note: Notre projet Real Estate Portal consiste à développer une plateforme de gestion immobilière. Une bonne organisation nous permet de réaliser ses fonctionnalités dans les délais. -->

## Pourquoi gérer son temps ?

Le projet **Real Estate Portal** vise à développer une plateforme de gestion immobilière.

- Le projet comprend la gestion des biens immobiliers et des informations associées.
- Il nécessite une interface utilisateur, une base de données et un traitement des données.
- Plusieurs éléments doivent être organisés : les agents, les biens immobiliers et les types de biens.
- Sans planification, les tâches peuvent prendre plus de temps que prévu.

> **But :** développer les fonctionnalités demandées tout en respectant les délais et la qualité du projet.

---

<!-- Note: Avant de commencer, il est important de comprendre les notions essentielles qui nous aident à organiser notre travail. -->

## Les notions essentielles

| Notion | Sens pratique | Exemple pour notre projet |
|---|---|---|
| **Priorité** | Importance d'une tâche | Développer l'ajout d'un bien immobilier |
| **Estimation** | Durée prévue | Prévoir du temps pour créer le formulaire |
| **Planning** | Organisation des tâches | Répartir le développement sur plusieurs séances |
| **Délai** | Date limite | Respecter la date de livraison |
| **Suivi** | Contrôle de l'avancement | Vérifier les fonctionnalités réalisées |
| **Imprévu** | Problème inattendu | Erreur lors de l'enregistrement d'un bien |

---

<!-- Note: Pour faciliter le développement, nous divisons notre projet en petites tâches avec un résultat précis pour chacune. -->

## Découper le travail

| Étape | Livrable vérifiable | Priorité |
|---|---|---|
| 1. Analyser les besoins | Liste des fonctionnalités | Haute |
| 2. Concevoir la base de données | Modèle Agent, PropertyListing et PropertyType | Haute |
| 3. Préparer l'interface | Formulaires et pages immobilières | Haute |
| 4. Développer les fonctionnalités | Ajout et gestion des biens | Haute |
| 5. Connecter la base de données | Enregistrement et récupération des données | Haute |
| 6. Tester et finaliser | Version vérifiée et documentée | Moyenne |

---

<!-- Note: Voici un exemple de répartition du travail sur cinq séances. Les durées sont estimatives et peuvent être adaptées selon l'avancement réel. -->

## Exemple de planning sur cinq séances

| Séance | Travail prévu | Durée estimée | Jalon |
|---|---|---:|---|
| 1 | Analyse des besoins et conception | 2 h | Conception préparée |
| 2 | Création de la base de données | 3 h | Tables créées |
| 3 | Développement de l'interface et des formulaires | 3 h | Formulaire prêt |
| 4 | Développement PHP et connexion MySQL | 3 h | Ajout fonctionnel |
| 5 | Tests, corrections et documentation | 2 h | Version finale vérifiée |

**Total estimé : 13 heures** · Les dates exactes dépendent de l'échéance du projet.

---

<!-- Note: Nous commençons par les fonctionnalités les plus importantes, comme l'ajout d'un bien immobilier, avant de passer aux améliorations secondaires. -->

## Prioriser et estimer

- **Priorité haute :** les fonctionnalités principales, comme l'ajout et l'enregistrement d'un bien immobilier.
- **Priorité moyenne :** améliorer l'affichage et l'expérience utilisateur.
- **Estimation :** diviser les grandes fonctionnalités en petites tâches faciles à réaliser.
- **Ordre conseillé :** analyse → base de données → interface → développement PHP → tests.

> Une fonctionnalité est terminée lorsque son fonctionnement est vérifié.

---

<!-- Note: Après chaque séance, nous pouvons mettre à jour ce tableau pour connaître les tâches terminées et celles qui restent à réaliser. -->

## Suivre l'avancement

Après chaque séance, mettre à jour un tableau simple :

| Tâche | État | Temps prévu | Temps utilisé | Prochaine action |
|---|---|---:|---:|---|
| Analyse des besoins | Terminé | 2 h | 2 h | Vérifier la conception |
| Conception de la base de données | En cours | 3 h | 2 h | Finaliser les relations |
| Ajout d'un bien immobilier | À faire | 3 h | — | Développer le traitement PHP |
| Tests et corrections | À faire | 2 h | — | Vérifier les fonctionnalités |

**États possibles :** à faire · en cours · terminé · bloqué

---

<!-- Note: Comparer le temps prévu et le temps utilisé nous permet de comprendre les retards et d'adapter notre planning. -->

## Temps prévus et temps utilisés

*Exemple de suivi pédagogique : les temps utilisés ci-dessous illustrent un écart possible et ne représentent pas des mesures réelles du projet.*

| Étape | Prévu | Utilisé | Écart | Décision |
|---|---:|---:|---:|---|
| Analyse des besoins | 2 h | 2 h | 0 h | Garder le planning |
| Conception de la base de données | 3 h | 4 h | +1 h | Réorganiser les tâches |
| Création de l'interface | 3 h | 3 h | 0 h | Garder le planning |
| Développement PHP | 3 h | 4 h | +1 h | Prévoir une marge |
| Tests et corrections | 2 h | 2 h | 0 h | Conserver la vérification |

**Écart total : +2 h** · Il faut adapter le planning pour éviter que le retard affecte la livraison finale.

---

<!-- Note: Prenons un exemple concret. Si l'enregistrement d'un bien immobilier ne fonctionne pas, nous devons identifier la cause et organiser une solution. -->

## Réagir à un imprévu

**Situation d'exemple :** lors de l'ajout d'un bien immobilier, les informations ne sont pas correctement enregistrées dans la base de données MySQL.

1. **Identifier** le problème et vérifier les données envoyées par le formulaire.
2. **Analyser** la cause : validation, requête PHP ou connexion à la base de données.
3. **Corriger** le problème et tester à nouveau l'enregistrement.
4. **Ajuster** le planning si la correction nécessite plus de temps.

**À éviter :** ignorer les erreurs, retarder les tests ou commencer plusieurs tâches sans terminer les précédentes.

---

<!-- Note: Pour mieux gérer notre temps, nous devons adopter quelques habitudes simples pendant toutes les étapes du développement. -->

## Les habitudes qui font gagner du temps

- Comprendre les besoins avant de commencer le développement.
- Diviser les fonctionnalités en petites tâches.
- Commencer par les fonctionnalités prioritaires.
- Organiser les tâches et respecter les échéances.
- Tester chaque fonctionnalité après son développement.
- Communiquer avec l'équipe pour éviter les blocages.
- Suivre régulièrement l'avancement du projet.
- Garder du temps pour les corrections et la documentation.

---

<!-- Note: Pour conclure, une bonne gestion du temps nous aide à organiser le développement du Real Estate Portal, à respecter les priorités et à livrer un résultat de qualité. -->

## Conclusion

La gestion du temps permet de mieux organiser le développement du **Real Estate Portal**, de suivre les tâches et de réagir rapidement aux problèmes.

### Planifier · Prioriser · Suivre · Ajuster · Livrer

**Merci pour votre attention.**
