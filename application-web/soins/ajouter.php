<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

require_once(__DIR__ . "/../includes/session.inc.php");
require_once(__DIR__ . "/../includes/auth.inc.php");
require_once(__DIR__ . "/../includes/roles.inc.php");
require_once(__DIR__ . "/../includes/db.inc.php");
require_once(__DIR__ . "/../includes/fonctions.inc.php");
require_once(__DIR__ . "/../includes/security.inc.php");

require_role(["responsable", "soigneur", "veterinaire", "soigneur_chef"]);

$conn = db_connect();
$message = "";

$user_role = strtolower($_SESSION["role"] ?? "");
$user_id   = $_SESSION["user_id"] ?? "";
$user_zone = $_SESSION["id_zone"] ?? "";

/* =========================
   Liste des animaux
========================= */
$sqlAnimaux = "
    SELECT a.id_animal, a.nom_animal
    FROM animal a
    JOIN enclos en ON a.id_enclos = en.id_enclos
    WHERE 1=1
";

if ($user_role === "soigneur") {
    $sqlAnimaux .= " AND a.id_perso = :user_id";
} elseif ($user_role === "soigneur_chef") {
    $sqlAnimaux .= " AND en.id_zone = :user_zone";
}

$sqlAnimaux .= " ORDER BY a.nom_animal";

$stmtAnimaux = oci_parse($conn, $sqlAnimaux);

if ($user_role === "soigneur") {
    oci_bind_by_name($stmtAnimaux, ":user_id", $user_id);
} elseif ($user_role === "soigneur_chef") {
    oci_bind_by_name($stmtAnimaux, ":user_zone", $user_zone);
}

oci_execute($stmtAnimaux);

$animaux = [];
while ($row = oci_fetch_assoc($stmtAnimaux)) {
    $animaux[] = $row;
}

/* =========================
   Liste des soins
========================= */
$sqlSoins = "
    SELECT id_soin, dose_soin
    FROM soin
    ORDER BY id_soin
";

$stmtSoins = oci_parse($conn, $sqlSoins);
oci_execute($stmtSoins);

$soins = [];
while ($row = oci_fetch_assoc($stmtSoins)) {
    $soins[] = $row;
}

/* =========================
   Liste du personnel logique
========================= */
$sqlPersonnels = "
    SELECT id_perso, nom_perso, pren_perso, type_personnel
    FROM personnel
    WHERE LOWER(type_personnel) IN (
        'responsable',
        'soigneur',
        'soigneur_chef',
        'veterinaire'
    )
";

if ($user_role === "soigneur") {
    $sqlPersonnels .= " AND id_perso = :user_id_perso";
} elseif ($user_role === "soigneur_chef") {
    $sqlPersonnels .= " AND id_zone = :user_zone_perso";
}

$sqlPersonnels .= " ORDER BY nom_perso, pren_perso";

$stmtPersonnels = oci_parse($conn, $sqlPersonnels);

if ($user_role === "soigneur") {
    oci_bind_by_name($stmtPersonnels, ":user_id_perso", $user_id);
} elseif ($user_role === "soigneur_chef") {
    oci_bind_by_name($stmtPersonnels, ":user_zone_perso", $user_zone);
}

oci_execute($stmtPersonnels);

$personnels = [];
while ($row = oci_fetch_assoc($stmtPersonnels)) {
    $personnels[] = $row;
}

/* =========================
   Valeurs formulaire
========================= */
$id_animal = trim($_POST["id_animal"] ?? "");
$id_soin   = trim($_POST["id_soin"] ?? "");
$id_perso  = trim($_POST["id_perso"] ?? "");
$date_soin = trim($_POST["date_soin"] ?? "");

