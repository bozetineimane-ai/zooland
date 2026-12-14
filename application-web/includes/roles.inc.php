<?php
require_once(__DIR__ . "/session.inc.php");
require_once(__DIR__ . "/auth.inc.php");

function normalize_role($role)
{
    $role = strtolower(trim((string)$role));

    if ($role === "responsable_global") {
        return "responsable";
    }

    if ($role === "technique") {
        return "entretien";
    }

    return $role;
}

function has_role($roles)
{
    if (!isset($_SESSION["role"])) {
        return false;
    }

    $userRole = normalize_role($_SESSION["role"]);

    $roles = array_map(function ($r) {
        return normalize_role($r);
    }, $roles);

    return in_array($userRole, $roles, true);
}

function require_role($roles)
{
    require_login();

    if (!has_role($roles)) {
        http_response_code(403);
        die("Accès interdit");
    }
}

function is_soigneur()
{
    return isset($_SESSION["role"]) && normalize_role($_SESSION["role"]) === "soigneur";
}

function is_soigneur_chef()
{
    return isset($_SESSION["role"]) && normalize_role($_SESSION["role"]) === "soigneur_chef";
}

function is_veterinaire()
{
    return isset($_SESSION["role"]) && normalize_role($_SESSION["role"]) === "veterinaire";
}

function is_responsable()
{
    return isset($_SESSION["role"]) && normalize_role($_SESSION["role"]) === "responsable";
}

function is_entretien()
{
    return isset($_SESSION["role"]) && normalize_role($_SESSION["role"]) === "entretien";
}

function is_accueil()
{
    return isset($_SESSION["role"]) && normalize_role($_SESSION["role"]) === "accueil";
}

function is_responsable_boutique()
{
    return isset($_SESSION["role"]) && normalize_role($_SESSION["role"]) === "responsable_boutique";
}

function is_comptable()
{
    return isset($_SESSION["role"]) && normalize_role($_SESSION["role"]) === "comptable";
}

function current_user_id()
{
    return $_SESSION["user_id"] ?? null;
}

function current_user_zone_id()
{
    return $_SESSION["id_zone"] ?? null;
}

function current_user_zone_name()
{
    return $_SESSION["nom_zone"] ?? null;
}
?>
