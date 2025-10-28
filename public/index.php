<?php
session_start();

require_once __DIR__ . '/../vendor/autoload.php';

use App\Database;
use App\Router;

// Initialize Database
$db = new Database();

// Initialize Router
$router = new Router($db);

// Get current route
$uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$method = $_SERVER['REQUEST_METHOD'];

// Handle routing
$router->handleRequest($uri, $method);