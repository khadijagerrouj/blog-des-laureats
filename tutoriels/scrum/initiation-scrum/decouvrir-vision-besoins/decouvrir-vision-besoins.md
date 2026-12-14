# Fiche technique — Vision Produit et User Stories

## 1. Présentation du projet

**Nom :** Application de gestion de bibliothèque.

**Description :** Une application web simple qui permet d'ajouter et de consulter les livres d'une bibliothèque.

**Objectif :** Faciliter l'organisation et la consultation des livres.

## 2. Vision Produit

Créer une application web qui permet au gestionnaire d'enregistrer facilement les livres et aux utilisateurs de consulter la liste des livres disponibles.

## 3. Personas

**Persona 1 : Sara**
- 22 ans, étudiante.
- Objectif : Consulter les livres disponibles.
- Besoin : Voir le nom du livre et le nom de l'auteur.

**Persona 2 : Youssef**
- 30 ans, gestionnaire de bibliothèque.
- Objectif : Enregistrer les livres.
- Besoin : Saisir le nom du livre et le nom de l'auteur.

## 4. User Stories et critères d'acceptation

### US01 — Ajouter un livre

En tant que gestionnaire, je veux ajouter un livre afin de l'enregistrer dans la bibliothèque.

**Critères d'acceptation :**
- Un champ pour saisir le nom du livre est disponible.
- Un champ pour saisir le nom de l'auteur est disponible.
- Un bouton Ajouter est disponible.
- Le livre est enregistré après l'ajout.

### US02 — Consulter les livres

En tant qu'utilisateur, je veux consulter la liste des livres afin de découvrir les livres enregistrés.

**Critères d'acceptation :**
- La liste des livres est affichée.
- Le nom de chaque livre est visible.
- Le nom de chaque auteur est visible.

## 5. MVP (Produit Minimum Viable)

**Version 1 :**
- Ajouter un livre.
- Saisir le nom du livre.
- Saisir le nom de l'auteur.
- Consulter la liste des livres.

**Version future :**
- Modifier un livre.
- Supprimer un livre.
- Rechercher un livre.
- Ajouter des catégories.
- Gérer les emprunts et les retours.

## 6. Modèle de données

**Livre :**
- id : identifiant du livre.
- nom : nom du livre.
- auteur : nom de l'auteur.

**Relation :**
- Chaque livre possède un nom et un auteur.
- Chaque livre est enregistré dans la bibliothèque.

## 7. Conclusion

Cette analyse permet de comprendre les besoins des utilisateurs et de définir les fonctionnalités principales de l'application.

Elle constitue une première étape avant le développement de l'application de gestion de bibliothèque.