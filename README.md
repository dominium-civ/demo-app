# Demo App - Plateforme Immobiliere

Une plateforme immobiliere complete construite avec Botble CMS et Laravel, concue pour la gestion de biens immobiliers, d'agents et les interactions avec les clients.

---

## Table des matieres

- [Apercu](#apercu)
- [Stack Technique](#stack-technique)
- [Prerequis Systeme](#prerequis-systeme)
- [Installation](#installation)
- [Identifiants par Defaut](#identifiants-par-defaut)
- [Structure du Projet](#structure-du-projet)
- [Modules Principaux](#modules-principaux)
- [Plugins Installes](#plugins-installes)
- [Theme](#theme)
- [Documentation API](#documentation-api)
- [Workflow de Developpement](#workflow-de-developpement)
- [Strategie de Branches](#strategie-de-branches)
- [Collaborateurs](#collaborateurs)
- [Licence](#licence)

---

## Apercu

Demo App est une application immobiliere riche en fonctionnalites qui permet aux proprietaires, agents et acheteurs d'interagir de maniere fluide. La plateforme prend en charge les annonces immobilieres, les vitrines de projets, les comptes utilisateurs et un panneau d'administration robuste.

Fonctionnalites principales :

- Gestion des proprietes et projets avec filtrage avance
- Inscription des utilisateurs avec verification des pieces d'identite
- Profils d'agents avec liens sociaux et options de contact
- Support multilingue
- Integration de passerelles de paiement
- API pour applications mobiles et tierces
- Theme frontal responsif

---

## Stack Technique

| Composant              | Version           |
|------------------------|-------------------|
| PHP                    | 8.3 ou superieur  |
| Laravel                | 13.x              |
| Botble CMS             | 7.6.6             |
| Base de donnees        | MySQL 8.0+        |
| Composer               | 2.x               |
| Node.js (pour assets)  | 18.x ou superieur |

### Dependances Principales

- **laravel/framework** - Framework principal
- **laravel/sanctum** - Authentification par token API
- **botble/platform** - Fondation du CMS
- **botble/api** - Couche API REST
- **guzzlehttp/guzzle** - Client HTTP
- **predis/predis** - Client Redis

---

## Prerequis Systeme

- PHP 8.3 ou superieur avec les extensions suivantes :
  - ext-curl
  - ext-gd
  - ext-json
  - ext-pdo
  - ext-zip
- MySQL 8.0 ou MariaDB 10.3+
- Composer 2.x
- Git
- Serveur web (Apache avec mod_rewrite ou Nginx)

---

## Installation

### Etape 1 : Cloner le Depot

```bash
git clone git@github.com:emmanuelkouame1321/demo-app.git
cd demo-app
```

### Etape 2 : Installer les Dependances

```bash
composer install
```

Si vous rencontrez des problemes d'exigences de plateforme, utilisez :

```bash
composer install --ignore-platform-reqs
```

### Etape 3 : Configurer l'Environnement

```bash
cp .env.example .env
php artisan key:generate
```

Modifiez le fichier `.env` avec vos identifiants de base de donnees :

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=demo
DB_USERNAME=root
DB_PASSWORD=votre_mot_de_passe
```

### Etape 4 : Executer les Migrations

```bash
php artisan migrate
```

### Etape 5 : Alimenter la Base de Donnees (Optionnel)

```bash
php artisan db:seed
```

### Etape 6 : Demarrer le Serveur de Developpement

```bash
php artisan serve
```

L'application sera accessible a l'adresse `http://127.0.0.1:8000`.

---

## Identifiants par Defaut

| Role       | Email              | Mot de passe |
|------------|--------------------|--------------|
| Admin      | admin@company.com  | 12345678     |

Acceder au panneau d'administration : `http://127.0.0.1:8000/admin`

---

## Structure du Projet

```
demo-app/
├── app/                        # Coeur de l'application
├── config/                     # Fichiers de configuration
├── database/                   # Migrations et seeders
├── platform/
│   ├── core/                   # Modules principaux (ACL, Base, Setting)
│   │   ├── acl/                # Controle d'acces
│   │   ├── base/               # Fonctionnalites de base
│   │   └── setting/            # Gestion des parametres
│   ├── packages/               # Packages additionnels
│   ├── plugins/                # Plugins fonctionnels
│   │   ├── real-estate/        # Fonctionnalites immobilieres
│   │   ├── blog/               # Blog et articles
│   │   ├── contact/            # Formulaires de contact
│   │   ├── location/           # Gestion des localisations
│   │   ├── payment/            # Traitement des paiements
│   │   └── language/           # Support multilingue
│   └── themes/
│       └── homzen/             # Theme frontal actif
├── public/                     # Assets publics
├── routes/                     # Definitions des routes
├── storage/                    # Fichiers de stockage
└── vendor/                     # Dependances Composer
```

---

## Modules Principaux

### ACL (Controle d'Acces)

Gere l'authentification, les comptes utilisateurs, les roles et les permissions.

- **Emplacement :** `platform/core/acl/`
- **Fonctionnalites :** Connexion, reinitialisation de mot de passe, gestion des utilisateurs, gestion des roles

### Base

Module fondamental fournissant les fonctionnalites de base du CMS.

- **Emplacement :** `platform/core/base/`
- **Fonctionnalites :** Menus du tableau de bord, constructeurs de formulaires, gestion des medias, informations systeme

### Setting

Gestion de la configuration et des parametres.

- **Emplacement :** `platform/core/setting/`
- **Fonctionnalites :** Parametres generaux, configuration email, gestion des taches cron, parametres de securite

---

## Plugins Installes

| Plugin               | Description                                      |
|----------------------|--------------------------------------------------|
| Real Estate          | Gestion des proprietes et projets                |
| Blog                 | Articles, categories et mots-cles                |
| Contact              | Formulaires de contact et demandes               |
| Location             | Pays, regions et villes                          |
| Language             | Support multilingue                              |
| Payment              | Abstraction des passerelles de paiement          |
| Stripe               | Passerelle de paiement Stripe                    |
| PayPal               | Passerelle de paiement PayPal                    |
| Social Login         | Connexion avec Facebook, Google, Apple, X        |
| Newsletter           | Abonnements a la newsletter                      |
| Cookie Consent       | Gestion du consentement des cookies              |
| FAQ                  | Foire aux questions                              |
| Testimonial          | Temoignages clients                              |
| Career               | Offres d'emploi                                  |
| Analytics            | Integration d'analytics                          |
| Audit Log            | Suivi des activites                              |
| Backup               | Sauvegardes de la base de donnees et des fichiers|
| Captcha              | Protection anti-spam                             |
| Translation          | Gestion des traductions                          |
| Rss Feed             | Generation de flux RSS                           |

---

## Theme

Le theme actif est **Homzen**, un theme axe sur l'immobilier.

- **Emplacement :** `platform/themes/homzen/`
- **Fonctionnalites :**
  - Design responsif avec Bootstrap
  - Pages de listes de proprietes et projets
  - Pages de profil d'agent
  - Fenetres modales d'authentification
  - Widgets et sidebars personnalises
  - Personnalisation de la typographie
  - Integration du partage social

---

## Documentation API

L'application fournit une API REST pour l'integration mobile et tierce.

### URL de Base

```
http://127.0.0.1:8000/api/v1
```

### Authentification

L'API utilise Laravel Sanctum pour l'authentification par token.

#### Connexion

```
POST /api/v1/login
Content-Type: application/json

{
    "username": "admin",
    "password": "12345678"
}
```

#### Requetes Authentifiees

Inclure le token dans le header Authorization :

```
Authorization: Bearer votre-token
```

### Points de Terminaison Disponibles

| Methode  | Point de terminaison        | Description                    | Auth Requise |
|----------|-----------------------------|--------------------------------|:------------:|
| POST     | /api/v1/login               | Connexion utilisateur          | Non          |
| POST     | /api/v1/register            | Inscription utilisateur        | Non          |
| GET      | /api/v1/logout              | Deconnexion utilisateur        | Oui          |
| GET      | /api/v1/me                  | Obtenir l'utilisateur connecte | Oui          |
| PUT      | /api/v1/me                  | Mettre a jour le profil        | Oui          |
| PUT      | /api/v1/update/password     | Changer le mot de passe        | Oui          |
| GET      | /api/v1/properties          | Lister les proprietes          | Non          |
| GET      | /api/v1/properties/{id}     | Details d'une propriete        | Non          |
| GET      | /api/v1/projects            | Lister les projets             | Non          |
| GET      | /api/v1/projects/{id}       | Details d'un projet            | Non          |
| GET      | /api/v1/agents              | Lister les agents              | Non          |
| GET      | /api/v1/agents/{id}         | Details d'un agent             | Non          |
| GET      | /api/v1/categories          | Lister les categories          | Non          |
| GET      | /api/v1/features            | Lister les caracteristiques    | Non          |
| GET      | /api/v1/facilities          | Lister les equipements         | Non          |
| GET      | /api/v1/posts               | Lister les articles du blog    | Non          |
| GET      | /api/v1/notifications       | Obtenir les notifications      | Oui          |

---

## Workflow de Developpement

### Mise en Place pour le Developpement

1. Cloner le depot
2. Creer une nouvelle branche pour votre fonctionnalite
3. Implementer vos modifications
4. Tester soigneusement
5. Pousser votre branche et creer une Pull Request
6. Attendre la revue de code et l'approbation

### Tester une Pull Request en Local

```bash
git fetch origin
git checkout nom-de-la-branche
composer install --ignore-platform-reqs
php artisan cache:clear
php artisan serve
```

Apres les tests :

```bash
git checkout main
```

---

## Strategie de Branches

| Type de Branche | Convention de nommage      | Usage                               |
|-----------------|----------------------------|-------------------------------------|
| main            | main                       | Code pret pour la production        |
| Feature         | feature/description        | Nouvelles fonctionnalites           |
| Bugfix          | bugfix/description         | Corrections de bugs                 |
| Hotfix          | hotfix/description         | Corrections urgentes en production  |

### Branches Actuelles

- `main` - Branche stable de production
- `feature/piece-identite` - Fonctionnalite d'upload de piece d'identite

---

## Collaborateurs

Pour contribuer a ce projet :

1. Demander l'acces au proprietaire du depot
2. Accepter l'invitation par email ou via GitHub
3. Cloner le depot
4. Suivre le workflow de developpement

---

## Licence

Ce projet est prive et proprietaire. Tous droits reserves.

La copie, distribution ou utilisation non autorisee de ce logiciel est strictement interdite.

---

## Contact

Pour toute question ou assistance, contactez le proprietaire du depot via GitHub.

---

**Derniere mise a jour :** Juillet 2026
