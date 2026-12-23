# Sprint 1 — Lire un article

## 1. Informations générales

- **Projet :** Projet File Rouge Mobile
- **Sprint :** Sprint 1
- **Niveau d'encadrement :** Découvrir (Imiter)
- **User Story :** US-01
- **Epic :** Epic 1
- **Estimation :** 2 points

## 2. Sprint Goal

Permettre à un lecteur de consulter un article publié complet afin de découvrir les conseils et les expériences d'un lauréat.

## 3. User Story US-01

En tant que lecteur, je veux lire un article publié complet afin de découvrir les conseils d’un lauréat.

### Critères d'acceptation

- Le lecteur peut ouvrir un article publié.
- Le titre de l'article est affiché.
- Le contenu complet de l'article est affiché.
- Les informations de l'auteur sont visibles.
- La date de publication est affichée.
- Un article non publié ne doit pas être accessible au lecteur.
- Une page adaptée s'affiche si l'article demandé n'existe pas.

## 4. Découpage en tâches techniques — GitHub Issues

### Issue 1 — Conception UML et ADR-01

**Travail :**
- Réaliser le diagramme de séquence de US-01.
- Identifier les interactions entre le lecteur, l'interface, le contrôleur et la base de données.
- Rédiger ADR-01 pour justifier la décision technique.

**Commit :**
`docs(sprint-1): add UML diagram and ADR-01 Closes #X`

### Issue 2 — Base de données

**Travail :**
- Vérifier la structure de la table articles.
- Vérifier les champs nécessaires : titre, contenu, auteur, date de publication et statut.
- Préparer les données nécessaires pour tester la lecture d'un article.

**Commit :**
`feat(database): prepare article data for reading Closes #X`

### Issue 3 — Back-end

**Travail :**
- Créer ArticleController.
- Récupérer un article à partir de son identifiant.
- Vérifier que l'article est publié.
- Gérer le cas où l'article n'existe pas ou n'est pas publié.

**Commit :**
`feat(backend): implement published article retrieval Closes #X`

### Issue 4 — Front-end

**Travail :**
- Créer la page de lecture d'un article.
- Afficher le titre et le contenu complet.
- Afficher les informations de l'auteur.
- Afficher la date de publication.

**Commit :**
`feat(frontend): create article reading page Closes #X`

### Issue 5 — Tests

**Travail :**
- Tester l'affichage d'un article publié.
- Tester l'affichage du titre et du contenu.
- Tester le cas d'un article inexistant.
- Vérifier qu'un article non publié n'est pas accessible.

**Commit :**
`test(sprint-1): test published article reading Closes #X`

### Issue 6 — Clôture du Sprint

**Travail :**
- Vérifier la Definition of Done.
- Préparer la Sprint Review.
- Rédiger la rétrospective du Sprint 1.
- Vérifier que les Issues sont terminées et fermées.

**Commit :**
`docs(sprint-1): complete sprint review and retrospective Closes #X`

## 5. Definition of Done (DoD)

Le Sprint 1 est terminé lorsque :

- [ ] Le diagramme UML est réalisé.
- [ ] ADR-01 est rédigé.
- [ ] La structure de la base de données est vérifiée.
- [ ] Le Back-end permet de récupérer un article publié.
- [ ] La page Front-end affiche l'article complet.
- [ ] Les tests passent correctement.
- [ ] Les articles non publiés ne sont pas accessibles.
- [ ] Le code est enregistré et poussé sur GitHub.
- [ ] Chaque Issue est fermée par son commit avec `Closes #X`.
- [ ] La Sprint Review est réalisée.
- [ ] La rétrospective est rédigée.

## 6. Engagement du Sprint

L'équipe s'engage à réaliser les six tâches techniques liées à US-01 pendant le Sprint 1.

Le résultat attendu est une fonctionnalité opérationnelle permettant au lecteur de consulter un article publié dans son intégralité.