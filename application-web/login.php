<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

require_once(__DIR__ . "/includes/session.inc.php");
require_once(__DIR__ . "/includes/auth.inc.php");
require_once(__DIR__ . "/includes/fonctions.inc.php");

redirect_if_logged_in();

$message = trim($_GET["message"] ?? "");
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connexion - Zoo'Land</title>
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/form.css">
</head>
<body class="login-body">

<div class="login-page">
    <div class="login-overlay">
        <div class="login-card">

            <h1>Connexion</h1>
            <p class="login-subtitle">
                Accès à la plateforme Zoo'Land
            </p>

            <?php if ($message !== ""): ?>
                <div class="message error">
                    <?= h($message) ?>
                </div>
            <?php endif; ?>

            <form method="post" action="actions/login_action.php" class="login-form">
                <label for="id_perso">Identifiant</label>
                <input type="text" name="id_perso" id="id_perso" required>

                <label for="password">Mot de passe</label>
                <input type="password" name="password" id="password" required>

                <div class="password-toggle-row">
                    <input type="checkbox" id="togglePassword" class="toggle-checkbox">
                    <label for="togglePassword" class="toggle-label">Afficher le mot de passe</label>
                </div>

                <button type="submit" class="login-btn">
                    Se connecter
                </button>
            </form>

            <div class="login-links">
                <p><a href="forgot_password.php">Mot de passe oublié ?</a></p>
                <p><a href="index.php">Retour à l’accueil</a></p>
            </div>

        </div>
    </div>
</div>

<script>
document.addEventListener("DOMContentLoaded", function () {
    const passwordInput = document.getElementById("password");
    const togglePassword = document.getElementById("togglePassword");

    if (passwordInput && togglePassword) {
        togglePassword.addEventListener("change", function () {
            passwordInput.type = this.checked ? "text" : "password";
        });
    }
});
</script>

</body>
</html>
