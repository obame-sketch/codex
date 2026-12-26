# CODEX — interface web

Interface responsive de gestion de tâches construite avec Vue 3, TypeScript, Vite, Pinia, Vue Router, Axios et Tailwind CSS.

## Démarrage

1. Démarrer MySQL et l’API Laravel depuis le dossier `backend` :

   ```powershell
   php artisan serve --host=127.0.0.1 --port=8000
   ```

2. Depuis `frontend`, installer les dépendances et configurer l’adresse de l’API :

   ```powershell
   npm install
   Copy-Item .env.example .env
   ```

   `VITE_API_URL` pointe par défaut sur `http://127.0.0.1:8000/api`.

3. Lancer l’interface :

   ```powershell
   npm run dev
   ```

   Vite utilise `http://localhost:5173` (port fixe). La configuration CORS Laravel autorise cette origine ainsi que `http://127.0.0.1:5173`, sans activer les cookies inter-origines.

## Fonctionnalités

- Inscription, connexion et déconnexion avec jeton Sanctum Bearer.
- Routes privées et accès administrateur contrôlés selon le profil renvoyé par l’API.
- Tableau de bord et statistiques réels, tâches récentes, recherche, filtres, tri et pagination.
- Création, modification et suppression des tâches du compte connecté.
- Modification du nom et de l’adresse e-mail du profil.
- Administration : recherche des comptes, gestion des rôles et consultation en lecture seule des tâches.
- Messages d’erreur API et erreurs de validation affichés dans l’interface.

Les mots de passe ne peuvent pas être modifiés depuis l’interface, car l’API actuelle ne propose pas cet endpoint.

## Vérification

```powershell
npm run build
```

Cette commande vérifie les types Vue/TypeScript et produit la version de production dans `dist`.
