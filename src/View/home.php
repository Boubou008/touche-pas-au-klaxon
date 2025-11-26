<?php
global $trajets;
include __DIR__ . '/layout/header.php';
?>

<h1 class="mb-4">Trajets disponibles</h1>

<?php if (!empty($_SESSION['flash_success'])): ?>
    <div class="alert alert-success">
        <?= htmlspecialchars($_SESSION['flash_success']) ?>
    </div>
    <?php unset($_SESSION['flash_success']); ?>
<?php endif; ?>

<?php if (empty($trajets)): ?>
    <div class="alert alert-info">Aucun trajet disponible pour le moment.</div>
<?php else: ?>
    <div class="table-responsive">
        <table class="table table-striped align-middle">
            <thead>
            <tr>
                <th>Agence départ</th>
                <th>Date départ</th>
                <th>Agence arrivée</th>
                <th>Date arrivée</th>
                <th>Places dispo</th>
                <th>Actions</th>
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
                    <td>

                        <!-- Bouton détails (modale) -->
                        <button
                            class="btn btn-info btn-sm"
                            data-bs-toggle="modal"
                            data-bs-target="#detailsModal<?= $trajet['id_trajet'] ?>"
                        >
                            Détails
                        </button>

                        <?php if (!empty($_SESSION['user']) && $_SESSION['user']['id'] == $trajet['id_propose_par']) : ?>
                            <!-- Bouton modifier -->
                            <a href="/trajets/editer?id=<?= $trajet['id_trajet'] ?>"
                               class="btn btn-warning btn-sm">
                                Modifier
                            </a>

                            <!-- Bouton supprimer -->
                            <a href="/trajets/supprimer?id=<?= $trajet['id_trajet'] ?>"
                               class="btn btn-danger btn-sm"
                               onclick="return confirm('Supprimer ce trajet ?');">
                                Supprimer
                            </a>
                        <?php endif; ?>

                    </td>
                </tr>

                <!-- Modale Détails -->
                <div class="modal fade" id="detailsModal<?= $trajet['id_trajet'] ?>" tabindex="-1">
                    <div class="modal-dialog">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title">Détails du trajet</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                            </div>

                            <div class="modal-body">
                                <p><strong>Conducteur :</strong> <?= htmlspecialchars($trajet['prenom'] . ' ' . $trajet['nom']) ?></p>
                                <p><strong>Email :</strong> <?= htmlspecialchars($trajet['email']) ?></p>
                                <p><strong>Téléphone :</strong> <?= htmlspecialchars($trajet['telephone']) ?></p>
                                <p><strong>Places totales :</strong> <?= htmlspecialchars($trajet['nb_places_total']) ?></p>
                            </div>

                            <div class="modal-footer">
                                <button class="btn btn-secondary" data-bs-dismiss="modal">Fermer</button>
                            </div>
                        </div>
                    </div>
                </div>

            <?php endforeach; ?>

            </tbody>
        </table>
    </div>
<?php endif; ?>

<?php include __DIR__ . '/layout/footer.php'; ?>
