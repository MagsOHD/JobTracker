# 🏗️ Architecture JobTracker

## Vue d'ensemble

JobTracker est une application full-stack construite avec :
- **Backend** : Laravel 11 + PostgreSQL + Redis
- **Frontend** : React 18 + TypeScript + TailwindCSS
- **Infrastructure** : Docker + Docker Compose

## Architecture technique

```
┌─────────────┐         ┌──────────────┐         ┌─────────────┐
│             │         │              │         │             │
│   React     │────────▶│   Laravel    │────────▶│ PostgreSQL  │
│  Frontend   │   HTTP  │   Backend    │   SQL   │  Database   │
│             │         │      API     │         │             │
└─────────────┘         └──────────────┘         └─────────────┘
                               │
                               │
                               ▼
                        ┌──────────────┐
                        │              │
                        │    Redis     │
                        │   Cache      │
                        │              │
                        └──────────────┘
```

## Backend (Laravel 11)

### Structure des dossiers
```
backend/
├── app/
│   ├── Http/Controllers/Api/
│   │   ├── AuthController.php       # Authentification
│   │   ├── ApplicationController.php # CRUD candidatures
│   │   └── CompanyController.php    # CRUD entreprises
│   └── Models/
│       ├── User.php                 # Utilisateur
│       ├── Company.php              # Entreprise
│       ├── Application.php          # Candidature
│       ├── Contact.php              # Contact recruteur
│       ├── Interview.php            # Entretien
│       └── Event.php                # Événement timeline
├── database/
│   ├── migrations/                  # Schéma BDD
│   └── seeders/                     # Données de démo
└── routes/
    └── api.php                      # Routes API
```

### Modèle de données

#### Schéma relationnel

```
users
  id, name, email, password

companies (belongs to user)
  id, user_id, name, logo, website, linkedin,
  sector, size, location, stack (json), culture,
  glassdoor_rating

applications (belongs to user & company)
  id, user_id, company_id, job_title, description,
  job_url, required_skills (json), location,
  contract_type, salary, status, priority,
  match_score, source, applied_at, notes

contacts (belongs to company)
  id, company_id, name, email, phone, linkedin,
  role, notes

interviews (belongs to application & contact)
  id, application_id, contact_id, type, scheduled_at,
  duration, platform, meeting_link, preparation_notes,
  feedback, completed

events (belongs to application)
  id, application_id, type, description, metadata (json)
```

#### Relations

- `User` → hasMany → `Company`, `Application`
- `Company` → belongsTo → `User`
- `Company` → hasMany → `Application`, `Contact`
- `Application` → belongsTo → `User`, `Company`
- `Application` → hasMany → `Interview`, `Event`
- `Interview` → belongsTo → `Application`, `Contact`
- `Contact` → belongsTo → `Company`
- `Event` → belongsTo → `Application`

### API Endpoints

#### Authentification
```
POST   /api/register           # Inscription
POST   /api/login              # Connexion
POST   /api/logout             # Déconnexion (auth)
GET    /api/me                 # User actuel (auth)
```

#### Applications (protégées par auth:sanctum)
```
GET    /api/applications       # Liste des candidatures
POST   /api/applications       # Créer une candidature
GET    /api/applications/{id}  # Détails d'une candidature
PUT    /api/applications/{id}  # Modifier une candidature
DELETE /api/applications/{id}  # Supprimer une candidature
```

#### Companies (protégées par auth:sanctum)
```
GET    /api/companies          # Liste des entreprises
POST   /api/companies          # Créer une entreprise
GET    /api/companies/{id}     # Détails d'une entreprise
PUT    /api/companies/{id}     # Modifier une entreprise
DELETE /api/companies/{id}     # Supprimer une entreprise
```

### Authentification : Laravel Sanctum

Sanctum fournit un système d'authentification API simple avec tokens.

