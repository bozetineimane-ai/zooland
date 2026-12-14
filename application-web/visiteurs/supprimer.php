<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

require_once(__DIR__ . "/../includes/session.inc.php");
require_once(__DIR__ . "/../includes/auth.inc.php");
require_once(__DIR__ . "/../includes/roles.inc.php");
require_once(__DIR__ . "/../includes/db.inc.php");
require_once(__DIR__ . "/../includes/fonctions.inc.php");
require_once(__DIR__ . "/../includes/security.inc.php");

require_role(["responsable", "accueil"]);

$conn = db_connect();
$message = "";

$id = trim($_GET["id"] ?? $_POST["id_visiteur"] ?? "");

if ($id === "") {
    oci_close($conn);
    die("Visiteur introuvable.");
}

$sqlVisiteur = "
    SELECT id_visiteur,
           nom_visit,
           pren_visit
    FROM visiteur
    WHERE id_visiteur = :id
";

$stmtVisiteur = oci_parse($conn, $sqlVisiteur);
oci_bind_by_name($stmtVisiteur, ":id", $id);
oci_execute($stmtVisiteur);

$visiteur = oci_fetch_assoc($stmtVisiteur);

if (!$visiteur) {
    oci_free_statement($stmtVisiteur);
    oci_close($conn);
    die("Visiteur introuvable.");
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $id_visiteur = trim($_POST["id_visiteur"] ?? "");

    $sqlCheck = "
        SELECT COUNT(*) AS NB
        FROM parrainer
        WHERE id_visiteur = :id_visiteur
    ";

    $stmtCheck = oci_parse($conn, $sqlCheck);
    oci_bind_by_name($stmtCheck, ":id_visiteur", $id_visiteur);
    oci_execute($stmtCheck);

    $rowCheck = oci_fetch_assoc($stmtCheck);
    $nb = (int)($rowCheck["NB"] ?? 0);
    oci_free_statement($stmtCheck);

    if ($nb > 0) {
        $message = "Suppression impossible : ce visiteur possède déjà des parrainages liés.";
    } else {
        $sqlDelete = "
            DELETE FROM visiteur
            WHERE id_visiteur = :id_visiteur
        ";

        $stmtDelete = oci_parse($conn, $sqlDelete);
        oci_bind_by_name($stmtDelete, ":id_visiteur", $id_visiteur);

        if (oci_execute($stmtDelete, OCI_COMMIT_ON_SUCCESS)) {
            oci_free_statement($stmtDelete);
            oci_free_statement($stmtVisiteur);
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

$page_title = "Supprimer un visiteur";
require_once(__DIR__ . "/../includes/header.inc.php");
?>

<h2>Supprimer un visiteur</h2>

<?php if ($message !== ""): ?>
    <div class="message error">
        <?= h($message) ?>
    </div>
<?php endif; ?>

<div class="info-box">
    <h3>Confirmation</h3>
    <p><strong>ID :</strong> <?= h($visiteur["ID_VISITEUR"]) ?></p>
    <p><strong>Nom :</strong> <?= h($visiteur["NOM_VISIT"]) ?></p>
    <p><strong>Prénom :</strong> <?= h($visiteur["PREN_VISIT"]) ?></p>
    <p>Voulez-vous vraiment supprimer ce visiteur ?</p>
</div>

<form method="post" action="">
    <input type="hidden" name="id_visiteur" value="<?= h($visiteur["ID_VISITEUR"]) ?>">
    <button type="submit">Confirmer la suppression</button>
    <a class="btn" href="liste.php">Annuler</a>
</form>

<?php
oci_free_statement($stmtVisiteur);
oci_close($conn);
require_once(__DIR__ . "/../includes/footer.inc.php");
?>
