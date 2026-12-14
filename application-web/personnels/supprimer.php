<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

require_once(__DIR__ . "/../includes/session.inc.php");
require_once(__DIR__ . "/../includes/auth.inc.php");
require_once(__DIR__ . "/../includes/roles.inc.php");
require_once(__DIR__ . "/../includes/db.inc.php");
require_once(__DIR__ . "/../includes/fonctions.inc.php");

require_role(["responsable", "responsable_boutique"]);

$conn = db_connect();

$is_rb = has_role(["responsable_boutique"]);
$user_zone = $_SESSION["id_zone"] ?? "";

$id = trim($_GET["id"] ?? $_POST["id_perso"] ?? "");
$message = "";

if ($id === "") {
    oci_close($conn);
    die("Personnel introuvable.");
}

$sqlPerso = "SELECT id_perso, nom_perso, pren_perso, type_personnel, id_zone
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

if ($is_rb && in_array($perso["TYPE_PERSONNEL"], ["responsable", "responsable_boutique"], true)) {
    oci_free_statement($stmtPerso);
    oci_close($conn);
    die("Suppression interdite pour ce rôle.");
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $id_perso = trim($_POST["id_perso"] ?? "");

    $tables = [
        ["sql" => "SELECT COUNT(*) AS NB FROM animal WHERE id_perso = :id", "label" => "animaux"],
        ["sql" => "SELECT COUNT(*) AS NB FROM historique WHERE id_perso = :id", "label" => "historiques"],
        ["sql" => "SELECT COUNT(*) AS NB FROM appliquer WHERE id_perso = :id", "label" => "soins appliqués"],
        ["sql" => "SELECT COUNT(*) AS NB FROM selectionne WHERE id_perso = :id", "label" => "sélections nourriture"],
        ["sql" => "SELECT COUNT(*) AS NB FROM entretenir WHERE id_perso = :id", "label" => "entretiens"],
        ["sql" => "SELECT COUNT(*) AS NB FROM effectuer WHERE id_perso = :id", "label" => "réparations"],
        ["sql" => "SELECT COUNT(*) AS NB FROM renseigner WHERE id_perso = :id", "label" => "chiffres d'affaires"],
        ["sql" => "SELECT COUNT(*) AS NB FROM manage WHERE id_perso_est = :id OR id_perso_par = :id", "label" => "relations de gestion"]
    ];

    $blocked = false;

    foreach ($tables as $t) {
        $stmtCheck = oci_parse($conn, $t["sql"]);
        oci_bind_by_name($stmtCheck, ":id", $id_perso);
        oci_execute($stmtCheck);
        $row = oci_fetch_assoc($stmtCheck);
        $nb = (int)($row["NB"] ?? 0);
        oci_free_statement($stmtCheck);

        if ($nb > 0) {
            $message = "Suppression impossible : ce personnel est encore lié à des " . $t["label"] . ".";
            $blocked = true;
            break;
        }
    }

    if (!$blocked) {
        $sqlDelete = "DELETE FROM personnel WHERE id_perso = :id";

        if ($is_rb) {
            $sqlDelete .= " AND id_zone = :user_zone";
        }

        $stmtDelete = oci_parse($conn, $sqlDelete);
        oci_bind_by_name($stmtDelete, ":id", $id_perso);

        if ($is_rb) {
            oci_bind_by_name($stmtDelete, ":user_zone", $user_zone);
        }

        if (oci_execute($stmtDelete, OCI_COMMIT_ON_SUCCESS)) {
            oci_free_statement($stmtDelete);
            oci_free_statement($stmtPerso);
            oci_close($conn);
            header("Location: liste.php?deleted=1");
            exit;
        } else {
            $e = oci_error($stmtDelete);
            $message = "Erreur lors de la suppression : " . h($e["message"]);
        }

        oci_free_statement($stmtDelete);
    }
}

$page_title = "Supprimer un personnel";
require_once(__DIR__ . "/../includes/header.inc.php");
?>

<h2>Supprimer un personnel</h2>

<?php if ($message !== ""): ?>
    <div class="message error">
        <?= h($message) ?>
    </div>
<?php endif; ?>

<?php if ($is_rb): ?>
    <div class="info-box" style="margin-bottom:20px;">
        <p><strong>Zone gérée :</strong> <?= h($_SESSION["nom_zone"] ?? "") ?></p>
    </div>
<?php endif; ?>

<div class="info-box">
    <h3>Confirmation</h3>
    <p><strong>ID :</strong> <?= h($perso["ID_PERSO"]) ?></p>
    <p><strong>Nom :</strong> <?= h($perso["PREN_PERSO"]) ?> <?= h($perso["NOM_PERSO"]) ?></p>
    <p><strong>Rôle :</strong> <?= h($perso["TYPE_PERSONNEL"]) ?></p>
    <p>Voulez-vous vraiment supprimer ce membre du personnel ?</p>
</div>

<form method="post" action="">
    <input type="hidden" name="id_perso" value="<?= h($perso["ID_PERSO"]) ?>">
    <button type="submit">Confirmer la suppression</button>
    <a class="btn" href="liste.php">Annuler</a>
</form>

<?php
oci_free_statement($stmtPerso);
oci_close($conn);
require_once(__DIR__ . "/../includes/footer.inc.php");
?>
