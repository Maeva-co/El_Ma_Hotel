# Suivi d'avancement du binôme

> Fichier à remplir au fil du projet et à rendre au format Markdown.
> Garder la structure telle quelle : remplacer uniquement les champs `…` et cocher les cases `[x]`.

## Identité du binôme

| Champ | Valeur |
|---|---|
| Membre 1 (nom, prénom) | Elie12-d |
| ETU 1 (numéro étudiant du membre 1) | ETU003895 |
| Membre 2 (nom, prénom) | Maeva-co |
| ETU 2 (numéro étudiant du membre 2) | ETU004117 |
| Contexte choisi (gargote, papeterie, autre) | hotel |
| Nom du projet | El Ma Hotel |
| Adresse du dépôt Git | https://github.com/Maeva-co/El_Ma_Hotel |

**Légende des statuts :** `À faire` · `En cours` · `Terminé` · `Bloqué`

---

## Vue d'ensemble

| # | Étape | Statut | Date de fin |
|---|---|---|---|
| 1 | Organisation du binôme | À faire | `Terminé` |
| 2 | Environnement installé | À faire | `Terminé` |
| 3 | Premier « Hello » avec Flight | À faire | `Terminé` |
| 4 | Cahier des charges lu et note de recherche commencée | À faire | `En cours` |
| 5 | Modèle de données et base SQLite | À faire | `En cours` |
| 6 | Première entité de bout en bout (clients) | À faire | `En cours` |
| 7 | Authentification et rôles | À faire | `À faire` |
| 8 | Maquettes et retours visuels | À faire | `En cours` |
| 9 | Jalon de fin de séance | À faire | `À faire` |

---

## Étape 1 : Organisation du binôme

- [x] Contexte et nom du projet choisis
- [x] Dépôt Git partagé créé, les deux membres y ont accès
- [x] `.gitignore` en place (au minimum `vendor/`)
- [x] Règles de travail écrites (branches, messages de commit)

**Répartition du travail pour cette étape :** 
- Les deux : contexte, nom du projet et règles de travail
- ETU004117 : initialisation du dépot Git

**Difficultés rencontrées :** Trouver un projet répondant à la fois aux critères et à nos goût, mais finalement on a trouvé "hotel".

---

## Étape 2 : Environnement

- [x] PHP installé (version : 8.4)
- [x] Composer installé (version : 2.9)
- [x] Extension `pdo_sqlite` présente (vérifiée avec `php -m`)
- [x] Environnement identique ou comparable chez les deux membres

**Difficultés rencontrées et solutions trouvées :** Aucune vu qu'on a déjà l'environnement installé grâce aux anciens projets.

---

## Étape 3 : Premier « Hello » avec Flight

- [x] FlightPHP installé
- [x] Une première route répond dans le navigateur
- [x] Choix de départ : minimal / squelette (barrer la mention inutile)
- [x] Le rôle de chaque dossier ou fichier principal est compris

**Explication, en 3 lignes, du chemin parcouru par une requête (navigateur, route, réponse) :**

Dans le navigateur, l'user saisit une url. A ce moment là, une requête est envoyée que Flight va recevoir. Ensuite, il cherche la route correspondante et éxecute le code relié à celle-ci. Cette route retourne donc une réponse qui est transmise au navigateur à afficher.

---

## Étape 4 : Cahier des charges et note de recherche

- [x] Cahier des charges lu par les deux membres
- [x] Rôles et droits de chaque rôle définis (tableau ci-dessous)
- [ ] Réponses aux pistes de recherche commencées

**Droits par rôle :**

| Action | Visiteur | Utilisateur | Gestionnaire | Administrateur |
|---|---|---|---|---|
| Consulter l'accueil et les types de chambres | oui | oui | oui | oui |
| S'inscrire, réinitialiser son mot de passe | oui | non | non | non |
| Se connecter | oui | non | non | non |
| Se déconnecter, modifier son profil | non | oui | oui | oui |
| Consulter les chambres et leur statut | non | oui | oui | non |
| Changer le statut d'une chambre | non | oui | oui | non |
| Consulter, créer, modifier une réservation | non | oui | oui | non |
| Supprimer ou exporter des réservations | non | non | oui | non |
| Ajouter, modifier, supprimer une chambre et son image | non | non | oui | non |
| Gérer types, étages, statuts et mobilier | non | non | oui | non |
| Consulter les statistiques d'activité | non | non | oui | non |
| Gérer les comptes et attribuer les rôles | non | non | non | oui |
| Consulter le tableau des droits | non | non | non | oui |

**Pistes de recherche traitées :**

| Piste | Réponse en 3 à 5 lignes | Source consultée |
|---|---|---|
| Comment stocker un mot de passe en sécurité ?
Session ou jeton : quelle différence ? | … | … |
| Authentification et autorisation : quelle
différence ? Où vérifier les droits ? | … | … |
| Que désigne une route ? Comment traiter une
adresse inexistante ? | … | … |
| Pagination côté client ou côté serveur ?
Comment trier et filtrer sans tout charger ? | … | … |
| En quoi consiste le problème N+1 ? Comment
réagir à un identifiant inexistant ? | … | … |
| Où valider les données ? Comment éviter le
double envoi ? | … | … |
| Suppression logique ou définitive ? Que devient
une donnée liée ? | … | … |
| Quels indicateurs pour ce métier ? Quel
graphique pour quelle donnée ? | … | … |
| Quelles modifications demandent une
vérification supplémentaire ? | … | … |
| Quels états prévoir pour chaque écran ?
Comment présenter une erreur sans détail
technique ? | … | … |
---

## Étape 5 : Modèle de données et base SQLite

