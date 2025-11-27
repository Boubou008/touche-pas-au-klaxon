<?php
$user = $_SESSION['user'] ?? null;
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Touche pas au Klaxon</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="/css/style.css">


</head>

<body class="bg-light">

<nav class="navbar navbar-expand-lg navbar-dark bg-primary mb-4">
    <div class="container">

        <!-- Nom de l'application -->
        <a class="navbar-brand" href="<?= $user && $user['is_admin'] ? '/admin/dashboard' : '/' ?>">
            Touche pas au Klaxon
        </a>

        <div class="d-flex align-items-center">

            <?php if (!$user): ?>

                <a href="/login" class="btn btn-outline-light btn-sm">Connexion</a>

            <?php elseif ($user['is_admin']): ?>

                <a href="/admin/users" class="btn btn-light btn-sm me-2">Utilisateurs</a>
                <a href="/admin/agences" class="btn btn-light btn-sm me-2">Agences</a>
                <a href="/admin/trajets" class="btn btn-light btn-sm me-3">Trajets</a>
                <a href="/logout" class="btn btn-danger btn-sm">Déconnexion</a>

            <?php else: ?>

                <a href="/trajets/nouveau" class="btn btn-light btn-sm me-3">Proposer un trajet</a>
                <span class="text-white me-3">
                    <?= htmlspecialchars($user['prenom'] . ' ' . $user['nom']) ?>
                </span>
                <a href="/logout" class="btn btn-danger btn-sm">Déconnexion</a>

            <?php endif; ?>

        </div>
    </div>
</nav>

<div class="container">
