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

$id_visiteur = $visiteur["ID_VISITEUR"];
$nom_visit   = $visiteur["NOM_VISIT"];
$pren_visit  = $visiteur["PREN_VISIT"];

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $id_visiteur = trim($_POST["id_visiteur"] ?? "");
    $nom_visit   = trim($_POST["nom_visit"] ?? "");
    $pren_visit  = trim($_POST["pren_visit"] ?? "");

    if (!validate_required([$id_visiteur, $nom_visit, $pren_visit])) {
        $message = "Tous les champs sont obligatoires.";
    } else {
        $sqlUpdate = "
            UPDATE visiteur
            SET nom_visit = :nom_visit,
                pren_visit = :pren_visit
            WHERE id_visiteur = :id_visiteur
        ";

        $stmtUpdate = oci_parse($conn, $sqlUpdate);
        oci_bind_by_name($stmtUpdate, ":nom_visit", $nom_visit);
        oci_bind_by_name($stmtUpdate, ":pren_visit", $pren_visit);
        oci_bind_by_name($stmtUpdate, ":id_visiteur", $id_visiteur);

        if (oci_execute($stmtUpdate, OCI_COMMIT_ON_SUCCESS)) {
            oci_free_statement($stmtUpdate);
            oci_free_statement($stmtVisiteur);
            oci_close($conn);
            header("Location: liste.php?updated=1");
            exit;
        } else {
            $e = oci_error($stmtUpdate);
            $message = "Erreur lors de la modification : " . h($e["message"]);
        }

        oci_free_statement($stmtUpdate);
    }
}

$page_title = "Modifier un visiteur";
require_once(__DIR__ . "/../includes/header.inc.php");
?>

<h2>Modifier un visiteur</h2>

<?php if ($message !== ""): ?>
    <div class="message error">
        <?= h($message) ?>
    </div>
<?php endif; ?>

<form method="post" action="">
    <label for="id_visiteur">Identifiant visiteur</label>
    <input type="text" name="id_visiteur" id="id_visiteur" value="<?= h($id_visiteur) ?>" readonly>

    <label for="nom_visit">Nom</label>
    <input type="text" name="nom_visit" id="nom_visit" value="<?= h($nom_visit) ?>" required>

    <label for="pren_visit">Prénom</label>
    <input type="text" name="pren_visit" id="pren_visit" value="<?= h($pren_visit) ?>" required>

    <button type="submit">Modifier</button>
    <a class="btn" href="liste.php">Retour</a>
</form>

<?php
oci_free_statement($stmtVisiteur);
oci_close($conn);
require_once(__DIR__ . "/../includes/footer.inc.php");
?>
