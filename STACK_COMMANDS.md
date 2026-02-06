# Stolplate - Documentation des commandes

Ce document contient toutes les commandes utilisées pour créer ce projet ainsi que les modifications de fichiers nécessaires.

## Stack Technologique

- **Laravel 12** - Framework PHP
- **Jetstream 5** - Authentification, teams, API tokens
- **Inertia.js 2** - SPA sans API
- **Vue.js 3** - Framework frontend
- **TypeScript 5** - Typage statique
- **TailwindCSS 4** - Framework CSS utilitaire
- **Vite 7** - Bundler frontend

## Commandes d'installation

### 1. Créer le projet Laravel de base

```bash
composer create-project laravel/laravel . --prefer-dist
```

### 2. Installer Laravel Jetstream

```bash
composer require laravel/jetstream
```

### 3. Installer Jetstream avec Inertia + Vue

```bash
php artisan jetstream:install inertia --teams
```

> Note: L'option `--teams` est facultative et ajoute la gestion d'équipes.

### 4. Corriger le conflit de dépendances npm

Modifier `package.json` pour mettre à jour `@vitejs/plugin-vue`:

```json
"@vitejs/plugin-vue": "^6.0.0"
```

### 5. Installer les dépendances npm

```bash
npm install
```

### 6. Installer TypeScript et les types

```bash
npm install -D typescript vue-tsc @types/node
```

### 7. Installer Laravel MCP

```bash
composer require laravel/mcp
php artisan vendor:publish --tag=ai-routes
```

## Fichiers créés/modifiés pour TypeScript

### tsconfig.json

```json
{
    "compilerOptions": {
        "target": "ESNext",
        "module": "ESNext",
        "moduleResolution": "bundler",
        "strict": true,
        "jsx": "preserve",
        "noEmit": true,
        "esModuleInterop": true,
        "skipLibCheck": true,
        "allowSyntheticDefaultImports": true,
        "lib": ["ESNext", "DOM", "DOM.Iterable"],
        "baseUrl": ".",
        "paths": {
            "@/*": ["resources/js/*"]
        },
        "types": ["vite/client", "node"]
    },
    "include": [
        "resources/js/**/*.ts",
        "resources/js/**/*.d.ts",
        "resources/js/**/*.vue"
    ],
    "exclude": ["node_modules", "public", "vendor"]
}
```

### resources/js/types/global.d.ts

Déclarations globales pour axios sur window.

### resources/js/types/inertia.d.ts

Types pour Inertia.js et les props de page Jetstream.

### resources/js/types/ziggy.d.ts

Types pour Ziggy (routing côté client).

### resources/js/app.ts

Point d'entrée TypeScript de l'application (remplace app.js).

### resources/js/bootstrap.ts

Configuration axios (remplace bootstrap.js).

### vite.config.ts

Configuration Vite en TypeScript (remplace vite.config.js).

## Fichiers supprimés

- `resources/js/app.js`
- `resources/js/bootstrap.js`
- `vite.config.js`
- `jsconfig.json`

## Modifications du package.json

```json
{
    "scripts": {
        "build": "vue-tsc --noEmit && vite build",
        "dev": "vite",
        "type-check": "vue-tsc --noEmit"
    }
}
```

## Structure MCP

### Serveur: StolplateServer

- Chemin: `app/Mcp/Servers/StolplateServer.php`
- Nom: `stolplate`
- Version: `1.0.0`

### Tool: CreateNewProjectTool

- Chemin: `app/Mcp/Tools/CreateNewProjectTool.php`
- Nom: `create-new-project`
- Paramètres:
  - `project_name`: string (défaut: 'my-laravel-app')
  - `project_path`: string (défaut: '.')
  - `with_teams`: boolean (défaut: true)

### Routes MCP

- Web: `/mcp/stolplate`
- Local: `stolplate`

## Utilisation du serveur MCP

### Via HTTP (web)

```
POST http://localhost:8000/mcp/stolplate
```

### Via CLI (local)

```bash
php artisan mcp:start stolplate
```

### Avec MCP Inspector

```bash
php artisan mcp:inspector stolplate
```

## Configuration Cursor

Pour utiliser ce serveur MCP avec Cursor, ajoutez la configuration suivante dans votre fichier `~/.cursor/mcp.json`:

```json
{
    "mcpServers": {
        "stolplate": {
            "command": "php",
            "args": ["artisan", "mcp:start", "stolplate"],
            "cwd": "/chemin/vers/stolplate"
        }
    }
}
```
