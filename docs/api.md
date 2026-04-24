# Documentation API REST

## Authentification

L'API utilise des JSON Web Tokens (JWT) pour l'authentification. Chaque requete (sauf `/api/login`) doit inclure un token valide.

### Obtenir un token

```http
POST /api/login
Content-Type: application/json

{
  "email": "user@example.com",
  "password": "mot_de_passe"
}
```

**Reponse (200) :**
```json
{
  "token": "eyJ0eXAiOiJKV1QiLCJhbGciOiJSUzI1NiJ9..."
}
```

### Utiliser le token

Ajouter le header suivant a chaque requete :
```
Authorization: Bearer <token>
```

---

## Endpoints

### Articles

#### Lister les articles

```http
GET /api/posts
Authorization: Bearer <token>
```

**Reponse (200) :**
```json
[
  {
    "id": 1,
    "title": "Mon premier article",
    "slug": "mon-premier-article",
    "content": "Contenu de l'article...",
    "picture": "image.jpg",
    "views": 42,
    "publishedAt": "2025-01-15T10:30:00+00:00",
    "author": {
      "id": 1,
      "firstName": "Gabriel",
      "lastName": "Saint-Louis"
    },
    "category": {
      "id": 1,
      "name": "Technologie",
      "color": "#3498db"
    }
  }
]
```

#### Consulter un article

```http
GET /api/posts/{slug}
Authorization: Bearer <token>
```

**Reponse (200) :**
```json
{
  "id": 1,
  "title": "Mon premier article",
  "slug": "mon-premier-article",
  "content": "Contenu complet...",
  "views": 43,
  "author": { ... },
  "category": { ... },
  "comments": [
    {
      "id": 1,
      "content": "Super article !",
      "createdAt": "2025-01-16T14:00:00+00:00",
      "author": {
        "firstName": "Jean",
        "lastName": "Dupont"
      }
    }
  ]
}
```

#### Creer un article

```http
POST /api/posts
Authorization: Bearer <token>
Content-Type: application/json

{
  "title": "Nouvel article",
  "content": "Contenu de l'article...",
  "category_id": 1
}
```

> Necessite le role `ROLE_ADMIN`.

**Reponse (201) :**
```json
{
  "id": 2,
  "title": "Nouvel article",
  "slug": "nouvel-article",
  "message": "Article cree avec succes"
}
```

---

## Codes d'erreur

| Code | Signification |
|---|---|
| `200` | Succes |
| `201` | Ressource creee |
| `401` | Token manquant ou invalide |
| `403` | Droits insuffisants |
| `404` | Ressource introuvable |
| `422` | Donnees invalides |
