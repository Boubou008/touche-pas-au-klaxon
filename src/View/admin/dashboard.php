<?php include __DIR__ . '/../layout/header.php'; ?>

<h1 class="mb-4">Tableau de bord administrateur</h1>

<div class="list-group">
    <a href="/admin/users" class="list-group-item list-group-item-action">
        👥 Gérer les utilisateurs
    </a>
    <a href="/admin/agences" class="list-group-item list-group-item-action">
        🏢 Gérer les agences
    </a>
    <a href="/admin/trajets" class="list-group-item list-group-item-action">
        🚗 Gérer les trajets
    </a>
</div>

<?php include __DIR__ . '/../layout/footer.php'; ?>
