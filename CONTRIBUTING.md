# Guide de contribution

Merci de votre interet pour ce projet ! Ce guide decrit les conventions et le workflow a suivre.

## Workflow Git

### Branches

| Branche | Usage |
|---|---|
| `main` | Branche stable, deployable |
| `feat/*` | Nouvelles fonctionnalites |
| `fix/*` | Corrections de bugs |
| `docs/*` | Documentation |

### Conventions de commit

Ce projet suit la specification [Conventional Commits](https://www.conventionalcommits.org/fr/) :

```
<type>(<scope>): <description>

[corps optionnel]
```

**Types autorises :**

| Type | Usage |
|---|---|
| `feat` | Nouvelle fonctionnalite |
| `fix` | Correction de bug |
| `docs` | Documentation uniquement |
| `style` | Formatage (pas de changement fonctionnel) |
| `refactor` | Refactorisation sans changement fonctionnel |
| `test` | Ajout ou modification de tests |
| `chore` | Maintenance (dependances, config, CI) |

**Scopes courants :** `blog`, `auth`, `admin`, `course`, `api`, `terminal`, `ui`

**Exemples :**
```
feat(blog): add full-text search on posts
fix(auth): resolve Google OAuth redirect loop
docs(api): document JWT authentication flow
refactor(course): extract quiz logic into service
```

## Standards de code

### PHP

- PSR-12 pour le style de code
- Typage strict (`declare(strict_types=1)`)
- Injection de dependances par constructeur

### Frontend

- Controleurs Stimulus pour le JavaScript interactif
- Bootstrap 5 pour le CSS (pas de CSS custom sauf necessite)

## Lancer le projet en local

```bash
composer install
cp .env.template .env
# Configurer .env
php bin/console doctrine:database:create
php bin/console doctrine:migrations:migrate --no-interaction
php bin/console doctrine:fixtures:load --no-interaction
symfony serve
```

## Pull Requests

1. Creer une branche depuis `main`
2. Developper et tester localement
3. Ecrire des commits propres et conventionnels
4. Ouvrir une PR avec une description claire
5. Attendre la revue de code
