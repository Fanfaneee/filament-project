# MyEvents - Plateforme de Gestion d'Événements

Plateforme moderne de gestion d'événements développée avec Laravel et Filament, permettant la création, gestion et suivi d'événements publics et privés avec système d'invitations.

## 🚀 Fonctionnalités

### Gestion des Événements
- **Événements publics** : Visibles sur la page d'accueil, inscription libre
- **Événements privés** : Sur invitation uniquement avec système de tokens
- Gestion des capacités (nombre maximum de participants)
- Gestion des accompagnants (guests) avec restrictions alimentaires
- Export CSV des listes d'invités avec détails complets

### Système d'Invitations
- Envoi d'invitations par email avec token unique
- Acceptation/refus d'invitations
- Gestion des invitations depuis le dashboard admin
- Auto-génération des tokens sécurisés

### Inscriptions
- Formulaire d'inscription avec validation
- Gestion des contraintes alimentaires
- Ajout d'accompagnants (jusqu'à 2 guests)
- Email de confirmation automatique
- Lien de désabonnement inclus dans l'email

### Interface Utilisateur
- Design épuré et moderne avec Tailwind CSS
- Page d'accueil avec aperçu des événements
- Affichage dynamique avec images (placeholder via Picsum)
- Responsive design

### Dashboard Admin (Filament)
- Gestion complète des événements
- Gestion des inscriptions
- Envoi et suivi des invitations
- Export de données au format CSV
- Interface moderne et intuitive

## 📦 Stack Technique

- **Framework** : Laravel 12.47.0
- **PHP** : 8.3.28
- **Base de données** : MySQL
- **Admin Panel** : Filament v3
- **Frontend** : Tailwind CSS + Blade
- **Email** : Laravel Mail (log driver)
- **Build** : Vite

## 🛠️ Installation

### Prérequis
- PHP 8.3+
- Composer
- MySQL
- Node.js & NPM

### Étapes d'installation

1. **Cloner le repository**
```bash
git clone <url-du-repo>
cd filament-class
```

2. **Installer les dépendances**
```bash
composer install
npm install
```

3. **Configuration de l'environnement**
```bash
cp .env.example .env
php artisan key:generate
```

4. **Configurer la base de données dans `.env`**
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=filament-class
DB_USERNAME=root
DB_PASSWORD=
```

5. **Lancer les migrations**
```bash
php artisan migrate --seed
```

6. **Build des assets**
```bash
npm run dev
```

7. **Lancer le serveur**
```bash
php artisan serve
```

8. **Créer un utilisateur admin**
```bash
php artisan make:filament-user
```

## 🎯 Utilisation

### Accès Frontend
- **Page d'accueil** : `http://localhost`
- **Liste des événements** : `http://localhost/events`
- **Emails de test** : `http://localhost/emails`

### Accès Admin
- **Dashboard Filament** : `http://localhost/admin`
- Login avec les identifiants créés via `make:filament-user`

### Créer un événement
1. Connectez-vous au dashboard admin (`/admin`)
2. Accédez à "Events"
3. Cliquez sur "Créer"
4. Remplissez le formulaire (titre, description, dates, lieu, capacité)
5. Cochez "Public" pour le rendre visible sur la home
6. Sauvegardez

### Envoyer des invitations
**Depuis un événement** :
1. Éditez un événement privé
2. Allez dans l'onglet "Invitations"
3. Cliquez "Créer" et saisissez l'email
4. L'invitation est envoyée automatiquement

**Depuis le menu Invitations** :
1. Accédez à "Invitations" dans le menu admin
2. Cliquez "Créer"
3. Sélectionnez l'événement et saisissez l'email
4. Le token est généré automatiquement et l'email envoyé

### Exporter la liste des invités
1. Allez dans "Events" du dashboard
2. Cliquez sur l'icône de téléchargement sur l'événement
3. Le fichier CSV se télécharge avec tous les détails

## 📧 Configuration Email

### Mode développement (logs)
Les emails sont enregistrés dans `storage/logs/laravel.log` par défaut.
Visualisez-les sur `http://localhost/emails`

### Changer pour SMTP (ex: Mailpit)
```env
MAIL_MAILER=smtp
MAIL_HOST=127.0.0.1
MAIL_PORT=2525
MAIL_USERNAME=null
MAIL_PASSWORD=null
MAIL_FROM_ADDRESS=no-reply@myevents.local
MAIL_FROM_NAME=MyEvents
```

## 🗂️ Structure du Projet

```
app/
├── Filament/
│   └── Resources/
│       └── Events/           # Ressources Filament pour événements
│       └── Invitations/      # Ressources Filament pour invitations
├── Http/Controllers/
│   ├── EventController.php   # Gestion des événements publics
│   └── EmailController.php   # Visualisation des emails
├── Mail/
│   ├── InvitationMail.php
│   └── RegistrationConfirmationMail.php
└── Models/
    ├── Event.php
    ├── Invitation.php
    └── Registration.php

resources/views/
├── events/                    # Vues publiques des événements
├── emails/                    # Templates d'emails
└── home.blade.php            # Page d'accueil

database/migrations/           # Migrations de base de données
```

## 🔐 Modèles de Données

### Event
- Titre, description, slug
- Dates (début/fin)
- Lieu, image de couverture
- Public/Privé (`is_public`)
- Capacité max (`max_participants`)
- Max accompagnants par inscription

### Invitation
- Lien vers l'événement
- Email de l'invité
- Token unique (32 caractères)
- Statut (pending/accepted/refused)
- Date de réponse

### Registration
- Lien vers l'événement
- Nom, email
- Contraintes alimentaires
- Nombre d'accompagnants
- Détails des guests (JSON)
- Token d'annulation
- Statut

## 📝 License

Projet développé dans le cadre d'un cours MMI3.

---

**MyEvents** - EventPro Solutions © 2026
