<?php
declare(strict_types=1);

namespace App\Controller;

use App\Model\TrajetModel;
use App\Model\AgenceModel;

/**
 * Gestion des trajets (création, modification, suppression).
 */
class TrajetController
{
    /**
     * Affiche le formulaire de création d'un trajet.
     *
     * @return string
     */
    public function showCreateForm(): string
    {
        // L'utilisateur doit être connecté
        if (empty($_SESSION['user'])) {
            header('Location: /login');
            exit;
        }

        $pdo = \getPDO();
        $agenceModel = new AgenceModel($pdo);
        $agences = $agenceModel->findAll();

        // Récupération d'éventuels messages d'erreur / anciennes valeurs
        $errors = $_SESSION['form_errors'] ?? [];
        $old = $_SESSION['form_old'] ?? [];

        unset($_SESSION['form_errors'], $_SESSION['form_old']);

        $GLOBALS['agences'] = $agences;
        $GLOBALS['errors'] = $errors;
        $GLOBALS['old'] = $old;

        ob_start();
        require __DIR__ . '/../View/trajet_create.php';
        return ob_get_clean();
    }

    /**
     * Traite le formulaire de création d'un trajet.
     */
    public function create(): void
    {
        if (empty($_SESSION['user'])) {
            header('Location: /login');
            exit;
        }

        $pdo = \getPDO();
        $trajetModel = new TrajetModel($pdo);

        $idUser = (int) $_SESSION['user']['id'];

        $idAgenceDepart  = (int) ($_POST['id_agence_depart'] ?? 0);
        $idAgenceArrivee = (int) ($_POST['id_agence_arrivee'] ?? 0);
        $dateDepart      = trim($_POST['date_depart'] ?? '');
        $heureDepart     = trim($_POST['heure_depart'] ?? '');
        $dateArrivee     = trim($_POST['date_arrivee'] ?? '');
        $heureArrivee    = trim($_POST['heure_arrivee'] ?? '');
        $nbPlacesTotal   = (int) ($_POST['nb_places_total'] ?? 0);

        $errors = [];
        $old = $_POST;

        // Construit les DATETIME pour la BDD
        $gdhDepart  = $dateDepart . ' ' . $heureDepart . ':00';
        $gdhArrivee = $dateArrivee . ' ' . $heureArrivee . ':00';

        // Contrôles de cohérence
        if ($idAgenceDepart <= 0 || $idAgenceArrivee <= 0) {
            $errors[] = "Les agences de départ et d'arrivée sont obligatoires.";
        }

        if ($idAgenceDepart === $idAgenceArrivee) {
            $errors[] = "L'agence de départ et l'agence d'arrivée doivent être différentes.";
        }

        if (empty($dateDepart) || empty($heureDepart) || empty($dateArrivee) || empty($heureArrivee)) {
            $errors[] = "Les dates et heures de départ et d'arrivée sont obligatoires.";
        } else {
            $tsDepart  = strtotime($gdhDepart);
            $tsArrivee = strtotime($gdhArrivee);

            if ($tsDepart === false || $tsArrivee === false) {
                $errors[] = "Format de date ou d'heure invalide.";
            } elseif ($tsArrivee <= $tsDepart) {
                $errors[] = "On ne peut pas arriver avant ou en même temps que le départ.";
            }
        }

        if ($nbPlacesTotal <= 0) {
            $errors[] = "Le nombre total de places doit être strictement positif.";
        }

        // En cas d'erreurs, on renvoie vers le formulaire avec les messages
        if (!empty($errors)) {
            $_SESSION['form_errors'] = $errors;
            $_SESSION['form_old'] = $old;
            header('Location: /trajets/nouveau');
            exit;
        }

        // Tout est OK : on crée le trajet
        $trajetModel->create(
            $idAgenceDepart,
            $idAgenceArrivee,
            $gdhDepart,
            $gdhArrivee,
            $nbPlacesTotal,
            $idUser
        );

        $_SESSION['flash_success'] = "Trajet créé avec succès.";
        header('Location: /');
        exit;
    }

