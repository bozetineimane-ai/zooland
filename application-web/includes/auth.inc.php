<?php
require_once(__DIR__ . "/session.inc.php");
require_once(__DIR__ . "/db.inc.php");

function login_user($id_perso, $password)
{
    $conn = db_connect();

    $id_perso = strtoupper(trim((string)$id_perso));

    $sql = "SELECT p.id_perso,
                   p.nom_perso,
                   p.pren_perso,
                   p.mdph_perso,
                   p.type_personnel,
                   p.id_zone,
                   z.nom_zone
            FROM personnel p
            LEFT JOIN zone z ON p.id_zone = z.id_zone
            WHERE UPPER(p.id_perso) = :id_perso";

    $stmt = oci_parse($conn, $sql);

    if (!$stmt) {
        $e = oci_error($conn);
        oci_close($conn);
        die("Erreur préparation requête : " . htmlentities($e["message"], ENT_QUOTES, 'UTF-8'));
    }

    oci_bind_by_name($stmt, ":id_perso", $id_perso);

    if (!oci_execute($stmt)) {
        $e = oci_error($stmt);
        oci_free_statement($stmt);
        oci_close($conn);
        die("Erreur exécution requête : " . htmlentities($e["message"], ENT_QUOTES, 'UTF-8'));
    }

    $user = oci_fetch_assoc($stmt);

    oci_free_statement($stmt);
    oci_close($conn);

    if (!$user) {
        return false;
    }

    $storedPassword = $user["MDPH_PERSO"] ?? "";
    $passwordOk = false;

    if (is_string($storedPassword) && $storedPassword !== "") {
        if (password_verify($password, $storedPassword)) {
            $passwordOk = true;
        }
    }

    /* secours si certains anciens mots de passe sont encore stockés en clair */
    if (!$passwordOk && $password === $storedPassword) {
        $passwordOk = true;
    }

    if (!$passwordOk) {
        return false;
    }

    $_SESSION["connected"] = true;
    $_SESSION["user_id"]   = $user["ID_PERSO"];
    $_SESSION["nom"]       = $user["NOM_PERSO"];
    $_SESSION["prenom"]    = $user["PREN_PERSO"];
    $_SESSION["role"]      = strtolower($user["TYPE_PERSONNEL"] ?? "");
    $_SESSION["id_zone"]   = $user["ID_ZONE"] ?? null;
    $_SESSION["nom_zone"]  = $user["NOM_ZONE"] ?? null;

    return true;
}

function require_login()
{
    if (!isset($_SESSION["connected"]) || $_SESSION["connected"] !== true) {
        header("Location: /~imane.bozetine/go/login.php?message=" . urlencode("Veuillez vous connecter."));
        exit;
    }
}

function redirect_if_logged_in()
{
    if (isset($_SESSION["connected"]) && $_SESSION["connected"] === true) {
        header("Location: /~imane.bozetine/go/dashboard.php");
        exit;
    }
}

function logout_user()
{
    $_SESSION = [];

    if (ini_get("session.use_cookies")) {
        $params = session_get_cookie_params();
        setcookie(
            session_name(),
            '',
            time() - 42000,
            $params["path"],
            $params["domain"],
            $params["secure"],
            $params["httponly"]
        );
    }

    session_destroy();
}
?>
