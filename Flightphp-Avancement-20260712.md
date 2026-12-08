# Suivi d'avancement du binôme

> Fichier à remplir au fil du projet et à rendre au format Markdown.
> Garder la structure telle quelle : remplacer uniquement les champs `…` et cocher les cases `[x]`.

## Identité du binôme

| Champ | Valeur |
|---|---|
| Membre 1 (nom, prénom) |kolyy-dv|
| ETU 1 (numéro étudiant du membre 1) | ETU004127 |
| Membre 2 (nom, prénom) |Harenasoa |
| ETU 2 (numéro étudiant du membre 2) | ETU004192|
| Contexte choisi (gargote, papeterie, autre) |Gestion de tissu |
| Nom du projet |  |
| Adresse du dépôt Git | https://github.com/Harenasoa/Projet_Gestiontissu.git |

**Légende des statuts :** `À faire` · `En cours` · `Terminé` · `Bloqué`

---

## Vue d'ensemble

| # | Étape | Statut | Date de fin |
|---|---|---|---|
| 1 | Organisation du binôme | En cours | 07-12-26 |
| 2 | Environnement installé | Terminé | 07-12-26 |
| 3 | Premier « Hello » avec Flight |Terminé | 07-12-26|
| 4 | Cahier des charges lu et note de recherche commencée |Termine  | 07-12-26 |
| 5 | Modèle de données et base SQLite | Terminé| 07-12-26 |
| 6 | Première entité de bout en bout (clients) | Terminé | 07-12-26 |
| 7 | Authentification et rôles | À faire | 07-12-26|
| 8 | Maquettes et retours visuels | À faire | 07-12-26|
| 9 | Jalon de fin de séance | À faire | 07-12-26 |

---

## Étape 1 : Organisation du binôme

- [x] Contexte et nom du projet choisis
- [x] Dépôt Git partagé créé, les deux membres y ont accès
- [x] `.gitignore` en place (au minimum `vendor/`)
- [] Règles de travail écrites (branches, messages de commit)

**Répartition du travail pour cette étape :** 
 Dépôt Git partagé créé, les deux membres y ont accès [4192]
 `.gitignore` en place (au minimum `vendor/`) [4127]


**Difficultés rencontrées :** 


---

## Étape 2 : Environnement

- [x] PHP installé (version : …)
- [x] Composer installé (version : …)
- [x] Extension `pdo_sqlite` présente (vérifiée avec `php -m`)
- [x] Environnement identique ou comparable chez les deux membres

**Difficultés rencontrées et solutions trouvées :** …

---

## Étape 3 : Premier « Hello » avec Flight

- [x] FlightPHP installé
- [x] Une première route répond dans le navigateur
- [ ] Choix de départ : minimal / squelette (barrer la mention inutile)
- [x] Le rôle de chaque dossier ou fichier principal est compris

**Explication, en 3 lignes, du chemin parcouru par une requête (navigateur, route, réponse) :**

 Elle passe par l'index.php puis est rediriges vers route qui va appeler une fonction dans le controller pour finalement l'afficher dans une vue
…

---

## Étape 4 : Cahier des charges et note de recherche

- [x] Cahier des charges lu par les deux membres
- [x] Rôles et droits de chaque rôle définis (tableau ci-dessous)
- [x] Réponses aux pistes de recherche commencées

**Droits par rôle :**

| Action | Visiteur | Utilisateur | Gestionnaire | Administrateur |
|---|---|---|---|---|
|Consulter la connexion	|Oui	|Oui	|Oui	|Oui|
Consulter les clients	|Non	|Oui	|Oui	|Oui
Ajouter/modifier un client	|Non	|Oui	|Oui	|Oui
Supprimer un client	|Non	|Non	|Oui	|Oui
Consulter les tissus	|Non	|Oui	|Oui	|Oui
Ajouter/modifier un tissu	|Non	|Non	|Oui	|Oui
Supprimer un tissu	|Non	|Non	|Oui	|Oui
Créer une commande	|Non	|Oui	|Oui	|Oui
Consulter les commandes	|Non	|Oui	|Oui	|Oui
Modifier le statut d'une commande	|Non	|Non	|Oui	|Oui
Consulter le tableau de bord	|Non	|Non	|Oui	|Oui
Gérer les comptes et les rôles	|Non	|Non	|Non	|Oui


