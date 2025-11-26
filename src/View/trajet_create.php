<?php
global $agences, $errors, $old;
include __DIR__ . '/layout/header.php';
?>

<h1 class="mb-4">Proposer un nouveau trajet</h1>

<?php if (!empty($errors)): ?>
    <div class="alert alert-danger">
        <ul class="mb-0">
            <?php foreach ($errors as $error): ?>
                <li><?= htmlspecialchars($error) ?></li>
            <?php endforeach; ?>
        </ul>
    </div>
<?php endif; ?>

<form method="post" action="/trajets/creer" class="row g-3">
    <!-- Infos utilisateur (pré-remplies, non modifiables) -->
    <div class="col-12">
        <h5>Informations conducteur</h5>
    </div>

    <div class="col-md-6">
        <label class="form-label">Nom</label>
        <input type="text" class="form-control" value="<?= htmlspecialchars($_SESSION['user']['nom']) ?>" disabled>
    </div>

    <div class="col-md-6">
        <label class="form-label">Prénom</label>
        <input type="text" class="form-control" value="<?= htmlspecialchars($_SESSION['user']['prenom']) ?>" disabled>
    </div>

    <div class="col-md-6">
        <label class="form-label">Email</label>
        <input type="email" class="form-control" value="<?= htmlspecialchars($_SESSION['user']['email']) ?>" disabled>
    </div>

    <!-- Tu peux ajouter le téléphone si tu ajoutes le champ en session -->

    <div class="col-12 mt-4">
        <h5>Informations trajet</h5>
    </div>

    <div class="col-md-6">
        <label class="form-label" for="id_agence_depart">Agence de départ</label>
        <select class="form-select" id="id_agence_depart" name="id_agence_depart" required>
            <option value="">-- Choisir --</option>
            <?php foreach ($agences as $agence): ?>
                <option value="<?= (int)$agence['id_agence'] ?>"
                    <?= (!empty($old['id_agence_depart']) && (int)$old['id_agence_depart'] === (int)$agence['id_agence']) ? 'selected' : '' ?>>
                    <?= htmlspecialchars($agence['ville']) ?>
                </option>
            <?php endforeach; ?>
        </select>
    </div>

    <div class="col-md-6">
        <label class="form-label" for="id_agence_arrivee">Agence d'arrivée</label>
        <select class="form-select" id="id_agence_arrivee" name="id_agence_arrivee" required>
            <option value="">-- Choisir --</option>
            <?php foreach ($agences as $agence): ?>
                <option value="<?= (int)$agence['id_agence'] ?>"
                    <?= (!empty($old['id_agence_arrivee']) && (int)$old['id_agence_arrivee'] === (int)$agence['id_agence']) ? 'selected' : '' ?>>
                    <?= htmlspecialchars($agence['ville']) ?>
                </option>
            <?php endforeach; ?>
        </select>
    </div>

    <div class="col-md-3">
        <label class="form-label" for="date_depart">Date de départ</label>
        <input type="date" class="form-control" id="date_depart" name="date_depart"
               value="<?= htmlspecialchars($old['date_depart'] ?? '') ?>" required>
    </div>

    <div class="col-md-3">
        <label class="form-label" for="heure_depart">Heure de départ</label>
        <input type="time" class="form-control" id="heure_depart" name="heure_depart"
               value="<?= htmlspecialchars($old['heure_depart'] ?? '') ?>" required>
    </div>

    <div class="col-md-3">
        <label class="form-label" for="date_arrivee">Date d'arrivée</label>
        <input type="date" class="form-control" id="date_arrivee" name="date_arrivee"
               value="<?= htmlspecialchars($old['date_arrivee'] ?? '') ?>" required>
    </div>

    <div class="col-md-3">
        <label class="form-label" for="heure_arrivee">Heure d'arrivée</label>
        <input type="time" class="form-control" id="heure_arrivee" name="heure_arrivee"
               value="<?= htmlspecialchars($old['heure_arrivee'] ?? '') ?>" required>
    </div>

    <div class="col-md-3">
        <label class="form-label" for="nb_places_total">Nombre total de places</label>
        <input type="number" class="form-control" id="nb_places_total" name="nb_places_total"
               min="1"
               value="<?= htmlspecialchars($old['nb_places_total'] ?? '1') ?>" required>
    </div>

    <div class="col-12">
        <button type="submit" class="btn btn-primary">Créer le trajet</button>
        <a href="/" class="btn btn-secondary">Annuler</a>
    </div>
</form>

<?php include __DIR__ . '/layout/footer.php'; ?>
