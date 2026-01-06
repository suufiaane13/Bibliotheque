# 📚 Gestion de Bibliothèque Personnelle

Application web moderne pour gérer votre bibliothèque personnelle. Développée avec Laravel 12, cette application vous permet d'organiser vos livres, suivre votre progression de lecture et gérer vos catégories.

## ✨ Fonctionnalités

### 📖 Gestion des Livres
- ✅ Ajouter, modifier et supprimer des livres
- ✅ Upload d'images de couverture
- ✅ Recherche par titre ou auteur
- ✅ Filtres avancés (catégorie, statut, date d'ajout)
- ✅ Gestion du statut de lecture (Non lu / En cours / Lu)
- ✅ Changement rapide de statut

### 📁 Gestion des Catégories
- ✅ Créer et organiser vos livres par catégories
- ✅ Modifier et supprimer des catégories
- ✅ Vue d'ensemble avec compteur de livres

### 📊 Tableau de Bord
- ✅ Statistiques complètes (total, lus, en cours, non lus)
- ✅ Derniers livres ajoutés
- ✅ Vue d'ensemble de votre bibliothèque

### 🔐 Sécurité
- ✅ Authentification complète (inscription, connexion)
- ✅ Isolation des données par utilisateur
- ✅ Policies pour la sécurité des accès
- ✅ Validation des formulaires

## 🛠️ Technologies

- **Backend:** Laravel 12
- **Frontend:** Blade + Tailwind CSS
- **Base de données:** MySQL / SQLite
- **Authentification:** Laravel Breeze
- **ORM:** Eloquent

## 📋 Prérequis

- PHP >= 8.2
- Composer
- Node.js et NPM
- MySQL (ou SQLite pour le développement)

## 🚀 Installation

### 1. Telecharger le projet

...

### 2. Installer les dépendances
```bash
composer install
npm install
```

### 3. Configuration
```bash
# Copier le fichier d'environnement
cp .env.example .env

# Générer la clé d'application
php artisan key:generate
```

### 4. Configurer la base de données

Éditez le fichier `.env` et configurez votre base de données :
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=bibliotheque
DB_USERNAME=root
DB_PASSWORD=
```

### 5. Migrations et Seeders
```bash
# Créer les tables
php artisan migrate

# Remplir avec des données de test (optionnel)
php artisan db:seed
```

### 6. Lien symbolique pour le stockage
```bash
php artisan storage:link
```

### 7. Compiler les assets
```bash
npm run build
# ou en mode développement
npm run dev
```

### 8. Démarrer le serveur
```bash
php artisan serve
```

L'application sera accessible sur `http://localhost:8000`

## 👤 Compte de test

Après avoir exécuté les seeders, vous pouvez vous connecter avec :
- **Email:** test@example.com
- **Password:** password

## 📁 Structure du Projet

```
app/
├── Http/
│   ├── Controllers/     # Contrôleurs (Books, Categories, Dashboard)
│   ├── Requests/         # Form Requests pour validation
│   └── Policies/         # Policies pour sécurité
├── Models/               # Modèles Eloquent
└── Providers/

database/
├── migrations/          # Migrations de base de données
└── seeders/            # Seeders pour données de test

resources/
├── views/              # Vues Blade
│   ├── books/          # Vues pour les livres
│   ├── categories/     # Vues pour les catégories
│   └── auth/           # Pages d'authentification
└── css/                # Styles CSS

routes/
└── web.php             # Routes de l'application
```

## 🎯 Fonctionnalités Principales

### CRUD Complet
- ✅ Création, lecture, mise à jour et suppression de livres
- ✅ Gestion complète des catégories
- ✅ Upload et gestion des images de couverture

### Recherche et Filtres
- Recherche par titre ou auteur
- Filtrage par catégorie
- Filtrage par statut de lecture
- Filtrage par date d'ajout

### Sécurité
- Policies pour isoler les données par utilisateur
- Validation complète des formulaires
- Protection CSRF
- Middleware d'authentification

## 📸 Captures d'écran

*Ajoutez vos captures d'écran ici*

## 🤝 Contribution

Les contributions sont les bienvenues ! N'hésitez pas à ouvrir une issue ou une pull request.

## 📝 Licence

Ce projet est sous licence MIT.

## 👨‍💻 Auteur

Développé avec ❤️ en utilisant Laravel

---

**Note:** Ce projet a été développé dans le cadre d'un projet scolaire/universitaire.