**Flow d'authentification :**
1. Client → POST /api/login avec email + password
2. Backend vérifie credentials
3. Backend génère un token via `$user->createToken('auth-token')`
4. Client stocke le token (localStorage/cookie)
5. Client envoie le token dans le header `Authorization: Bearer {token}`
6. Middleware `auth:sanctum` valide le token

### Events automatiques

Quand une candidature est créée/modifiée, des événements sont automatiquement enregistrés :

- `application_created` : Candidature créée
- `application_sent` : Candidature envoyée
- `status_changed` : Changement de statut (wishlist → applied → phone_screen...)
- `email_received` : Email reçu du recruteur
- `email_sent` : Email envoyé par le candidat
- `interview_scheduled` : Entretien programmé
- `interview_completed` : Entretien terminé

## Frontend (React + TypeScript)

### Stack technique
- **React 18** : UI Library
- **TypeScript** : Type safety
- **TailwindCSS** : Utility-first CSS
- **React Router** : Navigation
- **Axios** : HTTP client
- **@dnd-kit** : Drag & drop pour le Kanban

### Structure des composants (à implémenter)
```
src/
├── components/
│   ├── Kanban/
│   │   ├── KanbanBoard.tsx       # Board principal
│   │   ├── KanbanColumn.tsx      # Colonne (Wishlist, Applied...)
│   │   └── ApplicationCard.tsx   # Carte candidature
│   ├── Timeline/
│   │   ├── Timeline.tsx          # Timeline complète
│   │   └── TimelineEvent.tsx     # Événement individuel
│   └── Auth/
│       ├── LoginForm.tsx         # Formulaire de connexion
│       └── RegisterForm.tsx      # Formulaire d'inscription
├── services/
│   └── api.ts                    # Client API Axios
├── types/
│   └── index.ts                  # Types TypeScript
└── App.tsx                       # Composant principal
```

### Types TypeScript

```typescript
interface User {
  id: number;
  name: string;
  email: string;
}

interface Company {
  id: number;
  name: string;
  logo?: string;
  website?: string;
  linkedin?: string;
  sector?: string;
  size?: string;
  location?: string;
  stack?: string[];
  culture?: string;
  glassdoor_rating?: number;
}

interface Application {
  id: number;
  user_id: number;
  company_id: number;
  company?: Company;
  job_title: string;
  description?: string;
  job_url?: string;
  required_skills?: string[];
  location?: string;
  contract_type?: string;
  salary?: string;
  status: ApplicationStatus;
  priority: 'low' | 'medium' | 'high';
  match_score?: number;
  source?: string;
  applied_at?: string;
  notes?: string;
  events?: Event[];
  interviews?: Interview[];
  created_at: string;
  updated_at: string;
}

type ApplicationStatus =
  | 'wishlist'
  | 'applied'
  | 'phone_screen'
  | 'technical'
  | 'onsite'
  | 'offer'
  | 'accepted'
  | 'rejected'
  | 'ghosted';

interface Event {
  id: number;
  application_id: number;
  type: string;
  description: string;
  metadata?: any;
  created_at: string;
}

interface Interview {
  id: number;
  application_id: number;
  contact_id?: number;
  type: 'phone_screen' | 'technical' | 'cultural' | 'final';
  scheduled_at: string;
  duration?: number;
  platform?: string;
  meeting_link?: string;
  preparation_notes?: string;
  feedback?: string;
  completed: boolean;
}
```

## Infrastructure (Docker)

### Services

#### 1. PostgreSQL (postgres)
- Image : `postgres:16-alpine`
- Port : 5432
- Volume : `postgres_data`
- Variables :
  - `POSTGRES_DB=jobtracker`
  - `POSTGRES_USER=jobtracker`
  - `POSTGRES_PASSWORD=secret`

#### 2. Redis (redis)
- Image : `redis:7-alpine`
- Port : 6379
- Usage : Cache pour Laravel

