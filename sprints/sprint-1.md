# Sprint 1 — Lecture d'un article publié

## 1. Informations générales

- **Projet :** Blog des Lauréats
- **Sprint :** Sprint 1
- **Niveau d'encadrement :** Découvrir (Imiter)
- **User Story :** US-01
- **Epic :** Lecture & Recherche
- **Story Points :** 2

## 2. Sprint Goal

Permettre à un lecteur de consulter un article publié complet afin de découvrir l'expérience d'un lauréat.

## 3. User Story

En tant que lecteur, je veux lire un article publié afin de découvrir l'expérience d'un lauréat.

## 4. Critères d'acceptation

- CA-01 : Le lecteur peut ouvrir un article depuis son lien.
- CA-02 : La page affiche le titre, le contenu, l'auteur et la date de publication.
- CA-03 : Seuls les articles avec le statut `publié` sont visibles.
- CA-04 : Un article inexistant ou non publié affiche une erreur 404.
- CA-05 : Le contenu de l'article est affiché correctement.

## 5. Tâches techniques

| Issue | Domaine | Description |
|---|---|---|
| #1 | Conception | Réaliser le diagramme UML et rédiger ADR-01 pour US-01. |
| #2 | Base de données | Vérifier la table articles et ses relations. |
| #3 | Back-end | Créer la route et le contrôleur de lecture des articles publiés. |
| #4 | Front-end | Créer la vue Blade pour afficher un article complet. |
| #5 | Tests | Tester l'accès aux articles publiés et le blocage des articles non publiés. |
| #6 | Clôture | Vérifier la DoD, préparer la Review et la Rétrospective. |

## 6. Messages de commit

- Issue #1 : `docs: add UML and ADR-01 for US-01 Closes #1`
- Issue #2 : `feat: prepare article database for US-01 Closes #2`
- Issue #3 : `feat: add published article controller for US-01 Closes #3`
- Issue #4 : `feat: add article reading view for US-01 Closes #4`
- Issue #5 : `test: add published article tests for US-01 Closes #5`
- Issue #6 : `docs: finalize Sprint 1 for US-01 Closes #6`

## 7. Definition of Done (DoD)

Une tâche est terminée lorsque :

- Le travail respecte les critères d'acceptation.
- Le code respecte les conventions du projet.
- Les tests nécessaires passent.
- Les modifications sont enregistrées et poussées sur GitHub.
- Le commit contient `Closes #X` pour fermer l'Issue correspondante.
- La documentation nécessaire est mise à jour.

## 8. Sprint Review

Présenter la fonctionnalité de lecture d'un article publié au Product Owner et vérifier les critères d'acceptation.

## 9. Rétrospective

Identifier les points positifs, les difficultés rencontrées et les améliorations à apporter au prochain Sprint.