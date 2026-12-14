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

$id_perso_from_get = trim($_GET["id_perso"] ?? "");
$lock_perso = ($id_perso_from_get !== "");
$personnel_selectionne = null;

/* =========================
   Liste des personnels
========================= */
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

/* =========================
   Vérifier le personnel passé en GET
========================= */
if ($id_perso_from_get !== "") {
    foreach ($personnels as $p) {
        if ($p["ID_PERSO"] === $id_perso_from_get) {
            $personnel_selectionne = $p;
            break;
        }
    }

    if (!$personnel_selectionne) {
        $id_perso_from_get = "";
        $lock_perso = false;
    }
}

/* =========================
   Valeurs formulaire
========================= */
$id_hist = trim($_POST["id_hist"] ?? "");
$date_debut = trim($_POST["date_debut"] ?? "");
$date_fin = trim($_POST["date_fin"] ?? "");
$poste_occupe = trim($_POST["poste_occupe"] ?? "");

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $id_perso = trim($_POST["id_perso"] ?? "");
} else {
    $id_perso = $id_perso_from_get;
}

/* =========================
   Traitement ajout
========================= */
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    if (!validate_required([$id_hist, $date_debut, $poste_occupe, $id_perso])) {
        $message = "Les champs ID, date début, poste et personnel sont obligatoires.";
    } elseif (!validate_date_string($date_debut)) {
        $message = "La date de début est invalide.";
    } elseif ($date_fin !== "" && !validate_date_string($date_fin)) {
        $message = "La date de fin est invalide.";
    } else {
        $sqlCheck = "SELECT id_hist FROM historique WHERE id_hist = :id_hist";
        $stmtCheck = oci_parse($conn, $sqlCheck);
        oci_bind_by_name($stmtCheck, ":id_hist", $id_hist);
        oci_execute($stmtCheck);

        $exists = oci_fetch_assoc($stmtCheck);
        oci_free_statement($stmtCheck);

        if ($exists) {
            $message = "Cet identifiant d'historique existe déjà.";
        } else {
            if ($date_fin === "") {
                $sqlInsert = "
                    INSERT INTO historique (id_hist, date_debut, date_fin, poste_occupe, id_perso)
                    VALUES (:id_hist, TO_DATE(:date_debut, 'YYYY-MM-DD'), NULL, :poste_occupe, :id_perso)
                ";
                $stmtInsert = oci_parse($conn, $sqlInsert);
                oci_bind_by_name($stmtInsert, ":id_hist", $id_hist);
                oci_bind_by_name($stmtInsert, ":date_debut", $date_debut);
                oci_bind_by_name($stmtInsert, ":poste_occupe", $poste_occupe);
                oci_bind_by_name($stmtInsert, ":id_perso", $id_perso);
            } else {
                $sqlInsert = "
                    INSERT INTO historique (id_hist, date_debut, date_fin, poste_occupe, id_perso)
                    VALUES (
                        :id_hist,
                        TO_DATE(:date_debut, 'YYYY-MM-DD'),
                        TO_DATE(:date_fin, 'YYYY-MM-DD'),
                        :poste_occupe,
                        :id_perso
                    )
                ";
                $stmtInsert = oci_parse($conn, $sqlInsert);
                oci_bind_by_name($stmtInsert, ":id_hist", $id_hist);
                oci_bind_by_name($stmtInsert, ":date_debut", $date_debut);
                oci_bind_by_name($stmtInsert, ":date_fin", $date_fin);
                oci_bind_by_name($stmtInsert, ":poste_occupe", $poste_occupe);
                oci_bind_by_name($stmtInsert, ":id_perso", $id_perso);
            }

            if (oci_execute($stmtInsert, OCI_COMMIT_ON_SUCCESS)) {
                oci_free_statement($stmtInsert);
                oci_free_statement($stmtPersonnels);
                oci_close($conn);
                header("Location: emplois.php?added=1");
                exit;
            } else {
                $e = oci_error($stmtInsert);
                $message = "Erreur lors de l'ajout : " . h($e["message"]);
                oci_free_statement($stmtInsert);
            }
        }
    }
}

$page_title = "Ajouter un historique";
require_once(__DIR__ . "/../includes/header.inc.php");
?>

<h2>Ajouter un historique d'emploi</h2>

<?php if ($message !== ""): ?>
    <div class="message error">
        <?= h($message) ?>
    </div>
<?php endif; ?>

<form method="post" action="">
    <label for="id_hist">Identifiant historique</label>
    <input type="text" name="id_hist" id="id_hist" value="<?= h($id_hist) ?>" required>

    <label for="date_debut">Date de début</label>
    <input type="date" name="date_debut" id="date_debut" value="<?= h($date_debut) ?>" required>

    <label for="date_fin">Date de fin</label>
    <input type="date" name="date_fin" id="date_fin" value="<?= h($date_fin) ?>">

    <label for="poste_occupe">Poste occupé</label>
    <input type="text" name="poste_occupe" id="poste_occupe" value="<?= h($poste_occupe) ?>" required>

    <label for="id_perso">Personnel</label>

    <?php if ($lock_perso && $personnel_selectionne): ?>
        <input type="hidden" name="id_perso" value="<?= h($personnel_selectionne["ID_PERSO"]) ?>">

        <div class="info-box" style="margin-bottom:15px;">
            <?= h($personnel_selectionne["ID_PERSO"]) ?> -
            <?= h($personnel_selectionne["PREN_PERSO"]) ?>
            <?= h($personnel_selectionne["NOM_PERSO"]) ?>
            (<?= h($personnel_selectionne["TYPE_PERSONNEL"]) ?>)
        </div>
    <?php else: ?>
        <select name="id_perso" id="id_perso" required>
            <option value="">-- Choisir un personnel --</option>
            <?php foreach ($personnels as $p): ?>
                <option value="<?= h($p["ID_PERSO"]) ?>" <?= ($id_perso === $p["ID_PERSO"]) ? 'selected' : '' ?>>
                    <?= h($p["ID_PERSO"]) ?> - <?= h($p["PREN_PERSO"]) ?> <?= h($p["NOM_PERSO"]) ?> (<?= h($p["TYPE_PERSONNEL"]) ?>)
                </option>
            <?php endforeach; ?>
        </select>
    <?php endif; ?>

    <button type="submit">Ajouter</button>
    <a class="btn" href="emplois.php">Retour</a>
</form>

<?php
oci_free_statement($stmtPersonnels);
oci_close($conn);
require_once(__DIR__ . "/../includes/footer.inc.php");
?>
