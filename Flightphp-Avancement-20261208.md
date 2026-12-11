# Suivi d'avancement du binôme : niveau 2 

> Fichier à remplir au fil du projet et à rendre au format Markdown.
> Garder la structure telle quelle : remplacer uniquement les champs `…` et cocher les cases `[x]`.
> L'usage de l'IA est autorisé. Chaque usage se déclare dans la section « Usage de l'IA » et chaque code généré doit être compris, testé et expliqué par les deux membres.

## Identité du binôme

| Champ | Valeur |
|---|---|
| Membre 1 (user git) | kolyy-dv|
| ETU 1 (numéro étudiant du membre 1) | 4127 |
| Membre 2 (user git) | Harenasoa |
| ETU 2 (numéro étudiant du membre 2) | 4192 |
| Contexte choisi (gargote, papeterie, autre) | Gestion de tissu |
| Nom du projet | TissTrack|
| Adresse du dépôt Git | https://github.com/Harenasoa/Projet_Gestiontissu.git |

**Légende des statuts :** `À faire` · `En cours` · `Terminé` · `Bloqué`

---

## Prérequis : niveau 1 validé

- [x] Inscription, connexion et déconnexion fonctionnent (mot de passe haché)
- [x] Les rôles et la protection des routes fonctionnent
- [x] Les clients : liste, détail, création, modification et suppression avec confirmation
- [x] La base SQLite se recrée à partir de `schema.sql` et `seed.sql`
- [ ] Le `README` permet de lancer le projet

**Points du niveau 1 encore fragiles à corriger avant de continuer :** …

---

## Vue d'ensemble

| # | Étape | Statut | Date de fin |
|---|---|---|---|
| 1 | Produits et catégories | À faire |12-08-26|
| 2 | Commandes et lignes de commande | À faire | 12-08-26 |
| 3 | Tri, recherche et filtres | À faire | 12-08-26 |
| 4 | Formulaires complets | À faire | 12-08-26 |
| 5 | Suppression logique et suppression définitive | À faire | 12-08-26 |
| 6 | Tableau de bord | À faire |  12-09-26|
| 7 | Profil et paramètres | À faire | 12-09-26 |
| 8 | Navigation et retours à l'utilisateur | À faire | 12-08-26 |
| 9 | Design finalisé | À faire |  |
| 10 | Jalon final et démonstration | À faire | |

---

## Étape 1 : Produits et catégories

| Fonction | Fait | Date | Réalisé par (ETU 1, ETU 2 ou les deux) |
|---|---|---|---|
| Tables `Category` et `Product` ajoutées au schéma | [x] | 12-08-26| 4127 |
| Liste des produits avec leur catégorie | [x] | 12-08-26 | 4127  |
| Détail d'un produit | [x] | 12-08-26 | 4127 |
| Création et modification d'un produit (prix, stock, catégorie) | [x] |  12-08-26 | 4127|
| Droits : lecture pour l'utilisateur, écriture pour le gestionnaire | [x] | 12-08-26| 4127 |

**Choix de modélisation justifiés (clés étrangères, contraintes sur le prix et le stock) :**

…

---

## Étape 2 : Commandes et lignes de commande

| Fonction | Fait | Date | Réalisé par (ETU 1, ETU 2 ou les deux) |
|---|---|---|---|
| Tables `Order` et `OrderLine` ajoutées au schéma | [x] | 07-08-26 | 4127 |
| Création d'une commande avec plusieurs lignes | [x] | 12-08-26 | 4192|
| Prix unitaire copié dans la ligne (`unit_price`) | [x] | 12-08-26| 4192 |
| Total de la commande recalculé à chaque modification des lignes | [x] | 12-08-26 | 4192 |
| Statuts (draft, validated, delivered, cancelled) et changements de statut | [x] | 12-08-26 | 4192 |
| Liste et détail d'une commande avec le client et les lignes | [x] | 12-08-26 | 4192 |
| Un utilisateur ne modifie que ses propres commandes | [x] | 12-09-26 | 4192 |
| Annulation d'une commande par le gestionnaire | [x] | 12-09-26 | 4192|

**Explication en 3 lignes : comment le total d'une commande est calculé et pourquoi le prix unitaire est copié :**

…

