<?php
// public/index.php

// ACTIVAR ERRORES - MUY IMPORTANTE
/* error_reporting(E_ALL);
ini_set('display_errors', 1);

// Headers CORS
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');
header('Content-Type: application/json'); */

require_once __DIR__ . '/../core/Router.php';

$router = new Router();

// Cargar las rutas
require_once __DIR__ . '/../app/Routes/api.php';

// Ejecutar
$router->run();