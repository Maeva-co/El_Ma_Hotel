# Suivi d'avancement du binôme : niveau 2 

> Fichier à remplir au fil du projet et à rendre au format Markdown.
> Garder la structure telle quelle : remplacer uniquement les champs `…` et cocher les cases `[x]`.
> L'usage de l'IA est autorisé. Chaque usage se déclare dans la section « Usage de l'IA » et chaque code généré doit être compris, testé et expliqué par les deux membres.

## Identité du binôme

| Champ | Valeur |
|---|---|
| Membre 1 (user git) | Elie12-d |
| ETU 1 (numéro étudiant du membre 1) | ETU003895 |
| Membre 2 (user git) | Maeva-co |
| ETU 2 (numéro étudiant du membre 2) | ETU004117 |
| Contexte choisi (gargote, papeterie, autre) | hotel |
| Nom du projet | El Ma Hotel |
| Adresse du dépôt Git | https://github.com/Maeva-co/El_Ma_Hotel |

**Légende des statuts :** `À faire` · `En cours` · `Terminé` · `Bloqué`

---

## Prérequis : niveau 1 validé

- [x] Inscription, connexion et déconnexion fonctionnent (mot de passe haché)
- [x] Les rôles et la protection des routes fonctionnent
- [x] Les clients : liste, détail, création, modification et suppression avec confirmation
- [x] La base SQLite se recrée à partir de `schema.sql` et `seed.sql`
- [x] Le `README` permet de lancer le projet