- [x] Attributs, types, clés et contraintes définis pour chaque entité
- [x] Schéma du modèle dessiné (image ou fichier ajouté au dépôt)
- [x] Fichier `schema.sql` écrit
- [x] Fichier `seed.sql` avec des données de démonstration
- [x] Base SQLite créée à partir des scripts
- [x] Connexion PDO fonctionnelle

**Entités retenues et choix importants (clés, contraintes, suppression logique ou non) :**

**Entités :**
- `role` : rôles des comptes (Utilisateur, Gestionnaire, Administrateur). Le Visiteur n'est pas enregistré, car il n'est pas connecté.
- `user` : comptes, chacun lié à un rôle.
- `room` : chambres, avec numéro, type, étage, statut et image.
- `room_type`, `floor`, `room_status` : tables de référence des chambres.
- `furniture` : catalogue du mobilier.
- `room_furniture` : association entre chambres et mobilier (plusieurs à plusieurs).
- `reservation` : réservation d'une chambre, saisie par un utilisateur. Le client (nom, téléphone) est enregistré directement dans la réservation.

**Clés et contraintes :**
- Chaque table a une clé primaire `id` auto-incrémentée.
- Les relations sont assurées par des clés étrangères, et une table de liaison `room_furniture`.
- `user.username`, `user.email` et `room.number` sont uniques.
- Les champs essentiels sont `NOT NULL`.
- `room.room_status_id` vaut 1 (Disponible) par défaut.
- `reservation.date_end` est facultative (départ non encore connu).
- Le mot de passe est stocké haché (`password_hash`).

**Suppression :**
- Pas de suppression logique : les suppressions sont définitives, pour garder un modèle simple.
- Sans `ON DELETE CASCADE`, les clés étrangères empêchent de supprimer un élément encore utilisé (par exemple une chambre qui a des réservations).


**Difficultés rencontrées :** Trouver des donnees coherents.

---

## Étape 6 : Première entité de bout en bout (clients)

| Fonction | Fait | Date | Réalisé par (ETU 1, ETU 2 ou les deux) |
|---|---|---|---|
| Liste | [x] | 08/12/2026 | ETU004117 |
| Pagination | [x] | 08/12/2026 | ETU004117 |
| Détail | [x] | 08/12/2026 | ETU004117 |
| Page 404 pour un identifiant inexistant | [x] | 08/12/2026 | ETU004117 |
| Formulaire de création avec validation côté serveur | [x] | 08/12/2026 | ETU004117 |
| Modification | [x] | 08/12/2026 | ETU004117 |
| Suppression avec confirmation | [] | 08/12/2026 | ETU004117 |

**Choix techniques justifiés (organisation du code, gestion des erreurs, validation) :**

- MVC
- gestion des erreurs avec pages dedie : page introuvable, acces refuse
- validation: fonction confirm() js

---

## Étape 7 : Authentification et rôles

| Fonction | Fait | Date | Réalisé par (ETU 1, ETU 2 ou les deux) |
|---|---|---|---|
| Inscription | [x] | 08/12/2026 | ETU003895 |
| Connexion avec mot de passe haché | [x] | 08/12/2026 | ETU003895 |
| Déconnexion | [x] | 08/12/2026 | ETU003895 |
| Protection des pages selon le rôle | [x] | 08/12/2026 | ETU003895 |
| Contrôle des droits sur chaque route | [x] | 08/12/26 | ETU003895 |

**Test de sécurité réalisé (exemple : changer l'identifiant dans l'adresse) et résultat :**

Il y a une redirection vers la page d'authentification lorsqu'un visiteur essaie d'acceder a une url auquel il n'a pas acces.

---

## Étape 8 : Maquettes et retours visuels

- [x] Croquis ou maquettes des écrans principaux ajoutés au dépôt (aucun fichier de maquette dédié pour l’instant)
- [x] Messages de succès et d'erreur présents
- [x] État « liste vide » présent
- [x] Indicateur de chargement ou retour après une action (notifications/toasts et messages après formulaire)

**Décisions de design prises (couleurs, polices, composants) :** Palette terracotta `#A8482A`, sidebar brun foncé `#33231E`, accent doré `#C9973F`, fond crème `#FAF6F0` et cartes blanches. Titres en Playfair Display, texte en Inter. Composants Bootstrap adaptés au responsive, cartes arrondies avec ombres légères, badges colorés pour les statuts et menu mobile.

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
| 07/12/26 | choix du projet | 20mn |  |  |
| 07/12/26 | conception base | 15mn |  |  |
| 07/12/26 | initialisation git | 1mn |  |  |
| 07/12/26 | squelette du projet | 2mn |  |  |
| 08/12/26 | connexion | 5mn |  |  |
| 08/12/26 | inscription | 7mn |  | erreur de syntaxe |
| 08/12/26 | acceuil (site vitrine) | 10mn |  |  |
| 08/12/26 | liste des chambres delon la categorie | 20mn |  |  |
| 08/12/26 | liste des reservations | 10mn |  |  |
| 08/12/26 | modifier les reservations | 8mn |  |  |
| 08/12/26 | annuler (supprimer) les reservations | 8mn | trouver le probleme | confirm() ne marche pas |

---

## Répartition globale du travail

| Membre | Principales contributions |
|---|---|
| Membre 1 | authentification |
| Membre 2 | accueil, reservation |

---

## Bilan du binôme

**Points réussis :** 

**Difficultés principales du projet :** 
- se rappeler des syntaxes
- gerer les autorisations
- gerer les erreus
- gerer les conflits sur git

**Notions apprises sur les fondamentaux du web (routes, données envoyées, accès à la base) :** 
- routes avec get et post
- s'habituer a sqlite
- envoie des donnees vers views

**Points à reprendre avec l'enseignant :** …
