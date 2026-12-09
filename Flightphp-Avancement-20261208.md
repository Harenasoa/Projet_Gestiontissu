# Suivi d'avancement du binôme : niveau 2 

> Fichier à remplir au fil du projet et à rendre au format Markdown.
> Garder la structure telle quelle : remplacer uniquement les champs `…` et cocher les cases `[x]`.
> L'usage de l'IA est autorisé. Chaque usage se déclare dans la section « Usage de l'IA » et chaque code généré doit être compris, testé et expliqué par les deux membres.

## Identité du binôme

| Champ | Valeur |
|---|---|
| Membre 1 (user git) | kolyy-dv |
| ETU 1 (numéro étudiant du membre 1) | 4127 |
| Membre 2 (user git) | harenasoa |
| ETU 2 (numéro étudiant du membre 2) | 4192 |
| Contexte choisi (gargote, papeterie, autre) | vente tissus |
| Nom du projet | Tisstrack |
| Adresse du dépôt Git | https://github.com/Harenasoa/Projet_Gestiontissu.git |

**Légende des statuts :** `À faire` · `En cours` · `Terminé` · `Bloqué`

---

## Prérequis : niveau 1 validé

- [Terminé] Inscription, connexion et déconnexion fonctionnent (mot de passe haché)
- [Terminé] Les rôles et la protection des routes fonctionnent
- [Terminé] Les clients : liste, détail, création, modification et suppression avec confirmation
- [Terminé] La base SQLite se recrée à partir de `schema.sql` et `seed.sql`
- [Terminé] Le `README` permet de lancer le projet

**Points du niveau 1 encore fragiles à corriger avant de continuer :** …
Combiner l'authentification et la liste des clients dans un seul projet en reglant les conflicts → corrigé : un seul point d'entrée `index.php`, un seul layout, fichiers du squelette MySQL inutilisés retirés.
---

## Vue d'ensemble

| # | Étape | Statut | Date de fin |
|---|---|---|---|
| 1 | Produits et catégories | Terminé | … |
| 2 | Commandes et lignes de commande | Terminé | … |
| 3 | Tri, recherche et filtres | Terminé | … |
| 4 | Formulaires complets | Terminé | … |
| 5 | Suppression logique et suppression définitive | Terminé | … |
| 6 | Tableau de bord | Terminé | … |
| 7 | Profil et paramètres | Terminé | … |
| 8 | Navigation et retours à l'utilisateur | Terminé | … |
| 9 | Design finalisé | En cours | … |
| 10 | Jalon final et démonstration | En cours | … |

---

## Étape 1 : Produits et catégories

| Fonction | Fait | Date | Réalisé par (ETU 1, ETU 2 ou les deux) |
|---|---|---|---|
| Tables `Category` et `Product` ajoutées au schéma | [x] | 07-12-26 | 4127 |
| Liste des produits avec leur catégorie | [x] | … | … |
| Détail d'un produit | [x] | … | … |
| Création et modification d'un produit (prix, stock, catégorie) | [x] | … | … |
| Droits : lecture pour l'utilisateur, écriture pour le gestionnaire | [x] | … | … |

**Choix de modélisation justifiés (clés étrangères, contraintes sur le prix et le stock) :**

Un produit = un tissu vendu au mètre. `Produit.id_category` est une clé étrangère obligatoire vers `Categorie` avec `ON DELETE RESTRICT` : on ne peut pas supprimer une catégorie encore utilisée. Couleur et matière sont facultatives (`ON DELETE SET NULL`), et `Couleur.code_hex` sert à dessiner l'échantillon. La base refuse elle-même les valeurs impossibles avec `CHECK (prix_unitaire >= 0)`, `CHECK (quantite_stock >= 0)` et `CHECK (seuil_alerte >= 0)`, en plus de la validation PHP (prix > 0, stock ≥ 0). Le stock est un `REAL` car on vend des fractions de mètre (2,5 m).

---

## Étape 2 : Commandes et lignes de commande

