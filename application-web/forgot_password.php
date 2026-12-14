<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

require_once(__DIR__ . "/includes/db.inc.php");
require_once(__DIR__ . "/includes/fonctions.inc.php");

$message = "";
$success = false;

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $id = trim($_POST["id_perso"] ?? "");
    $new_password = trim($_POST["new_password"] ?? "");
    $confirm_password = trim($_POST["confirm_password"] ?? "");

    if ($id === "" || $new_password === "" || $confirm_password === "") {
        $message = "Tous les champs sont obligatoires.";
    } elseif ($new_password !== $confirm_password) {
        $message = "La confirmation du mot de passe est incorrecte.";
    } elseif (strlen($new_password) < 3) {
        $message = "Le mot de passe doit contenir au moins 3 caractères.";
    } else {
        $conn = db_connect();

        $sql = "SELECT id_perso
                FROM personnel
                WHERE id_perso = :id";

        $stmt = oci_parse($conn, $sql);

        if (!$stmt) {
            $e = oci_error($conn);
            die("Erreur préparation : " . htmlentities($e["message"], ENT_QUOTES, 'UTF-8'));
        }

        oci_bind_by_name($stmt, ":id", $id);

        if (!oci_execute($stmt)) {
            $e = oci_error($stmt);
            die("Erreur exécution : " . htmlentities($e["message"], ENT_QUOTES, 'UTF-8'));
        }

        $user = oci_fetch_assoc($stmt);

        if ($user) {
            $hash = password_hash($new_password, PASSWORD_DEFAULT);

            $sql2 = "UPDATE personnel
                     SET mdph_perso = :hash
                     WHERE id_perso = :id";

            $stmt2 = oci_parse($conn, $sql2);

            if (!$stmt2) {
                $e = oci_error($conn);
                die("Erreur préparation update : " . htmlentities($e["message"], ENT_QUOTES, 'UTF-8'));
            }

            oci_bind_by_name($stmt2, ":hash", $hash);
            oci_bind_by_name($stmt2, ":id", $id);

            if (oci_execute($stmt2, OCI_COMMIT_ON_SUCCESS)) {
                $message = "Le mot de passe a été réinitialisé avec succès.";
                $success = true;
            } else {
                $e = oci_error($stmt2);
                $message = "Erreur lors de la réinitialisation : " . h($e["message"]);
            }

            oci_free_statement($stmt2);
        } else {
            $message = "Identifiant introuvable.";
        }

        oci_free_statement($stmt);
        oci_close($conn);
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mot de passe oublié - Zoo'Land</title>
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/form.css">
</head>
<body class="forgot-body">

<div class="forgot-page">
    <div class="forgot-overlay">
        <div class="forgot-card">

            <h1>Mot de passe oublié</h1>
            <p class="forgot-subtitle">
                Choisissez un nouveau mot de passe
            </p>

            <?php if ($message !== ""): ?>
                <div class="message <?= $success ? 'success' : 'error' ?>">
                    <?= h($message) ?>
                </div>
            <?php endif; ?>

            <form method="post" action="" class="forgot-form">
                <label for="id_perso">Identifiant</label>
                <input type="text" name="id_perso" id="id_perso" required>

                <label for="new_password">Nouveau mot de passe</label>
                <input type="password" name="new_password" id="new_password" required>

                <div class="password-toggle-row">
                    <input type="checkbox" id="toggleNewPassword" class="toggle-checkbox">
                    <label for="toggleNewPassword" class="toggle-label">Afficher le mot de passe</label>
                </div>

                <label for="confirm_password">Confirmer le nouveau mot de passe</label>
                <input type="password" name="confirm_password" id="confirm_password" required>

                <div class="password-toggle-row">
                    <input type="checkbox" id="toggleConfirmPassword" class="toggle-checkbox">
                    <label for="toggleConfirmPassword" class="toggle-label">Afficher la confirmation</label>
                </div>

                <button type="submit" class="forgot-btn">
                    Réinitialiser
                </button>
            </form>

            <div class="forgot-links">
                <p><a href="login.php">Retour à la connexion</a></p>
                <p><a href="index.php">Retour à l’accueil</a></p>
            </div>

        </div>
    </div>
</div>

<script>
document.addEventListener("DOMContentLoaded", function () {
    const newPasswordInput = document.getElementById("new_password");
    const confirmPasswordInput = document.getElementById("confirm_password");
    const toggleNewPassword = document.getElementById("toggleNewPassword");
    const toggleConfirmPassword = document.getElementById("toggleConfirmPassword");

    if (newPasswordInput && toggleNewPassword) {
        toggleNewPassword.addEventListener("change", function () {
            newPasswordInput.type = this.checked ? "text" : "password";
        });
    }

    if (confirmPasswordInput && toggleConfirmPassword) {
        toggleConfirmPassword.addEventListener("change", function () {
            confirmPasswordInput.type = this.checked ? "text" : "password";
        });
    }
});
</script>

</body>
</html>