**Pistes de recherche traitées :**

| Piste | Réponse en 3 à 5 lignes | Source consultée |
|---|---|---|
| Authentification | Un mot de passe ne doit pas etre enregistrer en texte directement dans la base, il faut le hasher  | |
|Autorisation| Consiste a definir  les pages auquels un utilisateur a acces, l"authentification verifie l"identite d"un utilisateur avant de le donner l'acces a l' application | |

---

## Étape 5 : Modèle de données et base SQLite

- [x] Attributs, types, clés et contraintes définis pour chaque entité
- [A faire] Schéma du modèle dessiné (image ou fichier ajouté au dépôt)
- [x] Fichier `schema.sql` écrit
- [x] Fichier `seed.sql` avec des données de démonstration
- [x] Base SQLite créée à partir des scripts
- [x] Connexion PDO fonctionnelle

**Entités retenues et choix importants (clés, contraintes, suppression logique ou non) :**

…

**Difficultés rencontrées :** …

---

## Étape 6 : Première entité de bout en bout (clients)

| Fonction | Fait | Date | Réalisé par (ETU 1, ETU 2 ou les deux) |
|---|---|---|---|
| Liste | [x] | 07-12-26 | 4127 |
| Pagination | [x] | 07-12-26 | 4127 |
| Détail | [x] | 07-12-26 | 4127 |
| Page 404 pour un identifiant inexistant | [x] | 07-12-26 | 4127 |
| Formulaire de création avec validation côté serveur | [x] | 07-12-26 | 4127 |
| Modification | [x] | 07-12-26 | 4127 |
| Suppression avec confirmation | [x] | 07-12-26 | 4127 |

**Choix techniques justifiés (organisation du code, gestion des erreurs, validation) :**
J'ai fait toutes les fonctions qui ont un rapport avec la base (requettes sql) dans ClientRepository et ClientController ne sert plus qu'a afficher les views et appeler ces fonctions par rapport aux routes, pour la gestion des erreurs, les verifications et creations des messages d'erreur se font dans service ClientValidation dans une seule fonction valider que l'on va ensuite appeler dans la fonction store du controller 
…

---

## Étape 7 : Authentification et rôles

| Fonction | Fait | Date | Réalisé par (ETU 1, ETU 2 ou les deux) |
|---|---|---|---|
| Inscription | [x] | 07-12-26 | 4192 |
| Connexion avec mot de passe haché | [x] | 07-12-26 | 4192 |
| Déconnexion | [x] | 07-12-26 | 4192 |
| Protection des pages selon le rôle | [x] | 07-12-26 | 4192 |
| Contrôle des droits sur chaque route | [x] | 07-12-26 | 4192 |

**Test de sécurité réalisé (exemple : changer l'identifiant dans l'adresse) et résultat :**

…

---

## Étape 8 : Maquettes et retours visuels

- [ ] Croquis ou maquettes des écrans principaux ajoutés au dépôt
- [x] Messages de succès et d'erreur présents
- [ ] État « liste vide » présent
- [ ] Indicateur de chargement ou retour après une action

**Décisions de design prises (couleurs, polices, composants) :** …
Pour les messages qui s'affichent :
cree , modifie ,supprime en vert pour indiquer que l'action a bien ete effectuer
supprimer un client qui a une commande en rouge pour indique l'interdiction 
---

## Étape 9 : Jalon de fin de séance

- [x] Dépôt Git propre, avec un historique de commits lisible
- [x] `README` expliquant comment installer et lancer le projet
- [x] Base SQLite créée par script
- [x] Liste des clients affichée depuis la base

**Adresse du dernier commit : …**

---

## Journal de séance

Une ligne par séance de travail.

| Date | Durée | Réalisé | Reste à faire | Blocages |
|---|---|---|---|---|
| 07-12-26 | 12h |  | … | … |

---

## Répartition globale du travail

| Membre | Principales contributions |
|---|---|
| Membre 1 | … |
| Membre 2 | … |

---

## Bilan du binôme

**Points réussis :** …

**Difficultés principales du projet :** …

**Notions apprises sur les fondamentaux du web (routes, données envoyées, accès à la base) :** …

**Points à reprendre avec l'enseignant :** …
