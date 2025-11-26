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
     * @return array<int, array<string, mixed>>
     */
    public function findAllPublic(): array
    {
        $sql = "
    SELECT t.*,
           ad.ville AS agence_depart,
           aa.ville AS agence_arrivee,
           e.nom,
           e.prenom,
           e.email,
           e.telephone
    FROM trajet t
    JOIN agence ad ON t.id_agence_depart = ad.id_agence
    JOIN agence aa ON t.id_agence_arrivee = aa.id_agence
    JOIN employe e ON t.id_propose_par = e.id_employe
    WHERE t.gdh_depart > NOW()
      AND t.nb_places_dispo > 0
    ORDER BY t.gdh_depart ASC
";


        $stmt = $this->pdo->query($sql);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Crée un nouveau trajet.
     */
    public function create(
        int $idAgenceDepart,
        int $idAgenceArrivee,
        string $gdhDepart,
        string $gdhArrivee,
        int $nbPlacesTotal,
        int $idProposePar
    ): void {
        $sql = "
            INSERT INTO trajet (
                id_agence_depart,
                id_agence_arrivee,
                gdh_depart,
                gdh_arrivee,
                nb_places_total,
                nb_places_dispo,
                id_propose_par
            ) VALUES (
                :depart,
                :arrivee,
                :gdhDepart,
                :gdhArrivee,
                :total,
                :dispo,
                :proposePar
            )
        ";

        $stmt = $this->pdo->prepare($sql);

        $stmt->execute([
            'depart'    => $idAgenceDepart,
            'arrivee'   => $idAgenceArrivee,
            'gdhDepart' => $gdhDepart,
            'gdhArrivee'=> $gdhArrivee,
            'total'     => $nbPlacesTotal,
            'dispo'     => $nbPlacesTotal,   // au début : toutes les places sont dispo
            'proposePar'=> $idProposePar,
        ]);
    }

    /**
 * Supprime un trajet.
 */
public function delete(int $idTrajet): void
{
    $sql = "DELETE FROM trajet WHERE id_trajet = :id";
    $stmt = $this->pdo->prepare($sql);
    $stmt->execute(['id' => $idTrajet]);
}
}
