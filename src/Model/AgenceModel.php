<?php
declare(strict_types=1);

namespace App\Model;

use PDO;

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

    /**
     * Retourne une agence par ID.
     */
    public function findById(int $id): ?array
    {
        $sql = "SELECT * FROM agence WHERE id_agence = :id LIMIT 1";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute(['id' => $id]);
        $agence = $stmt->fetch(PDO::FETCH_ASSOC);

        return $agence ?: null;
    }

    /**
     * Création d'une agence.
     */
    public function create(string $ville): void
    {
        $sql = "INSERT INTO agence (ville) VALUES (:ville)";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute(['ville' => $ville]);
    }

    /**
     * Mise à jour d'une agence.
     */
    public function update(int $id, string $ville): void
    {
        $sql = "UPDATE agence SET ville = :ville WHERE id_agence = :id";
        $stmt = $this->pdo->prepare($sql);

        $stmt->execute([
            'ville' => $ville,
            'id'    => $id
        ]);
    }

    /**
     * Suppression d'une agence.
     */
    public function delete(int $id): void
    {
        $sql = "DELETE FROM agence WHERE id_agence = :id";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute(['id' => $id]);
    }
}
