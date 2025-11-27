<?php
declare(strict_types=1);

require __DIR__ . '/../vendor/autoload.php';
require __DIR__ . '/../config/db.php';

// On pourrait plus tard utiliser une autre base de test en surchargeant getPDO()
// Pour l'instant on utilise la même connexion mais en transaction dans chaque test.
