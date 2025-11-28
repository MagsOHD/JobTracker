# 📡 API Documentation - JobTracker

Base URL: `http://localhost:8000/api`

## Authentication

### Register
Créer un nouveau compte utilisateur.

**Endpoint:** `POST /register`

**Body:**
```json
{
  "name": "Lucas Demo",
  "email": "lucas@example.com",
  "password": "password123"
}
```

**Response:** `201 Created`
```json
{
  "user": {
    "id": 1,
    "name": "Lucas Demo",
    "email": "lucas@example.com",
    "created_at": "2025-11-28T16:00:00.000000Z",
    "updated_at": "2025-11-28T16:00:00.000000Z"
  },
  "token": "1|abcdefghijklmnopqrstuvwxyz"
}
```

**Errors:**
- `422 Unprocessable Entity` : Validation failed
  ```json
  {
    "message": "The email has already been taken.",
    "errors": {
      "email": ["The email has already been taken."]
    }
  }
  ```

---

### Login
Se connecter avec un compte existant.

**Endpoint:** `POST /login`

**Body:**
```json
{
  "email": "lucas@jobtracker.com",
  "password": "password"
}
```

**Response:** `200 OK`
```json
{
  "user": {
    "id": 1,
    "name": "Lucas Demo",
    "email": "lucas@jobtracker.com"
  },
  "token": "2|abcdefghijklmnopqrstuvwxyz"
}
```

**Errors:**
- `422 Unprocessable Entity` : Invalid credentials
  ```json
  {
    "message": "The provided credentials are incorrect.",
    "errors": {
      "email": ["The provided credentials are incorrect."]
    }
  }
  ```

---

### Logout
Déconnecter l'utilisateur (invalide le token actuel).

**Endpoint:** `POST /logout`

**Headers:**
```
Authorization: Bearer {token}
```

**Response:** `200 OK`
```json
{
  "message": "Logged out successfully"
}
```

---

### Get Current User
Récupérer les informations de l'utilisateur connecté.

**Endpoint:** `GET /me`

**Headers:**
```
Authorization: Bearer {token}
```

**Response:** `200 OK`
```json
{
  "id": 1,
  "name": "Lucas Demo",
  "email": "lucas@jobtracker.com",
  "email_verified_at": null,
  "created_at": "2025-11-28T16:00:00.000000Z",
  "updated_at": "2025-11-28T16:00:00.000000Z"
}
```

---

## Applications

### List Applications
Récupérer toutes les candidatures de l'utilisateur connecté.

**Endpoint:** `GET /applications`

**Headers:**
```
Authorization: Bearer {token}
```

**Response:** `200 OK`
```json
[
  {
    "id": 1,
    "user_id": 1,
    "company_id": 1,
    "job_title": "Ingénieur Full-Stack Senior",
    "description": "Nous recherchons un développeur Full-Stack expérimenté.",
    "job_url": "https://www.welcometothejungle.com/companies/welyb/jobs",
    "required_skills": ["NestJS", "React", "PostgreSQL"],
    "location": "Bordeaux / Remote",
    "contract_type": "CDI",
    "salary": "50K-65K",
    "status": "phone_screen",
    "priority": "high",
    "match_score": 85,
    "source": "Welcome to the Jungle",
    "applied_at": "2025-11-25",
    "notes": "Entreprise prometteuse",
    "created_at": "2025-11-28T16:00:00.000000Z",
    "updated_at": "2025-11-28T16:00:00.000000Z",
    "company": {
      "id": 1,
      "name": "Welyb",
      "logo": "https://via.placeholder.com/150",
      "website": "https://welyb.io",
      "sector": "SaaS B2B",
      "location": "Bordeaux"
    },
    "events": [
      {
        "id": 1,
        "type": "application_created",
        "description": "Candidature créée",
        "created_at": "2025-11-28T16:00:00.000000Z"
      },
      {
        "id": 2,
        "type": "status_changed",
        "description": "Statut changé : Applied → Phone Screen",
        "metadata": {
          "from": "applied",
          "to": "phone_screen"
        },
        "created_at": "2025-11-28T17:00:00.000000Z"
      }
    ],
    "interviews": []
  }
]
```

---

### Get Application
Récupérer les détails d'une candidature spécifique.

**Endpoint:** `GET /applications/{id}`

**Headers:**
```
Authorization: Bearer {token}
```

