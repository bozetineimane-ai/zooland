<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

require_once(__DIR__ . "/../includes/session.inc.php");
require_once(__DIR__ . "/../includes/auth.inc.php");
require_once(__DIR__ . "/../includes/roles.inc.php");
require_once(__DIR__ . "/../includes/db.inc.php");
require_once(__DIR__ . "/../includes/fonctions.inc.php");

require_role(["responsable", "veterinaire", "soigneur", "soigneur_chef"]);

$conn = db_connect();

$rid = trim($_GET["rid"] ?? $_POST["rid"] ?? "");
$message = "";

if ($rid === "") {
    oci_close($conn);
    die("Soin introuvable.");
}

$user_role = strtolower($_SESSION["role"] ?? "");
$user_id   = $_SESSION["user_id"] ?? "";
$user_zone = $_SESSION["id_zone"] ?? "";

/* =========================
   Charger le soin à supprimer
========================= */
$sqlSoin = "
    SELECT ROWIDTOCHAR(ap.ROWID) AS RID,
           ap.id_animal,
           a.nom_animal,
           ap.id_soin,
           s.dose_soin,
           ap.id_perso,
           p.nom_perso,
           p.pren_perso,
           TO_CHAR(ap.date_soin, 'DD/MM/YYYY') AS date_soin,
           en.id_zone,
           z.nom_zone,
           a.id_perso AS animal_soigneur
    FROM appliquer ap
    JOIN animal a ON ap.id_animal = a.id_animal
    JOIN enclos en ON a.id_enclos = en.id_enclos
    JOIN zone z ON en.id_zone = z.id_zone
    JOIN soin s ON ap.id_soin = s.id_soin
    JOIN personnel p ON ap.id_perso = p.id_perso
    WHERE ROWIDTOCHAR(ap.ROWID) = :rid
";

if ($user_role === "soigneur") {
    $sqlSoin .= " AND a.id_perso = :user_id";
} elseif ($user_role === "soigneur_chef") {
    $sqlSoin .= " AND en.id_zone = :user_zone";
}

$stmtSoin = oci_parse($conn, $sqlSoin);
oci_bind_by_name($stmtSoin, ":rid", $rid);

if ($user_role === "soigneur") {
    oci_bind_by_name($stmtSoin, ":user_id", $user_id);
} elseif ($user_role === "soigneur_chef") {
    oci_bind_by_name($stmtSoin, ":user_zone", $user_zone);
}

if (!oci_execute($stmtSoin)) {
    $e = oci_error($stmtSoin);
    die("Erreur SQL : " . h($e["message"]));
}

$soin = oci_fetch_assoc($stmtSoin);

if (!$soin) {
    oci_free_statement($stmtSoin);
    oci_close($conn);
    die("Soin introuvable.");
}

/* =========================
   Suppression
========================= */
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $rid = trim($_POST["rid"] ?? "");

    $sqlDelete = "
        DELETE FROM appliquer
        WHERE ROWID = CHARTOROWID(:rid)
    ";

    if ($user_role === "soigneur") {
        $sqlDelete = "
            DELETE FROM appliquer
            WHERE ROWID = CHARTOROWID(:rid)
              AND id_animal IN (
                  SELECT id_animal
                  FROM animal
                  WHERE id_perso = :user_id
              )
        ";
    } elseif ($user_role === "soigneur_chef") {
        $sqlDelete = "
            DELETE FROM appliquer
            WHERE ROWID = CHARTOROWID(:rid)
              AND id_animal IN (
                  SELECT a.id_animal
                  FROM animal a
                  JOIN enclos en ON a.id_enclos = en.id_enclos
                  WHERE en.id_zone = :user_zone
              )
        ";
    }

    $stmtDelete = oci_parse($conn, $sqlDelete);
    oci_bind_by_name($stmtDelete, ":rid", $rid);

    if ($user_role === "soigneur") {
        oci_bind_by_name($stmtDelete, ":user_id", $user_id);
    } elseif ($user_role === "soigneur_chef") {
        oci_bind_by_name($stmtDelete, ":user_zone", $user_zone);
    }

    if (oci_execute($stmtDelete, OCI_COMMIT_ON_SUCCESS)) {
        oci_free_statement($stmtDelete);
        oci_free_statement($stmtSoin);
        oci_close($conn);
        header("Location: liste.php?deleted=1");
        exit;
    } else {
        $e = oci_error($stmtDelete);
        $message = "Erreur lors de la suppression : " . h($e["message"]);
        oci_free_statement($stmtDelete);
    }
}

$page_title = "Supprimer un soin";
require_once(__DIR__ . "/../includes/header.inc.php");
?>

<h2>Supprimer un soin</h2>

<?php if ($message !== ""): ?>
    <div class="message error">
        <?= h($message) ?>
    </div>
<?php endif; ?>

<div class="info-box">
    <h3>Confirmation</h3>
    <p><strong>Animal :</strong> <?= h($soin["NOM_ANIMAL"]) ?> (<?= h($soin["ID_ANIMAL"]) ?>)</p>
    <p><strong>ID soin :</strong> <?= h($soin["ID_SOIN"]) ?></p>
    <p><strong>Dose :</strong> <?= h($soin["DOSE_SOIN"]) ?></p>
    <p><strong>Personnel :</strong> <?= h($soin["PREN_PERSO"]) ?> <?= h($soin["NOM_PERSO"]) ?> (<?= h($soin["ID_PERSO"]) ?>)</p>
    <p><strong>Date :</strong> <?= h($soin["DATE_SOIN"]) ?></p>
    <p><strong>Zone :</strong> <?= h($soin["NOM_ZONE"]) ?></p>
    <p>Voulez-vous vraiment supprimer ce soin ?</p>
</div>

<form method="post" action="">
    <input type="hidden" name="rid" value="<?= h($soin["RID"]) ?>">
    <button type="submit">Confirmer la suppression</button>
    <a class="btn" href="liste.php">Annuler</a>
</form>

<?php
oci_free_statement($stmtSoin);
oci_close($conn);
require_once(__DIR__ . "/../includes/footer.inc.php");
?>