**Points du niveau 1 encore fragiles à corriger avant de continuer :** 
- (J'ai cru que l'étape 6 était en globalité mais en fait c'est uniquement pour les clients) finir l'espace client
- rendre dynamique les pages qui sont encore statique
- spécification des erreurs

---

## Vue d'ensemble

| # | Étape | Statut | Date de fin |
|---|---|---|---|
| 1 | Produits et catégories | Terminé | 11/12/26 |
| 2 | Commandes et lignes de commande | Terminé | 11/12/26 |
| 3 | Tri, recherche et filtres | Terminé | 11/12/26 |
| 4 | Formulaires complets | Terminé | 13/12/26 |
| 5 | Suppression logique et suppression définitive | Terminé| 11/12/26 |
| 6 | Tableau de bord | Terminé | 11/12/26 |
| 7 | Profil et paramètres | Terminé | 13/12/26 |
| 8 | Navigation et retours à l'utilisateur | En cours | … |
| 9 | Design finalisé | À faire | … |
| 10 | Jalon final et démonstration | À faire | … |

---

## Étape 1 : Produits et catégories

| Fonction | Fait | Date | Réalisé par (ETU 1, ETU 2 ou les deux) |
|---|---|---|---|
| Tables `Category` et `Product` ajoutées au schéma | [x] | 10/12/26 | ETU 2 |
| Liste des produits avec leur catégorie | [x] | 10/12/26 | ETU 2 |
| Détail d'un produit | [x] | 10/12/26 | ETU 2 |
| Création et modification d'un produit (prix, stock, catégorie) | [x] | 10/12/26 | ETU 2 |
| Droits : lecture pour l'utilisateur, écriture pour le gestionnaire | [x] | 10/12/26 | ETU 2 |

**Choix de modélisation justifiés (clés étrangères, contraintes sur le prix et le stock) :**
- table `produit`
    - `product.category_id`: clé étrangère obligatoire vers `category` : un produit appartient à une seule catégorie.
    - `category.label` est unique pour éviter les doublons de catégories.
    - `price` est un entier en Ariary (pas de décimales)
    - `CHECK (price >= 0)` : le prix ne peut pas être négatif.
    - `description`: pour la description de produit et `image` : pour stocker le nom des images du produit.
- table `stock`: pour gérer les entrées des produits en stock dans l'hotel.

---

## Étape 2 : Commandes et lignes de commande

| Fonction | Fait | Date | Réalisé par (ETU 1, ETU 2 ou les deux) |
|---|---|---|---|
| Tables `Order` et `OrderLine` ajoutées au schéma | [x] | 11/12/26 | ETU 1 |
| Création d'une commande avec plusieurs lignes | [x] | 11/12/26 | ETU 1 |
| Prix unitaire copié dans la ligne (`unit_price`) | [x] | 11/12/26 | ETU 1 |
| Total de la commande recalculé à chaque modification des lignes | [x] | 11/12/26 | ETU 1 |
| Statuts (draft, validated, delivered, cancelled) et changements de statut | [x] | 11/12/26 | ETU 1 |
| Liste et détail d'une commande avec le client et les lignes | [x] | 11/12/26 | ETU 1 |
| Un utilisateur ne modifie que ses propres commandes | [x] | 11/12/26 | ETU 1 |
| Annulation d'une commande par le gestionnaire | [x] | 11/12/26 | ETU 1 |

**Explication en 3 lignes : comment le total d'une commande est calculé et pourquoi le prix unitaire est copié :**

Le total est calculé en additionnant quantité × prix unitaire pour chaque ligne de la commande.
Il est recalculé après chaque ajout, modification ou suppression d’une ligne.
Le prix unitaire est copié dans la ligne pour conserver le prix appliqué, même si le prix du produit change ensuite.

**Test réalisé pour vérifier la règle des droits (exemple : un utilisateur ouvre la commande d'un autre) et résultat :**

 accès refusé

---

## Étape 3 : Tri, recherche et filtres

| Fonction | Fait | Date | Réalisé par (ETU 1, ETU 2 ou les deux) |
|---|---|---|---|
| Tri par colonne sur l'ensemble des données (côté serveur) | [x] | 11/12/26 | ETU 2 |
| Recherche textuelle avec délai de déclenchement | [x] | 11/12/26 | ETU 2 |
| Filtres (statut, date, catégorie) | [x] | 11/12/26 | ETU 2 |
| Paramètres de tri, de recherche et de filtre conservés dans l'adresse | [x] | 11/12/26 | ETU 2 |
| Message clair quand aucun résultat ne correspond | [x] | 11/12/26 | ETU 2 |

**Explication en 3 lignes : chemin d'un filtre depuis la page jusqu'à la requête SQL :**

Le formulaire envoie le filtre dans l’adresse sous forme de paramètre HTTP, par exemple `category_id` ou `date`.
Le contrôleur lit et valide ce paramètre avant de l’envoyer au modèle.
Le modèle l’ajoute à la requête SQL préparée avec les paramètres de tri et de recherche.

**Test avec un grand nombre de lignes (nombre utilisé, temps constaté) :** …
J'ai fait 21 lignes mais il y a a peine une seconde pendant la recherche.
---

## Étape 4 : Formulaires complets

- [x] Message d'erreur affiché près du champ concerné
- [x] Saisie conservée après une erreur
- [x] Protection contre le double envoi (bouton désactivé ou jeton)
- [x] Validation côté serveur au moins aussi stricte que côté client
- [x] Règles de validation de chaque formulaire listées dans le tableau ci-dessous

| Formulaire | Règles de validation | Message d'erreur affiché |
|---|---|---|
| Client (création et modification) | Nom et téléphone obligatoires ; 255 caractères maximum pour le nom et 20 pour le téléphone. | Nom : « Le nom du client est requis (255 caractères maximum). » Téléphone : « Le téléphone est requis (20 caractères maximum). » |
| Produit (création et modification) | Nom obligatoire (255 caractères maximum) ; catégorie existante obligatoire ; prix entier supérieur ou égal à zéro ; description facultative. | « Le nom du produit est requis (255 caractères maximum). » ; « Choisissez une catégorie valide. » ; « Saisissez un prix entier positif ou nul. » |
| Arrivage de stock | Produit existant obligatoire ; quantité entière strictement supérieure à zéro. | « Choisissez un produit valide. » ; « La quantité doit être un entier supérieur à zéro. » |
| Réservation (création et modification) | Client existant et chambre disponible obligatoires ; date de début valide obligatoire ; date de fin facultative, valide et postérieure au début ; aucune réservation chevauchante pour la chambre. | Client : « Choisissez un client valide. » Chambre : « Choisissez une chambre valide. », « Cette chambre n’est pas disponible. » ou « Cette chambre est déjà réservée sur cette période. » Dates : « La date de début est invalide. », « La date de fin est invalide. » ou « La date de fin doit être postérieure à la date de début. » |
| Commande (création et modification) | Client existant obligatoire ; au moins une ligne avec un produit existant ; maximum 8 lignes ; quantité entière de 1 à 9 999 par ligne. Les lignes entièrement vides sont ignorées. | « Choisissez un client valide. » ; « Ajoutez au moins un produit à la commande. » (ou « Une commande doit contenir au moins une ligne. » en modification) ; « Une commande ne peut pas dépasser 8 lignes. » ; erreurs de ligne : produit à sélectionner / produit introuvable / quantité de 1 à 9 999. |
| Inscription | Nom obligatoire (255 caractères maximum) ; adresse e-mail valide ; mot de passe d’au moins 8 caractères ; confirmation identique ; nom ou e-mail unique. | Messages généraux : vérifier le nom et l’adresse e-mail ; mot de passe d’au moins 8 caractères ; mots de passe différents ; nom ou e-mail déjà utilisé. |
| Connexion | Adresse e-mail et mot de passe obligatoires côté formulaire ; le serveur vérifie que les identifiants correspondent à un compte. | « Adresse e-mail ou mot de passe invalide. » |
| Mot de passe oublié / nouveau mot de passe | Formulaires présents, mais récupération et réinitialisation non implémentées : l’envoi d’e-mail n’est pas configuré et aucun lien valide n’est accepté. | Message indiquant que l’envoi d’e-mails n’est pas configuré ; ou « Aucun lien de réinitialisation valide n’a été fourni. » |

---

## Étape 5 : Suppression logique et suppression définitive

- [x] Champ `deleted_at` présent sur les entités concernées
- [x] La suppression normale remplit `deleted_at` au lieu d'effacer la ligne
- [x] Les listes et les recherches ignorent les lignes supprimées
- [x] Suppression définitive réservée à l'administrateur
- [x] Règle appliquée aux données liées (blocage, cascade ou autre) documentée

**Règle choisie pour les données liées et justification :**

Les suppressions normales utilisent `deleted_at` et restent masquées dans les listes.
Les clients restent bloqués tant qu’une réservation active existe.
Les produits liés à des lignes de commande ne peuvent pas être supprimés définitivement ; les commandes utilisent le cascade SQL des lignes lors d’une suppression physique.

---

## Étape 6 : Tableau de bord

| Fonction | Fait | Date | Réalisé par (ETU 1, ETU 2 ou les deux) |
|---|---|---|---|
| Commandes du jour | [x] | 11/12/26 | ETU 2 |
| Chiffre d'affaires | [x] | 11/12/26 | ETU 2 |
| Commandes en attente | [x] | 11/12/26 | ETU 2 |
| Choix de la période | [x] | 11/12/26 | ETU 2 |
| Graphique d'évolution adapté à la donnée | [x] | 11/12/26 | ETU 2 |
| Totaux identiques à ceux des listes | [x] | 11/12/26 | ETU 2 |

**Type de graphique choisi et justification :** Courbe canvas simple, adaptée à l'évolution quotidienne du chiffre d'affaires sans dépendance externe.

**Requête SQL principale du tableau de bord (à coller) :**

```sql
SELECT DATE(created_at) AS period,
       COALESCE(SUM(total_amount), 0) AS revenue
FROM "order"
WHERE deleted_at IS NULL
AND status IN ('validated', 'delivered')
AND DATE(created_at) BETWEEN :date_start AND :date_end
GROUP BY DATE(created_at)
ORDER BY period ASC;
```

---

## Étape 7 : Profil et paramètres

- [x] Modification du nom et de l'e-mail
- [x] Changement de mot de passe avec saisie de l'ancien
- [x] Aucun champ « rôle » accepté dans une requête de profil
- [x] Test réalisé pour vérifier que le rôle ne peut pas être modifié depuis le profil

**Résultat du test :** 

Réussi (`php tests/profile-role-tampering.php`) ==> OK : le champ rôle est rejeté et le compte reste inchangé.

## Étape 8 : Navigation et retours à l'utilisateur

- [ ] Fil d'Ariane sur les écrans de détail et de formulaire
- [x] Retour arrière et rafraîchissement sans perte de contexte
- [x] Message de succès et d'erreur après chaque action
- [ ] Indicateur de chargement ou retour visuel après une action
- [x] État « liste vide » avec consigne
- [ ] Aucune trace technique affichée à l'utilisateur
- [x] Messages accompagnés d'un texte ou d'une icône, pas seulement de la couleur

**Écrans testés avec le bouton « retour » du navigateur et le rafraîchissement :** …

---

## Étape 9 : Design finalisé

- [ ] Charte d'une page (logo, couleur principale, couleur d'accent, ton des messages)
- [ ] Composants cohérents (trois niveaux de boutons au maximum, champs et tableaux homogènes)
- [ ] Contraste du texte vérifié avec un outil (valeur mesurée : …)
- [ ] Affichage correct sur téléphone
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
| 3 | ChatGPT | Quelle serait la todo pour faire un tri sur une liste en FlightPHP | Application et tests | ajustement des bons noms de fichier, retirement de tout ce qui ne n'etait pas utile |
| 3 | ChatGPT | C'est quoi une recherche avec delai de declenchement et comment on fait ca|  |  |
| 3 | Copilot | Pourrais tu modifier les recherches dans les listes en rajoutant un delai de declenchement | Verification des fichiers touchees et du flux | Annulation des modifications inutiles |
| 6 | ChatGPT | Guide moi pour faire le graphique d'evolution|  | Adaptation selon les erreurs |

**Un exemple où la réponse de l'IA était fausse ou inadaptée, et la façon de le repérer :**

…

**Une notion comprise grâce à l'IA et expliquée ici avec les mots du binôme :**

…

---

## Journal de séance

Une ligne par séance de travail.

| Date | Durée | Réalisé | Reste à faire | Blocages |
|---|---|---|---|---|
| 10/12/26 | 10 mn | Réflexion et création des tables product et category | | |
| 10/12/26 | 10 mn | Trouver des données cohérentes et images | | |
| 10/12/26 | 20 mn | Liste des produits selon leurs catégories | | |
| 10/12/26 | 17 mn | Détail des produits | | |
| 10/12/26 | 20 mn | Création des produits | | |
| 10/12/26 | 20 mn | Modification des produits |  | |
| 11/12/26 | 10 mn | Conception de stock et mise à jour données |  |  |
| 11/12/26 | 20 mn | Liste des produits en stock |  |  |
| 11/12/26 | 20 mn | Formulaire d'arrivage d'un produit |  |  |
| 11/12/26 | 60 mn | Implémentation du tri pour les listes |  | J'ai rarement fait une fonctionnalite de tri dans une application |
| 11/12/26 | 20 mn | Modification des recherches pour avoir un delai de declenchement |  |  |
| 11/12/26 | 50 mn | Ajout des filtres dans produits et stocks |  |  |
| 11/12/26 | 10 mn | Champ deleted_at dans les tables concernes |  |  |
| 11/12/26 | 15 mn | Modification des fonctions de suppression pour utiliser deleted_at au lieu de supprimer définitivement les lignes|  |  |
| 11/12/26 | 20 mn | Adaptation des listes pour exclure les éléments supprimés |  |  |
| 11/12/26 | 20 mn | Adaptation des recherches pour exclure les éléments supprimés |  |  |
| 11/12/26 | 15 mn | Restriction de la suppression définitive aux administrateurs |  |  |
| 11/12/26 | 15 mn | Commandes du jour |  |  |
| 11/12/26 | 15 mn | Chiffres d'affaires par rapport aux commandes |  |  |
| 11/12/26 | 15 mn | Commandes en attente |  |  |
| 11/12/26 | 50 mn | Filtre par periode |  |  |
| 11/12/26 | 40 mn | Graphique |  |  |
| 11/12/26 | … | … | … | … |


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
