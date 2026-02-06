<?php

namespace App\Mcp\Tools;

use Illuminate\Contracts\JsonSchema\JsonSchema;
use Laravel\Mcp\Request;
use Laravel\Mcp\Response;
use Laravel\Mcp\Server\Tool;
use Laravel\Mcp\Server\Tools\Annotations\IsReadOnly;

#[IsReadOnly]
class CreateNewProjectTool extends Tool
{
    /**
     * The tool's name.
     */
    protected string $name = 'create-new-project';

    /**
     * The tool's title.
     */
    protected string $title = 'Create New Laravel Project';

    /**
     * The tool's description.
     */
    protected string $description = <<<'MARKDOWN'
        Creates a new Laravel project with the full stack: Laravel + Jetstream + Inertia + Vue.js + TypeScript + TailwindCSS.
        This tool provides step-by-step shell commands and file modifications needed to set up a complete Laravel application.
        Use the 'project_name' parameter to specify the name of the project.
        Use the 'project_path' parameter to specify where to create the project (defaults to current directory).
        Set 'with_teams' to true to include team functionality.
    MARKDOWN;

    /**
     * Handle the tool request.
     */
    public function handle(Request $request): Response
    {
        $projectName = $request->get('project_name', 'my-laravel-app');
        $projectPath = $request->get('project_path', '.');
        $withTeams = $request->get('with_teams', true);
        
        $teamsOption = $withTeams ? ' --teams' : '';
        
        $instructions = $this->generateInstructions($projectName, $projectPath, $teamsOption);
        
        return Response::text($instructions);
    }

