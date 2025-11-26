<?php
declare(strict_types=1);

namespace App\Model;

use PDO;

/**
 * Modèle d'accès aux trajets.
 */
class TrajetModel
{
    public function __construct(private PDO $pdo)
    {
    }

    /**
     * Retourne les trajets à venir avec des places disponibles.
     *
     * @return array<int, array<string, mixed>>
     */
    public function findAllPublic(): array
    {
        $sql = "
            SELECT t.*,
                   ad.ville AS agence_depart,
                   aa.ville AS agence_arrivee
            FROM trajet t
            JOIN agence ad ON t.id_agence_depart = ad.id_agence
            JOIN agence aa ON t.id_agence_arrivee = aa.id_agence
            WHERE t.gdh_depart > NOW()
              AND t.nb_places_dispo > 0
            ORDER BY t.gdh_depart ASC
        ";

        $stmt = $this->pdo->query($sql);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}