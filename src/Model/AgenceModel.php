<?php
declare(strict_types=1);

namespace App\Model;

use PDO;

/**
 * Modèle d'accès aux agences.
 */
class AgenceModel
{
    public function __construct(private PDO $pdo)
    {
    }

    /**
     * Retourne toutes les agences.
     *
     * @return array<int, array<string, mixed>>
     */
    public function findAll(): array
    {
        $sql = "SELECT * FROM agence ORDER BY ville ASC";
        $stmt = $this->pdo->query($sql);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
