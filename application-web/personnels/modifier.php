<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

require_once(__DIR__ . "/../includes/session.inc.php");
require_once(__DIR__ . "/../includes/auth.inc.php");
require_once(__DIR__ . "/../includes/roles.inc.php");
require_once(__DIR__ . "/../includes/db.inc.php");
require_once(__DIR__ . "/../includes/fonctions.inc.php");
require_once(__DIR__ . "/../includes/security.inc.php");

require_role(["responsable", "responsable_boutique"]);

$conn = db_connect();

$message = "";
$success = false;

$is_rb = has_role(["responsable_boutique"]);
$user_zone = $_SESSION["id_zone"] ?? "";

$id = trim($_GET["id"] ?? $_POST["id_perso"] ?? "");

if ($id === "") {
    oci_close($conn);
    die("Personnel introuvable.");
}

$sqlPerso = "SELECT id_perso,
                    nom_perso,
                    pren_perso,
                    TO_CHAR(dateentre_perso, 'YYYY-MM-DD') AS dateentre_perso,
                    salaire,
                    type_personnel,
                    id_zone
             FROM personnel
             WHERE id_perso = :id";

if ($is_rb) {
    $sqlPerso .= " AND id_zone = :user_zone";
}

$stmtPerso = oci_parse($conn, $sqlPerso);
oci_bind_by_name($stmtPerso, ":id", $id);

if ($is_rb) {
    oci_bind_by_name($stmtPerso, ":user_zone", $user_zone);
}

oci_execute($stmtPerso);

$perso = oci_fetch_assoc($stmtPerso);

if (!$perso) {
    oci_free_statement($stmtPerso);
    oci_close($conn);
    die("Personnel introuvable ou hors de votre zone.");
}

if ($is_rb) {
    $sqlZones = "SELECT id_zone, nom_zone
                 FROM zone
                 WHERE id_zone = :user_zone
                 ORDER BY nom_zone";
    $stmtZones = oci_parse($conn, $sqlZones);
    oci_bind_by_name($stmtZones, ":user_zone", $user_zone);
} else {
    $sqlZones = "SELECT id_zone, nom_zone FROM zone ORDER BY nom_zone";
    $stmtZones = oci_parse($conn, $sqlZones);
}

oci_execute($stmtZones);

$zones = [];
while ($row = oci_fetch_assoc($stmtZones)) {
    $zones[] = $row;
}

$roles_autorises_responsable = ["responsable", "responsable_boutique", "soigneur", "soigneur_chef", "veterinaire", "entretien", "accueil", "comptable"];
$roles_autorises_rb = ["soigneur", "soigneur_chef", "veterinaire", "entretien", "accueil", "comptable"];

$roles_autorises = $is_rb ? $roles_autorises_rb : $roles_autorises_responsable;

$id_perso = $perso["ID_PERSO"];
$nom_perso = $perso["NOM_PERSO"];
$pren_perso = $perso["PREN_PERSO"];
$dateentre_perso = $perso["DATEENTRE_PERSO"];
$salaire = $perso["SALAIRE"];
$type_personnel = $perso["TYPE_PERSONNEL"];
$id_zone = $perso["ID_ZONE"];

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $id_perso = trim($_POST["id_perso"] ?? "");
    $nom_perso = trim($_POST["nom_perso"] ?? "");
    $pren_perso = trim($_POST["pren_perso"] ?? "");
    $dateentre_perso = trim($_POST["dateentre_perso"] ?? "");
    $salaire = trim($_POST["salaire"] ?? "");
    $type_personnel = trim($_POST["type_personnel"] ?? "");
    $id_zone = trim($_POST["id_zone"] ?? "");

    if (!validate_required([$id_perso, $nom_perso, $pren_perso, $dateentre_perso, $salaire, $type_personnel, $id_zone])) {
        $message = "Tous les champs sont obligatoires.";
    } elseif (!validate_date_string($dateentre_perso)) {
        $message = "La date d'entrée est invalide.";
    } elseif (!validate_positive_number((float)$salaire)) {
        $message = "Le salaire doit être positif.";
    } elseif (!in_array($type_personnel, $roles_autorises, true)) {
        $message = "Vous n'avez pas le droit d'attribuer ce rôle.";
    } elseif ($is_rb && $id_zone !== $user_zone) {
        $message = "Vous ne pouvez modifier que le personnel de votre zone.";
    } else {
        $sqlUpdate = "UPDATE personnel
                      SET nom_perso = :nom_perso,
                          pren_perso = :pren_perso,
                          dateentre_perso = TO_DATE(:dateentre_perso, 'YYYY-MM-DD'),
                          salaire = :salaire,
                          type_personnel = :type_personnel,
                          id_zone = :id_zone
                      WHERE id_perso = :id_perso";

        if ($is_rb) {
            $sqlUpdate .= " AND id_zone = :user_zone";
        }

        $stmtUpdate = oci_parse($conn, $sqlUpdate);

        oci_bind_by_name($stmtUpdate, ":nom_perso", $nom_perso);
        oci_bind_by_name($stmtUpdate, ":pren_perso", $pren_perso);
        oci_bind_by_name($stmtUpdate, ":dateentre_perso", $dateentre_perso);
        oci_bind_by_name($stmtUpdate, ":salaire", $salaire);
        oci_bind_by_name($stmtUpdate, ":type_personnel", $type_personnel);
        oci_bind_by_name($stmtUpdate, ":id_zone", $id_zone);
        oci_bind_by_name($stmtUpdate, ":id_perso", $id_perso);

        if ($is_rb) {
            oci_bind_by_name($stmtUpdate, ":user_zone", $user_zone);
        }

        if (oci_execute($stmtUpdate, OCI_COMMIT_ON_SUCCESS)) {
            $message = "Personnel modifié avec succès.";
            $success = true;
        } else {
            $e = oci_error($stmtUpdate);
            $message = "Erreur lors de la modification : " . h($e["message"]);
        }

        oci_free_statement($stmtUpdate);
    }
}