/* =========================
   Traitement ajout
========================= */
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    if (!validate_required([$id_animal, $id_soin, $id_perso, $date_soin])) {
        $message = "Tous les champs sont obligatoires.";
    } elseif (!validate_date_string($date_soin)) {
        $message = "La date du soin est invalide.";
    } else {
        $sqlCheck = "
            SELECT COUNT(*) AS NB
            FROM appliquer
            WHERE id_animal = :id_animal
              AND id_soin = :id_soin
              AND id_perso = :id_perso
              AND TRUNC(date_soin) = TO_DATE(:date_soin, 'YYYY-MM-DD')
        ";

        $stmtCheck = oci_parse($conn, $sqlCheck);
        oci_bind_by_name($stmtCheck, ":id_animal", $id_animal);
        oci_bind_by_name($stmtCheck, ":id_soin", $id_soin);
        oci_bind_by_name($stmtCheck, ":id_perso", $id_perso);
        oci_bind_by_name($stmtCheck, ":date_soin", $date_soin);
        oci_execute($stmtCheck);

        $rowCheck = oci_fetch_assoc($stmtCheck);
        $exists = (int)($rowCheck["NB"] ?? 0);
        oci_free_statement($stmtCheck);

        if ($exists > 0) {
            $message = "Ce soin existe déjà.";
        } else {
            $sqlInsert = "
                INSERT INTO appliquer (id_animal, id_soin, id_perso, date_soin)
                VALUES (:id_animal, :id_soin, :id_perso, TO_DATE(:date_soin, 'YYYY-MM-DD'))
            ";

            $stmtInsert = oci_parse($conn, $sqlInsert);
            oci_bind_by_name($stmtInsert, ":id_animal", $id_animal);
            oci_bind_by_name($stmtInsert, ":id_soin", $id_soin);
            oci_bind_by_name($stmtInsert, ":id_perso", $id_perso);
            oci_bind_by_name($stmtInsert, ":date_soin", $date_soin);

            if (oci_execute($stmtInsert, OCI_COMMIT_ON_SUCCESS)) {
                oci_free_statement($stmtInsert);
                oci_free_statement($stmtAnimaux);
                oci_free_statement($stmtSoins);
                oci_free_statement($stmtPersonnels);
                oci_close($conn);

                header("Location: liste.php?added=1");
                exit;
            } else {
                $e = oci_error($stmtInsert);
                $message = "Erreur lors de l'ajout : " . h($e["message"]);
                oci_free_statement($stmtInsert);
            }
        }
    }
}

$page_title = "Ajouter un soin";
require_once(__DIR__ . "/../includes/header.inc.php");
?>

<h2>Ajouter un soin</h2>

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

    <label for="id_soin">Soin</label>
    <select name="id_soin" id="id_soin" required>
        <option value="">-- Choisir un soin --</option>
        <?php foreach ($soins as $s): ?>
            <option value="<?= h($s["ID_SOIN"]) ?>" <?= ($id_soin === $s["ID_SOIN"]) ? 'selected' : '' ?>>
                <?= h($s["ID_SOIN"]) ?> - dose <?= h($s["DOSE_SOIN"]) ?>
            </option>
        <?php endforeach; ?>
    </select>

    <label for="id_perso">Personnel</label>
    <select name="id_perso" id="id_perso" required>
        <option value="">-- Choisir un personnel --</option>
        <?php foreach ($personnels as $p): ?>
            <option value="<?= h($p["ID_PERSO"]) ?>" <?= ($id_perso === $p["ID_PERSO"]) ? 'selected' : '' ?>>
                <?= h($p["ID_PERSO"]) ?> - <?= h($p["PREN_PERSO"]) ?> <?= h($p["NOM_PERSO"]) ?> (<?= h($p["TYPE_PERSONNEL"]) ?>)
            </option>
        <?php endforeach; ?>
    </select>

    <label for="date_soin">Date du soin</label>
    <input type="date" name="date_soin" id="date_soin" value="<?= h($date_soin) ?>" required>

    <button type="submit">Ajouter</button>
    <a class="btn" href="liste.php">Retour</a>
</form>

<?php
oci_free_statement($stmtAnimaux);
oci_free_statement($stmtSoins);
oci_free_statement($stmtPersonnels);
oci_close($conn);

require_once(__DIR__ . "/../includes/footer.inc.php");
?>
