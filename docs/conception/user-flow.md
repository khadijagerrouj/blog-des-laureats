# User Flow — Page d'accueil du Blog des Lauréats

## 1. Acteurs et objectifs

Le Blog des Lauréats a trois types d'utilisateurs :

- **Youssef — Apprenant :** trouver des articles utiles pour apprendre, préparer son stage et ses entretiens techniques.
- **Sara — Lauréate :** accéder à son espace auteur pour écrire et partager ses expériences.
- **Visiteur :** découvrir le blog et lire les articles sans créer de compte.

## 2. Diagramme du parcours utilisateur

Ce diagramme montre le parcours des utilisateurs sur la page d'accueil. Il présente la recherche, les filtres, la lecture des articles et l'accès à l'espace Lauréat.

```mermaid
flowchart TD
    A([Début]) --> B[Ouvrir la page d'accueil /]
    B --> C[Afficher la Navbar et la Hero Section]
    C --> D{Quelle action choisir ?}

    D -->|Espace Lauréat| E[Ouvrir /login]
    E --> F{Connexion réussie ?}
    F -->|Oui| G[Accéder à l'espace auteur]
    F -->|Non| H[Afficher un message d'erreur]
    H --> E

    D -->|Rechercher| I[Saisir un mot-clé]
    D -->|Filtrer| J[Choisir une catégorie]
    D -->|Parcourir| K[Afficher les derniers articles]

    I --> L[Afficher les résultats]
    J --> L
    K --> M[Afficher les cartes d'articles]

    L --> N{Articles trouvés ?}
    N -->|Oui| M
    N -->|Non| O[Afficher : Aucun article trouvé]
    O --> P[Modifier la recherche ou réinitialiser les filtres]
    P --> I

    M --> Q{Que veut consulter l'utilisateur ?}
    Q -->|Lecture rapide| R[Ouvrir la modale de lecture]
    Q -->|Profil auteur| S[Ouvrir la fiche du lauréat]
    Q -->|Autres articles| T[Passer à la page suivante]

    T --> M
    R --> U[Fermer la modale]
    U --> M
    S --> V[Consulter les autres articles du lauréat]
    V --> M
```

## 3. Description des étapes

| Étape | Description |
|---|---|
| **Navbar** | Affiche le logo, les liens de navigation et le bouton « Espace Lauréat » vers `/login`. Sur mobile, un menu simple est affiché. |
| **Hero Section** | Présente le Blog des Lauréats et explique son objectif. |
| **Recherche et filtres** | L'utilisateur peut saisir un mot-clé ou choisir une catégorie pour trouver un article. |
| **Cartes d'articles** | Affichent le titre, l'image, la catégorie, le nom de l'auteur et une petite description. |
| **Lecture rapide** | Une modale affiche un aperçu de l'article. L'utilisateur peut la fermer pour revenir aux articles. |
| **Fiche Lauréat** | Présente les informations de l'auteur et ses autres articles. |
| **Pagination** | Permet de consulter les autres pages d'articles. |
| **Espace Lauréat** | Sara clique sur « Espace Lauréat » pour accéder à la page de connexion `/login`. |

## 4. Cas particuliers et erreurs à prévoir

- **Aucun résultat :** afficher le message « Aucun article ne correspond à votre recherche ». L'utilisateur peut modifier sa recherche ou supprimer les filtres.
- **Erreur de chargement :** afficher un message si les articles ne peuvent pas être chargés. Proposer de réessayer.
- **Connexion incorrecte :** rester sur `/login` et afficher un message d'erreur. Sara peut essayer de nouveau.
- **Mobile :** adapter la Navbar, les filtres et les cartes à la taille de l'écran.
- **Pagination :** garder la recherche et les filtres lors du changement de page.
- **Modale :** permettre de fermer la fenêtre et de revenir à la liste des articles.
- **Fiche Lauréat :** permettre de revenir à la liste des articles après la consultation du profil.

## 5. Résumé

Le User Flow présente les actions possibles sur la page d'accueil du Blog des Lauréats.

Youssef et les visiteurs peuvent chercher, filtrer et lire les articles. Sara peut accéder à son espace auteur pour partager ses expériences.

Ce parcours aide à créer un site simple, clair et facile à utiliser sur ordinateur et mobile.