    /**
     * Generate the installation instructions.
     */
    protected function generateInstructions(string $projectName, string $projectPath, string $teamsOption): string
    {
        return <<<INSTRUCTIONS
# Instructions pour créer un nouveau projet Laravel + Jetstream + Inertia + Vue + TypeScript

## Étape 1: Créer le projet Laravel

```bash
cd {$projectPath}
composer create-project laravel/laravel {$projectName} --prefer-dist
cd {$projectName}
```

## Étape 2: Installer Laravel Jetstream

```bash
composer require laravel/jetstream
```

## Étape 3: Installer Jetstream avec Inertia + Vue

```bash
php artisan jetstream:install inertia{$teamsOption}
```

## Étape 4: Corriger la compatibilité des dépendances npm

Le package.json généré peut avoir des conflits de version. Modifiez le fichier `package.json` pour mettre à jour `@vitejs/plugin-vue` à la version `^6.0.0`:

**Fichier: package.json**
```json
{
    "devDependencies": {
        "@vitejs/plugin-vue": "^6.0.0"
    }
}
```

## Étape 5: Installer les dépendances npm

```bash
npm install
```

## Étape 6: Installer TypeScript

```bash
npm install -D typescript vue-tsc @types/node
```

## Étape 7: Créer le fichier tsconfig.json

**Fichier: tsconfig.json**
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

## Étape 8: Créer les fichiers de déclaration de type

**Fichier: resources/js/types/global.d.ts**
```typescript
import { AxiosStatic } from 'axios';

declare global {
    interface Window {
        axios: AxiosStatic;
    }
}

export {};
```

**Fichier: resources/js/types/inertia.d.ts**
```typescript
import { PageProps as InertiaPageProps } from '@inertiajs/core';

export interface User {
    id: number;
    name: string;
    email: string;
    email_verified_at: string | null;
    current_team_id: number | null;
    profile_photo_path: string | null;
    profile_photo_url: string;
    two_factor_enabled: boolean;
    created_at: string;
    updated_at: string;
}

export interface Team {
    id: number;
    name: string;
    personal_team: boolean;
    created_at: string;
    updated_at: string;
}

export interface PageProps extends InertiaPageProps {
    auth: {
        user: User | null;
    };
    jetstream: {
        canCreateTeams: boolean;
        canManageTwoFactorAuthentication: boolean;
        canUpdatePassword: boolean;
        canUpdateProfileInformation: boolean;
        hasEmailVerification: boolean;
        flash: {
            bannerStyle?: string;
            banner?: string;
            token?: string;
        };
        hasAccountDeletionFeatures: boolean;
        hasApiFeatures: boolean;
        hasTeamFeatures: boolean;
        hasTermsAndPrivacyPolicyFeature: boolean;
        managesProfilePhotos: boolean;
    };
    errorBags: Record<string, Record<string, string[]>>;
    errors: Record<string, string>;
}

declare module '@inertiajs/vue3' {
    export function usePage<T extends PageProps>(): { props: T };
}
```

**Fichier: resources/js/types/ziggy.d.ts**
```typescript
declare module 'ziggy-js' {
    export interface RouteParams {
        [key: string]: string | number | boolean | undefined;
    }

    export interface Config {
        url: string;
        port: number | null;
        defaults: RouteParams;
        routes: Record<string, {
            uri: string;
            methods: string[];
            parameters?: string[];
            bindings?: Record<string, string>;
        }>;
    }

    export default function route(
        name: string,
        params?: RouteParams | string | number,
        absolute?: boolean,
        config?: Config
    ): string;
}

declare global {
    function route(
        name: string,
        params?: Record<string, string | number | boolean | undefined> | string | number,
        absolute?: boolean
    ): string;
}

export {};
```

## Étape 9: Convertir les fichiers JavaScript en TypeScript

**Fichier: resources/js/app.ts** (remplacer app.js)
```typescript
import './bootstrap';
import '../css/app.css';

import { createApp, h, DefineComponent } from 'vue';
import { createInertiaApp } from '@inertiajs/vue3';
import { resolvePageComponent } from 'laravel-vite-plugin/inertia-helpers';
import { ZiggyVue } from '../../vendor/tightenco/ziggy';

const appName = import.meta.env.VITE_APP_NAME || 'Laravel';

createInertiaApp({
    title: (title: string) => `\${title} - \${appName}`,
    resolve: (name: string) => resolvePageComponent(
        `./Pages/\${name}.vue`,
        import.meta.glob<DefineComponent>('./Pages/**/*.vue')
    ),
    setup({ el, App, props, plugin }) {
        return createApp({ render: () => h(App, props) })
            .use(plugin)
            .use(ZiggyVue)
            .mount(el);
    },
    progress: {
        color: '#4B5563',
    },
});
```

**Fichier: resources/js/bootstrap.ts** (remplacer bootstrap.js)
```typescript
import axios from 'axios';

window.axios = axios;
window.axios.defaults.headers.common['X-Requested-With'] = 'XMLHttpRequest';
```

## Étape 10: Convertir vite.config.js en TypeScript

**Fichier: vite.config.ts** (remplacer vite.config.js)
```typescript
import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';
import vue from '@vitejs/plugin-vue';

export default defineConfig({
    plugins: [
        laravel({
            input: 'resources/js/app.ts',
            refresh: true,
        }),
        vue({
            template: {
                transformAssetUrls: {
                    base: null,
                    includeAbsolute: false,
                },
            },
        }),
    ],
    resolve: {
        alias: {
            '@': '/resources/js',
        },
    },
});
```

## Étape 11: Mettre à jour package.json avec les scripts TypeScript

**Fichier: package.json** (ajouter/modifier les scripts)
```json
{
    "scripts": {
        "build": "vue-tsc --noEmit && vite build",
        "dev": "vite",
        "type-check": "vue-tsc --noEmit"
    }
}
```

## Étape 12: Supprimer les anciens fichiers JavaScript

```bash
rm resources/js/app.js
rm resources/js/bootstrap.js
rm vite.config.js
rm jsconfig.json
```

## Étape 13: Tester le build

```bash
npm run build
```

## Étape 14: Lancer l'application

```bash
php artisan serve
```

Dans un autre terminal:
```bash
npm run dev
```

---

## Récapitulatif des commandes à exécuter

```bash
# Création du projet
cd {$projectPath}
composer create-project laravel/laravel {$projectName} --prefer-dist
cd {$projectName}

# Installation de Jetstream
composer require laravel/jetstream
php artisan jetstream:install inertia{$teamsOption}

# Installation des dépendances npm
npm install
npm install -D typescript vue-tsc @types/node

# Après avoir créé/modifié les fichiers TypeScript ci-dessus
npm run build

# Lancer l'application
php artisan serve
npm run dev
```

---

**Note:** N'oubliez pas de configurer votre fichier `.env` avec les paramètres de base de données appropriés avant d'exécuter les migrations si ce n'est pas déjà fait automatiquement.

INSTRUCTIONS;
    }

    /**
     * Get the tool's input schema.
     *
     * @return array<string, \Illuminate\Contracts\JsonSchema\JsonSchema>
     */
    public function schema(JsonSchema $schema): array
    {
        return [
            'project_name' => $schema->string()
                ->description('The name of the Laravel project to create.')
                ->default('my-laravel-app'),
            
            'project_path' => $schema->string()
                ->description('The path where the project should be created. Defaults to current directory.')
                ->default('.'),
            
            'with_teams' => $schema->boolean()
                ->description('Whether to include team functionality with Jetstream.')
                ->default(true),
        ];
    }
}
