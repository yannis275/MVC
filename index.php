<?php
require_once __DIR__ . '/vendor/autoload.php';



use App\Core\Router;
use Dotenv\Dotenv;
use App\Controllers\ContactController;

// Démarrer la session
session_start();

// Chargement des variables d'environnement
$dotenv = Dotenv::createImmutable(__DIR__);
$dotenv->load();

// Création du router
$router = new Router();
require_once __DIR__ . '/routes.php';
// Lancement de l'application
$router->dispatch();
