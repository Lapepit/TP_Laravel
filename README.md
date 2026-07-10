# TP Laravel - Application bancaire

## Description

Ce projet est une application bancaire développée avec Laravel dans le cadre d'un TP universitaire.

L'application permet la gestion de comptes bancaires avec deux profils :
- Client
- Caissier

## Fonctionnalités

### Authentification
- Connexion
- Inscription

### Gestion des comptes
- Création d'un compte
- Consultation des comptes
- Modification d'un compte
- Suppression d'un compte

### Interface Client
- Accueil
- Informations du compte
- Transfert
- Relevé de compte
- Notifications

### Interface Caissier
- Tableau de bord
- Gestion des comptes
- Création d'un nouveau compte
- Consultation
- Modification
- Suppression

## Technologies

- Laravel 10
- PHP 8.2
- MySQL
- Bootstrap
- Composer

## Installation

```bash
composer install
```

Créer le fichier `.env` :

```bash
cp .env.example .env
```

Générer la clé :

```bash
php artisan key:generate
```

Configurer la base de données dans le fichier `.env`.

Exécuter les migrations :

```bash
php artisan migrate
```

Lancer le serveur :

```bash
php artisan serve
```

## Auteur

Nom : Bryan Passo