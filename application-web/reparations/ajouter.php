<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

require_once(__DIR__ . "/../includes/session.inc.php");
require_once(__DIR__ . "/../includes/auth.inc.php");
require_once(__DIR__ . "/../includes/roles.inc.php");
require_once(__DIR__ . "/../includes/db.inc.php");
require_once(__DIR__ . "/../includes/fonctions.inc.php");
require_once(__DIR__ . "/../includes/security.inc.php");

require_role(["responsable", "entretien", "technique"]);

$conn = db_connect();
$message = "";

$user_role = strtolower($_SESSION["role"] ?? "");
$user_id   = $_SESSION["user_id"] ?? "";

/*
    Ici, "entretien" et "technique" utilisent automatiquement leur propre id_perso.
    Si tu veux seulement "technique", il faudra changer cette condition.
*/
$is_technique = in_array($user_role, ["entretien", "technique"], true);

/* =========================
   Prestataires
========================= */
$sqlPrestataires = "
    SELECT id_prest, nom_prest, pren_prest
    FROM prestataire
    ORDER BY nom_prest, pren_prest
";
$stmtPrestataires = oci_parse($conn, $sqlPrestataires);
oci_execute($stmtPrestataires);

$prestataires = [];
while ($row = oci_fetch_assoc($stmtPrestataires)) {
    $prestataires[] = $row;
}

/* =========================
   Personnels
   Seulement pour responsable
========================= */
$personnels = [];

if (!$is_technique) {
    $sqlPersonnels = "
        SELECT id_perso, nom_perso, pren_perso, type_personnel
        FROM personnel
        WHERE LOWER(type_personnel) IN ('entretien', 'technique')
        ORDER BY nom_perso, pren_perso
    ";
    $stmtPersonnels = oci_parse($conn, $sqlPersonnels);
    oci_execute($stmtPersonnels);

    while ($row = oci_fetch_assoc($stmtPersonnels)) {
        $personnels[] = $row;
    }
}

/* =========================
   Valeurs formulaire
========================= */
$id_repar      = trim($_POST["id_repar"] ?? "");
$nature_repar  = trim($_POST["nature_repar"] ?? "");
$id_prest      = trim($_POST["id_prest"] ?? "");

/* personnel automatique si technique/entretien */
if ($is_technique) {
    $id_perso = $user_id;
} else {
    $id_perso = trim($_POST["id_perso"] ?? "");
}