**Response:** `200 OK`
```json
{
  "id": 1,
  "user_id": 1,
  "company_id": 1,
  "job_title": "Ingénieur Full-Stack Senior",
  "description": "Nous recherchons un développeur Full-Stack expérimenté.",
  "job_url": "https://www.welcometothejungle.com/companies/welyb/jobs",
  "required_skills": ["NestJS", "React", "PostgreSQL", "TypeScript"],
  "location": "Bordeaux / Remote",
  "contract_type": "CDI",
  "salary": "50K-65K",
  "status": "phone_screen",
  "priority": "high",
  "match_score": 85,
  "source": "Welcome to the Jungle",
  "applied_at": "2025-11-25",
  "notes": "Entreprise prometteuse, stack moderne",
  "created_at": "2025-11-28T16:00:00.000000Z",
  "updated_at": "2025-11-28T16:00:00.000000Z",
  "company": { /* ... */ },
  "events": [ /* ... */ ],
  "interviews": [
    {
      "id": 1,
      "application_id": 1,
      "contact_id": 1,
      "type": "phone_screen",
      "scheduled_at": "2025-11-30T15:00:00.000000Z",
      "duration": 30,
      "platform": "Google Meet",
      "meeting_link": "https://meet.google.com/abc-defg-hij",
      "preparation_notes": "Points à mentionner...",
      "feedback": null,
      "completed": false
    }
  ]
}
```

**Errors:**
- `403 Forbidden` : Not authorized to view this application
- `404 Not Found` : Application not found

---

### Create Application
Créer une nouvelle candidature.

**Endpoint:** `POST /applications`

**Headers:**
```
Authorization: Bearer {token}
```

**Body:**
```json
{
  "company_id": 1,
  "job_title": "Lead Developer Laravel",
  "description": "Poste de lead sur notre stack Laravel/React.",
  "job_url": "https://example.com/job",
  "required_skills": ["Laravel", "React", "PostgreSQL"],
  "location": "Remote",
  "contract_type": "CDI",
  "salary": "55K-70K",
  "status": "wishlist",
  "priority": "high",
  "match_score": 90,
  "source": "LinkedIn",
  "applied_at": null,
  "notes": "Full remote !"
}
```

**Required fields:**
- `company_id` (exists in companies table)
- `job_title`

**Optional fields:**
- All others

**Response:** `201 Created`
```json
{
  "id": 4,
  "user_id": 1,
  "company_id": 1,
  "job_title": "Lead Developer Laravel",
  /* ... */
  "events": [
    {
      "id": 10,
      "type": "application_created",
      "description": "Candidature créée",
      "created_at": "2025-11-28T18:00:00.000000Z"
    }
  ]
}
```

**Errors:**
- `422 Unprocessable Entity` : Validation errors
  ```json
  {
    "message": "The company id field is required.",
    "errors": {
      "company_id": ["The company id field is required."]
    }
  }
  ```

---

### Update Application
Modifier une candidature existante.

**Endpoint:** `PUT /applications/{id}` or `PATCH /applications/{id}`

**Headers:**
```
Authorization: Bearer {token}
```

**Body:** (all fields optional)
```json
{
  "status": "technical",
  "notes": "Entretien technique prévu la semaine prochaine"
}
```

**Response:** `200 OK`
```json
{
  "id": 1,
  "user_id": 1,
  /* ... */
  "status": "technical",
  "notes": "Entretien technique prévu la semaine prochaine",
  "events": [
    /* ... */
    {
      "id": 11,
      "type": "status_changed",
      "description": "Statut changé : phone_screen → technical",
      "metadata": {
        "from": "phone_screen",
        "to": "technical"
      },
      "created_at": "2025-11-28T19:00:00.000000Z"
    }
  ]
}
```

**Note:** Si le `status` change, un événement `status_changed` est automatiquement créé.

**Errors:**
- `403 Forbidden` : Not authorized to update this application
- `404 Not Found` : Application not found
- `422 Unprocessable Entity` : Validation errors

---

### Delete Application
Supprimer une candidature.

**Endpoint:** `DELETE /applications/{id}`

**Headers:**
```
Authorization: Bearer {token}
```

**Response:** `200 OK`
```json
{
  "message": "Application deleted successfully"
}
```

**Note:** La suppression est en cascade, tous les événements et entretiens liés sont supprimés automatiquement.

**Errors:**
- `403 Forbidden` : Not authorized to delete this application
- `404 Not Found` : Application not found

---

## Companies

### List Companies
Récupérer toutes les entreprises de l'utilisateur connecté.

**Endpoint:** `GET /companies`

**Headers:**
```
Authorization: Bearer {token}
```

**Response:** `200 OK`
```json
[
  {
    "id": 1,
    "user_id": 1,
    "name": "Welyb",
    "logo": "https://via.placeholder.com/150",
    "website": "https://welyb.io",
    "linkedin": "https://linkedin.com/company/welyb",
    "sector": "SaaS B2B",
    "size": "50-200",
    "location": "Bordeaux",
    "stack": ["NestJS", "React", "PostgreSQL", "Kubernetes", "GCP"],
    "culture": "Startup dynamique avec focus sur le produit",
    "glassdoor_rating": "4.2",
    "created_at": "2025-11-28T16:00:00.000000Z",
    "updated_at": "2025-11-28T16:00:00.000000Z"
  }
]
```

---

### Get Company
Récupérer les détails d'une entreprise spécifique.

**Endpoint:** `GET /companies/{id}`

**Headers:**
```
Authorization: Bearer {token}
```

