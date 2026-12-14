<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

require_once(__DIR__ . "/../../includes/session.inc.php");
require_once(__DIR__ . "/../../includes/auth.inc.php");
require_once(__DIR__ . "/../../includes/roles.inc.php");
require_once(__DIR__ . "/../../includes/db.inc.php");
require_once(__DIR__ . "/../../includes/fonctions.inc.php");
require_once(__DIR__ . "/../../includes/security.inc.php");

require_role(["responsable", "soigneur", "veterinaire", "soigneur_chef"]);

$conn = db_connect();
$message = "";

$rid = trim($_GET["rid"] ?? $_POST["rid"] ?? "");

if ($rid === "") {
    oci_close($conn);
    die("Repas introuvable.");
}

/* =========================
   1. Charger le repas actuel
   ========================= */
$sqlCurrent = "SELECT ROWIDTOCHAR(m.ROWID) AS RID,
                      m.id_animal,
                      m.id_nourriture,
                      TO_CHAR(m.date_repas, 'YYYY-MM-DD') AS date_repas,
                      m.dose_nourriture
               FROM manger m
               WHERE ROWID = CHARTOROWID(:rid)";

$stmtCurrent = oci_parse($conn, $sqlCurrent);
oci_bind_by_name($stmtCurrent, ":rid", $rid);

if (!oci_execute($stmtCurrent)) {
    $e = oci_error($stmtCurrent);
    oci_close($conn);
    die("Erreur SQL : " . htmlentities($e["message"], ENT_QUOTES, 'UTF-8'));
}

$current = oci_fetch_assoc($stmtCurrent);

if (!$current) {
    oci_free_statement($stmtCurrent);
    oci_close($conn);
    die("Repas introuvable.");
}

/* =========================
   2. Charger les listes
   ========================= */
$sqlAnimaux = "SELECT id_animal, nom_animal
               FROM animal
               ORDER BY nom_animal";
$stmtAnimaux = oci_parse($conn, $sqlAnimaux);
oci_execute($stmtAnimaux);

$sqlNourritures = "SELECT id_nourriture, type_nourriture
                   FROM nourriture
                   ORDER BY type_nourriture";
$stmtNourritures = oci_parse($conn, $sqlNourritures);
oci_execute($stmtNourritures);

$animaux = [];
while ($row = oci_fetch_assoc($stmtAnimaux)) {
    $animaux[] = $row;
}

$nourritures = [];
while ($row = oci_fetch_assoc($stmtNourritures)) {
    $nourritures[] = $row;
}

/* =========================
   3. Valeurs initiales
   ========================= */
$id_animal = $current["ID_ANIMAL"];
$id_nourriture = $current["ID_NOURRITURE"];
$date_repas = $current["DATE_REPAS"];
$dose_nourriture = $current["DOSE_NOURRITURE"];

