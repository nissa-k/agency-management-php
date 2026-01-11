# Agency Management PHP

Application web développée en PHP/MySQL pour la gestion d’une agence : clients, employés, demandes d’informations et interface administrateur.

Projet réalisé dans un cadre pédagogique (BTS / Bachelor Informatique).

---

## Fonctionnalités

- Authentification sécurisée (admin / employé)
- Espace administrateur
  - Gestion des employés (ajout, modification, suppression)
  - Consultation des demandes clients
- Espace employé
  - Consultation des demandes d’informations
- Espace client
  - Envoi de demandes d’informations
- Connexion à la base de données via PDO
- Interface web HTML / CSS / JavaScript

---

## Technologies utilisées

- PHP (PDO)
- MySQL / MariaDB
- HTML5 / CSS3
- JavaScript
- Apache (WAMP / XAMPP / MAMP)

---

## Structure du projet

agency-management-php/
├── index.php
├── include/
│ ├── connexion_bd.php
│ ├── header.html
│ ├── footer.html
│ └── menu_*.html
├── page/
│ ├── bd_6-2.sql
│ ├── connexion.php
│ └── admin/
├── css/
├── js/
├── .env.example
├── .gitignore
└── README.md

yaml
Copier le code

---

## Installation en local

### 1. Cloner le projet

```bash
git clone https://github.com/nissa-k/agency-management-php.git
cd agency-management-php
2. Importer la base de données
Ouvrir phpMyAdmin

Créer une base de données (ex : bd_gesgence_slam)

Importer le fichier :

bash
Copier le code
page/bd_6-2.sql
3. Configurer la connexion à la base
Créer un fichier .env à la racine :

env
Copier le code
DB_HOST=localhost
DB_NAME=bd_gesgence_slam
DB_USER=your_user
DB_PASS=your_password
Le fichier .env est ignoré par Git pour des raisons de sécurité.

4. Lancer le projet
Placer le dossier dans www ou htdocs

Démarrer Apache + MySQL

Accéder à :

arduino
Copier le code
http://localhost/agency-management-php

Sécurité:
Identifiants de base de données stockés dans un fichier .env

Fichier .env exclu du dépôt via .gitignore

Mots de passe utilisateurs stockés de manière sécurisée (hash)


Auteur
Projet réalisé par Karadag Nissa dans un cadre pédagogique.

Licence
Projet libre d’utilisation à des fins éducatives.

---
