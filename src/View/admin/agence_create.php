<?php include __DIR__ . '/../layout/header.php'; ?>

<h1 class="mb-4">Créer une agence</h1>

<?php if (!empty($_SESSION['flash_error'])): ?>
    <div class="alert alert-danger"><?= $_SESSION['flash_error']; unset($_SESSION['flash_error']); ?></div>
<?php endif; ?>

<form action="/admin/agences/creer" method="post" class="col-md-6">
    <div class="mb-3">
        <label class="form-label">Nom de la ville</label>
        <input type="text" name="ville" class="form-control" required>
    </div>

    <button type="submit" class="btn btn-success">Créer</button>
    <a href="/admin/agences" class="btn btn-secondary">Annuler</a>
</form>

<?php include __DIR__ . '/../layout/footer.php'; ?>
