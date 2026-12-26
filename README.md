# CODEX

CODEX est une application de gestion de tâches avec une API REST Laravel et une interface Vue.js.

## Structure

```text
codex/
├── backend/       # API Laravel 13, Sanctum, MySQL
├── frontend/      # Vue 3, TypeScript, Vite, Pinia, Axios, Tailwind CSS
├── docs/          # Documentation de l’API et du projet
├── .gitignore
└── README.md
```

## Prérequis

- PHP 8.5 et Composer
- MySQL, base `codex_8`
- Node.js compatible avec Vite 8 et npm

## Démarrer l’application

### API Laravel

Vérifiez que le fichier `backend/.env` contient la configuration locale voulue et que MySQL est démarré. Ne remplacez pas un `.env` existant.

```powershell
Set-Location .\backend
php artisan serve --host=127.0.0.1 --port=8000
```

L’API est disponible sur `http://127.0.0.1:8000/api`.

### Interface Vue

Dans un autre terminal, depuis la racine du projet :

```powershell
Set-Location .\frontend
if (-not (Test-Path .env)) { Copy-Item .env.example .env }
npm install
npm run dev
```

Vite démarre sur `http://localhost:5173`. `VITE_API_URL` est défini dans `frontend/.env.example`. Laravel autorise les deux origines locales Vite (`localhost` et `127.0.0.1`) sans activer les cookies inter-origines.

## Tests et compilation

```powershell
# API — depuis backend
php artisan test

# Interface — depuis frontend
npm run build
```

## Administration

Les routes et écrans d’administration nécessitent un compte ayant le rôle `admin`. Pour promouvoir un compte existant, la commande Laravel dédiée est :

```powershell
Set-Location .\backend
php artisan codex:user:make-admin adresse@example.com
```

Consultez [docs/api.md](./docs/api.md) pour les endpoints, les formats de réponse et les valeurs de tâche.
