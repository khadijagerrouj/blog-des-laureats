# ADR-01 : Architecture MVC + Couche Service

- **Statut :** Accepté
- **Date :** 2026-12-23

## 1. Contexte

Dans le Sprint 1 du projet Blog des Lauréats, l'objectif de l'US-01 est de permettre à un lecteur de consulter un article publié dans son intégralité.

Cette fonctionnalité nécessite de récupérer l'article demandé, de vérifier qu'il est publié et de préparer les informations nécessaires à son affichage.

Avec une architecture MVC classique, placer toutes les requêtes et les règles métier directement dans le Contrôleur risque de le rendre trop lourd. Il aurait plusieurs responsabilités : gérer la demande HTTP, accéder aux données, appliquer les règles métier et préparer l'affichage.

Cette organisation rendrait le code plus difficile à lire, à maintenir et à tester.

Deux possibilités ont été examinées : conserver toute la logique dans le Contrôleur ou ajouter une couche Service. L'ajout d'une couche Repository en plus du Service représenterait une abstraction supplémentaire qui n'est pas nécessaire pour le besoin actuel.

## 2. Décision

Pour le Sprint 1, nous adoptons une architecture **MVC + Couche Service**.

La couche Service est ajoutée entre le Contrôleur et le Modèle afin de centraliser les règles métier liées à la consultation des articles.

Le Contrôleur reste mince : il reçoit la demande, appelle le Service et retourne la Vue adaptée, sans contenir directement les traitements métier.

### Schéma de l'architecture

```mermaid
flowchart LR
    USER["Utilisateur / Navigateur"] --> CTRL["Contrôleur"]
    CTRL --> SVC["Couche Service"]
    SVC --> MODEL["Modèle"]
    MODEL --> DB[("Base de données")]
    CTRL --> VIEW["Vue"]
```

### Responsabilité de chaque couche

- **Utilisateur / Navigateur :** déclenche une demande de consultation et reçoit la page affichée.
- **Contrôleur :** reçoit la requête HTTP, appelle le Service et sélectionne la Vue à retourner.
- **Couche Service :** applique les règles métier, récupère uniquement les articles publiés et prépare les informations nécessaires à l'affichage.
- **Modèle :** représente les données des articles et assure les échanges avec la base de données.
- **Base de données :** conserve les articles et les informations nécessaires à leur consultation.
- **Vue :** affiche les informations de l'article sous forme de page HTML.

## 3. Conséquences

### Avantages

- Chaque couche possède une responsabilité claire, ce qui facilite la compréhension de l'application.
- Le Contrôleur reste léger et se concentre sur la coordination des différentes couches.
- La logique métier est centralisée dans le Service.
- Les traitements métier peuvent être testés indépendamment du Contrôleur.
- Le code devient plus facile à maintenir, à réutiliser et à faire évoluer lors des prochains sprints.

### Limites

- Pour une opération très simple, créer un fichier Service supplémentaire peut ajouter une étape et du code qui ne sont pas toujours indispensables.
- Cette organisation nécessite de bien comprendre le rôle de chaque couche pour éviter de mélanger les responsabilités.