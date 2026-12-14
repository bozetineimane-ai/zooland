<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

require_once(__DIR__ . "/../includes/session.inc.php");
require_once(__DIR__ . "/../includes/auth.inc.php");
require_once(__DIR__ . "/../includes/roles.inc.php");
require_once(__DIR__ . "/../includes/db.inc.php");
require_once(__DIR__ . "/../includes/fonctions.inc.php");
require_once(__DIR__ . "/../includes/security.inc.php");

require_role(["responsable"]);

$conn = db_connect();
$message = "";

$id = trim($_GET["id"] ?? $_POST["id_hist"] ?? "");

if ($id === "") {
    oci_close($conn);
    die("Historique introuvable.");
}

$sqlHist = "
    SELECT id_hist,
           TO_CHAR(date_debut, 'YYYY-MM-DD') AS date_debut,
           TO_CHAR(date_fin, 'YYYY-MM-DD') AS date_fin,
           poste_occupe,
           id_perso
    FROM historique
    WHERE id_hist = :id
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

$sqlPersonnels = "
    SELECT id_perso, nom_perso, pren_perso, type_personnel
    FROM personnel
    ORDER BY nom_perso, pren_perso
";
$stmtPersonnels = oci_parse($conn, $sqlPersonnels);
oci_execute($stmtPersonnels);

$personnels = [];
while ($row = oci_fetch_assoc($stmtPersonnels)) {
    $personnels[] = $row;
}

$id_hist = $hist["ID_HIST"];
$date_debut = $hist["DATE_DEBUT"];
$date_fin = $hist["DATE_FIN"];
$poste_occupe = $hist["POSTE_OCCUPE"];
$id_perso = $hist["ID_PERSO"];

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $id_hist = trim($_POST["id_hist"] ?? "");
    $date_debut = trim($_POST["date_debut"] ?? "");
    $date_fin = trim($_POST["date_fin"] ?? "");
    $poste_occupe = trim($_POST["poste_occupe"] ?? "");
    $id_perso = trim($_POST["id_perso"] ?? "");

    if (!validate_required([$id_hist, $date_debut, $poste_occupe, $id_perso])) {
        $message = "Les champs ID, date début, poste et personnel sont obligatoires.";
    } elseif (!validate_date_string($date_debut)) {
        $message = "La date de début est invalide.";
    } elseif ($date_fin !== "" && !validate_date_string($date_fin)) {
        $message = "La date de fin est invalide.";
    } else {
        if ($date_fin === "") {
            $sqlUpdate = "
                UPDATE historique
                SET date_debut = TO_DATE(:date_debut, 'YYYY-MM-DD'),
                    date_fin = NULL,
                    poste_occupe = :poste_occupe,
                    id_perso = :id_perso
                WHERE id_hist = :id_hist
            ";

            $stmtUpdate = oci_parse($conn, $sqlUpdate);
            oci_bind_by_name($stmtUpdate, ":date_debut", $date_debut);
            oci_bind_by_name($stmtUpdate, ":poste_occupe", $poste_occupe);
            oci_bind_by_name($stmtUpdate, ":id_perso", $id_perso);
            oci_bind_by_name($stmtUpdate, ":id_hist", $id_hist);
        } else {
            $sqlUpdate = "
                UPDATE historique
                SET date_debut = TO_DATE(:date_debut, 'YYYY-MM-DD'),
                    date_fin = TO_DATE(:date_fin, 'YYYY-MM-DD'),
                    poste_occupe = :poste_occupe,
                    id_perso = :id_perso
                WHERE id_hist = :id_hist
            ";

            $stmtUpdate = oci_parse($conn, $sqlUpdate);
            oci_bind_by_name($stmtUpdate, ":date_debut", $date_debut);
            oci_bind_by_name($stmtUpdate, ":date_fin", $date_fin);
            oci_bind_by_name($stmtUpdate, ":poste_occupe", $poste_occupe);
            oci_bind_by_name($stmtUpdate, ":id_perso", $id_perso);
            oci_bind_by_name($stmtUpdate, ":id_hist", $id_hist);
        }

        if (oci_execute($stmtUpdate, OCI_COMMIT_ON_SUCCESS)) {
            oci_free_statement($stmtUpdate);
            oci_free_statement($stmtHist);
            oci_free_statement($stmtPersonnels);
            oci_close($conn);
            header("Location: emplois.php?updated=1");
            exit;
        } else {
            $e = oci_error($stmtUpdate);
            $message = "Erreur lors de la modification : " . h($e["message"]);
            oci_free_statement($stmtUpdate);
        }
    }
}

$page_title = "Modifier un historique";
require_once(__DIR__ . "/../includes/header.inc.php");
?>

<h2>Modifier un historique d'emploi</h2>

<?php if ($message !== ""): ?>
    <div class="message error">
        <?= h($message) ?>
    </div>
<?php endif; ?>

<form method="post" action="">
    <input type="hidden" name="id_hist" value="<?= h($id_hist) ?>">
    <input type="hidden" name="id_perso" value="<?= h($id_perso) ?>">

    <label for="id_affiche">Identifiant historique</label>
    <input type="text" id="id_affiche" value="<?= h($id_hist) ?>" disabled>

    <label for="date_debut">Date de début</label>
    <input type="date" name="date_debut" id="date_debut" value="<?= h($date_debut) ?>" required>

    <label for="date_fin">Date de fin</label>
    <input type="date" name="date_fin" id="date_fin" value="<?= h($date_fin) ?>">

    <label for="poste_occupe">Poste occupé</label>
    <input type="text" name="poste_occupe" id="poste_occupe" value="<?= h($poste_occupe) ?>" required>

    <label for="id_perso_affiche">Personnel</label>
    <select id="id_perso_affiche" disabled>
        <?php foreach ($personnels as $p): ?>
            <?php if ($id_perso === $p["ID_PERSO"]): ?>
                <option selected>
                    <?= h($p["ID_PERSO"]) ?> - <?= h($p["PREN_PERSO"]) ?> <?= h($p["NOM_PERSO"]) ?> (<?= h($p["TYPE_PERSONNEL"]) ?>)
                </option>
            <?php endif; ?>
        <?php endforeach; ?>
    </select>

    <button type="submit">Modifier</button>
    <a class="btn" href="emplois.php">Retour</a>
</form>

<?php
oci_free_statement($stmtHist);
oci_free_statement($stmtPersonnels);
oci_close($conn);
require_once(__DIR__ . "/../includes/footer.inc.php");
?>
