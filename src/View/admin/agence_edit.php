<?php
global $agence;
include __DIR__ . '/../layout/header.php';
?>

<h1 class="mb-4">Modifier une agence</h1>

<form action="/admin/agences/update" method="post" class="col-md-6">

    <input type="hidden" name="id_agence" value="<?= (int)$agence['id_agence'] ?>">

    <div class="mb-3">
        <label class="form-label">Nom de la ville</label>
        <input type="text" name="ville" class="form-control"
               value="<?= htmlspecialchars($agence['ville']) ?>" required>
    </div>

    <button type="submit" class="btn btn-primary">Mettre à jour</button>
    <a href="/admin/agences" class="btn btn-secondary">Annuler</a>
</form>

<?php include __DIR__ . '/../layout/footer.php'; ?>