/* =========================
   Traitement
========================= */
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    if (!validate_required([$id_repar, $nature_repar, $id_perso, $id_prest])) {
        $message = "Tous les champs sont obligatoires.";
    } else {
        $sqlCheck = "
            SELECT id_repar
            FROM reparation
            WHERE id_repar = :id_repar
        ";
        $stmtCheck = oci_parse($conn, $sqlCheck);
        oci_bind_by_name($stmtCheck, ":id_repar", $id_repar);
        oci_execute($stmtCheck);

        $exists = oci_fetch_assoc($stmtCheck);
        oci_free_statement($stmtCheck);

        if ($exists) {
            $message = "Cet identifiant de réparation existe déjà.";
        } else {
            $stmtInsert = oci_parse($conn, "
                INSERT INTO reparation (id_repar, nature_repar)
                VALUES (:id_repar, :nature_repar)
            ");
            oci_bind_by_name($stmtInsert, ":id_repar", $id_repar);
            oci_bind_by_name($stmtInsert, ":nature_repar", $nature_repar);

            if (oci_execute($stmtInsert)) {
                $stmtEffectuer = oci_parse($conn, "
                    INSERT INTO effectuer (id_repar, id_perso)
                    VALUES (:id_repar, :id_perso)
                ");
                oci_bind_by_name($stmtEffectuer, ":id_repar", $id_repar);
                oci_bind_by_name($stmtEffectuer, ":id_perso", $id_perso);

                if (oci_execute($stmtEffectuer)) {
                    $stmtIntervenir = oci_parse($conn, "
                        INSERT INTO intervenir (id_repar, id_prest)
                        VALUES (:id_repar, :id_prest)
                    ");
                    oci_bind_by_name($stmtIntervenir, ":id_repar", $id_repar);
                    oci_bind_by_name($stmtIntervenir, ":id_prest", $id_prest);

                    if (oci_execute($stmtIntervenir, OCI_COMMIT_ON_SUCCESS)) {
                        oci_free_statement($stmtIntervenir);
                        oci_free_statement($stmtEffectuer);
                        oci_free_statement($stmtInsert);
                        oci_free_statement($stmtPrestataires);

                        if (isset($stmtPersonnels)) {
                            oci_free_statement($stmtPersonnels);
                        }

                        oci_close($conn);
                        header("Location: liste.php?added=1");
                        exit;
                    } else {
                        $e = oci_error($stmtIntervenir);
                        oci_rollback($conn);
                        $message = "Erreur lors de l'ajout du prestataire : " . h($e["message"]);
                        oci_free_statement($stmtIntervenir);
                    }
                } else {
                    $e = oci_error($stmtEffectuer);
                    oci_rollback($conn);
                    $message = "Erreur lors de l'ajout du personnel : " . h($e["message"]);
                    oci_free_statement($stmtEffectuer);
                }
            } else {
                $e = oci_error($stmtInsert);
                $message = "Erreur lors de l'ajout : " . h($e["message"]);
            }

            oci_free_statement($stmtInsert);
        }
    }
}

$page_title = "Ajouter une réparation";
require_once(__DIR__ . "/../includes/header.inc.php");
?>

<h2>Ajouter une réparation</h2>

<?php if ($message !== ""): ?>
    <div class="message error">
        <?= h($message) ?>
    </div>
<?php endif; ?>

<form method="post" action="">
    <label for="id_repar">Identifiant réparation</label>
    <input type="text" name="id_repar" id="id_repar" value="<?= h($id_repar) ?>" required>

    <label for="nature_repar">Nature de la réparation</label>
    <input type="text" name="nature_repar" id="nature_repar" value="<?= h($nature_repar) ?>" required>

    <?php if (!$is_technique): ?>
        <label for="id_perso">Personnel</label>
        <select name="id_perso" id="id_perso" required>
            <option value="">-- Choisir un personnel --</option>
            <?php foreach ($personnels as $p): ?>
                <option value="<?= h($p["ID_PERSO"]) ?>" <?= ($id_perso === $p["ID_PERSO"]) ? "selected" : "" ?>>
                    <?= h($p["ID_PERSO"]) ?> - <?= h($p["PREN_PERSO"]) ?> <?= h($p["NOM_PERSO"]) ?> (<?= h($p["TYPE_PERSONNEL"]) ?>)
                </option>
            <?php endforeach; ?>
        </select>
    <?php else: ?>
        <input type="hidden" name="id_perso" value="<?= h($id_perso) ?>">
    <?php endif; ?>

    <label for="id_prest">Prestataire</label>
    <select name="id_prest" id="id_prest" required>
        <option value="">-- Choisir un prestataire --</option>
        <?php foreach ($prestataires as $p): ?>
            <option value="<?= h($p["ID_PREST"]) ?>" <?= ($id_prest === $p["ID_PREST"]) ? "selected" : "" ?>>
                <?= h($p["ID_PREST"]) ?> - <?= h($p["PREN_PREST"]) ?> <?= h($p["NOM_PREST"]) ?>
            </option>
        <?php endforeach; ?>
    </select>

    <button type="submit">Ajouter</button>
    <a class="btn" href="liste.php">Retour</a>
</form>

<?php
oci_free_statement($stmtPrestataires);

if (isset($stmtPersonnels)) {
    oci_free_statement($stmtPersonnels);
}

oci_close($conn);
require_once(__DIR__ . "/../includes/footer.inc.php");
?>
