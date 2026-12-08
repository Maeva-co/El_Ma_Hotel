# To-do List — Authentification et autorisation

## 1. Authentification des utilisateurs

- [ ] **Créer les routes d'authentification**
  - Route de connexion
  - Route d'inscription
  - Route de déconnexion

- [ ] **Créer les pages d'authentification**
  - Page de connexion
  - Page d'inscription

- [ ] **Développer les fonctions d'authentification**
  - Fonction d'inscription d'un utilisateur
  - Fonction de connexion d'un utilisateur
  - Fonction de déconnexion d'un utilisateur
  - Hachage sécurisé des mots de passe lors de l'inscription
  - Vérification du mot de passe lors de la connexion

- [ ] **Gérer les sessions utilisateurs**
  - Créer une session après une connexion réussie
  - Enregistrer les informations nécessaires dans la session
  - Associer le rôle de l'utilisateur à sa session
  - Détruire la session lors de la déconnexion

## 2. Autorisation et gestion des accès

- [ ] **Protéger les routes de l'application**
  - Empêcher l'accès aux pages privées sans connexion
  - Rediriger les utilisateurs non connectés vers la page de connexion

- [ ] **Gérer les permissions selon les rôles**
  - Vérifier le rôle de l'utilisateur avant d'autoriser l'accès à une route
  - Restreindre les pages et fonctionnalités selon les permissions
  - Empêcher les utilisateurs d'accéder aux fonctionnalités réservées à d'autres rôles

- [ ] **Tester la sécurité des accès**
  - Vérifier l'accès avec et sans connexion
  - Vérifier les restrictions selon les rôles
  - Vérifier le bon fonctionnement de la déconnexion