| Fonction | Fait | Date | Réalisé par (ETU 1, ETU 2 ou les deux) |
|---|---|---|---|
| Tables `Order` et `OrderLine` ajoutées au schéma | [x] | … | … |
| Création d'une commande avec plusieurs lignes | [x] | … | … |
| Prix unitaire copié dans la ligne (`unit_price`) | [x] | … | … |
| Total de la commande recalculé à chaque modification des lignes | [x] | … | … |
| Statuts (draft, validated, delivered, cancelled) et changements de statut | [x] | … | … |
| Liste et détail d'une commande avec le client et les lignes | [x] | … | … |
| Un utilisateur ne modifie que ses propres commandes | [x] | … | … |
| Annulation d'une commande par le gestionnaire | [x] | … | … |

**Explication en 3 lignes : comment le total d'une commande est calculé et pourquoi le prix unitaire est copié :**

Chaque ligne stocke `quantite`, `prix_unitaire` (copié depuis `Produit` au moment de l'ajout) et `total_ligneCommande = quantite × prix_unitaire`.
Après chaque ajout, modification ou retrait de ligne, `CommandeRepository::recalculerTotal()` refait `montant_total = SUM(total_ligneCommande)` : le total n'est jamais saisi.
Le prix est copié pour que l'historique reste juste : si le prix du tissu change demain, les commandes déjà passées gardent le prix du jour de la vente.

**Test réalisé pour vérifier la règle des droits (exemple : un utilisateur ouvre la commande d'un autre) et résultat :**

Connecté avec marie@gestiontissus.mg (vendeur), on ouvre /commandes/1 à /commandes/50 en changeant l'identifiant dans l'adresse : les commandes des autres vendeurs renvoient une page « Accès refusé (403) », les siennes s'affichent. Un POST direct sur /commandes/{id}/statut avec `statut=annulee` renvoie aussi 403 (annulation réservée à l'administrateur). Test automatisé dans `tests/scenario.sh`.

---

## Étape 3 : Tri, recherche et filtres

| Fonction | Fait | Date | Réalisé par (ETU 1, ETU 2 ou les deux) |
|---|---|---|---|
| Tri par colonne sur l'ensemble des données (côté serveur) | [x] | … | … |
| Recherche textuelle avec délai de déclenchement | [x] | … | … |
| Filtres (statut, date, catégorie) | [x] | … | … |
| Paramètres de tri, de recherche et de filtre conservés dans l'adresse | [x] | … | … |
| Message clair quand aucun résultat ne correspond | [x] | … | … |

**Explication en 3 lignes : chemin d'un filtre depuis la page jusqu'à la requête SQL :**

Le formulaire de filtre est en `method="get"` : le choix (ex. `?statut=livree&du=2026-11-01`) part dans l'adresse, ce qui la rend partageable et survit au rafraîchissement.
`CommandeController::lireFiltres()` lit ces paramètres et ne garde que les valeurs autorisées (liste blanche pour le statut et la colonne de tri, format de date vérifié).
`CommandeRepository::filtre()` transforme chaque filtre en condition `WHERE ... = ?` avec des paramètres liés (pas d'injection SQL), puis la liste, le comptage et la somme utilisent ce même `WHERE` avec `ORDER BY`, `LIMIT` et `OFFSET`.

**Test avec un grand nombre de lignes (nombre utilisé, temps constaté) :** 100 000 commandes et 10 000 clients ajoutés avec `php database/generer_volume.php 100000` (2,1 s). Temps de réponse mesurés : liste des commandes 0,03 s, page 5 000 : 0,15 s, tri par montant 0,05 s, recherche « Rakoto » 0,04 s, filtre statut + période + tri client 0,08 s, tableau de bord 90 jours 0,10 s. Index ajoutés sur `date_commande`, `statut`, `id_customer`, `id_user`.

---

## Étape 4 : Formulaires complets

- [x] Message d'erreur affiché près du champ concerné
- [x] Saisie conservée après une erreur
- [x] Protection contre le double envoi (bouton désactivé ou jeton)
- [x] Validation côté serveur au moins aussi stricte que côté client
- [x] Règles de validation de chaque formulaire listées dans le tableau ci-dessous

| Formulaire | Règles de validation | Message d'erreur affiché |
|---|---|---|
| Inscription | Nom 2 à 50 caractères ; e-mail valide et non utilisé ; mot de passe ≥ 8 caractères avec une lettre et un chiffre ; confirmation identique | « Le nom doit contenir entre 2 et 50 caractères. » · « Un compte existe déjà avec cette adresse. » · « Le mot de passe doit contenir au moins une lettre et un chiffre. » · « La confirmation ne correspond pas au mot de passe. » |
| Connexion | E-mail et mot de passe remplis ; 5 échecs maximum en 10 minutes | « Email ou mot de passe incorrect. » (neutre) · « Trop de tentatives. Patientez 10 minutes avant de réessayer. » |
| Client | Nom obligatoire 2 à 50 ; prénom ≥ 2 si rempli ; téléphone 8 à 15 chiffres si rempli ; e-mail valide si rempli ; adresse ≤ 150 | « Le nom est obligatoire. » · « Le téléphone doit contenir entre 8 et 15 chiffres. » · « L'email n'est pas valide (ex : nom@domaine.com). » |
| Tissu | Nom 2 à 80 ; catégorie existante ; prix > 0 et ≤ 10 000 000 ; stock ≥ 0 ; seuil ≥ 0 ; couleur/matière existantes si choisies ; description ≤ 255 | « Choisissez une catégorie. » · « Le prix doit être un nombre supérieur à 0 (ex : 12500). » · « Le stock doit être un nombre de mètres supérieur ou égal à 0. » |
| Nouvelle commande | Client existant et non supprimé ; au moins une ligne ; tissu vendable ; quantité > 0, ≤ 10 000 m, 2 décimales max ; un même tissu sur deux lignes est fusionné | « Choisissez un client pour enregistrer la commande. » · « Ajoutez au moins une ligne (un tissu et une quantité). » · « La quantité doit être un nombre de mètres supérieur à 0 (ex : 2,5). » |
| Ligne de commande (ajout / quantité) | Commande en brouillon ; mêmes règles de quantité | « Ligne non ajoutée : … » · « Cette commande n'est plus un brouillon : ses lignes ne peuvent plus être modifiées. » |
| Validation d'une commande | Au moins une ligne ; stock suffisant pour chaque tissu | « Stock insuffisant pour « Soie sauvage » : 4 m disponibles, 10 m demandés. » |
| Profil | Nom 2 à 50 ; e-mail valide et libre ; mot de passe actuel exigé pour changer d'e-mail | « Saisissez votre mot de passe actuel pour changer d'adresse e-mail. » |
| Mot de passe | Ancien mot de passe correct ; nouveau ≥ 8 avec lettre et chiffre ; différent de l'ancien ; confirmation identique | « Le mot de passe actuel est incorrect. » · « Le nouveau mot de passe doit être différent de l'ancien. » |
| Catégorie | Nom 2 à 40, unique ; description ≤ 150 | « Cette catégorie existe déjà. » |

---

## Étape 5 : Suppression logique et suppression définitive

- [x] Champ `deleted_at` présent sur les entités concernées
- [x] La suppression normale remplit `deleted_at` au lieu d'effacer la ligne
- [x] Les listes et les recherches ignorent les lignes supprimées
- [x] Suppression définitive réservée à l'administrateur
- [x] Règle appliquée aux données liées (blocage, cascade ou autre) documentée

**Règle choisie pour les données liées et justification :**

`deleted_at` existe sur `Client`, `Produit` et `Commande`. Règle : **blocage**.
- Suppression normale (corbeille) d'un client ou d'un tissu : bloquée tant qu'il a des commandes **en cours** (brouillon ou validée), car on ne peut pas livrer à un client effacé ni valider un tissu retiré. Sinon il part dans la corbeille ; ses anciennes commandes restent et l'affichent « (supprimé) ».
- Suppression définitive (administrateur, depuis la corbeille) : bloquée si le client ou le tissu apparaît dans **au moins une** commande, pour que l'historique des ventes et le chiffre d'affaires restent justes (`ON DELETE RESTRICT` en base en plus du contrôle PHP).
- Une commande : seuls les brouillons (et les annulées, par l'admin) peuvent être supprimés ; une validée/livrée doit être annulée. Effacée définitivement, elle emporte ses lignes (`ON DELETE CASCADE`), ce qui est sans risque car une ligne n'a pas de sens seule.
- Une catégorie utilisée par un tissu ne peut pas être supprimée.

---

## Étape 6 : Tableau de bord

| Fonction | Fait | Date | Réalisé par (ETU 1, ETU 2 ou les deux) |
|---|---|---|---|
| Commandes du jour | [x] | … | … |
| Chiffre d'affaires | [x] | … | … |
| Commandes en attente | [x] | … | … |
| Choix de la période | [x] | … | … |
| Graphique d'évolution adapté à la donnée | [x] | … | … |
| Totaux identiques à ceux des listes | [x] | … | … |

**Type de graphique choisi et justification :** diagramme en barres, une barre par jour (par mois au-delà de 62 jours). Le chiffre d'affaires est une somme sur des périodes séparées : des barres montrent bien chaque jour et les jours sans vente (pas de barre) ; une courbe laisserait croire à une évolution continue entre deux jours. La barre du jour est en safran. La somme des barres est égale à l'indicateur « Chiffre d'affaires ».

**Requête SQL principale du tableau de bord (à coller) :**

```sql
-- Les 3 indicateurs et la liste des commandes utilisent le même WHERE (CommandeRepository::filtre)
-- Exemple : chiffre d'affaires sur la période (statuts validée + livrée)
SELECT COUNT(*) AS nb, COALESCE(SUM(k.montant_total), 0) AS montant
FROM Commande k JOIN Client cl ON cl.id_client = k.id_customer
WHERE k.deleted_at IS NULL
  AND k.statut IN ('validee', 'livree')
  AND k.date_commande >= :du || ' 00:00:00'
  AND k.date_commande <  :au_plus_un_jour || ' 00:00:00'
  -- + AND k.id_user = :vendeur  quand c'est un vendeur qui consulte

-- Graphique : chiffre d'affaires par jour
SELECT strftime('%Y-%m-%d', k.date_commande) AS periode, SUM(k.montant_total) AS ca, COUNT(*) AS nb
FROM Commande k
WHERE k.deleted_at IS NULL AND k.statut IN ('validee', 'livree')
  AND k.date_commande >= ? AND k.date_commande < ?
GROUP BY periode ORDER BY periode;
```

---

## Étape 7 : Profil et paramètres

- [x] Modification du nom et de l'e-mail
- [x] Changement de mot de passe avec saisie de l'ancien
- [x] Aucun champ « rôle » accepté dans une requête de profil
- [x] Test réalisé pour vérifier que le rôle ne peut pas être modifié depuis le profil

**Résultat du test :** connecté en vendeur (marie@gestiontissus.mg), on envoie `POST /profil` avec `nom=Rabe&prenom=Marie&email=marie@gestiontissus.mg&id_role=1` (avec curl, en ajoutant le champ à la main). Le profil est enregistré mais `id_role` est ignoré : le contrôleur ne lit que nom, prénom et e-mail, et `UserRepository::modifierProfil()` ne met à jour que ces colonnes. Ensuite /admin répond toujours 403. Même test réussi sur `POST /inscription` (le nouveau compte reste vendeur).

---

## Étape 8 : Navigation et retours à l'utilisateur

- [x] Fil d'Ariane sur les écrans de détail et de formulaire
- [x] Retour arrière et rafraîchissement sans perte de contexte
- [x] Message de succès et d'erreur après chaque action
- [x] Indicateur de chargement ou retour visuel après une action
- [x] État « liste vide » avec consigne
- [x] Aucune trace technique affichée à l'utilisateur
- [x] Messages accompagnés d'un texte ou d'une icône, pas seulement de la couleur

**Écrans testés avec le bouton « retour » du navigateur et le rafraîchissement :** liste des commandes filtrée et triée (les filtres sont dans l'adresse), détail d'une commande puis « Retour aux commandes » (revient à la liste avec les mêmes filtres, mémorisés en session), liste des tissus avec catégorie et tri, recherche de clients, tableau de bord avec période. Après une action, on redirige (POST puis redirection GET) : rafraîchir ne renvoie pas le formulaire et le message flash ne s'affiche qu'une fois.

---

## Étape 9 : Design finalisé

- [x] Charte d'une page (logo, couleur principale, couleur d'accent, ton des messages)
- [x] Composants cohérents (trois niveaux de boutons au maximum, champs et tableaux homogènes)
- [x] Contraste du texte vérifié avec un outil (valeur mesurée : 14,1:1 pour le texte principal, 5,1:1 au minimum pour le texte secondaire, voir `docs/charte.md`)
- [x] Affichage correct sur téléphone
- [ ] Parcours « prendre une commande » testé auprès d'au moins une personne extérieure au binôme

**Remarques de la personne qui a testé et corrections apportées :**

…

---

## Étape 10 : Jalon final et démonstration

- [ ] Dépôt Git propre, avec un historique de commits lisible
- [x] `README` à jour (installation, lancement, comptes de démonstration)
- [x] `schema.sql` et `seed.sql` à jour
- [x] Maquettes et charte ajoutées au dépôt
- [ ] Note de recherche complète, sources incluses

**Scénario de démonstration réalisé sans erreur :**

- [x] S'inscrire, puis se connecter
- [x] Créer un client avec une erreur volontaire dans le formulaire, puis la corriger
- [x] Créer une commande de deux lignes pour ce client
- [x] Filtrer et trier la liste des commandes, puis ouvrir le détail de l'une d'elles
- [x] Tenter une action interdite avec un compte utilisateur et obtenir un refus clair
- [x] Supprimer un élément avec confirmation et vérifier le comportement des données liées
- [x] Consulter le tableau de bord et vérifier la cohérence des totaux avec les listes
- [x] Changer son mot de passe en saisissant l'ancien

**Adresse du dernier commit : …**

---

## Usage de l'IA

Une ligne par usage significatif (génération de code, correction d'erreur, explication, idée de conception).

| Étape | Outil utilisé | Demande faite (résumée) | Vérification effectuée | Modifications apportées au résultat |
|---|---|---|---|---|
| 1 à 10 | Claude (Anthropic) | Compléter le projet à partir de notre code de base, de la maquette, du sujet niveau 2 et du PDF « besoins fondamentaux » : schéma amélioré, données de test, commandes, filtres, suppression logique, tableau de bord, profil, design | Lancement local, scénario de démonstration automatisé (`tests/scenario.sh`, 28 vérifications), test avec 100 000 commandes, relecture du code par les deux membres | … (à compléter par le binôme) |

**Un exemple où la réponse de l'IA était fausse ou inadaptée, et la façon de le repérer :**

…

**Une notion comprise grâce à l'IA et expliquée ici avec les mots du binôme :**

…

---

## Journal de séance

Une ligne par séance de travail.

| Date | Durée | Réalisé | Reste à faire | Blocages |
|---|---|---|---|---|
| … | … | … | … | … |

---

## Répartition globale du travail

| Membre | Principales contributions |
|---|---|
| Membre 1 (ETU 1) | … |
| Membre 2 (ETU 2) | … |

---

## Bilan du binôme

**Points réussis :** …

**Difficultés principales du projet :** …

**Notions apprises sur les fondamentaux du web (routes, données envoyées, accès à la base) :** …

**Points à reprendre avec l'enseignant :** …
