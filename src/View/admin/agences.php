<?php
global $agences;
include __DIR__ . '/../layout/header.php';
?>

<h1 class="mb-4">Gestion des agences</h1>

<a href="/admin/agences/nouveau" class="btn btn-primary mb-3">➕ Ajouter une agence</a>

<?php if (!empty($_SESSION['flash_success'])): ?>
    <div class="alert alert-success"><?= $_SESSION['flash_success']; unset($_SESSION['flash_success']); ?></div>
<?php endif; ?>

<?php if (!empty($_SESSION['flash_error'])): ?>
    <div class="alert alert-danger"><?= $_SESSION['flash_error']; unset($_SESSION['flash_error']); ?></div>
<?php endif; ?>

<table class="table table-bordered table-striped">
    <thead>
    <tr>
        <th>ID</th>
        <th>Ville</th>
        <th>Actions</th>
    </tr>
    </thead>
    <tbody>
    <?php foreach ($agences as $agence): ?>
        <tr>
            <td><?= (int)$agence['id_agence'] ?></td>
            <td><?= htmlspecialchars($agence['ville']) ?></td>
            <td>
                <a href="/admin/agences/modifier?id=<?= $agence['id_agence'] ?>" class="btn btn-warning btn-sm">
                    Modifier
                </a>

                <a href="/admin/agences/supprimer?id=<?= $agence['id_agence'] ?>"
                   class="btn btn-danger btn-sm"
                   onclick="return confirm('Supprimer cette agence ?');">
                    Supprimer
                </a>
            </td>
        </tr>
    <?php endforeach; ?>
    </tbody>
</table>

<?php include __DIR__ . '/../layout/footer.php'; ?>