#### 3. Backend (Laravel)
- Build : `./backend/Dockerfile`
- Port : 8000
- Dépend de : postgres, redis
- Command : `php artisan serve --host=0.0.0.0`

#### 4. Frontend (React)
- Build : `./frontend/Dockerfile`
- Port : 5173 (Vite dev server)
- Dépend de : backend
- Command : `npm run dev -- --host`

### Réseau Docker

Tous les services sont sur le même réseau `jobtracker` (bridge), ce qui permet la communication entre containers via leurs noms de service.

## Sécurité

### Backend
- **CSRF Protection** : Désactivé pour API (stateless)
- **XSS Protection** : Validation des inputs, htmlspecialchars automatique
- **SQL Injection** : Protection via Eloquent ORM (prepared statements)
- **Authentication** : Laravel Sanctum avec tokens
- **Authorization** : Vérification user_id sur chaque requête
- **CORS** : Configuré pour accepter le frontend sur localhost:5173

### Frontend
- **Token Storage** : localStorage (à améliorer avec httpOnly cookies en prod)
- **API Calls** : Axios avec interceptors pour ajouter le token
- **Input Validation** : Validation côté client + backend

## Performance

### Backend
- **Cache Redis** : Configuration dans .env (`CACHE_STORE=redis`)
- **Query Optimization** : Eager loading des relations (with(['company', 'events']))
- **Indexation BDD** : Indexes automatiques sur foreign keys

### Frontend
- **Code Splitting** : React.lazy() pour lazy loading des routes
- **Memoization** : useMemo/useCallback pour éviter re-renders
- **Debouncing** : Pour les recherches/filtres

## Évolutions futures

### Phase 2 : Automatisation
- Parsing automatique d'offres d'emploi (scraping)
- Match scoring avec IA (OpenAI API)
- Système de relances automatique avec notifications

### Phase 3 : Documents & Préparation
- Génération de CV personnalisés (PDF)
- Templates de lettres de motivation
- Fiches de préparation d'entretiens guidées

### Phase 4 : Analytics
- Dashboard de statistiques
- Graphiques de performance (taux de réponse, etc.)
- Insights automatiques

### Phase 5 : Microservices (NestJS)
- Service de parsing d'offres
- Service de notifications (WebSocket)
- Service d'intégration Gmail/LinkedIn
- Communication via REST + Redis Pub/Sub

## Monitoring & Logs

### Backend (Laravel)
- Logs : `storage/logs/laravel.log`
- Debug : `.env` → `APP_DEBUG=true`
- Telescope : À installer pour monitoring en dev

### Frontend (React)
- Console logs en development
- Error boundaries pour capturer les erreurs React

### Docker
```bash
# Logs en temps réel
docker-compose logs -f backend
docker-compose logs -f frontend

# Logs PostgreSQL
docker-compose logs postgres
```

## Tests

### Backend (à implémenter)
```bash
php artisan test                    # PHPUnit tests
php artisan test --filter AuthTest  # Tests spécifiques
```

### Frontend (à implémenter)
```bash
npm run test                        # Jest + React Testing Library
npm run test:coverage               # Coverage report
```

## Déploiement (Production)

### Backend
- Serveur : VPS (OVH, DigitalOcean...) ou Platform (Laravel Forge, Ploi)
- Base de données : PostgreSQL managé (AWS RDS, DO Managed DB)
- Cache : Redis managé
- Storage : S3 pour les fichiers (logos, CVs)

### Frontend
- Hébergement : Vercel, Netlify, ou CDN (Cloudflare)
- Build : `npm run build` → Génère `/dist`
- Variables d'env : `VITE_API_URL` pointant vers l'API prod

### CI/CD
- GitHub Actions pour tests + déploiement automatique
- Pipelines :
  1. Tests backend + frontend
  2. Build frontend
  3. Déploiement backend (via SSH ou Forge)
  4. Déploiement frontend (Vercel/Netlify)