        /**
     * Affiche le formulaire de modification d'un trajet.
     */
    public function showEditForm(): string
    {
        if (empty($_SESSION['user'])) {
            header('Location: /login');
            exit;
        }

        $pdo = \getPDO();
        $trajetModel = new TrajetModel($pdo);
        $agenceModel = new AgenceModel($pdo);

        $idTrajet = isset($_GET['id']) ? (int) $_GET['id'] : 0;

        if ($idTrajet <= 0) {
            $_SESSION['flash_error'] = "Trajet invalide.";
            header('Location: /');
            exit;
        }

        $trajet = $trajetModel->findById($idTrajet);

        if (!$trajet) {
            $_SESSION['flash_error'] = "Trajet introuvable.";
            header('Location: /');
            exit;
        }

        // Vérifier que l'utilisateur est bien l'auteur
        if ((int)$trajet['id_propose_par'] !== (int)$_SESSION['user']['id']) {
            $_SESSION['flash_error'] = "Vous n'avez pas l'autorisation de modifier ce trajet.";
            header('Location: /');
            exit;
        }

        // Agences pour les listes déroulantes
        $agences = $agenceModel->findAll();

        // Préparation des champs date/heure pour pré-remplir le formulaire
        $departDt  = new \DateTime($trajet['gdh_depart']);
        $arriveeDt = new \DateTime($trajet['gdh_arrivee']);

        $trajet['date_depart']   = $departDt->format('Y-m-d');
        $trajet['heure_depart']  = $departDt->format('H:i');
        $trajet['date_arrivee']  = $arriveeDt->format('Y-m-d');
        $trajet['heure_arrivee'] = $arriveeDt->format('H:i');

        // Gestion d’éventuelles erreurs de validation précédentes
        $errors = $_SESSION['form_errors'] ?? [];
        $old = $_SESSION['form_old'] ?? null;

        unset($_SESSION['form_errors'], $_SESSION['form_old']);

        if ($old !== null) {
            // si on revient après erreur, on remplace les champs modifiables par old
            $trajet['id_agence_depart']  = (int)($old['id_agence_depart'] ?? $trajet['id_agence_depart']);
            $trajet['id_agence_arrivee'] = (int)($old['id_agence_arrivee'] ?? $trajet['id_agence_arrivee']);
            $trajet['date_depart']       = $old['date_depart'] ?? $trajet['date_depart'];
            $trajet['heure_depart']      = $old['heure_depart'] ?? $trajet['heure_depart'];
            $trajet['date_arrivee']      = $old['date_arrivee'] ?? $trajet['date_arrivee'];
            $trajet['heure_arrivee']     = $old['heure_arrivee'] ?? $trajet['heure_arrivee'];
            $trajet['nb_places_total']   = (int)($old['nb_places_total'] ?? $trajet['nb_places_total']);
        }

        $GLOBALS['trajet']  = $trajet;
        $GLOBALS['agences'] = $agences;
        $GLOBALS['errors']  = $errors;

        ob_start();
        require __DIR__ . '/../View/trajet_edit.php';
        return ob_get_clean();
    }


