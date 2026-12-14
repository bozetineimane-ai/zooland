<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

require_once(__DIR__ . "/../includes/session.inc.php");
require_once(__DIR__ . "/../includes/auth.inc.php");
require_once(__DIR__ . "/../includes/roles.inc.php");
require_once(__DIR__ . "/../includes/db.inc.php");
require_once(__DIR__ . "/../includes/fonctions.inc.php");

require_role(["responsable", "entretien", "technique"]);

$conn = db_connect();

$id = trim($_GET["id"] ?? $_POST["id_repar"] ?? "");
$message = "";

if ($id === "") {
    oci_close($conn);
    die("Réparation introuvable.");
}

$sqlRepar = "SELECT r.id_repar,
                    r.nature_repar,
                    p.id_perso,
                    p.pren_perso,
                    p.nom_perso,
                    pr.id_prest,
                    pr.pren_prest,
                    pr.nom_prest
             FROM reparation r
             LEFT JOIN effectuer ef ON r.id_repar = ef.id_repar
             LEFT JOIN personnel p ON ef.id_perso = p.id_perso
             LEFT JOIN intervenir i ON r.id_repar = i.id_repar
             LEFT JOIN prestataire pr ON i.id_prest = pr.id_prest
             WHERE r.id_repar = :id";

$stmtRepar = oci_parse($conn, $sqlRepar);
oci_bind_by_name($stmtRepar, ":id", $id);

if (!oci_execute($stmtRepar)) {
    $e = oci_error($stmtRepar);
    die("Erreur SQL : " . h($e["message"]));
}

$repar = oci_fetch_assoc($stmtRepar);

if (!$repar) {
    oci_free_statement($stmtRepar);
    oci_close($conn);
    die("Réparation introuvable.");
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $id_repar = trim($_POST["id_repar"] ?? "");

    $stmtDeleteIntervenir = oci_parse($conn, "DELETE FROM intervenir WHERE id_repar = :id");
    oci_bind_by_name($stmtDeleteIntervenir, ":id", $id_repar);
    oci_execute($stmtDeleteIntervenir);
    oci_free_statement($stmtDeleteIntervenir);

    $stmtDeleteEffectuer = oci_parse($conn, "DELETE FROM effectuer WHERE id_repar = :id");
    oci_bind_by_name($stmtDeleteEffectuer, ":id", $id_repar);
    oci_execute($stmtDeleteEffectuer);
    oci_free_statement($stmtDeleteEffectuer);

    $stmtDelete = oci_parse($conn, "DELETE FROM reparation WHERE id_repar = :id");
    oci_bind_by_name($stmtDelete, ":id", $id_repar);

    if (oci_execute($stmtDelete, OCI_COMMIT_ON_SUCCESS)) {
        oci_free_statement($stmtDelete);
        oci_free_statement($stmtRepar);
        oci_close($conn);
        header("Location: liste.php?deleted=1");
        exit;
    } else {
        $e = oci_error($stmtDelete);
        $message = "Erreur lors de la suppression : " . h($e["message"]);
        oci_free_statement($stmtDelete);
    }
}

$page_title = "Supprimer une réparation";
require_once(__DIR__ . "/../includes/header.inc.php");
?>

<h2>Supprimer une réparation</h2>

<?php if ($message !== ""): ?>
    <div class="message error">
        <?= h($message) ?>
    </div>
<?php endif; ?>

<div class="info-box">
    <h3>Confirmation</h3>
    <p><strong>ID :</strong> <?= h($repar["ID_REPAR"]) ?></p>
    <p><strong>Nature :</strong> <?= h($repar["NATURE_REPAR"]) ?></p>

    <p>
        <strong>Personnel :</strong>
        <?php if (!empty($repar["ID_PERSO"])): ?>
            <?= h($repar["PREN_PERSO"]) ?> <?= h($repar["NOM_PERSO"]) ?> (<?= h($repar["ID_PERSO"]) ?>)
        <?php else: ?>
            -
        <?php endif; ?>
    </p>

    <p>
        <strong>Prestataire :</strong>
        <?php if (!empty($repar["ID_PREST"])): ?>
            <?= h($repar["PREN_PREST"]) ?> <?= h($repar["NOM_PREST"]) ?> (<?= h($repar["ID_PREST"]) ?>)
        <?php else: ?>
            -
        <?php endif; ?>
    </p>

    <p>Voulez-vous vraiment supprimer cette réparation ?</p>
</div>

<form method="post" action="">
    <input type="hidden" name="id_repar" value="<?= h($repar["ID_REPAR"]) ?>">
    <button type="submit">Confirmer la suppression</button>
    <a class="btn" href="liste.php">Annuler</a>
</form>

<?php
oci_free_statement($stmtRepar);
oci_close($conn);
require_once(__DIR__ . "/../includes/footer.inc.php");
?>
