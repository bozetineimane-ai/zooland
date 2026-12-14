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

$id = trim($_GET["id"] ?? $_POST["id_hist"] ?? "");
$message = "";

if ($id === "") {
    oci_close($conn);
    die("Historique introuvable.");
}

$sqlHist = "
    SELECT h.id_hist,
           TO_CHAR(h.date_debut, 'DD/MM/YYYY') AS date_debut,
           TO_CHAR(h.date_fin, 'DD/MM/YYYY') AS date_fin,
           h.poste_occupe,
           p.id_perso,
           p.nom_perso,
           p.pren_perso
    FROM historique h
    JOIN personnel p ON h.id_perso = p.id_perso
    WHERE h.id_hist = :id
";

$stmtHist = oci_parse($conn, $sqlHist);
oci_bind_by_name($stmtHist, ":id", $id);
oci_execute($stmtHist);

$hist = oci_fetch_assoc($stmtHist);

if (!$hist) {
    oci_free_statement($stmtHist);
    oci_close($conn);
    die("Historique introuvable.");
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $id_hist = trim($_POST["id_hist"] ?? "");

    $sqlDelete = "DELETE FROM historique WHERE id_hist = :id";
    $stmtDelete = oci_parse($conn, $sqlDelete);
    oci_bind_by_name($stmtDelete, ":id", $id_hist);

    if (oci_execute($stmtDelete, OCI_COMMIT_ON_SUCCESS)) {
        oci_free_statement($stmtDelete);
        oci_free_statement($stmtHist);
        oci_close($conn);
        header("Location: emplois.php?deleted=1");
        exit;
    } else {
        $e = oci_error($stmtDelete);
        $message = "Erreur lors de la suppression : " . h($e["message"]);
        oci_free_statement($stmtDelete);
    }
}

$page_title = "Supprimer un historique";
require_once(__DIR__ . "/../includes/header.inc.php");
?>

<h2>Supprimer un historique d'emploi</h2>

<?php if ($message !== ""): ?>
    <div class="message error">
        <?= h($message) ?>
    </div>
<?php endif; ?>

<div class="info-box">
    <h3>Confirmation</h3>
    <p><strong>ID :</strong> <?= h($hist["ID_HIST"]) ?></p>
    <p><strong>Personnel :</strong> <?= h($hist["PREN_PERSO"]) ?> <?= h($hist["NOM_PERSO"]) ?> (<?= h($hist["ID_PERSO"]) ?>)</p>
    <p><strong>Poste :</strong> <?= h($hist["POSTE_OCCUPE"]) ?></p>
    <p><strong>Date début :</strong> <?= h($hist["DATE_DEBUT"]) ?></p>
    <p><strong>Date fin :</strong> <?= h($hist["DATE_FIN"] ?: "EN COURS") ?></p>
    <p>Voulez-vous vraiment supprimer cet historique ?</p>
</div>

<form method="post" action="">
    <input type="hidden" name="id_hist" value="<?= h($hist["ID_HIST"]) ?>">
    <button type="submit">Confirmer la suppression</button>
    <a class="btn" href="emplois.php">Annuler</a>
</form>

<?php
oci_free_statement($stmtHist);
oci_close($conn);
require_once(__DIR__ . "/../includes/footer.inc.php");
?>
