<?php
declare(strict_types=1);

namespace App\Model;

use PDO;

class UserModel
{
    public function __construct(private PDO $pdo)
    {
    }

    /**
     * Retourne tous les utilisateurs.
     *
     * @return array<int, array<string, mixed>>
     */
    public function findAll(): array
    {
        $sql = "
            SELECT id_employe, nom, prenom, email, telephone, is_admin
            FROM employe
            ORDER BY nom ASC, prenom ASC
        ";

        $stmt = $this->pdo->query($sql);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
