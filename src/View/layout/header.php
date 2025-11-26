<?php
$user = $_SESSION['user'] ?? null;
$appName = 'Touche pas au Klaxon';
?>
<!doctype html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <title><?= htmlspecialchars($appName) ?></title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <!-- Pour démarrer : Bootstrap via CDN (tu mettras ton CSS compilé Sass plus tard) -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<header class="bg-primary text-white mb-4">
    <nav class="navbar navbar-expand-lg navbar-dark container">
        <a class="navbar-brand" href="<?= $user && $user['is_admin'] ? '/admin' : '/' ?>">
            <?= htmlspecialchars($appName) ?>
        </a>

        <div class="ms-auto d-flex align-items-center gap-3">
            <?php if (!$user): ?>
                <a href="/login" class="btn btn-outline-light btn-sm">Connexion</a>
            <?php elseif ($user['is_admin']): ?>
                <a href="/admin/users" class="btn btn-outline-light btn-sm">Utilisateurs</a>
                <a href="/admin/agences" class="btn btn-outline-light btn-sm">Agences</a>
                <a href="/admin/trajets" class="btn btn-outline-light btn-sm">Trajets</a>
                <a href="/logout" class="btn btn-danger btn-sm ms-2">Déconnexion</a>
            <?php else: ?>
                <a href="/trajets/nouveau" class="btn btn-light btn-sm">Proposer un trajet</a>
                <span><?= htmlspecialchars($user['prenom'] . ' ' . $user['nom']) ?></span>
                <a href="/logout" class="btn btn-danger btn-sm">Déconnexion</a>
            <?php endif; ?>
        </div>
    </nav>
</header>
<main class="container mb-5">
