<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

require_once(__DIR__ . "/../includes/session.inc.php");
require_once(__DIR__ . "/../includes/auth.inc.php");

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: ../login.php");
    exit;
}

$id_perso = strtoupper(trim($_POST["id_perso"] ?? ""));
$password = $_POST["password"] ?? "";

if ($id_perso === "" || $password === "") {
    header("Location: ../login.php?message=" . urlencode("Veuillez remplir tous les champs."));
    exit;
}

if (login_user($id_perso, $password)) {
    session_regenerate_id(true);
    header("Location: ../dashboard.php");
    exit;
}

header("Location: ../login.php?message=" . urlencode("Identifiant ou mot de passe incorrect."));
exit;
?>
