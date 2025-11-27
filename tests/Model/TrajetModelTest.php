<?php
declare(strict_types=1);

namespace Tests\Model;

use App\Model\TrajetModel;
use App\Model\AgenceModel;
use PHPUnit\Framework\TestCase;
use PDO;

/**
 * Tests unitaires sur TrajetModel.
 */
class TrajetModelTest extends TestCase
{
    private PDO $pdo;
    private TrajetModel $trajetModel;
    private int $idAgenceDepart;
    private int $idAgenceArrivee;
    private int $idUser;

    protected function setUp(): void
    {
        $this->pdo = \getPDO();
        // On isole les effets dans une transaction
        $this->pdo->beginTransaction();

        $this->trajetModel = new TrajetModel($this->pdo);

        // On va chercher 2 agences existantes
        $agenceModel = new AgenceModel($this->pdo);
        $agences = $agenceModel->findAll();

        $this->assertGreaterThanOrEqual(2, count($agences), 'Il faut au moins 2 agences en base pour ce test.');

        $this->idAgenceDepart  = (int)$agences[0]['id_agence'];
        $this->idAgenceArrivee = (int)$agences[1]['id_agence'];

        // On suppose qu'il existe au moins un utilisateur (ex: id 1)
        $stmt = $this->pdo->query('SELECT id_employe FROM employe LIMIT 1');
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        $this->assertNotFalse($user, 'Il faut au moins un employé en base pour ce test.');

        $this->idUser = (int)$user['id_employe'];
    }

    protected function tearDown(): void
    {
        // On annule toutes les modifications faites par les tests
        if ($this->pdo->inTransaction()) {
            $this->pdo->rollBack();
        }
    }

    public function testCreateUpdateAndDeleteTrajet(): void
    {
        // --- 1. CREATE ---
        $gdhDepart  = '2030-01-01 08:00:00';
        $gdhArrivee = '2030-01-01 10:00:00';
        $nbPlaces   = 4;

        $this->trajetModel->create(
            $this->idAgenceDepart,
            $this->idAgenceArrivee,
            $gdhDepart,
            $gdhArrivee,
            $nbPlaces,
            $this->idUser
        );

        // On récupère le trajet qu'on vient de créer
        $stmt = $this->pdo->prepare(
            'SELECT * FROM trajet WHERE id_agence_depart = :dep AND id_agence_arrivee = :arr AND gdh_depart = :gdh LIMIT 1'
        );
        $stmt->execute([
            'dep' => $this->idAgenceDepart,
            'arr' => $this->idAgenceArrivee,
            'gdh' => $gdhDepart,
        ]);
        $trajet = $stmt->fetch(PDO::FETCH_ASSOC);

        $this->assertNotFalse($trajet, 'Le trajet doit avoir été créé.');
        $this->assertSame($nbPlaces, (int)$trajet['nb_places_total']);
        $this->assertSame($nbPlaces, (int)$trajet['nb_places_dispo']);

        $idTrajet = (int)$trajet['id_trajet'];

        // --- 2. UPDATE ---
        $nouvelleDateArrivee = '2030-01-01 11:00:00';
        $nbPlacesModifie     = 3;

        $this->trajetModel->update(
            $idTrajet,
            $this->idAgenceDepart,
            $this->idAgenceArrivee,
            $gdhDepart,
            $nouvelleDateArrivee,
            $nbPlacesModifie
        );

        $stmt = $this->pdo->prepare('SELECT * FROM trajet WHERE id_trajet = :id');
        $stmt->execute(['id' => $idTrajet]);
        $trajetModifie = $stmt->fetch(PDO::FETCH_ASSOC);

        $this->assertNotFalse($trajetModifie, 'Le trajet doit toujours exister après update.');
        $this->assertSame($nouvelleDateArrivee, $trajetModifie['gdh_arrivee']);
        $this->assertSame($nbPlacesModifie, (int)$trajetModifie['nb_places_total']);
        $this->assertSame($nbPlacesModifie, (int)$trajetModifie['nb_places_dispo']);

        // --- 3. DELETE ---
        $this->trajetModel->delete($idTrajet);

        $stmt = $this->pdo->prepare('SELECT * FROM trajet WHERE id_trajet = :id');
        $stmt->execute(['id' => $idTrajet]);
        $trajetSupprime = $stmt->fetch(PDO::FETCH_ASSOC);

        $this->assertFalse($trajetSupprime, 'Le trajet doit avoir été supprimé.');
    }
}
