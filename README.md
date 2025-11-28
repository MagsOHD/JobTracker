# 📋 JobTracker

Ton assistant personnel pour gérer ta recherche d'emploi de manière professionnelle et organisée.

## 🚀 Quick Start

### Prérequis
- Docker & Docker Compose
- Git

### Installation

1. **Clone le repository**
```bash
git clone <repo-url>
cd JobTracker
```

2. **Lance les containers Docker**
```bash
docker-compose up -d
```

3. **Setup Laravel (backend)**
```bash
# Entre dans le container backend
docker exec -it jobtracker_backend bash

# Installe les dépendances
composer install

# Copie le .env
cp .env.example .env

# Génère la clé d'application
php artisan key:generate

# Lance les migrations
php artisan migrate --seed

# Crée le lien symbolique pour le storage
php artisan storage:link
```

4. **Setup React (frontend)**
```bash
# Entre dans le container frontend
docker exec -it jobtracker_frontend bash

# Installe les dépendances
npm install
```

5. **Accède à l'application**
- Frontend: http://localhost:5173
- Backend API: http://localhost:8000
- Database: localhost:5432

## 🏗️ Architecture

```
JobTracker/
├── backend/          # Laravel 11 API
│   ├── app/
│   │   ├── Models/
│   │   ├── Http/Controllers/
│   │   └── Services/
│   ├── database/
│   │   ├── migrations/
│   │   └── seeders/
│   └── routes/
├── frontend/         # React + TypeScript
│   ├── src/
│   │   ├── components/
│   │   ├── pages/
│   │   ├── services/
│   │   └── types/
│   └── public/
└── docker-compose.yml
```

## 🎯 MVP Features

- ✅ CRUD candidatures
- ✅ Kanban board avec drag & drop
- ✅ Timeline des événements
- ✅ Gestion des entreprises
- ✅ Authentification utilisateur
- ✅ Filtres et recherche

## 🛠️ Stack Technique

### Backend
- **Laravel 11** - PHP Framework
- **PostgreSQL** - Base de données
- **Redis** - Cache & Queues
- **Laravel Sanctum** - API Authentication

### Frontend
- **React 18** - UI Library
- **TypeScript** - Type Safety
- **TailwindCSS** - Styling
- **React DnD** - Drag & Drop
- **Axios** - HTTP Client

### DevOps
- **Docker** - Containerization
- **Docker Compose** - Multi-container orchestration

## 📊 Database Schema

### Tables principales
- `users` - Utilisateurs
- `companies` - Entreprises
- `applications` - Candidatures
- `contacts` - Contacts recruteurs
- `interviews` - Entretiens
- `events` - Timeline des événements

## 🎨 Statuts des candidatures

1. **Wishlist** - Offres à postuler
2. **Applied** - Candidatures envoyées
3. **Phone Screen** - Premier entretien
4. **Technical** - Entretien technique
5. **Onsite** - Entretien final
6. **Offer** - Offre reçue
7. **Accepted** - Offre acceptée
8. **Rejected** - Refusé
9. **Ghosted** - Sans réponse

## 🔧 Commandes utiles

```bash
# Backend
docker exec -it jobtracker_backend php artisan migrate:fresh --seed
docker exec -it jobtracker_backend php artisan test

# Frontend
docker exec -it jobtracker_frontend npm run build
docker exec -it jobtracker_frontend npm run lint

# Logs
docker-compose logs -f backend
docker-compose logs -f frontend

# Restart
docker-compose restart
docker-compose down && docker-compose up -d
```

## 📝 TODO

- [ ] Parsing automatique des offres d'emploi
- [ ] Match scoring avec IA
- [ ] Système de relances automatiques
- [ ] Intégration Gmail
- [ ] Génération de CV personnalisés
- [ ] Analytics & insights

## 👤 Auteur

**Lucas** - Développeur Full-Stack

## 📄 License

MIT