/* =========================
   4. Traitement modification
   ========================= */
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $rid = trim($_POST["rid"] ?? "");
    $id_animal = trim($_POST["id_animal"] ?? "");
    $id_nourriture = trim($_POST["id_nourriture"] ?? "");
    $date_repas = trim($_POST["date_repas"] ?? "");
    $dose_nourriture = trim($_POST["dose_nourriture"] ?? "");

    if (!validate_required([$rid, $id_animal, $id_nourriture, $date_repas, $dose_nourriture])) {
        $message = "Tous les champs sont obligatoires.";
    } elseif (!validate_date_string($date_repas)) {
        $message = "La date du repas est invalide.";
    } else {
        $sqlCheck = "SELECT COUNT(*) AS NB
                     FROM manger
                     WHERE id_animal = :id_animal
                       AND id_nourriture = :id_nourriture
                       AND TRUNC(date_repas) = TO_DATE(:date_repas, 'YYYY-MM-DD')
                       AND dose_nourriture = :dose_nourriture
                       AND ROWID <> CHARTOROWID(:rid)";

        $stmtCheck = oci_parse($conn, $sqlCheck);
        oci_bind_by_name($stmtCheck, ":id_animal", $id_animal);
        oci_bind_by_name($stmtCheck, ":id_nourriture", $id_nourriture);
        oci_bind_by_name($stmtCheck, ":date_repas", $date_repas);
        oci_bind_by_name($stmtCheck, ":dose_nourriture", $dose_nourriture);
        oci_bind_by_name($stmtCheck, ":rid", $rid);
        oci_execute($stmtCheck);

        $rowCheck = oci_fetch_assoc($stmtCheck);
        $exists = (int)($rowCheck["NB"] ?? 0);
        oci_free_statement($stmtCheck);

        if ($exists > 0) {
            $message = "Un autre repas identique existe déjà.";
        } else {
            $sqlUpdate = "UPDATE manger
                          SET id_animal = :id_animal,
                              id_nourriture = :id_nourriture,
                              date_repas = TO_DATE(:date_repas, 'YYYY-MM-DD'),
                              dose_nourriture = :dose_nourriture
                          WHERE ROWID = CHARTOROWID(:rid)";

            $stmtUpdate = oci_parse($conn, $sqlUpdate);
            oci_bind_by_name($stmtUpdate, ":id_animal", $id_animal);
            oci_bind_by_name($stmtUpdate, ":id_nourriture", $id_nourriture);
            oci_bind_by_name($stmtUpdate, ":date_repas", $date_repas);
            oci_bind_by_name($stmtUpdate, ":dose_nourriture", $dose_nourriture);
            oci_bind_by_name($stmtUpdate, ":rid", $rid);

            if (oci_execute($stmtUpdate, OCI_COMMIT_ON_SUCCESS)) {
                oci_free_statement($stmtUpdate);
                oci_free_statement($stmtCurrent);
                oci_free_statement($stmtAnimaux);
                oci_free_statement($stmtNourritures);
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
}

$page_title = "Modifier un repas";
require_once(__DIR__ . "/../../includes/header.inc.php");
?>

<h2>Modifier un repas</h2>

<?php if ($message !== ""): ?>
    <div class="message error">
        <?= h($message) ?>
    </div>
<?php endif; ?>

<form method="post" action="">
    <input type="hidden" name="rid" value="<?= h($rid) ?>">

    <label for="id_animal">Animal</label>
    <select name="id_animal" id="id_animal" required>
        <?php foreach ($animaux as $a): ?>
            <option value="<?= h($a["ID_ANIMAL"]) ?>" <?= ($id_animal === $a["ID_ANIMAL"]) ? 'selected' : '' ?>>
                <?= h($a["ID_ANIMAL"]) ?> - <?= h($a["NOM_ANIMAL"]) ?>
            </option>
        <?php endforeach; ?>
    </select>

    <label for="id_nourriture">Nourriture</label>
    <select name="id_nourriture" id="id_nourriture" required>
        <?php foreach ($nourritures as $n): ?>
            <option value="<?= h($n["ID_NOURRITURE"]) ?>" <?= ($id_nourriture === $n["ID_NOURRITURE"]) ? 'selected' : '' ?>>
                <?= h($n["ID_NOURRITURE"]) ?> - <?= h($n["TYPE_NOURRITURE"]) ?>
            </option>
        <?php endforeach; ?>
    </select>

    <label for="date_repas">Date du repas</label>
    <input type="date" name="date_repas" id="date_repas" value="<?= h($date_repas) ?>" required>

    <label for="dose_nourriture">Dose</label>
    <input type="text" name="dose_nourriture" id="dose_nourriture" value="<?= h($dose_nourriture) ?>" required>

    <button type="submit">Modifier</button>
    <a class="btn" href="liste.php">Retour</a>
</form>

<?php
oci_free_statement($stmtCurrent);
oci_free_statement($stmtAnimaux);
oci_free_statement($stmtNourritures);
oci_close($conn);
require_once(__DIR__ . "/../../includes/footer.inc.php");

?>
