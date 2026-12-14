<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

require_once(__DIR__ . "/../../includes/session.inc.php");
require_once(__DIR__ . "/../../includes/auth.inc.php");
require_once(__DIR__ . "/../../includes/roles.inc.php");
require_once(__DIR__ . "/../../includes/db.inc.php");
require_once(__DIR__ . "/../../includes/fonctions.inc.php");

require_role(["responsable", "soigneur", "veterinaire", "soigneur_chef"]);

$conn = db_connect();

$rid = trim($_GET["rid"] ?? $_POST["rid"] ?? "");
$message = "";

if ($rid === "") {
    oci_close($conn);
    die("Repas introuvable.");
}

$sqlRepas = "SELECT ROWIDTOCHAR(m.ROWID) AS RID,
                    m.id_animal,
                    a.nom_animal,
                    m.id_nourriture,
                    n.type_nourriture,
                    TO_CHAR(m.date_repas, 'DD/MM/YYYY') AS date_repas,
                    m.dose_nourriture
             FROM manger m
             JOIN animal a ON m.id_animal = a.id_animal
             JOIN nourriture n ON m.id_nourriture = n.id_nourriture
             WHERE ROWIDTOCHAR(m.ROWID) = :rid";

$stmtRepas = oci_parse($conn, $sqlRepas);
oci_bind_by_name($stmtRepas, ":rid", $rid);

if (!oci_execute($stmtRepas)) {
    $e = oci_error($stmtRepas);
    die("Erreur SQL : " . h($e["message"]));
}

$repas = oci_fetch_assoc($stmtRepas);

if (!$repas) {
    oci_free_statement($stmtRepas);
    oci_close($conn);
    die("Repas introuvable.");
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $rid = trim($_POST["rid"] ?? "");

    $sqlDelete = "DELETE FROM manger
                  WHERE ROWID = CHARTOROWID(:rid)";

    $stmtDelete = oci_parse($conn, $sqlDelete);
    oci_bind_by_name($stmtDelete, ":rid", $rid);

    if (oci_execute($stmtDelete, OCI_COMMIT_ON_SUCCESS)) {
        oci_free_statement($stmtDelete);
        oci_free_statement($stmtRepas);
        oci_close($conn);
        header("Location: liste.php?deleted=1");
        exit;
    } else {
        $e = oci_error($stmtDelete);
        $message = "Erreur lors de la suppression : " . h($e["message"]);
        oci_free_statement($stmtDelete);
    }
}

$page_title = "Supprimer un repas";
require_once(__DIR__ . "/../../includes/header.inc.php");
?>

<h2>Supprimer un repas</h2>

<?php if ($message !== ""): ?>
    <div class="message error">
        <?= h($message) ?>
    </div>
<?php endif; ?>

<div class="info-box">
    <h3>Confirmation</h3>
    <p><strong>Animal :</strong> <?= h($repas["NOM_ANIMAL"]) ?> (<?= h($repas["ID_ANIMAL"]) ?>)</p>
    <p><strong>Nourriture :</strong> <?= h($repas["TYPE_NOURRITURE"]) ?> (<?= h($repas["ID_NOURRITURE"]) ?>)</p>
    <p><strong>Date :</strong> <?= h($repas["DATE_REPAS"]) ?></p>
    <p><strong>Dose :</strong> <?= h($repas["DOSE_NOURRITURE"]) ?></p>
    <p>Voulez-vous vraiment supprimer ce repas ?</p>
</div>

<form method="post" action="">
    <input type="hidden" name="rid" value="<?= h($repas["RID"]) ?>">
    <button type="submit">Confirmer la suppression</button>
    <a class="btn" href="liste.php">Annuler</a>
</form>

<?php
oci_free_statement($stmtRepas);
oci_close($conn);
require_once(__DIR__ . "/../../includes/footer.inc.php");
?>
