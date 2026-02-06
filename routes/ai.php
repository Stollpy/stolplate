<?php

use App\Mcp\Servers\StolplateServer;
use Laravel\Mcp\Facades\Mcp;

// Web server accessible via HTTP
Mcp::web('/mcp/stolplate', StolplateServer::class);

// Local server for CLI usage (e.g., with Cursor)
Mcp::local('stolplate', StolplateServer::class);
