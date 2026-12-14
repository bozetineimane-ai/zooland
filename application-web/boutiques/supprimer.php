<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

require_once(__DIR__ . "/../includes/session.inc.php");
require_once(__DIR__ . "/../includes/auth.inc.php");
require_once(__DIR__ . "/../includes/roles.inc.php");
require_once(__DIR__ . "/../includes/db.inc.php");
require_once(__DIR__ . "/../includes/fonctions.inc.php");

require_role(["responsable"]);

$conn = db_connect();
$message = "";

$id = trim($_GET["id"] ?? $_POST["id_boutique"] ?? "");

if ($id === "") {
    oci_close($conn);
    header("Location: liste.php?error=missing_id");
    exit;
}

$sqlBoutique = "
    SELECT b.id_boutique,
           b.nom_boutique,
           b.type_boutique,
           z.nom_zone
    FROM boutique b
    LEFT JOIN associer a ON b.id_boutique = a.id_boutique
    LEFT JOIN zone z ON a.id_zone = z.id_zone
    WHERE b.id_boutique = :id
";

$stmtBoutique = oci_parse($conn, $sqlBoutique);

if (!$stmtBoutique) {
    $e = oci_error($conn);
    oci_close($conn);
    die("Erreur SQL préparation : " . htmlentities($e["message"], ENT_QUOTES, 'UTF-8'));
}

oci_bind_by_name($stmtBoutique, ":id", $id);

if (!oci_execute($stmtBoutique)) {
    $e = oci_error($stmtBoutique);
    oci_free_statement($stmtBoutique);
    oci_close($conn);
    die("Erreur SQL exécution : " . htmlentities($e["message"], ENT_QUOTES, 'UTF-8'));
}

$boutique = oci_fetch_assoc($stmtBoutique);

if (!$boutique) {
    oci_free_statement($stmtBoutique);
    oci_close($conn);
    header("Location: liste.php?error=not_found");
    exit;
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $id_boutique = trim($_POST["id_boutique"] ?? "");
    $ok = true;

    if ($id_boutique === "") {
        $message = "Identifiant boutique manquant.";
        $ok = false;
    }

    if ($ok) {
        $stmtDeleteCA = oci_parse($conn, "
            DELETE FROM renseigner
            WHERE id_boutique = :id
        ");
        oci_bind_by_name($stmtDeleteCA, ":id", $id_boutique);

        $ok = oci_execute($stmtDeleteCA, OCI_NO_AUTO_COMMIT);

        if (!$ok) {
            $e = oci_error($stmtDeleteCA);
            $message = "Erreur lors de la suppression du chiffre d'affaires : " . h($e["message"]);
        }

        oci_free_statement($stmtDeleteCA);
    }

    if ($ok) {
        $stmtDeleteAssoc = oci_parse($conn, "
            DELETE FROM associer
            WHERE id_boutique = :id
        ");
        oci_bind_by_name($stmtDeleteAssoc, ":id", $id_boutique);

        $ok = oci_execute($stmtDeleteAssoc, OCI_NO_AUTO_COMMIT);

        if (!$ok) {
            $e = oci_error($stmtDeleteAssoc);
            $message = "Erreur lors de la suppression de l'association à la zone : " . h($e["message"]);
        }

        oci_free_statement($stmtDeleteAssoc);
    }

    if ($ok) {
        $stmtDeleteBoutique = oci_parse($conn, "
            DELETE FROM boutique
            WHERE id_boutique = :id
        ");
        oci_bind_by_name($stmtDeleteBoutique, ":id", $id_boutique);

        $ok = oci_execute($stmtDeleteBoutique, OCI_NO_AUTO_COMMIT);

        if (!$ok) {
            $e = oci_error($stmtDeleteBoutique);
            $message = "Erreur lors de la suppression de la boutique : " . h($e["message"]);
        }

        oci_free_statement($stmtDeleteBoutique);
    }

    if ($ok) {
        oci_commit($conn);
        oci_free_statement($stmtBoutique);
        oci_close($conn);
        header("Location: liste.php?deleted=1");
        exit;
    } else {
        oci_rollback($conn);
    }
}

$page_title = "Supprimer une boutique";
require_once(__DIR__ . "/../includes/header.inc.php");
?>

<h2>Supprimer une boutique</h2>

<?php if ($message !== ""): ?>
    <div class="message error">
        <?= h($message) ?>
    </div>
<?php endif; ?>

<div class="info-box">
    <h3>Confirmation</h3>
    <p><strong>ID :</strong> <?= h($boutique["ID_BOUTIQUE"]) ?></p>
    <p><strong>Nom :</strong> <?= h($boutique["NOM_BOUTIQUE"]) ?></p>
    <p><strong>Type :</strong> <?= h($boutique["TYPE_BOUTIQUE"]) ?></p>
    <p><strong>Zone :</strong> <?= h($boutique["NOM_ZONE"] ?? "Non associée") ?></p>
    <p>Voulez-vous vraiment supprimer cette boutique ?</p>
    <p><strong>Attention :</strong> cette action supprimera aussi les enregistrements de chiffre d'affaires liés à cette boutique.</p>
</div>

<form method="post" action="">
    <input type="hidden" name="id_boutique" value="<?= h($boutique["ID_BOUTIQUE"]) ?>">
    <button type="submit">Confirmer la suppression</button>
    <a class="btn" href="liste.php">Annuler</a>
</form>

<?php
oci_free_statement($stmtBoutique);
oci_close($conn);
require_once(__DIR__ . "/../includes/footer.inc.php");
?>