$page_title = "Modifier un personnel";
require_once(__DIR__ . "/../includes/header.inc.php");
?>

<h2>Modifier un personnel</h2>

<?php if ($message !== ""): ?>
    <div class="message <?= $success ? 'success' : 'error' ?>">
        <?= h($message) ?>
    </div>
<?php endif; ?>

<?php if ($is_rb): ?>
    <div class="info-box" style="margin-bottom:20px;">
        <p><strong>Zone imposée :</strong> <?= h($_SESSION["nom_zone"] ?? "") ?></p>
    </div>
<?php endif; ?>

<form method="post" action="">
    <input type="hidden" name="id_perso" value="<?= h($id_perso) ?>">

    <label for="id_affiche">Identifiant</label>
    <input type="text" id="id_affiche" value="<?= h($id_perso) ?>" disabled>

    <label for="nom_perso">Nom</label>
    <input type="text" name="nom_perso" id="nom_perso" value="<?= h($nom_perso) ?>" required>

    <label for="pren_perso">Prénom</label>
    <input type="text" name="pren_perso" id="pren_perso" value="<?= h($pren_perso) ?>" required>

    <label for="dateentre_perso">Date d'entrée</label>
    <input type="date" name="dateentre_perso" id="dateentre_perso" value="<?= h($dateentre_perso) ?>" required>

    <label for="salaire">Salaire</label>
    <input type="text" name="salaire" id="salaire" value="<?= h($salaire) ?>" required>

    <label for="type_personnel">Type de personnel</label>
    <select name="type_personnel" id="type_personnel" required>
        <?php foreach ($roles_autorises as $r): ?>
            <option value="<?= h($r) ?>" <?= ($type_personnel === $r) ? 'selected' : '' ?>><?= h($r) ?></option>
        <?php endforeach; ?>
    </select>

    <label for="id_zone">Zone</label>
    <?php if ($is_rb): ?>
        <input type="hidden" name="id_zone" value="<?= h($id_zone) ?>">
        <select id="id_zone_affiche" disabled>
            <?php foreach ($zones as $z): ?>
                <option value="<?= h($z["ID_ZONE"]) ?>" <?= ($id_zone === $z["ID_ZONE"]) ? 'selected' : '' ?>>
                    <?= h($z["ID_ZONE"]) ?> - <?= h($z["NOM_ZONE"]) ?>
                </option>
            <?php endforeach; ?>
        </select>
    <?php else: ?>
        <select name="id_zone" id="id_zone" required>
            <?php foreach ($zones as $z): ?>
                <option value="<?= h($z["ID_ZONE"]) ?>" <?= ($id_zone === $z["ID_ZONE"]) ? 'selected' : '' ?>>
                    <?= h($z["ID_ZONE"]) ?> - <?= h($z["NOM_ZONE"]) ?>
                </option>
            <?php endforeach; ?>
        </select>
    <?php endif; ?>

    <button type="submit">Modifier</button>
    <a class="btn" href="liste.php">Retour</a>
</form>

<?php
oci_free_statement($stmtPerso);
oci_free_statement($stmtZones);
oci_close($conn);
require_once(__DIR__ . "/../includes/footer.inc.php");
?>
