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

session_start();

// On récupère juste le chemin (sans la query string)
$path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$method = $_SERVER['REQUEST_METHOD'];

// ROUTAGE SIMPLE
switch ($path) {
    case '/':
        // Page d'accueil
        $controller = new HomeController();
        echo $controller->index();
        break;

    case '/login':
        $controller = new AuthController();
        if ($method === 'GET') {
            echo $controller->showLoginForm();
        } elseif ($method === 'POST') {
            $controller->login(); // fait un header() + exit
        }
        break;

    case '/logout':
        $controller = new AuthController();
        $controller->logout(); // header() + exit
        break;

    default:
        http_response_code(404);
        echo "Page non trouvée (404)";
        break;
}