       /**
     * Traite la mise à jour d'un trajet.
     */
    public function update(): void
    {
        if (empty($_SESSION['user'])) {
            header('Location: /login');
            exit;
        }

        $pdo = \getPDO();
        $trajetModel = new TrajetModel($pdo);

        $idUser = (int) $_SESSION['user']['id'];
        $idTrajet = isset($_GET['id']) ? (int) $_GET['id'] : 0;

        if ($idTrajet <= 0) {
            $_SESSION['flash_error'] = "Trajet invalide.";
            header('Location: /');
            exit;
        }

        // Vérifier que le trajet existe et que l'utilisateur en est l'auteur
        $trajet = $trajetModel->findById($idTrajet);

        if (!$trajet) {
            $_SESSION['flash_error'] = "Trajet introuvable.";
            header('Location: /');
            exit;
        }

        if ((int)$trajet['id_propose_par'] !== $idUser) {
            $_SESSION['flash_error'] = "Vous n'avez pas l'autorisation de modifier ce trajet.";
            header('Location: /');
            exit;
        }

        $idAgenceDepart  = (int) ($_POST['id_agence_depart'] ?? 0);
        $idAgenceArrivee = (int) ($_POST['id_agence_arrivee'] ?? 0);
        $dateDepart      = trim($_POST['date_depart'] ?? '');
        $heureDepart     = trim($_POST['heure_depart'] ?? '');
        $dateArrivee     = trim($_POST['date_arrivee'] ?? '');
        $heureArrivee    = trim($_POST['heure_arrivee'] ?? '');
        $nbPlacesTotal   = (int) ($_POST['nb_places_total'] ?? 0);

        $errors = [];
        $old = $_POST;

        $gdhDepart  = $dateDepart . ' ' . $heureDepart . ':00';
        $gdhArrivee = $dateArrivee . ' ' . $heureArrivee . ':00';

        // Contrôles
        if ($idAgenceDepart <= 0 || $idAgenceArrivee <= 0) {
            $errors[] = "Les agences de départ et d'arrivée sont obligatoires.";
        }

        if ($idAgenceDepart === $idAgenceArrivee) {
            $errors[] = "L'agence de départ et l'agence d'arrivée doivent être différentes.";
        }

        if (empty($dateDepart) || empty($heureDepart) || empty($dateArrivee) || empty($heureArrivee)) {
            $errors[] = "Les dates et heures de départ et d'arrivée sont obligatoires.";
        } else {
            $tsDepart  = strtotime($gdhDepart);
            $tsArrivee = strtotime($gdhArrivee);

            if ($tsDepart === false || $tsArrivee === false) {
                $errors[] = "Format de date ou d'heure invalide.";
            } elseif ($tsArrivee <= $tsDepart) {
                $errors[] = "On ne peut pas arriver avant ou en même temps que le départ.";
            }
        }

        if ($nbPlacesTotal <= 0) {
            $errors[] = "Le nombre total de places doit être strictement positif.";
        }

        if (!empty($errors)) {
            $_SESSION['form_errors'] = $errors;
            $_SESSION['form_old'] = $old;
            header('Location: /trajets/editer?id=' . $idTrajet);
            exit;
        }

        // Mise à jour
        $trajetModel->update(
            $idTrajet,
            $idAgenceDepart,
            $idAgenceArrivee,
            $gdhDepart,
            $gdhArrivee,
            $nbPlacesTotal
        );

        $_SESSION['flash_success'] = "Trajet mis à jour avec succès.";
        header('Location: /');
        exit;
    }


    /**
     * Supprime un trajet.
     */
    public function delete(): void
    {
        if (empty($_SESSION['user'])) {
            header('Location: /login');
            exit;
        }

        $pdo = \getPDO();
        $trajetModel = new TrajetModel($pdo);

        // Récupérer l'id du trajet depuis la query string : /trajets/supprimer?id=12
        $idTrajet = isset($_GET['id']) ? (int) $_GET['id'] : 0;

        if ($idTrajet <= 0) {
            $_SESSION['flash_error'] = "Trajet invalide.";
            header('Location: /');
            exit;
        }

        // Vérifier que l'utilisateur est bien l'auteur du trajet
        $stmt = $pdo->prepare("SELECT id_propose_par FROM trajet WHERE id_trajet = :id");
        $stmt->execute(['id' => $idTrajet]);
        $trajet = $stmt->fetch(\PDO::FETCH_ASSOC);

        if (!$trajet) {
            $_SESSION['flash_error'] = "Trajet introuvable.";
            header('Location: /');
            exit;
        }

        if ((int)$trajet['id_propose_par'] !== (int)$_SESSION['user']['id']) {
            $_SESSION['flash_error'] = "Vous n'avez pas l'autorisation de supprimer ce trajet.";
            header('Location: /');
            exit;
        }

        // Suppression
        $trajetModel->delete($idTrajet);

        $_SESSION['flash_success'] = "Trajet supprimé avec succès.";
        header('Location: /');
        exit;
    }
}
