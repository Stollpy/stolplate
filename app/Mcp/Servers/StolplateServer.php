<?php

namespace App\Mcp\Servers;

use App\Mcp\Tools\CreateNewProjectTool;
use Laravel\Mcp\Server;

class StolplateServer extends Server
{
    /**
     * The MCP server's name.
     */
    protected string $name = 'stolplate';

    /**
     * The MCP server's version.
     */
    protected string $version = '1.0.0';

    /**
     * The MCP server's instructions for the LLM.
     */
    protected string $instructions = <<<'MARKDOWN'
        Stolplate est un serveur MCP qui permet de créer rapidement des projets avec des stacks technologiques prédéfinies.
        
        ## Outils disponibles
        
        ### create-new-project
        Crée un nouveau projet Laravel avec la stack complète:
        - Laravel (framework PHP)
        - Jetstream (authentification et features)
        - Inertia.js (SPA sans API)
        - Vue.js 3 (framework frontend)
        - TypeScript (typage statique)
        - TailwindCSS (framework CSS)
        
        Paramètres:
        - `project_name`: Nom du projet (défaut: 'my-laravel-app')
        - `project_path`: Chemin où créer le projet (défaut: '.')
        - `with_teams`: Inclure la fonctionnalité d'équipes (défaut: true)
        
        L'outil retourne des instructions détaillées avec toutes les commandes shell et les fichiers à créer/modifier.
        
        ## Utilisation recommandée
        
        1. Demandez à l'utilisateur le nom du projet et l'emplacement souhaité
        2. Appelez l'outil `create-new-project` avec les paramètres
        3. Exécutez les commandes une par une dans le terminal de l'utilisateur
        4. Créez/modifiez les fichiers indiqués
        5. Testez le build et lancez l'application
    MARKDOWN;

    /**
     * The tools registered with this MCP server.
     *
     * @var array<int, class-string<\Laravel\Mcp\Server\Tool>>
     */
    protected array $tools = [
        CreateNewProjectTool::class,
    ];

    /**
     * The resources registered with this MCP server.
     *
     * @var array<int, class-string<\Laravel\Mcp\Server\Resource>>
     */
    protected array $resources = [
        //
    ];

    /**
     * The prompts registered with this MCP server.
     *
     * @var array<int, class-string<\Laravel\Mcp\Server\Prompt>>
     */
    protected array $prompts = [
        //
    ];
}
