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
| 1 | Organisation du binôme | Terminé | 07/12/26 |
| 2 | Environnement installé | Terminé | `07/12/26 |
| 3 | Premier « Hello » avec Flight | Terminé | 07/12/26 |
| 4 | Cahier des charges lu et note de recherche commencée | 07/12/26 | `Terminé` |
| 5 | Modèle de données et base SQLite | Terminé | 08/12/26 |
| 6 | Première entité de bout en bout (clients) | Terminé | 10/12/26 |
| 7 | Authentification et rôles | Terminé | 08/12/26 |
| 8 | Maquettes et retours visuels | Terminé | 08/12/26 |
| 9 | Jalon de fin de séance | Terminé | 08/12/26 |

---

## Étape 1 : Organisation du binôme

- [x] Contexte et nom du projet choisis
- [x] Dépôt Git partagé créé, les deux membres y ont accès
- [x] `.gitignore` en place (au minimum `vendor/`)
- [x] Règles de travail écrites (branches, messages de commit)

**Répartition du travail pour cette étape :** 
- Les deux : contexte, nom du projet et règles de travail
- ETU 2 : initialisation du dépot Git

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
- [x] Réponses aux pistes de recherche commencées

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
| Consulter la liste et le détail des clients | non | oui | oui | oui |
| Ajouter ou modifier un client | non | oui | oui | oui |
| Supprimer les clients | non | non | oui | oui |

**Pistes de recherche traitées :**

| Piste | Réponse en 3 à 5 lignes | Source consultée |
|---|---|---|
| Comment stocker un mot de passe en sécurité ? Session ou jeton : quelle différence ? | Ne jamais stocker le mot de passe en clair : on stocke son hash, calculé avec un algorithme lent et un sel (Argon2id ou bcrypt).<br>Session : le serveur garde l'état de connexion, le navigateur ne garde qu'un identifiant (cookie).<br>Jeton (JWT) : l'état est dans un jeton signé que le client renvoie à chaque requête.<br>La session se révoque facilement, le jeton est plus pratique pour les API mais plus difficile à annuler. | https://cheatsheetseries.owasp.org/cheatsheets/Password_Storage_Cheat_Sheet.html<br>https://cheatsheetseries.owasp.org/cheatsheets/Session_Management_Cheat_Sheet.html<br>https://jwt.io/introduction |
| Authentification et autorisation : quelle différence ? Où vérifier les droits ? | L'authentification vérifie qui est l'utilisateur (identifiant + mot de passe).<br>L'autorisation vérifie ce qu'il a le droit de faire (lire, modifier, supprimer).<br>Les droits se vérifient toujours côté serveur, à chaque requête.<br>Cacher un bouton côté client ne protège pas : ce n'est que du confort visuel. | https://cheatsheetseries.owasp.org/cheatsheets/Authorization_Cheat_Sheet.html<br>https://developer.mozilla.org/fr/docs/Web/HTTP/Authentication |
| Que désigne une route ? Comment traiter une adresse inexistante ? | Une route relie une adresse (URL) et une méthode HTTP (GET, POST...) à un traitement du serveur.<br>Exemple : GET /produits affiche la liste des produits.<br>Si l'adresse n'existe pas, le serveur renvoie une erreur 404.<br>On affiche alors une page claire avec un lien de retour vers l'accueil. | https://developer.mozilla.org/fr/docs/Web/HTTP/Status/404 |
| Pagination côté client ou côté serveur ? Comment trier et filtrer sans tout charger ? | Côté serveur dès que les données sont nombreuses : on ne charge qu'une page à la fois.<br>Le client envoie des paramètres : ?page=2&tri=nom&filtre=actif.<br>Le tri et le filtre sont faits par la base de données (SQL), pas par le navigateur.<br>Côté client, seulement pour une petite liste. | https://docs.stripe.com/api/pagination<br>https://use-the-index-luke.com/no-offset |
| En quoi consiste le problème N+1 ? Comment réagir à un identifiant inexistant ? | N+1 : on fait 1 requête pour la liste, puis 1 requête de plus pour chaque élément (ses relations).<br>Cela ralentit fortement l'application.<br>Solution : charger les relations en une seule fois (jointure ou eager loading).<br>Identifiant inexistant : on renvoie une erreur 404, jamais un plantage (500). | https://docs.djangoproject.com/en/stable/ref/models/querysets/#select-related<br>https://laravel.com/docs/eloquent-relationships#eager-loading |
| Où valider les données ? Comment éviter le double envoi ? | On valide côté client pour aider l'utilisateur, et toujours côté serveur car c'est lui qui fait foi.<br>Double envoi : désactiver le bouton après le premier clic.<br>Côté serveur : utiliser un jeton à usage unique ou rediriger après l'envoi (Post/Redirect/Get).<br>Pour les paiements, utiliser une clé d'idempotence. | https://cheatsheetseries.owasp.org/cheatsheets/Input_Validation_Cheat_Sheet.html<br>https://en.wikipedia.org/wiki/Post/Redirect/Get<br>https://docs.stripe.com/api/idempotent_requests |
| Suppression logique ou définitive ? Que devient une donnée liée ? | Suppression logique : on marque la ligne comme supprimée (champ deleted_at), on peut la restaurer.<br>Suppression définitive : la ligne est effacée pour de bon (utile pour le RGPD).<br>Donnée liée : CASCADE la supprime aussi, SET NULL vide le lien, RESTRICT bloque la suppression.<br>Le choix dépend de l'importance de l'historique. | https://www.postgresql.org/docs/current/ddl-constraints.html#DDL-CONSTRAINTS-FK |
| Quels indicateurs pour ce métier ? Quel graphique pour quelle donnée ? | Indicateurs : ceux qui mesurent l'activité (chiffre d'affaires, nombre de commandes, stock, taux de retour...).<br>Courbe : évolution dans le temps.<br>Barres : comparaison entre catégories.<br>Camembert : parts d'un total (peu de catégories).<br>Histogramme : répartition des valeurs. | https://www.data-to-viz.com/ |
| Quelles modifications demandent une vérification supplémentaire ? | Les actions sensibles : changer le mot de passe, l'e-mail ou la double authentification.<br>Aussi : supprimer le compte, modifier des droits, valider un paiement.<br>On redemande alors le mot de passe actuel ou un code reçu (OTP).<br>Cela protège le compte si la session est volée ou laissée ouverte. | https://cheatsheetseries.owasp.org/cheatsheets/Authentication_Cheat_Sheet.html |
| Quels états prévoir pour chaque écran ? Comment présenter une erreur sans détail technique ? | États à prévoir : chargement, vide (aucune donnée), succès et erreur.<br>Message d'erreur simple, en langage courant : « Une erreur est survenue, veuillez réessayer ».<br>Proposer une action (bouton Réessayer).<br>Ne jamais afficher de code, de requête SQL ou de chemin de fichier : le détail va dans les journaux du serveur. | https://www.nngroup.com/articles/error-message-guidelines/<br>https://cheatsheetseries.owasp.org/cheatsheets/Error_Handling_Cheat_Sheet.html |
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
- `reservation` : réservation d'une chambre, saisie par un utilisateur.
- `client`: on y trouve les informations des clients.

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
| Liste | [x] | 10/12/2026 | ETU 2 |
| Pagination | [x] | 10/12/2026 | ETU 2 |
| Détail | [x] | 10/12/2026 | ETU 2 |
| Page 404 pour un identifiant inexistant | [x] | 10/12/2026 | ETU 2 |
| Formulaire de création avec validation côté serveur | [x] | 10/12/2026 | ETU 2 |
| Modification | [x] | 10/12/2026 | ETU 2 |
| Suppression avec confirmation | [x] | 10/12/2026 | ETU 2 |

**Choix techniques justifiés (organisation du code, gestion des erreurs, validation) :**

- MVC : modèle `Client`, contrôleur `ClientController` et vues dédiées.
- Gestion des erreurs avec les pages dédiées « Page introuvable » et « Accès refusé ».
- Validation côté serveur des champs obligatoires et de leurs longueurs; suppression protégée par rôle, confirmation et contrainte de réservation associée.

---

## Étape 7 : Authentification et rôles

| Fonction | Fait | Date | Réalisé par (ETU 1, ETU 2 ou les deux) |
|---|---|---|---|
| Inscription | [x] | 08/12/2026 | ETU 1 |
| Connexion avec mot de passe haché | [x] | 08/12/2026 | ETU 1 |
| Déconnexion | [x] | 08/12/2026 | ETU 1 |
| Protection des pages selon le rôle | [x] | 08/12/2026 | ETU 1 |
| Contrôle des droits sur chaque route | [x] | 08/12/26 | ETU 1 |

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

**Adresse du dernier commit : https://github.com/Maeva-co/El_Ma_Hotel/commit/274e8284bc8af7b7d7570dee246c7fd2950f1d69**

---

## Journal de séance

Une ligne par séance de travail.

| Date | Durée | Réalisé | Reste à faire | Blocages |
|---|---|---|---|---|
| 07/12/26 | 20 mn | Choix du projet | | |
| 07/12/26 | 25 mn | Conception base | | |
| 07/12/26 | 1 mn | Initialisation git | | |
| 07/12/26 | 2 mn | Squelette du projet | | |
| 08/12/26 | 15 mn | Connexion | | |
| 08/12/26 | 20 mn | Inscription | | Erreur de syntaxe |
| 08/12/26 | 30 mn | Accueil (site vitrine) | | |
| 08/12/26 | 15 mn | Liste des chambres selon la catégorie | | |
| 08/12/26 | 15 mn | Liste des réservations | | |
| 08/12/26 | 10 mn | Modifier les réservations | | |
| 08/12/26 | 20 mn | Annuler (supprimer) les réservations | Trouver le problème | `confirm()` ne marche pas |
| 10/12/26 | 5 mn | Ajouter une table dédiée pour les clients et mettre à jour la table reservation | | |
| 10/12/26 | 3 mn | Faire l'import des données et mettre à jour el_ma_hotel.db  | | |
| 10/12/26 | 15 mn | Liste des clients | | |
| 10/12/26 | 15 mn | Détail d'un client | | |
| 10/12/26 | 10 mn | Modifier les clients | | |
| 10/12/26 | 10 mn | Supprimer les clients | | |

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
