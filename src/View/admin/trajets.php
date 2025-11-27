<?php
global $trajets;
include __DIR__ . '/../layout/header.php';
?>

<h1 class="mb-4">Gestion des trajets</h1>

<?php if (!empty($_SESSION['flash_success'])): ?>
    <div class="alert alert-success"><?= $_SESSION['flash_success']; unset($_SESSION['flash_success']); ?></div>
<?php endif; ?>

<table class="table table-bordered table-striped">
    <thead>
    <tr>
        <th>ID</th>
        <th>Départ</th>
        <th>Arrivée</th>
        <th>Départ le</th>
        <th>Arrivée le</th>
        <th>Places dispo</th>
        <th>Auteur</th>
        <th>Actions</th>
    </tr>
    </thead>

    <tbody>
    <?php foreach ($trajets as $t): ?>
        <tr>
            <td><?= $t['id_trajet'] ?></td>
            <td><?= htmlspecialchars($t['agence_depart']) ?></td>
            <td><?= htmlspecialchars($t['agence_arrivee']) ?></td>
            <td><?= htmlspecialchars($t['gdh_depart']) ?></td>
            <td><?= htmlspecialchars($t['gdh_arrivee']) ?></td>
            <td><?= $t['nb_places_dispo'] ?></td>
            <td><?= htmlspecialchars($t['prenom'] . ' ' . $t['nom']) ?></td>

            <td>
                <a class="btn btn-danger btn-sm"
                   href="/admin/trajets/supprimer?id=<?= $t['id_trajet'] ?>"
                   onclick="return confirm('Supprimer ce trajet ?');">
                    Supprimer
                </a>
            </td>
        </tr>
    <?php endforeach; ?>
    </tbody>

</table>

<?php include __DIR__ . '/../layout/footer.php'; ?>
