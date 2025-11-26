<?php
declare(strict_types=1);

namespace App\Controller;

use App\Model\TrajetModel;

/**
 * Contrôleur de la page d'accueil.
 */
class HomeController
{
    /**
     * Affiche la liste des trajets publics.
     *
     * @return string
     */
    public function index(): string
    {
        $pdo = \getPDO();
        $trajetModel = new TrajetModel($pdo);
        $trajets = $trajetModel->findAllPublic();

        // On passe $trajets à la vue
        /** @var array<int, array<string, mixed>> $trajets */
        $GLOBALS['trajets'] = $trajets;

        ob_start();
        require __DIR__ . '/../View/home.php';
        return ob_get_clean();
    }
}
