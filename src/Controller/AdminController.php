<?php
declare(strict_types=1);

namespace App\Controller;

use App\Model\AgenceModel;
use App\Model\TrajetModel;
use App\Model\UserModel;

class AdminController
{
    private function requireAdmin(): void
    {
        if (empty($_SESSION['user']) || !$_SESSION['user']['is_admin']) {
            header('Location: /');
            exit;
        }
    }

    public function dashboard(): string
    {
        $this->requireAdmin();

        ob_start();
        require __DIR__ . '/../View/admin/dashboard.php';
        return ob_get_clean();
    }

    public function listUsers(): string
    {
        $this->requireAdmin();

        $pdo = \getPDO();
        $userModel = new UserModel($pdo);
        $users = $userModel->findAll();

        $GLOBALS['users'] = $users;

        ob_start();
        require __DIR__ . '/../View/admin/users.php';
        return ob_get_clean();
    }

    public function listAgences(): string
    {
        $this->requireAdmin();

        $pdo = \getPDO();
        $agenceModel = new AgenceModel($pdo);
        $agences = $agenceModel->findAll();

        $GLOBALS['agences'] = $agences;

        ob_start();
        require __DIR__ . '/../View/admin/agences.php';
        return ob_get_clean();
    }

    public function showCreateAgenceForm(): string
    {
        $this->requireAdmin();

        ob_start();
        require __DIR__ . '/../View/admin/agence_create.php';
        return ob_get_clean();
    }

    public function createAgence(): void
    {
        $this->requireAdmin();

        $ville = trim($_POST['ville'] ?? '');

        if ($ville === '') {
            $_SESSION['flash_error'] = "Le nom de la ville est obligatoire.";
            header('Location: /admin/agences/nouveau');
            exit;
        }

        $pdo = \getPDO();
        $agenceModel = new AgenceModel($pdo);
        $agenceModel->create($ville);

        $_SESSION['flash_success'] = "Agence créée avec succès.";
        header('Location: /admin/agences');
        exit;
    }

    public function showEditAgenceForm(): string
    {
        $this->requireAdmin();

        $id = (int)($_GET['id'] ?? 0);
        if ($id <= 0) {
            $_SESSION['flash_error'] = "Agence invalide.";
            header('Location: /admin/agences');
            exit;
        }

        $pdo = \getPDO();
        $agenceModel = new AgenceModel($pdo);
        $agence = $agenceModel->findById($id);

        if (!$agence) {
            $_SESSION['flash_error'] = "Agence introuvable.";
            header('Location: /admin/agences');
            exit;
        }

        $GLOBALS['agence'] = $agence;

        ob_start();
        require __DIR__ . '/../View/admin/agence_edit.php';
        return ob_get_clean();
    }

    public function updateAgence(): void
    {
        $this->requireAdmin();

        $id = (int)($_POST['id_agence'] ?? 0);
        $ville = trim($_POST['ville'] ?? '');

        if ($id <= 0 || $ville === '') {
            $_SESSION['flash_error'] = "Formulaire invalide.";
            header('Location: /admin/agences');
            exit;
        }

        $pdo = \getPDO();
        $agenceModel = new AgenceModel($pdo);
        $agenceModel->update($id, $ville);

        $_SESSION['flash_success'] = "Agence mise à jour.";
        header('Location: /admin/agences');
        exit;
    }

    public function deleteAgence(): void
    {
        $this->requireAdmin();

        $id = (int)($_GET['id'] ?? 0);

        if ($id <= 0) {
            $_SESSION['flash_error'] = "Agence invalide.";
            header('Location: /admin/agences');
            exit;
        }

        $pdo = \getPDO();
        $agenceModel = new AgenceModel($pdo);
        $agenceModel->delete($id);

        $_SESSION['flash_success'] = "Agence supprimée.";
        header('Location: /admin/agences');
        exit;
    }

    public function listTrajets(): string
    {
        $this->requireAdmin();

        $pdo = \getPDO();
        $trajetModel = new TrajetModel($pdo);
        $trajets = $trajetModel->findAllPublic(); // ou findAllAdmin si tu veux tout

        $GLOBALS['trajets'] = $trajets;

        ob_start();
        require __DIR__ . '/../View/admin/trajets.php';
        return ob_get_clean();
    }

    public function deleteTrajet(): void
    {
        $this->requireAdmin();

        $id = (int)($_GET['id'] ?? 0);

        if ($id <= 0) {
            $_SESSION['flash_error'] = "Trajet invalide.";
            header('Location: /admin/trajets');
            exit;
        }

        $pdo = \getPDO();
        $trajetModel = new TrajetModel($pdo);
        $trajetModel->delete($id);

        $_SESSION['flash_success'] = "Trajet supprimé.";
        header('Location: /admin/trajets');
        exit;
    }
}
