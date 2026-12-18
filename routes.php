<?php

use App\Controllers\AuthController;
use App\Core\AuthMiddleware;
use App\Controllers\ContactController;

$router->get('/', function () {
    echo "<h1>Bienvenue dans l'annuaire MVC !</h1>";
    echo "<p>Le framework fonctionne correctement.</p>";
});

// Connexion
$router->get('auth/login', function () {
    $controller = new AuthController();
    $controller->login();
});

$router->post('auth/login', function () {
    $controller = new AuthController();
    $controller->processLogin();
});

// Déconnexion
$router->get('auth/logout', function () {
    $controller = new AuthController();
    $controller->logout();
});

$router->get('test', function () {
    echo "<h1>Page de test</h1>";
    echo "<p>URL propre fonctionnelle !</p>";
});


$router->get('contacts', function () {
    $controller = new ContactController();
    $controller->index();
}, [AuthMiddleware::class . '::handle']);

$router->get('contacts/search', function () {
    $controller = new ContactController();
    $controller->search();
}, [AuthMiddleware::class . '::handle']);

$router->get('contacts/export', function () {
    $controller = new ContactController();
    $controller->exportCsv();
}, [AuthMiddleware::class . '::handle']);

$router->get('contact/create', function () {
    $controller = new ContactController();
    $controller->create();
}, [AuthMiddleware::class . '::handle']);

$router->get('contact/import', function () {
    $controller = new ContactController();
    $controller->import();
}, [AuthMiddleware::class . '::handle']);

$router->post('contact/import', function () {
    $controller = new ContactController();
    $controller->processImport();
}, [AuthMiddleware::class . '::handle']);

$router->post('contact/store', function () {
    $controller = new ContactController();
    $controller->store();
}, [AuthMiddleware::class . '::handle']);

$router->get('contact/([0-9]+)/delete', function ($id) {
    $controller = new ContactController();
    $controller->delete((int)$id);
}, [AuthMiddleware::class . '::handle']);

$router->post('contact/([0-9]+)/destroy', function ($id) {
    $controller = new ContactController();
    $controller->destroy((int)$id);
}, [AuthMiddleware::class . '::handle']);

$router->get('contact/([0-9]+)/edit', function ($id) {
    $controller = new ContactController();
    $controller->edit((int)$id);
}, [AuthMiddleware::class . '::handle']);

$router->post('contact/([0-9]+)/update', function ($id) {
    $controller = new ContactController();
    $controller->update((int)$id);
}, [AuthMiddleware::class . '::handle']);
return $router;
