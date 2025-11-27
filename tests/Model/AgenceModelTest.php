<?php
declare(strict_types=1);

namespace Tests\Model;

use App\Model\AgenceModel;
use PHPUnit\Framework\TestCase;
use PDO;

/**
 * Tests unitaires sur AgenceModel.
 */
class AgenceModelTest extends TestCase
{
    private PDO $pdo;
    private AgenceModel $agenceModel;

    protected function setUp(): void
    {
        $this->pdo = \getPDO();
        $this->pdo->beginTransaction();
        $this->agenceModel = new AgenceModel($this->pdo);
    }

    protected function tearDown(): void
    {
        if ($this->pdo->inTransaction()) {
            $this->pdo->rollBack();
        }
    }

    public function testCreateUpdateAndDeleteAgence(): void
    {
        // --- 1. CREATE ---
        $ville = 'TestVille';

        $this->agenceModel->create($ville);

        $stmt = $this->pdo->prepare(
            'SELECT * FROM agence WHERE ville = :ville ORDER BY id_agence DESC LIMIT 1'
        );
        $stmt->execute(['ville' => $ville]);
        $agence = $stmt->fetch(PDO::FETCH_ASSOC);

        $this->assertNotFalse($agence, 'L\'agence doit être créée.');

        $idAgence = (int)$agence['id_agence'];

        // --- 2. UPDATE ---
        $nouvelleVille = 'VilleModifiee';
        $this->agenceModel->update($idAgence, $nouvelleVille);

        $stmt = $this->pdo->prepare('SELECT * FROM agence WHERE id_agence = :id');
        $stmt->execute(['id' => $idAgence]);
        $agenceModifiee = $stmt->fetch(PDO::FETCH_ASSOC);

        $this->assertNotFalse($agenceModifiee, 'L\'agence doit toujours exister après update.');
        $this->assertSame($nouvelleVille, $agenceModifiee['ville']);

        // --- 3. DELETE ---
        $this->agenceModel->delete($idAgence);

        $stmt = $this->pdo->prepare('SELECT * FROM agence WHERE id_agence = :id');
        $stmt->execute(['id' => $idAgence]);
        $agenceSupprimee = $stmt->fetch(PDO::FETCH_ASSOC);

        $this->assertFalse($agenceSupprimee, 'L\'agence doit avoir été supprimée.');
    }
}
