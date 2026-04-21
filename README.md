# 🎓 Application de Gestion des Stages — Laravel

Application complète de gestion des stages avec 4 espaces distincts :
**Étudiant · Tuteur · Entreprise · Administrateur**

---

## 🚀 Installation

```bash
# 1. Cloner / déposer le projet
cd gestion-stages

# 2. Installer les dépendances
composer install

# 3. Copier le fichier d'environnement
cp .env.example .env

# 4. Générer la clé applicative
php artisan key:generate

# 5. Configurer la base de données dans .env
DB_DATABASE=gestion_stages
DB_USERNAME=root
DB_PASSWORD=

# 6. Exécuter les migrations + seeders
php artisan migrate --seed

# 7. Créer le lien symbolique pour les fichiers
php artisan storage:link

# 8. Lancer le serveur
php artisan serve
```

---

## 📦 Dépendances requises

```bash
composer require barryvdh/laravel-dompdf
composer require intervention/image
```

Ajouter dans `config/app.php` providers :
```php
Barryvdh\DomPDF\ServiceProvider::class,
Intervention\Image\ImageServiceProvider::class,
```

---

## 👥 Comptes de démonstration (après seeding)

| Rôle | Email | Mot de passe |
|------|-------|-------------|
| Admin | admin@stages.tg | password |
| Tuteur | tuteur@stages.tg | password |
| Entreprise | entreprise@stages.tg | password |
| Étudiant | etudiant@stages.tg | password |

---

## 🗂️ Structure de l'application

```
app/
├── Http/
│   ├── Controllers/
│   │   ├── Auth/           → Authentification
│   │   ├── Admin/          → Espace administrateur
│   │   ├── Etudiant/       → Espace étudiant
│   │   ├── Entreprise/     → Espace entreprise
│   │   └── Tuteur/         → Espace tuteur
│   └── Middleware/         → RoleMiddleware
├── Models/                 → User, Etudiant, Entreprise, Stage...
└── Services/               → PdfService
database/
└── migrations/             → 12 tables
resources/
└── views/                  → Toutes les vues Blade
routes/
└── web.php                 → Toutes les routes
```

---

## 📊 Base de données

12 tables principales :
- `users` — tous les utilisateurs (rôles : admin/etudiant/tuteur/entreprise)
- `etudiants` — profil étudiant
- `entreprises` — profil entreprise
- `tuteurs` — profil tuteur
- `offres_stage` — offres publiées par entreprises
- `candidatures` — candidatures des étudiants
- `stages` — stages créés/assignés
- `visites` — planning des visites tuteur
- `rapports` — rapports déposés par étudiants
- `evaluations` — évaluations entreprise/tuteur
- `notifications` — notifications système
- `documents_pdf` — PDF générés
