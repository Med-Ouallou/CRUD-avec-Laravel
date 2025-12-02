# Livrable 3.2.1 – Distinguer Authentification et Autorisation

**Nom & Prénom** : Mohamed ouallou
**Date** : le 1er décembre 2025

---

## 1. Zones principales du blog et type d’accès

| Zone / Page                     | URL exemple                  | Type d’accès souhaité                  |
|---------------------------------|------------------------------|----------------------------------------|
| Accueil du blog                 | `/`                          | Public (tout le monde)                 |
| Liste des articles              | `/articles`                  | Public                                 |
| Page d’un article               | `/articles/{slug}`           | Public                                 |
| Tableau de bord admin           | `/admin` ou `/admin/dashboard` | Réservé aux utilisateurs connectés   |
| Liste des articles (admin)      | `/admin/articles`            | Réservé aux utilisateurs connectés     |
| Créer un article                | `/admin/articles/create`     | Réservé aux Auteurs uniquement        |
| Modifier un article             | `/admin/articles/{id}/edit`  | Réservé à l’Auteur de l’article ou Admin |
| Supprimer un article            | `/admin/articles/{id}` (DELETE) | Réservé à l’Auteur (seulement le sien) ou Admin (tous) |
| Gestion des utilisateurs        | `/admin/users`               | Réservé à l’Admin uniquement          |

---

## 2. Rôles du blog

| Rôle      | Description                                                                 |
|-----------|-----------------------------------------------------------------------------|
| Visiteur  | Personne non connectée → peut uniquement lire les articles publics         |
| Auteur    | Utilisateur connecté → peut créer des articles et gérer uniquement les siens |
| Admin     | Utilisateur connecté avec droits élevés → peut tout gérer (articles, utilisateurs, etc.) |

---

## 3. Tableau « Qui a le droit de faire quoi ? »

| Action                               | Visiteur | Auteur | Admin |
|--------------------------------------|----------|--------|-------|
| Lire les articles publics            | ✔️       | ✔️     | ✔️    |
| Accéder à l’espace `/admin`          | ❌       | ✔️     | ✔️    |
| Créer un nouvel article              | ❌       | ✔️     | ❌    |
| Modifier ses propres articles        | ❌       | ✔️     | ✔️    |
| Modifier les articles des autres     | ❌       | ❌     | ✔️    |
| Supprimer ses propres articles       | ❌       | ✔️     | ✔️    |
| Supprimer n’importe quel article     | ❌       | ❌     | ✔️    |
| Accéder à la gestion des utilisateurs| ❌       | ❌     | ✔️    |
| Se connecter / se déconnecter        | ✔️       | ✔️     | ✔️    |

> Note : Conformément aux consignes de l’autoformation, l’Admin ne peut pas créer d’articles, mais il peut tout supprimer et tout modifier.

---

## 4. Lien entre les règles métier et les outils Laravel

| Besoin métier                                  | Outil Laravel qui sera utilisé                              | Tutoriel concerné |
|------------------------------------------------|-------------------------------------------------------------|-------------------|
| Savoir qui est connecté (login/logout)        | Authentification Laravel (Laravel UI ou Breeze)             | 3.2.2             |
| Bloquer l’accès à `/admin` aux non-connectés  | Middleware `auth` sur les routes ou groupe de routes        | 3.2.3             |
| Différencier Auteur et Admin                   | Champ `is_admin` dans la table `users` + `Auth::user()`     | 3.2.4 – 3.2.5     |
| Vérifier les droits fins (ex. supprimer seulement son article ou tous) | Gates ou Policy (ArticlePolicy) + `@can` dans Blade        | 3.2.6 – 3.2.8     |

**Résumé en quelques phrases** :  
L’authentification (qui es-tu ?) sera gérée par Laravel UI.  
Le middleware `auth` protégera toutes les routes `/admin`.  
Un champ `is_admin` dans la table users permettra de distinguer les Auteurs des Admins.  
Enfin, les règles précises d’autorisation (créer, modifier, supprimer) seront implémentées avec des **Gates** et surtout une **Policy** sur le modèle `Article` pour garder le code propre et réutilisable.

Ce tableau et ces explications serviront de référence tout au long de la version V6 du projet fil rouge.