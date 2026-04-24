# Architecture technique

## Vue d'ensemble

L'application suit l'architecture MVC de Symfony avec une separation claire des responsabilites.

## Couches applicatives

### Controllers (couche presentation)

Les controleurs sont organises par domaine fonctionnel :

```
Controller/
├── Api/
│   ├── ApiPostController.php    # Endpoints REST pour les articles
│   └── ApiLoginController.php   # Authentification JWT
├── Course/
│   ├── GeographyController.php  # Quiz geographie
│   └── JapaneseController.php   # Cours de japonais
├── HomeController.php           # Page d'accueil
├── PostController.php           # CRUD articles (web)
├── AdminController.php          # Administration
├── GameController.php           # Terminal interactif
├── ProfileController.php        # Profil utilisateur
├── RegistrationController.php   # Inscription
├── SecurityController.php       # Login / Logout
├── GoogleController.php         # OAuth2 Google
├── UserController.php           # Profils publics
└── ProjectController.php        # Page projet
```

### Services (couche metier)

Les services encapsulent la logique metier, notamment les data providers pour les modules educatifs :

```
Service/
├── Geography/
│   ├── CapitalsDataProvider.php  # Donnees quiz capitales
│   ├── FlagsDataProvider.php     # Donnees quiz drapeaux
│   └── MapDataProvider.php       # Donnees quiz carte
└── Japanese/
    ├── HiraganaDataProvider.php  # Table des hiragana
    ├── KatakanaDataProvider.php  # Table des katakana
    ├── NumbersDataProvider.php   # Nombres japonais
    └── JapaneseCurriculumProvider.php  # Structure du cursus
```

### Entites (couche donnees)

5 entites Doctrine representent le modele de donnees :

- **User** : Compte utilisateur avec support OAuth2 et roles
- **Post** : Article de blog avec slug, priorite et vues
- **Category** : Classification thematique avec couleur
- **Comment** : Commentaire avec workflow de moderation a 3 etats
- **CourseProgress** : Suivi de progression des lecons (contrainte d'unicite user + lesson)

### Repositories

Requetes personnalisees notables :

- `PostRepository::search()` — Recherche full-text insensible a la casse
- `PostRepository::findAllOrderedByPriority()` — Tri par priorite puis date
- `CommentRepository::countPending()` / `countUnread()` — Compteurs pour le dashboard admin
- `CourseProgressRepository::findCompletedSlugs()` — Lecons completees par un utilisateur

## Securite

### Strategie d'authentification multi-provider

```
Requete entrante
    │
    ├── /api/* ──> JWT Authenticator (stateless)
    │
    ├── /connect/google ──> Google OAuth2 Authenticator
    │                         └── Auto-creation de compte si inexistant
    │
    └── /login ──> Form Login Authenticator
                     └── Cookie "Remember Me" (7 jours)
```

### Controle d'acces

| Ressource | Role requis |
|---|---|
| API (sauf login) | `IS_AUTHENTICATED_FULLY` |
| Administration | `ROLE_ADMIN` |
| CRUD articles | `ROLE_ADMIN` |
| Profil, jeux | `ROLE_USER` |
| Blog (lecture) | Public |

## Frontend

### AssetMapper (zero-build)

L'application utilise AssetMapper au lieu de Webpack Encore, ce qui permet :
- Zero configuration de build
- Import maps natifs
- Pas de `node_modules` necessaire en production

### Stimulus Controllers

Chaque fonctionnalite interactive est encapsulee dans un controleur Stimulus :
- `terminal_controller` : Terminal virtuel et jeux
- `theme_controller` : Bascule sombre/clair
- `jukebox_controller` : Lecteur audio
- Controleurs specifiques pour chaque jeu

### Turbo

Turbo est utilise pour :
- Navigation SPA (Turbo Drive)
- Mise a jour partielle du DOM (Turbo Streams) — notamment pour le systeme de likes

## Decisions techniques

| Decision | Justification |
|---|---|
| PostgreSQL | Support JSON natif pour les roles, performances sur les requetes full-text |
| AssetMapper vs Webpack | Simplicite, zero config, supporte par Symfony nativement |
| Stimulus vs React/Vue | Coherent avec la philosophie Symfony, pas de SPA necessaire |
| JWT pour l'API | Standard industriel, stateless, adapte aux clients tiers |
| Slugs auto-generes | URLs SEO-friendly, unicite garantie |
| Turbo Streams pour les likes | UX temps reel sans ecrire de JavaScript custom |