**Test réalisé pour vérifier la règle des droits (exemple : un utilisateur ouvre la commande d'un autre) et résultat :**

…

---

## Étape 3 : Tri, recherche et filtres

| Fonction | Fait | Date | Réalisé par (ETU 1, ETU 2 ou les deux) |
|---|---|---|---|
| Tri par colonne sur l'ensemble des données (côté serveur) | [x] | 12-08-26| 4127 |
| Recherche textuelle avec délai de déclenchement | [x] |12-08-26 | 4127 |
| Filtres (statut, date, catégorie) | [x] | 12-09-26| 4127 |
| Paramètres de tri, de recherche et de filtre conservés dans l'adresse | [x] | 12-09-26 | 4127 |
| Message clair quand aucun résultat ne correspond | [x] | 12-09-26 | 4127 |

**Explication en 3 lignes : chemin d'un filtre depuis la page jusqu'à la requête SQL :**

…

**Test avec un grand nombre de lignes (nombre utilisé, temps constaté) :** …

---

## Étape 4 : Formulaires complets

- [x] Message d'erreur affiché près du champ concerné
- [x] Saisie conservée après une erreur
- [x] Protection contre le double envoi (bouton désactivé ou jeton)
- [x] Validation côté serveur au moins aussi stricte que côté client
- [x] Règles de validation de chaque formulaire listées dans le tableau ci-dessous

| Formulaire | Règles de validation | Message d'erreur affiché |
|---|---|---|
| Inscription  |  mot de passe ≥ 8 caractères avec une lettre et un chiffre ; confirmation identique|  La confirmation ne correspond pas au mot de passe,Le mot de passe doit contenir au moins une lettre et un chiffre.|
| Connexion  | E-mail et mot de passe remplis|   Email ou mot de passe incorrect|
| Client  |Nom obligatoire,prénom ≥ 2 si rempli,téléphone(8 a 15 chiffres)|  nom obligatoire,   Le téléphone doit contenir entre 8 et 15 chiffres |
| Tissu(produit)  |Nom 2 à 80 ; catégorie existante ; prix > 0 et ≤ 10 000 000 ; stock ≥ 0 ; seuil ≥ 0 ; couleur/matière existantes si choisies ; description ≤ 255|  nom obligatoire,   Le téléphone doit contenir entre 8 et 15 chiffres |
|Nouvelle commande|Client existant et non supprimé , au moins une ligne ; tissu vendable |  choisir un client pour enregistrer la commande,Ajoutez au moins une ligne un tissu et une quantité|
|Ligne de commande (ajout / quantité)|Commande en brouillon ; mêmes règles de quantité | Cette commande n'est plus un brouillon : ses lignes ne peuvent plus être modifiées|
|Validation d'une commande| Au moins une ligne ; stock suffisant pour chaque tissu |  Stock insuffisant pour « Soie sauvage » : 4 m disponibles, 10 m demandés|
|Mot de passe| Au moins une ligne ; stock suffisant pour chaque tissu |  Stock insuffisant pour « Soie sauvage » : 4 m disponibles, 10 m demandés|




---

## Étape 5 : Suppression logique et suppression définitive

- [x] Champ `deleted_at` présent sur les entités concernées
- [x] La suppression normale remplit `deleted_at` au lieu d'effacer la ligne
- [x] Les listes et les recherches ignorent les lignes supprimées
- [x] Suppression définitive réservée à l'administrateur
- [x] Règle appliquée aux données liées (blocage, cascade ou autre) documentée

**Règle choisie pour les données liées et justification :**

deleted_at il y en a dans le fichier Client, Produit et Commande

-Suppression normale d'un client ou d'un tissu:
bloquee tant qu'il a des commandes en cours (brouillon ou validee), car on ne peut pas livrer a un client effacé ni valider un tissu retire

-Suppression définitive (administrateur, depuis la corbeille):
bloquee si le client ou le tissu apparaît dans au moins une commande, pour que l'historique des ventes et le chiffre d'affaires restent justes

-Une commande : seuls les brouillons (et les annulees, par l'admin) peuvent être supprimes ; une validée/livree doit être annulée. Effacée définitivement, elle emporte ses lignes


---

## Étape 6 : Tableau de bord

| Fonction | Fait | Date | Réalisé par (ETU 1, ETU 2 ou les deux) |
|---|---|---|---|
| Commandes du jour | [x] | 12-09-26 | 4192 |
| Chiffre d'affaires | [x] | 12-09-26  | 4192
| Commandes en attente | [x] | 12-09-26  | 4192 |
| Choix de la période | [x] | 12-09-26  | 4192 |
| Graphique d'évolution adapté à la donnée | [x] | 12-09-26  | 4192|
| Totaux identiques à ceux des listes | [x] | 12-09-26  | 4192 |

**Type de graphique choisi et justification :** 


**Requête SQL principale du tableau de bord (à coller) :**
 diagramme en barres, une barre par jour (par mois au-delà de 62 jours). Le chiffre d'affaires est une somme sur des périodes séparées : des barres montrent bien chaque jour et les jours sans vente (pas de barre) ; une courbe laisserait croire à une évolution continue entre deux jours. La barre du jour est en safran. La somme des barres est égale à l'indicateur « Chiffre d'affaires ».
```sql
…
```

---

## Étape 7 : Profil et paramètres

- [x] Modification du nom et de l'e-mail
- [x] Changement de mot de passe avec saisie de l'ancien
- [x] Aucun champ « rôle » accepté dans une requête de profil
- [x] Test réalisé pour vérifier que le rôle ne peut pas être modifié depuis le profil

**Résultat du test :** …
il faut se connecter en tant qu"utilisateur par exmple  marie@gestiontissus.mg . Les informations sont envoye POST /profil , du coup le profil est enregistre mais ignore car le controleur ne lit que le nom ,le prenomet l"email et ne met a jour que ses colonnes
---

## Étape 8 : Navigation et retours à l'utilisateur

- [x] Fil d'Ariane sur les écrans de détail et de formulaire
- [x] Retour arrière et rafraîchissement sans perte de contexte
- [x] Message de succès et d'erreur après chaque action
- [x] Indicateur de chargement ou retour visuel après une action
- [x] État « liste vide » avec consigne
- [x] Aucune trace technique affichée à l'utilisateur
- [x] Messages accompagnés d'un texte ou d'une icône, pas seulement de la couleur

**Écrans testés avec le bouton « retour » du navigateur et le rafraîchissement :** 
 liste des commandes filtree et triee (les filtres sont dans l'adresse), detail d'une commande puis « Retour aux commandes » (revient à la liste avec les mêmes filtres, mémorisés en session), liste des tissus avec categorie et tri, recherche de clients, tableau de bord . Apres une action, on redirige (POST puis redirection GET) : rafraichir ne renvoie pas le formulaire et le message ne s'affiche qu'une fois.



---

## Étape 9 : Design finalisé

- [x] Charte d'une page (logo, couleur principale, couleur d'accent, ton des messages)
- [x] Composants cohérents (trois niveaux de boutons au maximum, champs et tableaux homogènes)
- [ ] Contraste du texte vérifié avec un outil (valeur mesurée : …)
- [x] Affichage correct sur téléphone
- [ ] Parcours « prendre une commande » testé auprès d'au moins une personne extérieure au binôme

**Remarques de la personne qui a testé et corrections apportées :**

…

---

## Étape 10 : Jalon final et démonstration

- [ ] Dépôt Git propre, avec un historique de commits lisible
- [ ] `README` à jour (installation, lancement, comptes de démonstration)
- [ ] `schema.sql` et `seed.sql` à jour
- [ ] Maquettes et charte ajoutées au dépôt
- [ ] Note de recherche complète, sources incluses

**Scénario de démonstration réalisé sans erreur :**

- [ ] S'inscrire, puis se connecter
- [ ] Créer un client avec une erreur volontaire dans le formulaire, puis la corriger
- [ ] Créer une commande de deux lignes pour ce client
- [ ] Filtrer et trier la liste des commandes, puis ouvrir le détail de l'une d'elles
- [ ] Tenter une action interdite avec un compte utilisateur et obtenir un refus clair
- [ ] Supprimer un élément avec confirmation et vérifier le comportement des données liées
- [ ] Consulter le tableau de bord et vérifier la cohérence des totaux avec les listes
- [ ] Changer son mot de passe en saisissant l'ancien

**Adresse du dernier commit : …**

---

## Usage de l'IA

Une ligne par usage significatif (génération de code, correction d'erreur, explication, idée de conception).

| Étape | Outil utilisé | Demande faite (résumée) | Vérification effectuée | Modifications apportées au résultat |
|---|---|---|---|---|
| … | … | … | … | … |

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
