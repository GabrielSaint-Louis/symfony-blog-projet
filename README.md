# Gabriel Blog — Plateforme Educative & Blog

[![PHP](https://img.shields.io/badge/PHP-8.2+-777BB4?logo=php&logoColor=white)](https://www.php.net/)
[![Symfony](https://img.shields.io/badge/Symfony-7.4-000000?logo=symfony&logoColor=white)](https://symfony.com/)
[![Doctrine](https://img.shields.io/badge/Doctrine-ORM%203.x-FC6A31?logo=doctrine&logoColor=white)](https://www.doctrine-project.org/)
[![PostgreSQL](https://img.shields.io/badge/PostgreSQL-16-4169E1?logo=postgresql&logoColor=white)](https://www.postgresql.org/)
[![License](https://img.shields.io/badge/License-MIT-blue.svg)](LICENSE)

> Application web full-stack construite avec Symfony 7.4, combinant un blog complet, des modules d'apprentissage interactifs (geographie, japonais) et des mini-jeux embarques dans un terminal virtuel.

---

## Table des matieres

- [Apercu](#apercu)
- [Fonctionnalites](#fonctionnalites)
- [Architecture](#architecture)
- [Stack technique](#stack-technique)
- [Installation](#installation)
- [Configuration](#configuration)
- [Utilisation](#utilisation)
- [API REST](#api-rest)
- [Structure du projet](#structure-du-projet)
- [Tests](#tests)
- [Contribution](#contribution)
- [Licence](#licence)

---

## Apercu

Cette application est un projet full-stack demonstrant la maitrise de l'ecosysteme Symfony moderne. Elle integre :

- Un **systeme de blog** complet avec authentification multi-provider (formulaire + Google OAuth2)
- Des **modules educatifs** interactifs (geographie, japonais) avec suivi de progression
- Un **terminal virtuel** embarquant des mini-jeux (Snake, 2048, Morpion IA, Roue de la Fortune)
- Une **API REST** securisee par JWT
- Un **panneau d'administration** pour la gestion du contenu et la moderation

---

## Fonctionnalites

### Blog & Gestion de contenu

| Fonctionnalite | Description |
|---|---|
| Articles | CRUD complet, pagination, tri par priorite, compteur de vues |
| Categories | Organisation thematique avec code couleur |
| Recherche | Recherche full-text sur titre, contenu et categories |
| Commentaires | Systeme de discussion avec workflow de moderation (en attente / valide / supprime) |
| Likes | Systeme de favoris avec mise a jour en temps reel (Turbo Streams) |

### Authentification & Securite

| Fonctionnalite | Description |
|---|---|
| Inscription | Formulaire avec upload d'avatar |
| Connexion classique | Email / mot de passe avec cookie "Remember Me" (7 jours) |
| Google OAuth2 | Authentification sociale avec auto-creation de compte |
| JWT | Tokens d'acces pour l'API REST |
| Roles | `ROLE_USER` et `ROLE_ADMIN` avec controle d'acces granulaire |

### Modules educatifs

**Geographie** — Quiz interactifs :
- Capitales du monde (association pays/capitale)
- Drapeaux (identification visuelle)
- Carte interactive (localisation geographique)

**Japonais** — Apprentissage progressif :
- Hiragana & Katakana (flashcards interactives)
- Nombres japonais
- Zone de dessin (reconnaissance de caracteres via Canvas)
- Suivi de progression par lecon (entite `CourseProgress`)

### Terminal & Mini-jeux

Un terminal interactif simulant un environnement shell, accessible via la navigation ou la touche `²` :

- **Systeme de fichiers virtuel** : `ls`, `cd`, `cat`, `help`, `clear`
- **Snake** : Jeu classique du serpent
- **Morpion** : IA imbattable (algorithme Minimax)
- **2048** : Puzzle mathematique
- **Roue de la Fortune** : Mini-jeu bonus (commande secrete)

### Administration

- Tableau de bord avec statistiques (articles, utilisateurs, commentaires, categories)
- Gestion des utilisateurs et attribution de roles
- CRUD categories avec color picker
- Moderation des commentaires (approbation / rejet)

### Extras

- **Jukebox** : Lecteur audio persistant avec visualiseur et playlist
- **Theme sombre / clair** : Bascule avec persistence `localStorage`
- **Navigation SPA** : Turbo pour des transitions fluides sans rechargement
- **Effets 3D** : Three.js sur la page de connexion

---

## Architecture

```
┌─────────────────────────────────────────────────────┐
│                    Client (Browser)                  │
│  Bootstrap 5.3 · Stimulus · Turbo · Three.js        │
└──────────────────────┬──────────────────────────────┘
                       │
        ┌──────────────┴──────────────┐
        │                             │
   HTML (Twig)                   API REST
   Form Login                    JWT Bearer
   Google OAuth2                     │
        │                             │
┌───────┴─────────────────────────────┴───────────────┐
│                  Symfony 7.4                          │
│                                                      │
│  Controllers ──> Services ──> Repositories ──> ORM   │
│                                                      │
│  Security: Authenticators (Form, Google, JWT)         │
│  Events: LogoutSubscriber                            │
└──────────────────────┬──────────────────────────────┘
                       │
              ┌────────┴────────┐
              │   PostgreSQL    │
              │   Doctrine ORM  │
              └─────────────────┘
```

### Modele de donnees

```
User (app_user)
 ├── 1:N  Post
 ├── 1:N  Comment
 ├── 1:N  CourseProgress
 └── N:M  likedPosts ──> Post

Post
 ├── N:1  User (author)
 ├── N:1  Category
 ├── 1:N  Comment
 └── N:M  likedBy ──> User

Category
 └── 1:N  Post

Comment
 ├── N:1  User (author)
 └── N:1  Post

CourseProgress
 └── N:1  User
```

---

## Stack technique

### Backend

| Technologie | Usage |
|---|---|
| **Symfony 7.4** | Framework principal |
| **Doctrine ORM 3.x** | Mapping objet-relationnel |
| **PostgreSQL** | Base de donnees relationnelle |
| **Lexik JWT** | Authentification API stateless |
| **KnpUniversity OAuth2** | Integration Google OAuth2 |
| **KnpPaginator** | Pagination des listes |
| **League CommonMark** | Rendu Markdown dynamique |
| **FOS CKEditor** | Editeur WYSIWYG pour les articles |

### Frontend

| Technologie | Usage |
|---|---|
| **Bootstrap 5.3** | Framework CSS + icones |
| **Stimulus** | Controleurs JavaScript modulaires |
| **Turbo** | Navigation SPA sans framework JS |
| **Three.js** | Effets 3D (page de connexion) |
| **Canvas Confetti** | Effets visuels de gamification |
| **AssetMapper** | Bundling moderne (zero config) |

---

## Installation

### Prerequis

- PHP 8.2+
- Composer
- PostgreSQL 14+
- Symfony CLI (recommande)

### Etapes

```bash
# 1. Cloner le depot
git clone https://github.com/MrMblock/projet-symfony.git
cd projet-symfony

# 2. Installer les dependances PHP
composer install

# 3. Copier et configurer l'environnement
cp .env.template .env
# Editer .env avec vos identifiants (voir section Configuration)

# 4. Creer la base de donnees
php bin/console doctrine:database:create
php bin/console doctrine:migrations:migrate --no-interaction

# 5. Charger les donnees de demonstration
php bin/console doctrine:fixtures:load --no-interaction

# 6. Generer les cles JWT
php bin/console lexik:jwt:generate-keypair

# 7. Lancer le serveur
symfony serve
```

L'application est accessible sur `https://127.0.0.1:8000`.

### Docker (alternative)

Un fichier `compose.yaml` est fourni pour lancer PostgreSQL :

```bash
docker compose up -d
```

---

## Configuration

Copier `.env.template` en `.env` et renseigner les variables suivantes :

| Variable | Description | Exemple |
|---|---|---|
| `DATABASE_URL` | Connexion PostgreSQL | `postgresql://user:pass@127.0.0.1:5432/blog` |
| `APP_SECRET` | Cle secrete Symfony | Generer avec `symfony console secrets:generate-keys` |
| `GOOGLE_CLIENT_ID` | ID client OAuth2 Google | Depuis la [Google Cloud Console](https://console.cloud.google.com/) |
| `GOOGLE_CLIENT_SECRET` | Secret client OAuth2 | Idem |
| `JWT_PASSPHRASE` | Passphrase des cles JWT | Chaine aleatoire |

### Creer un compte administrateur

Apres avoir cree un compte via l'interface, modifier son role en base de donnees :

```sql
UPDATE app_user SET roles = '["ROLE_ADMIN"]' WHERE email = 'votre@email.com';
```

---

## Utilisation

### Navigation principale

| Route | Acces | Description |
|---|---|---|
| `/` | Public | Page d'accueil avec articles recents |
| `/post` | Public | Liste paginee des articles |
| `/post/{slug}` | Public | Detail d'un article + commentaires |
| `/courses` | Public | Hub des modules educatifs |
| `/game/terminal` | Connecte | Terminal interactif et jeux |
| `/admin` | Admin | Tableau de bord d'administration |
| `/profile` | Connecte | Profil utilisateur |

### Raccourcis

- `²` : Ouvrir le terminal virtuel depuis n'importe quelle page
- Theme : Bouton de bascule sombre/clair dans la navbar

---

## API REST

L'API est securisee par JWT. Documentation des endpoints :

### Authentification

```bash
# Obtenir un token
curl -X POST https://127.0.0.1:8000/api/login \
  -H "Content-Type: application/json" \
  -d '{"email": "user@example.com", "password": "secret"}'
```

### Endpoints

| Methode | Route | Auth | Description |
|---|---|---|---|
| `POST` | `/api/login` | Non | Obtenir un token JWT |
| `GET` | `/api/posts` | Oui | Liste des articles (pagines) |
| `GET` | `/api/posts/{slug}` | Oui | Detail d'un article |
| `POST` | `/api/posts` | Admin | Creer un article |

Toutes les requetes authentifiees necessitent le header :
```
Authorization: Bearer <token>
```

---

## Structure du projet

```
projet-symfony/
├── assets/                    # Frontend (JS, CSS, Stimulus controllers)
│   ├── controllers/           # Controleurs Stimulus (terminal, jeux, jukebox)
│   ├── jukebox/               # Lecteur audio et visualiseur
│   └── styles/                # Feuilles de style
├── config/                    # Configuration Symfony
│   ├── packages/              # Bundles (doctrine, security, jwt...)
│   └── routes/                # Routing
├── docs/                      # Documentation technique
│   ├── architecture.md        # Architecture et decisions techniques
│   └── api.md                 # Documentation API detaillee
├── migrations/                # Migrations Doctrine
├── public/                    # Document root
│   ├── uploads/               # Fichiers uploades (avatars, images)
│   └── images/                # Assets statiques
├── src/
│   ├── Controller/            # 15 controleurs (dont API et Cours)
│   ├── Entity/                # 5 entites Doctrine
│   ├── Repository/            # Repositories avec requetes custom
│   ├── Form/                  # 5 types de formulaires
│   ├── Service/               # Services metier (quiz, cours)
│   │   ├── Geography/         # Data providers geographie
│   │   └── Japanese/          # Data providers japonais
│   ├── Security/              # Authenticators (Form, Google)
│   ├── EventSubscriber/       # Event listeners
│   ├── DataFixtures/          # Donnees de demonstration
│   └── Twig/                  # Extensions Twig custom
├── templates/                 # 35 templates Twig
│   ├── admin/                 # Panneau d'administration
│   ├── course/                # Modules educatifs
│   ├── game/                  # Terminal et jeux
│   ├── post/                  # Blog
│   └── security/              # Authentification
├── .env.template              # Template de configuration
├── compose.yaml               # Docker Compose (PostgreSQL)
├── composer.json              # Dependances PHP
└── importmap.php              # Import map (AssetMapper)
```

---

## Tests

```bash
# Lancer la suite de tests
php bin/phpunit

# Avec couverture de code
php bin/phpunit --coverage-html var/coverage
```

---

## Contribution

Les contributions sont les bienvenues ! Consultez le guide [CONTRIBUTING.md](CONTRIBUTING.md) pour les conventions du projet.

---

## Licence

Ce projet est distribue sous licence MIT. Voir le fichier [LICENSE](LICENSE) pour plus de details.

---

<p align="center">
  Developpe avec Symfony 7.4 — Gabriel Saint-Louis
</p>
