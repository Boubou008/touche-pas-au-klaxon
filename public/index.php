<?php
declare(strict_types=1);

// Affichage des erreurs pendant le développement
ini_set('display_errors', '1');
ini_set('display_startup_errors', '1');
error_reporting(E_ALL);

require __DIR__ . '/../vendor/autoload.php';
require __DIR__ . '/../config/db.php';

use App\Controller\HomeController;
use App\Controller\AuthController;
use App\Controller\TrajetController;

session_start();

// On récupère juste le chemin (sans la query string)
$path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$method = $_SERVER['REQUEST_METHOD'];

// ROUTAGE SIMPLE
switch ($path) {

    case '/':
        $controller = new HomeController();
        echo $controller->index();
        break;

    case '/login':
        $controller = new AuthController();
        if ($method === 'GET') {
            echo $controller->showLoginForm();
        } elseif ($method === 'POST') {
            $controller->login();
        }
        break;

    case '/logout':
        $controller = new AuthController();
        $controller->logout();
        break;

    /* 🔥 AJOUT ICI : Création de trajet */

    case '/trajets/nouveau':
        $controller = new TrajetController();
        echo $controller->showCreateForm();
        break;

    case '/trajets/creer':
        $controller = new TrajetController();
        if ($method === 'POST') {
            $controller->create();
        } else {
            header('Location: /');
            exit;
        }
        break;
        case '/trajets/editer':
    $controller = new TrajetController();
    echo $controller->showEditForm();
    break;

case '/trajets/update':
    $controller = new TrajetController();
    if ($method === 'POST') {
        $controller->update();
    }
    break;

case '/trajets/supprimer':
    $controller = new TrajetController();
    $controller->delete();
    break;


    /* FIN DES AJOUTS */

    /* ----------- ADMIN ------------ */

case '/admin':
case '/admin/dashboard':
    $controller = new \App\Controller\AdminController();
    echo $controller->dashboard();
    break;

case '/admin/users':
    $controller = new \App\Controller\AdminController();
    echo $controller->listUsers();
    break;

case '/admin/agences':
    $controller = new \App\Controller\AdminController();
    echo $controller->listAgences();
    break;

case '/admin/agences/nouveau':
    $controller = new \App\Controller\AdminController();
    echo $controller->showCreateAgenceForm();
    break;

case '/admin/agences/creer':
    $controller = new \App\Controller\AdminController();
    $controller->createAgence();
    break;

case '/admin/agences/modifier':
    $controller = new \App\Controller\AdminController();
    echo $controller->showEditAgenceForm();
    break;

case '/admin/agences/update':
    $controller = new \App\Controller\AdminController();
    $controller->updateAgence();
    break;

case '/admin/agences/supprimer':
    $controller = new \App\Controller\AdminController();
    $controller->deleteAgence();
    break;

case '/admin/trajets':
    $controller = new \App\Controller\AdminController();
    echo $controller->listTrajets();
    break;

case '/admin/trajets/supprimer':
    $controller = new \App\Controller\AdminController();
    $controller->deleteTrajet();
    break;

/* ----------- FIN ADMIN ------------ */


    default:
        http_response_code(404);
        echo "Page non trouvée (404)";
        break;
}
