# PADID - Plateforme d'Avis pour les Joueurs et Équipes d'eSport

Une plateforme web permettant aux utilisateurs de noter et commenter des joueurs professionnels et des équipes d'eSport.

## Description

PADID est une application web qui permet de :
- Consulter des profils de joueurs professionnels et d'équipes
- Laisser des commentaires et des notes (0-5)
- Rechercher des joueurs et équipes par nom
- Gérer son profil utilisateur

Jeux supportés : League of Legends, Valorant, Runeterra

## Installation

### Prérequis
- Serveur web (Apache/Nginx)
- PHP 7.4+
- MySQL/MariaDB
- Navigateur web moderne

### Configuration

1. Clonez le dépôt

2. Importez la base de données :
```bash
mysql -u root -p < sql/padid.sql
```

3. Configurez la connexion à la base de données dans [`connect_base.php`](connect_base.php) :
```php
$connexion = mysqli_connect('localhost', 'root', '', 'padid');
```

4. Lancez le serveur web et accédez à l'application via `http://localhost/`

## Structure du projet

```
.
├── index.php              # Page d'accueil
├── login_signin.php       # Authentification
├── profil.php            # Page de profil
├── recherche.php         # Recherche de joueurs/équipes
├── css/                  # Feuilles de style
├── js/                   # Scripts JavaScript
├── sql/                  # Base de données
└── img/                  # Images
```

## Fonctionnalités

### Utilisateurs
- Inscription et connexion ([`verif_bdd.php`](verif_bdd.php), [`ajouter_bdd.php`](ajouter_bdd.php))
- Consultation de profils ([`profil.php`](profil.php))
- Ajout de commentaires et notes ([`commentaire.php`](commentaire.php), [`transfert.php`](transfert.php))
- Suppression de ses propres commentaires ([`delete_comm.php`](delete_comm.php))

### Administrateurs
- Ajout de joueurs, équipes et jeux ([`fonction_ajout.php`](fonction_ajout.php), [`add_new.php`](add_new.php))
- Suppression de tous les commentaires
- Compte admin par défaut : `Admin@Admin.Admin`

### Système
- Calcul automatique des moyennes ([`calcul_moyenne.php`](calcul_moyenne.php))
- Pagination des commentaires ([`pagination.php`](pagination.php))
- Recherche avec filtres ([`recherche.php`](recherche.php))

## Base de données

Structure principale (voir [`sql/padid.sql`](sql/padid.sql)) :
- `users` : Utilisateurs
- `users_pro` : Joueurs professionnels
- `team` : Équipes
- `commentaire_users` : Commentaires et notes
- `liste_game` : Liste des jeux
- `statut` : Statuts des utilisateurs

## Sécurité

- Hachage des mots de passe (password_hash)
- Protection contre les injections SQL (mysqli_real_escape_string)
- Échappement des entrées utilisateur (htmlspecialchars, strip_tags)
- Gestion des sessions sécurisée

## Auteurs

Voir [AUTHORS.md](AUTHORS.md)

## Licence

Ce projet est sous licence MIT - voir le fichier [LICENSE](LICENSE) pour plus de détails.