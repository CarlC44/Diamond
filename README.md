# DIAMOND GYM

Site vitrine et espace de gestion d’une salle de sport, réalisé en PHP et MySQL dans le cadre de ma Licence Informatique à l’Université de Bretagne Occidentale (UBO).

Les visiteurs découvrent la salle, ses actualités et ses **sélections** (coachs, programmes, compléments) avec leurs **éléments**. Les membres de l’équipe ont un espace connecté : l’**administrateur** valide les comptes, les **responsables** gèrent les sélections.

![Page d’accueil](docs/accueil.jpg)

| Vitrine d’un élément | Espace administrateur |
|---|---|
| ![Vitrine](docs/vitrine.jpg) | ![Espace administrateur](docs/espace-admin.jpg) |

## Fonctionnalités

**Partie publique**
- Accueil avec la présentation de la salle, ses coordonnées et les 5 dernières actualités en ligne
- Liste des sélections actives, puis affichage de leurs éléments en trois versions (`vitrines/`) :
  - **V1** (`sel.php` → `affichagesel.php`) : tous les éléments publiés de la sélection
  - **V2** (`select.php` → `affichageselect.php`) : un élément à la fois, avec précédent / suivant
  - **V3** (`selection.php` → `affichage_selection.php`) : un élément à la fois, en carte détaillée
- Contrôle des paramètres d’URL : sélection ou élément inexistant, élément hors de la sélection, élément non publié

**Comptes**
- Inscription avec un code d’inscription défini dans la table de présentation
- Un nouveau compte est créé **en attente** : l’administrateur doit le valider
- Trois profils : le gestionnaire (compte désigné dans `t_presentation_pre`), les administrateurs (`A`) et les responsables (`R`)

**Espace administrateur**
- Liste des utilisateurs, validation et désactivation des comptes

**Espace responsable**
- Sélections avec leurs éléments, ajout et suppression de sélections

## Sécurité

- Requêtes préparées pour toutes les données saisies (pas d’injection SQL)
- Mots de passe hachés avec `password_hash()` ; les anciens comptes en MD5 sont convertis automatiquement à leur prochaine connexion
- Jeton CSRF sur les formulaires qui modifient la base
- Session, rôle et validité du profil vérifiés sur chaque page et chaque action réservée
- Échappement de toutes les données affichées (`htmlspecialchars`)
- Identifiants de la base dans un fichier `config.php` non publié

## Technologies

PHP 8 · MySQL / MariaDB · HTML5 · CSS3 · Bootstrap 4 · jQuery · thème « GymFit » de Themefisher

## Installation

Prérequis : PHP 8.0 ou plus récent avec l’extension `mysqli`, et MySQL 8 ou MariaDB 10.4 ou plus récent (WAMP, XAMPP ou MAMP conviennent).

1. **Créer la base et importer les données de démonstration**
   ```sql
   CREATE DATABASE diamond_gym CHARACTER SET utf8mb4;
   ```
   Puis importer [`database/schema.sql`](database/schema.sql) dans cette base (avec phpMyAdmin ou `mysql -u root -p diamond_gym < database/schema.sql`).

2. **Configurer la connexion** : copier `config.example.php` sous le nom `config.php` et y mettre l’utilisateur, le mot de passe et le nom de la base.

3. **Lancer le site** depuis la racine du projet :
   ```bash
   php -S localhost:8000
   ```
   puis ouvrir [http://localhost:8000](http://localhost:8000). Avec WAMP ou XAMPP, placer simplement le dossier dans `www` ou `htdocs`.

## Comptes de démonstration

| Profil | Pseudo | Mot de passe |
|---|---|---|
| Gestionnaire | `gestionnaire@diamond-gym.test` | `Gestion2026!` |
| Administrateur | `admin@diamond-gym.test` | `Diamond2026!` |
| Responsable | `coach.yann@diamond-gym.test` | `Diamond2026!` |
| Responsable (en attente de validation) | `coach.tom@diamond-gym.test` | `Diamond2026!` |

Code d’inscription : `INSCRp2026`. Ces comptes sont fictifs et réservés à une démo locale.

## Structure

```
├── index.php            Accueil, présentation et actualités
├── vitrines/            Sélections et éléments (versions V1, V2 et V3)
├── inscription/         Formulaire et traitement de l’inscription
├── connexion/           Connexion, accueil de l’espace connecté, déconnexion
├── back/                Espaces administrateur et responsable, actions
├── includes/outils.php  Connexion à la base, session et fonctions de sécurité
├── ressources/          Logo et images des éléments
├── database/schema.sql  Structure de la base et données de démonstration
└── docs/                Schéma relationnel, diagramme UML et captures
```

## Base de données

![Schéma relationnel](docs/schema-relationnel.png)

Le diagramme UML est disponible dans [`docs/diagramme-uml.pdf`](docs/diagramme-uml.pdf).

## Auteur

Carl Chrys Nininahazwe · [CarlC44](https://github.com/CarlC44)

> Thème graphique « GymFit » par [Themefisher](https://themefisher.com), sous licence MIT (voir `LICENSE`). Les images des coachs et des produits ne m’appartiennent pas (voir `ressources/readME.txt`).
