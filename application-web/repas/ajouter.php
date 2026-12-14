<?php
require_once(__DIR__ . "/../../includes/session.inc.php");
require_once(__DIR__ . "/../../includes/auth.inc.php");
require_once(__DIR__ . "/../../includes/roles.inc.php");
require_once(__DIR__ . "/../../includes/db.inc.php");
require_once(__DIR__ . "/../../includes/fonctions.inc.php");
require_once(__DIR__ . "/../../includes/security.inc.php");

require_role(["responsable", "soigneur", "veterinaire", "soigneur_chef"]);

$conn = db_connect();

$message = "";

$sqlAnimaux = "SELECT id_animal, nom_animal FROM animal ORDER BY nom_animal";
$stmtAnimaux = oci_parse($conn, $sqlAnimaux);
oci_execute($stmtAnimaux);

$sqlNourritures = "SELECT id_nourriture, type_nourriture FROM nourriture ORDER BY type_nourriture";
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

$id_animal = trim($_POST["id_animal"] ?? "");
$id_nourriture = trim($_POST["id_nourriture"] ?? "");
$date_repas = trim($_POST["date_repas"] ?? "");
$dose_nourriture = trim($_POST["dose_nourriture"] ?? "");

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    if (!validate_required([$id_animal, $id_nourriture, $date_repas, $dose_nourriture])) {
        $message = "Tous les champs sont obligatoires.";
    } elseif (!validate_date_string($date_repas)) {
        $message = "La date du repas est invalide.";
    } else {
        $sqlCheck = "SELECT COUNT(*) AS NB
                     FROM manger
                     WHERE id_animal = :id_animal
                       AND id_nourriture = :id_nourriture
                       AND TRUNC(date_repas) = TO_DATE(:date_repas, 'YYYY-MM-DD')
                       AND dose_nourriture = :dose_nourriture";

        $stmtCheck = oci_parse($conn, $sqlCheck);
        oci_bind_by_name($stmtCheck, ":id_animal", $id_animal);
        oci_bind_by_name($stmtCheck, ":id_nourriture", $id_nourriture);
        oci_bind_by_name($stmtCheck, ":date_repas", $date_repas);
        oci_bind_by_name($stmtCheck, ":dose_nourriture", $dose_nourriture);
        oci_execute($stmtCheck);

        $rowCheck = oci_fetch_assoc($stmtCheck);
        $exists = (int)($rowCheck["NB"] ?? 0);
        oci_free_statement($stmtCheck);

        if ($exists > 0) {
            $message = "Ce repas existe déjà.";
        } else {
            $sqlInsert = "INSERT INTO manger
                          (id_animal, id_nourriture, date_repas, dose_nourriture)
                          VALUES
                          (:id_animal, :id_nourriture, TO_DATE(:date_repas, 'YYYY-MM-DD'), :dose_nourriture)";

            $stmtInsert = oci_parse($conn, $sqlInsert);

            oci_bind_by_name($stmtInsert, ":id_animal", $id_animal);
            oci_bind_by_name($stmtInsert, ":id_nourriture", $id_nourriture);
            oci_bind_by_name($stmtInsert, ":date_repas", $date_repas);
            oci_bind_by_name($stmtInsert, ":dose_nourriture", $dose_nourriture);

            if (oci_execute($stmtInsert, OCI_COMMIT_ON_SUCCESS)) {
                oci_free_statement($stmtInsert);
                oci_free_statement($stmtAnimaux);
                oci_free_statement($stmtNourritures);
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

$page_title = "Ajouter un repas";
require_once(__DIR__ . "/../../includes/header.inc.php");
?>

<h2>Ajouter un repas</h2>

<?php if ($message !== ""): ?>
    <div class="message error">
        <?= h($message) ?>
    </div>
<?php endif; ?>

<form method="post" action="">
    <label for="id_animal">Animal</label>
    <select name="id_animal" id="id_animal" required>
        <option value="">-- Choisir un animal --</option>
        <?php foreach ($animaux as $a): ?>
            <option value="<?= h($a["ID_ANIMAL"]) ?>" <?= ($id_animal === $a["ID_ANIMAL"]) ? 'selected' : '' ?>>
                <?= h($a["ID_ANIMAL"]) ?> - <?= h($a["NOM_ANIMAL"]) ?>
            </option>
        <?php endforeach; ?>
    </select>

    <label for="id_nourriture">Nourriture</label>
    <select name="id_nourriture" id="id_nourriture" required>
        <option value="">-- Choisir une nourriture --</option>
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

    <button type="submit">Ajouter</button>
    <a class="btn" href="liste.php">Retour</a>
</form>

<?php
oci_free_statement($stmtAnimaux);
oci_free_statement($stmtNourritures);
oci_close($conn);
require_once(__DIR__ . "/../../includes/footer.inc.php");
?>
