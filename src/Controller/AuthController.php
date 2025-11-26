<?php
declare(strict_types=1);

namespace App\Controller;

/**
 * Gestion de la connexion / déconnexion.
 */
class AuthController
{
    public function showLoginForm(): string
    {
        ob_start();
        require __DIR__ . '/../View/login.php';
        return ob_get_clean();
    }

    public function login(): void
    {
        $pdo = \getPDO();

        $email = $_POST['email'] ?? '';
        $password = $_POST['password'] ?? '';

        $stmt = $pdo->prepare('SELECT * FROM employe WHERE email = :email LIMIT 1');
        $stmt->execute(['email' => $email]);
        $user = $stmt->fetch(\PDO::FETCH_ASSOC);

        // Pour l'instant : mot de passe en clair (Test1234!)
        if ($user && $user['mot_de_passe'] === $password) {
            $_SESSION['user'] = [
                'id'       => (int) $user['id_employe'],
                'nom'      => $user['nom'],
                'prenom'   => $user['prenom'],
                'email'    => $user['email'],
                'is_admin' => (bool) $user['is_admin'],
            ];

            header('Location: /');
            exit;
        }

        $_SESSION['flash_error'] = 'Identifiants invalides.';
        header('Location: /login');
        exit;
    }

    public function logout(): void
    {
        unset($_SESSION['user']);
        header('Location: /');
        exit;
    }
}
