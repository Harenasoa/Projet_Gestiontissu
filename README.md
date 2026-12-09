# Tisstrack – gestion de vente de tissus

Application web (PHP 8 + FlightPHP 3 + SQLite) pour une boutique de tissus vendus au mètre :
clients, tissus et stock, commandes avec plusieurs lignes, tableau de bord.

Binôme : kolyy-dv (ETU 4127) · harenasoa (ETU 4192)

## Prérequis

- PHP 8.0 ou plus, avec l'extension `pdo_sqlite` (vérifier avec `php -m`)
- Composer (seulement si le dossier `vendor/` est absent)

## Installation

```bash
git clone https://github.com/Harenasoa/Projet_Gestiontissu.git
cd Projet_Gestiontissu
composer install            # si vendor/ n'existe pas
php database/init.php       # crée la base SQLite depuis schema.sql + seed.sql
```

> Si la base n'existe pas au premier lancement, elle est créée automatiquement.
> `php database/init.php` remet à tout moment les données de démonstration.

## Lancement

**Option 1 – serveur intégré de PHP (le plus simple)**

```bash
php -S localhost:8000 index.php
```

Puis ouvrir http://localhost:8000

**Option 2 – XAMPP / WAMP (Apache)**

http://localhost/Tisstrack/

Placer le dossier dans `htdocs/` puis ouvrir http://localhost/Projet_Gestiontissu/
(le fichier `.htaccess` redirige tout vers `index.php` et bloque l'accès direct à `app/`, `database/`, etc. ;
`mod_rewrite` doit être activé).

## Comptes de démonstration

Mot de passe de tous les comptes : **`tissu2026`**

| E-mail | Rôle |
|---|---|
| admin@gestiontissus.mg | Administrateur (gestionnaire) |
| harena@gestiontissus.mg | Administrateur |
| marie@gestiontissus.mg | Vendeur |
| lova@gestiontissus.mg | Vendeur |

## Rôles et droits (vérifiés côté serveur)

| Action | Vendeur | Administrateur |
|---|---|---|
| Voir les tissus | ✔ | ✔ |
| Créer / modifier / supprimer un tissu, gérer les catégories | ✘ | ✔ |
| Créer / modifier un client | ✔ | ✔ |
| Supprimer un client | ✘ | ✔ |
| Voir et modifier des commandes | **ses commandes seulement** | toutes |
| Valider / livrer une commande | ses commandes | toutes |
| Annuler une commande | ✘ | ✔ |
| Utilisateurs, corbeille, suppression définitive | ✘ | ✔ |

Le rôle n'est jamais lu dans un formulaire (inscription, profil) : un champ `id_role` envoyé est ignoré.

## Règles métier principales

- **Commande** : créée en *brouillon* (lignes modifiables) → *validée* (stock retiré, lignes figées) → *livrée*.
  Un administrateur peut *annuler* un brouillon ou une commande validée (les mètres reviennent en stock).
- **Prix copié** : chaque ligne garde le prix du tissu au moment de la vente (`CommandeDetail.prix_unitaire`).
  Changer le prix d'un tissu ne modifie pas les commandes passées.
- **Total** : `montant_total` est toujours recalculé comme la somme des lignes, après chaque ajout,
  modification ou retrait de ligne. Il n'est jamais saisi.
- **Stock** : vérifié à la validation (refus clair si insuffisant). Un tissu sous son seuil d'alerte est signalé.
- **Suppression** : logique (`deleted_at`) ; l'élément va dans la corbeille et disparaît des listes et recherches.
  Suppression **bloquée** pour un client ou un tissu qui a des commandes en cours. Suppression définitive (admin)
  **bloquée** si l'élément apparaît dans une commande ; une commande effacée emporte ses lignes (cascade).

## Routes principales

| Méthode | Adresse | Écran / action |
|---|---|---|
| GET/POST | `/connexion`, `/inscription` | Authentification |
| GET | `/deconnexion` | Déconnexion |
| GET | `/dashboard?periode=30j` | Tableau de bord (7j, 30j, mois, 90j, perso + du/au) |
| GET | `/commandes?q=&statut=&du=&au=&tri=&dir=&page=` | Liste filtrée et triée |
| GET/POST | `/commandes/nouvelle`, `/commandes` | Création avec plusieurs lignes |
| GET | `/commandes/{id}` | Détail (403 si commande d'un autre vendeur) |
| POST | `/commandes/{id}/lignes`, `/lignes/{ligne}`, `/lignes/{ligne}/supprimer` | Lignes (brouillon) |
| POST | `/commandes/{id}/statut` | Valider, livrer, annuler |
| GET/POST | `/clients`, `/clients/{id}`, `/clients/nouveau`, `/clients/{id}/modifier` | Clients |
| GET/POST | `/produits`, `/produits/{id}`, `/produits/nouveau`, `/produits/{id}/modifier` | Tissus |
| GET/POST | `/profil`, `/profil/mot-de-passe` | Profil |
| GET/POST | `/admin`, `/categories`, `/corbeille` | Administration |

## Organisation du code

```
index.php                 point d'entrée (session, base, chargement, routes)
config/database.php       connexion PDO SQLite (+ création auto de la base)
app/routes.php            toutes les routes + pages 404/500
app/helpers.php           fonctions communes (affichage, messages, formats, tri, pagination)
app/controllers/          un contrôleur par écran (lit la requête, vérifie les droits, appelle la suite)
app/services/             règles : validation, droits (Garde), commandes et stock (CommandeService)
app/repositories/         requêtes SQL (une classe par table principale)
app/views/                vues PHP + layout commun
public/css, public/js     charte (app.css), Bootstrap local, petits scripts (app.js)
database/                 schema.sql, seed.sql, init.php, generer_volume.php
docs/                     maquettes.html, charte.md
tests/scenario.sh         test automatique du scénario de démonstration
```

## Tests

```bash
php database/init.php
php -S localhost:8000 index.php     # dans un premier terminal
bash tests/scenario.sh              # dans un second terminal (Git Bash sous Windows)
```

Test avec beaucoup de données :

```bash
php database/generer_volume.php 100000   # ajoute 100 000 commandes et 10 000 clients
php database/init.php                     # pour revenir aux données de démo
```

## Git

`vendor/` et la base `.db` sont dans `.gitignore`. S'ils étaient déjà suivis par Git :

```bash
git rm -r --cached vendor database/gestion_tissus.db
git commit -m "Retire vendor et la base du suivi Git"
```
