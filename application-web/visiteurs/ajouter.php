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

$id_visiteur = trim($_POST["id_visiteur"] ?? "");
$nom_visit   = trim($_POST["nom_visit"] ?? "");
$pren_visit  = trim($_POST["pren_visit"] ?? "");

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    if (!validate_required([$id_visiteur, $nom_visit, $pren_visit])) {
        $message = "Tous les champs sont obligatoires.";
    } else {
        $sqlCheck = "
            SELECT id_visiteur
            FROM visiteur
            WHERE id_visiteur = :id_visiteur
        ";

        $stmtCheck = oci_parse($conn, $sqlCheck);
        oci_bind_by_name($stmtCheck, ":id_visiteur", $id_visiteur);
        oci_execute($stmtCheck);

        $exists = oci_fetch_assoc($stmtCheck);
        oci_free_statement($stmtCheck);

        if ($exists) {
            $message = "Cet identifiant visiteur existe déjà.";
        } else {
            $sqlInsert = "
                INSERT INTO visiteur (id_visiteur, nom_visit, pren_visit)
                VALUES (:id_visiteur, :nom_visit, :pren_visit)
            ";

            $stmtInsert = oci_parse($conn, $sqlInsert);
            oci_bind_by_name($stmtInsert, ":id_visiteur", $id_visiteur);
            oci_bind_by_name($stmtInsert, ":nom_visit", $nom_visit);
            oci_bind_by_name($stmtInsert, ":pren_visit", $pren_visit);

            if (oci_execute($stmtInsert, OCI_COMMIT_ON_SUCCESS)) {
                oci_free_statement($stmtInsert);
                oci_close($conn);
                header("Location: liste.php?added=1");
                exit;
            } else {
                $e = oci_error($stmtInsert);
                $message = "Erreur lors de l'ajout : " . h($e["message"]);
            }

            oci_free_statement($stmtInsert);
        }
    }
}

$page_title = "Ajouter un visiteur";
require_once(__DIR__ . "/../includes/header.inc.php");
?>

<h2>Ajouter un visiteur</h2>

<?php if ($message !== ""): ?>
    <div class="message error">
        <?= h($message) ?>
    </div>
<?php endif; ?>

<form method="post" action="">
    <label for="id_visiteur">Identifiant visiteur</label>
    <input type="text" name="id_visiteur" id="id_visiteur" value="<?= h($id_visiteur) ?>" required>

    <label for="nom_visit">Nom</label>
    <input type="text" name="nom_visit" id="nom_visit" value="<?= h($nom_visit) ?>" required>

    <label for="pren_visit">Prénom</label>
    <input type="text" name="pren_visit" id="pren_visit" value="<?= h($pren_visit) ?>" required>

    <button type="submit">Ajouter</button>
    <a class="btn" href="liste.php">Retour</a>
</form>

<?php
oci_close($conn);
require_once(__DIR__ . "/../includes/footer.inc.php");
?>
