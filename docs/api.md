# Référence de l’API CODEX

Base locale : `http://127.0.0.1:8000/api`

Les routes protégées utilisent un jeton Sanctum personnel :

```http
Authorization: Bearer <token>
Accept: application/json
```

Les ressources simples sont enveloppées dans `data`. Les listes paginées exposent `data`, `links` et `meta` (notamment `current_page`, `last_page`, `per_page` et `total`).

## Authentification et profil

| Méthode | Endpoint | Accès | Résultat |
| --- | --- | --- | --- |
| `POST` | `/auth/register` | Public | Crée un compte `user` et renvoie `{ data: { token, user } }` |
| `POST` | `/auth/login` | Public | Vérifie les identifiants et renvoie `{ data: { token, user } }` |
| `POST` | `/auth/logout` | Authentifié | Révoque le jeton courant (`204`) |
| `GET` | `/profile` | Authentifié | Renvoie l’utilisateur courant sous `data` |
| `PATCH` | `/profile` | Authentifié | Modifie `name` et/ou `email` |

L’inscription attend `name`, `email`, `password` et `password_confirmation`. L’API actuelle ne fournit pas de changement de mot de passe.

## Tâches

Les routes `/tasks` ne retournent et ne modifient que les tâches du compte authentifié.

| Méthode | Endpoint | Résultat |
| --- | --- | --- |
| `GET` | `/tasks` | Liste paginée |
| `POST` | `/tasks` | Crée une tâche (`201`) |
| `GET` | `/tasks/{id}` | Détail d’une tâche appartenant au compte |
| `PUT` / `PATCH` | `/tasks/{id}` | Modifie une tâche appartenant au compte |
| `DELETE` | `/tasks/{id}` | Supprime une tâche appartenant au compte (`204`) |

Une tâche accepte `title`, `description` (facultatif), `due_date` (facultatif), `priority` et `status`.

- Priorités : `faible`, `moyenne`, `élevée`
- Statuts : `en attente`, `en cours`, `terminée`
- Filtres : `search` (titre), `status`, `priority`, `per_page`
- Tri : `sort_by` parmi `title`, `due_date`, `priority`, `status`, `created_at`, `updated_at`; `sort_direction` vaut `asc` ou `desc`

## Tableau de bord

`GET /dashboard` (authentifié) renvoie `data.stats` (`total`, `pending`, `in_progress`, `completed`, `overdue`) et `data.recent_tasks`.

## Administration

Toutes les routes `/admin/*` nécessitent le rôle `admin`.

| Méthode | Endpoint | Résultat |
| --- | --- | --- |
| `GET` | `/admin/users` | Liste paginée des utilisateurs; filtres `search`, `role`, `per_page` |
| `PATCH` | `/admin/users/{id}/role` | Définit `role` à `user` ou `admin` |
| `GET` | `/admin/tasks` | Liste paginée des tâches avec leur propriétaire |

La rétrogradation du dernier administrateur est refusée. L’API ne propose pas de modification ni de suppression des tâches par l’administration.