**Response:** `200 OK`
```json
{
  "id": 1,
  "user_id": 1,
  "name": "Welyb",
  "logo": "https://via.placeholder.com/150",
  "website": "https://welyb.io",
  "linkedin": "https://linkedin.com/company/welyb",
  "sector": "SaaS B2B",
  "size": "50-200",
  "location": "Bordeaux",
  "stack": ["NestJS", "React", "PostgreSQL", "Kubernetes", "GCP"],
  "culture": "Startup dynamique avec focus sur le produit",
  "glassdoor_rating": "4.2",
  "created_at": "2025-11-28T16:00:00.000000Z",
  "updated_at": "2025-11-28T16:00:00.000000Z",
  "applications": [ /* Liste des candidatures pour cette entreprise */ ],
  "contacts": [ /* Liste des contacts pour cette entreprise */ ]
}
```

---

### Create Company
Créer une nouvelle entreprise.

**Endpoint:** `POST /companies`

**Headers:**
```
Authorization: Bearer {token}
```

**Body:**
```json
{
  "name": "Doctolib",
  "logo": "https://logo.clearbit.com/doctolib.fr",
  "website": "https://doctolib.fr",
  "linkedin": "https://linkedin.com/company/doctolib",
  "sector": "HealthTech",
  "size": "1000+",
  "location": "Paris",
  "stack": ["Ruby on Rails", "React", "PostgreSQL"],
  "culture": "Mission de santé publique, scale-up en forte croissance",
  "glassdoor_rating": 4.3
}
```

**Required fields:**
- `name`

**Response:** `201 Created`
```json
{
  "id": 4,
  "user_id": 1,
  "name": "Doctolib",
  /* ... */
}
```

---

### Update Company
Modifier une entreprise existante.

**Endpoint:** `PUT /companies/{id}` or `PATCH /companies/{id}`

**Headers:**
```
Authorization: Bearer {token}
```

**Body:** (all fields optional)
```json
{
  "glassdoor_rating": 4.5,
  "culture": "Culture mise à jour"
}
```

**Response:** `200 OK`

---

### Delete Company
Supprimer une entreprise.

**Endpoint:** `DELETE /companies/{id}`

**Headers:**
```
Authorization: Bearer {token}
```

**Response:** `200 OK`
```json
{
  "message": "Company deleted successfully"
}
```

**Note:** ⚠️ Suppression en cascade : toutes les candidatures, contacts, entretiens et événements liés sont supprimés !

---

## Status Codes

| Code | Meaning |
|------|---------|
| 200 | OK - Requête réussie |
| 201 | Created - Ressource créée |
| 400 | Bad Request - Requête invalide |
| 401 | Unauthorized - Non authentifié |
| 403 | Forbidden - Non autorisé |
| 404 | Not Found - Ressource non trouvée |
| 422 | Unprocessable Entity - Erreur de validation |
| 500 | Internal Server Error - Erreur serveur |

---

## Rate Limiting

Laravel applique par défaut un rate limit de **60 requêtes par minute** par IP.

Si vous dépassez cette limite :
```json
{
  "message": "Too Many Attempts."
}
```

HTTP Status: `429 Too Many Requests`

---

## CORS

Le backend est configuré pour accepter les requêtes depuis :
- `http://localhost:5173` (frontend Vite dev server)
- `http://localhost:3000` (alternative)

Headers autorisés :
- `Authorization`
- `Content-Type`
- `X-Requested-With`

Méthodes autorisées :
- `GET`, `POST`, `PUT`, `PATCH`, `DELETE`, `OPTIONS`

---

## Examples with cURL

### Login
```bash
curl -X POST http://localhost:8000/api/login \
  -H "Content-Type: application/json" \
  -d '{"email":"lucas@jobtracker.com","password":"password"}'
```

### Get Applications
```bash
curl -X GET http://localhost:8000/api/applications \
  -H "Authorization: Bearer YOUR_TOKEN_HERE"
```

### Create Application
```bash
curl -X POST http://localhost:8000/api/applications \
  -H "Authorization: Bearer YOUR_TOKEN_HERE" \
  -H "Content-Type: application/json" \
  -d '{
    "company_id": 1,
    "job_title": "Developer",
    "status": "wishlist"
  }'
```

### Update Application Status
```bash
curl -X PATCH http://localhost:8000/api/applications/1 \
  -H "Authorization: Bearer YOUR_TOKEN_HERE" \
  -H "Content-Type: application/json" \
  -d '{"status":"applied"}'
```

---

## Postman Collection

Une collection Postman complète sera bientôt disponible dans `/docs/postman/` avec tous les endpoints pré-configurés.

---

## Webhook Events (Future)

Dans une version future, des webhooks permettront de recevoir des notifications en temps réel :

- `application.created`
- `application.updated`
- `application.status_changed`
- `interview.scheduled`
- `interview.completed`

Format :
```json
{
  "event": "application.status_changed",
  "data": {
    "application_id": 1,
    "old_status": "applied",
    "new_status": "phone_screen",
    "timestamp": "2025-11-28T19:00:00Z"
  }
}
```
