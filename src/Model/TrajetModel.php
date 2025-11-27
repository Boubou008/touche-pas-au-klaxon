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
     * Retourne tous les trajets publics (places dispo + futurs)
     *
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
            'depart'     => $idAgenceDepart,
            'arrivee'    => $idAgenceArrivee,
            'gdhDepart'  => $gdhDepart,
            'gdhArrivee' => $gdhArrivee,
            'total'      => $nbPlacesTotal,
            'dispo'      => $nbPlacesTotal, // au début toutes les places sont dispo
            'proposePar' => $idProposePar,
        ]);
    }

    /**
     * Retourne un trajet par son id.
     *
     * @return array<string, mixed>|null
     */
    public function findById(int $idTrajet): ?array
    {
        $sql = "
            SELECT t.*,
                   ad.ville AS agence_depart,
                   aa.ville AS agence_arrivee
            FROM trajet t
            JOIN agence ad ON t.id_agence_depart = ad.id_agence
            JOIN agence aa ON t.id_agence_arrivee = aa.id_agence
            WHERE t.id_trajet = :id
            LIMIT 1
        ";

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute(['id' => $idTrajet]);
        $trajet = $stmt->fetch(PDO::FETCH_ASSOC);

        return $trajet ?: null;
    }

    /**
     * Met à jour un trajet existant.
     */
    public function update(
        int $idTrajet,
        int $idAgenceDepart,
        int $idAgenceArrivee,
        string $gdhDepart,
        string $gdhArrivee,
        int $nbPlacesTotal
    ): void {
        $sql = "
            UPDATE trajet
            SET id_agence_depart  = :depart,
                id_agence_arrivee = :arrivee,
                gdh_depart        = :gdhDepart,
                gdh_arrivee       = :gdhArrivee,
                nb_places_total   = :total,
                nb_places_dispo   = :dispo
            WHERE id_trajet = :id
        ";

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([
            'depart'    => $idAgenceDepart,
            'arrivee'   => $idAgenceArrivee,
            'gdhDepart' => $gdhDepart,
            'gdhArrivee'=> $gdhArrivee,
            'total'     => $nbPlacesTotal,
            'dispo'     => $nbPlacesTotal,
            'id'        => $idTrajet,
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
