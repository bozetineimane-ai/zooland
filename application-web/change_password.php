<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

require_once(__DIR__ . "/includes/session.inc.php");
require_once(__DIR__ . "/includes/auth.inc.php");
require_once(__DIR__ . "/includes/db.inc.php");
require_once(__DIR__ . "/includes/fonctions.inc.php");

require_login();

$message = "";
$success = false;

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $old_password = trim($_POST["old_password"] ?? "");
    $new_password = trim($_POST["new_password"] ?? "");
    $confirm_password = trim($_POST["confirm_password"] ?? "");

    if ($old_password === "" || $new_password === "" || $confirm_password === "") {
        $message = "Tous les champs sont obligatoires.";
    } elseif ($new_password !== $confirm_password) {
        $message = "La confirmation du nouveau mot de passe est incorrecte.";
    } elseif (strlen($new_password) < 3) {
        $message = "Le nouveau mot de passe doit contenir au moins 3 caractères.";
    } else {
        $conn = db_connect();

        $sql = "SELECT mdph_perso
                FROM personnel
                WHERE id_perso = :id";

        $stmt = oci_parse($conn, $sql);

        if (!$stmt) {
            $e = oci_error($conn);
            die("Erreur préparation : " . htmlentities($e["message"], ENT_QUOTES, 'UTF-8'));
        }

        $user_id = $_SESSION["user_id"];
        oci_bind_by_name($stmt, ":id", $user_id);

        if (!oci_execute($stmt)) {
            $e = oci_error($stmt);
            die("Erreur exécution : " . htmlentities($e["message"], ENT_QUOTES, 'UTF-8'));
        }

        $user = oci_fetch_assoc($stmt);

        if ($user && password_verify($old_password, $user["MDPH_PERSO"])) {
            $new_hash = password_hash($new_password, PASSWORD_DEFAULT);

            $sql2 = "UPDATE personnel
                     SET mdph_perso = :hash
                     WHERE id_perso = :id";

            $stmt2 = oci_parse($conn, $sql2);

            if (!$stmt2) {
                $e = oci_error($conn);
                die("Erreur préparation update : " . htmlentities($e["message"], ENT_QUOTES, 'UTF-8'));
            }

            oci_bind_by_name($stmt2, ":hash", $new_hash);
            oci_bind_by_name($stmt2, ":id", $user_id);

            if (oci_execute($stmt2, OCI_COMMIT_ON_SUCCESS)) {
                $message = "Mot de passe modifié avec succès.";
                $success = true;
            } else {
                $e = oci_error($stmt2);
                $message = "Erreur lors de la modification : " . h($e["message"]);
            }

            oci_free_statement($stmt2);
        } else {
            $message = "Ancien mot de passe incorrect.";
        }

        oci_free_statement($stmt);
        oci_close($conn);
    }
}

$page_title = "Changer le mot de passe";
require_once(__DIR__ . "/includes/header.inc.php");
?>

<h2>Modification du mot de passe</h2>

<?php if ($message !== ""): ?>
    <div class="message <?= $success ? 'success' : 'error' ?>">
        <?= h($message) ?>
    </div>
<?php endif; ?>

<form method="post" action="">
    <label for="old_password">Ancien mot de passe</label>
    <input type="password" name="old_password" id="old_password" required>

    <div style="margin-top:8px; margin-bottom:12px; display:flex; align-items:center; gap:8px;">
        <input type="checkbox" id="toggleOldPassword" style="width:auto;">
        <label for="toggleOldPassword" style="margin:0;">Afficher l’ancien mot de passe</label>
    </div>

    <label for="new_password">Nouveau mot de passe</label>
    <input type="password" name="new_password" id="new_password" required>

    <div style="margin-top:8px; margin-bottom:12px; display:flex; align-items:center; gap:8px;">
        <input type="checkbox" id="toggleNewPassword" style="width:auto;">
        <label for="toggleNewPassword" style="margin:0;">Afficher le nouveau mot de passe</label>
    </div>

    <label for="confirm_password">Confirmer le nouveau mot de passe</label>
    <input type="password" name="confirm_password" id="confirm_password" required>

    <div style="margin-top:8px; margin-bottom:12px; display:flex; align-items:center; gap:8px;">
        <input type="checkbox" id="toggleConfirmPassword" style="width:auto;">
        <label for="toggleConfirmPassword" style="margin:0;">Afficher la confirmation</label>
    </div>

    <button type="submit">Modifier le mot de passe</button>
</form>

<script>
document.addEventListener("DOMContentLoaded", function () {
    const oldPasswordInput = document.getElementById("old_password");
    const newPasswordInput = document.getElementById("new_password");
    const confirmPasswordInput = document.getElementById("confirm_password");

    const toggleOldPassword = document.getElementById("toggleOldPassword");
    const toggleNewPassword = document.getElementById("toggleNewPassword");
    const toggleConfirmPassword = document.getElementById("toggleConfirmPassword");

    if (oldPasswordInput && toggleOldPassword) {
        toggleOldPassword.addEventListener("change", function () {
            oldPasswordInput.type = this.checked ? "text" : "password";
        });
    }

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

<?php
require_once(__DIR__ . "/includes/footer.inc.php");
?>
