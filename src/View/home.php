<?php
global $trajets;
include __DIR__ . '/layout/header.php';
?>

<h1 class="mb-4">Trajets disponibles</h1>

<?php if (empty($trajets)): ?>
    <div class="alert alert-info">Aucun trajet disponible pour le moment.</div>
<?php else: ?>
    <div class="table-responsive">
        <table class="table table-striped align-middle">
            <thead>
            <tr>
                <th>Agence de départ</th>
                <th>Date de départ</th>
                <th>Agence d'arrivée</th>
                <th>Date d'arrivée</th>
                <th>Places disponibles</th>
            </tr>
            </thead>
            <tbody>
            <?php foreach ($trajets as $trajet): ?>
                <tr>
                    <td><?= htmlspecialchars($trajet['agence_depart']) ?></td>
                    <td><?= htmlspecialchars($trajet['gdh_depart']) ?></td>
                    <td><?= htmlspecialchars($trajet['agence_arrivee']) ?></td>
                    <td><?= htmlspecialchars($trajet['gdh_arrivee']) ?></td>
                    <td><?= (int)$trajet['nb_places_dispo'] ?></td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
<?php endif; ?>

<?php include __DIR__ . '/layout/footer.php'; ?>
