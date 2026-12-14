<?php
require_once(__DIR__ . "/../includes/session.inc.php");
require_once(__DIR__ . "/../includes/auth.inc.php");
require_once(__DIR__ . "/../includes/roles.inc.php");
require_once(__DIR__ . "/../includes/db.inc.php");
require_once(__DIR__ . "/../includes/fonctions.inc.php");
require_once(__DIR__ . "/../includes/security.inc.php");

require_role(["responsable", "entretien"]);

$conn = db_connect();

$message = "";

$id = trim($_GET["id"] ?? $_POST["id_repar"] ?? "");

if ($id === "") {
    oci_close($conn);
    die("Réparation introuvable.");
}

$sqlReparation = "SELECT r.id_repar,
                         r.nature_repar,
                         ef.id_perso,
                         i.id_prest
                  FROM reparation r
                  LEFT JOIN effectuer ef ON r.id_repar = ef.id_repar
                  LEFT JOIN intervenir i ON r.id_repar = i.id_repar
                  WHERE r.id_repar = :id";

$stmtReparation = oci_parse($conn, $sqlReparation);
oci_bind_by_name($stmtReparation, ":id", $id);
oci_execute($stmtReparation);

$reparation = oci_fetch_assoc($stmtReparation);

if (!$reparation) {
    oci_free_statement($stmtReparation);
    oci_close($conn);
    die("Réparation introuvable.");
}

$sqlPersonnels = "SELECT id_perso, nom_perso, pren_perso, type_personnel
                  FROM personnel
                  ORDER BY nom_perso, pren_perso";
$stmtPersonnels = oci_parse($conn, $sqlPersonnels);
oci_execute($stmtPersonnels);

$sqlPrestataires = "SELECT id_prest, nom_prest, pren_prest
                    FROM prestataire
                    ORDER BY nom_prest, pren_prest";
$stmtPrestataires = oci_parse($conn, $sqlPrestataires);
oci_execute($stmtPrestataires);

$personnels = [];
while ($row = oci_fetch_assoc($stmtPersonnels)) {
    $personnels[] = $row;
}

$prestataires = [];
while ($row = oci_fetch_assoc($stmtPrestataires)) {
    $prestataires[] = $row;
}

$id_repar = $reparation["ID_REPAR"];
$nature_repar = $reparation["NATURE_REPAR"];
$id_perso = $reparation["ID_PERSO"];
$id_prest = $reparation["ID_PREST"];

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $id_repar = trim($_POST["id_repar"] ?? "");
    $nature_repar = trim($_POST["nature_repar"] ?? "");
    $id_perso = trim($_POST["id_perso"] ?? "");
    $id_prest = trim($_POST["id_prest"] ?? "");

    if (!validate_required([$id_repar, $nature_repar, $id_perso, $id_prest])) {
        $message = "Tous les champs sont obligatoires.";
    } else {
        $stmtUpdate = oci_parse($conn, "UPDATE reparation
                                        SET nature_repar = :nature_repar
                                        WHERE id_repar = :id_repar");
        oci_bind_by_name($stmtUpdate, ":nature_repar", $nature_repar);
        oci_bind_by_name($stmtUpdate, ":id_repar", $id_repar);

        if (oci_execute($stmtUpdate)) {
            $stmtDeleteEf = oci_parse($conn, "DELETE FROM effectuer WHERE id_repar = :id_repar");
            oci_bind_by_name($stmtDeleteEf, ":id_repar", $id_repar);
            oci_execute($stmtDeleteEf);
            oci_free_statement($stmtDeleteEf);

            $stmtDeleteInt = oci_parse($conn, "DELETE FROM intervenir WHERE id_repar = :id_repar");
            oci_bind_by_name($stmtDeleteInt, ":id_repar", $id_repar);
            oci_execute($stmtDeleteInt);
            oci_free_statement($stmtDeleteInt);

            $stmtEf = oci_parse($conn, "INSERT INTO effectuer (id_repar, id_perso)
                                        VALUES (:id_repar, :id_perso)");
            oci_bind_by_name($stmtEf, ":id_repar", $id_repar);
            oci_bind_by_name($stmtEf, ":id_perso", $id_perso);

            if (oci_execute($stmtEf)) {
                $stmtInt = oci_parse($conn, "INSERT INTO intervenir (id_repar, id_prest)
                                             VALUES (:id_repar, :id_prest)");
                oci_bind_by_name($stmtInt, ":id_repar", $id_repar);
                oci_bind_by_name($stmtInt, ":id_prest", $id_prest);

                if (oci_execute($stmtInt, OCI_COMMIT_ON_SUCCESS)) {
                    oci_free_statement($stmtInt);
                    oci_free_statement($stmtEf);
                    oci_free_statement($stmtUpdate);
                    oci_free_statement($stmtReparation);
                    oci_free_statement($stmtPersonnels);
                    oci_free_statement($stmtPrestataires);
                    oci_close($conn);
                    header("Location: liste.php?updated=1");
                    exit;
                } else {
                    $e = oci_error($stmtInt);
                    oci_rollback($conn);
                    $message = "Erreur lors de la mise à jour du prestataire : " . h($e["message"]);
                    oci_free_statement($stmtInt);
                }
            } else {
                $e = oci_error($stmtEf);
                oci_rollback($conn);
                $message = "Erreur lors de la mise à jour du personnel : " . h($e["message"]);
                oci_free_statement($stmtEf);
            }
        } else {
            $e = oci_error($stmtUpdate);
            $message = "Erreur lors de la modification : " . h($e["message"]);
        }

        oci_free_statement($stmtUpdate);
    }
}

$page_title = "Modifier une réparation";
require_once(__DIR__ . "/../includes/header.inc.php");
?>

<h2>Modifier une réparation</h2>

<?php if ($message !== ""): ?>
    <div class="message error">
        <?= h($message) ?>
    </div>
<?php endif; ?>

<form method="post" action="">
    <input type="hidden" name="id_repar" value="<?= h($id_repar) ?>">

    <label for="id_affiche">Identifiant réparation</label>
    <input type="text" id="id_affiche" value="<?= h($id_repar) ?>" disabled>

    <label for="nature_repar">Nature de la réparation</label>
    <input type="text" name="nature_repar" id="nature_repar" value="<?= h($nature_repar) ?>" required>

    <label for="id_perso">Personnel</label>
    <select name="id_perso" id="id_perso" required>
        <?php foreach ($personnels as $p): ?>
            <option value="<?= h($p["ID_PERSO"]) ?>" <?= ($id_perso === $p["ID_PERSO"]) ? 'selected' : '' ?>>
                <?= h($p["ID_PERSO"]) ?> - <?= h($p["PREN_PERSO"]) ?> <?= h($p["NOM_PERSO"]) ?> (<?= h($p["TYPE_PERSONNEL"]) ?>)
            </option>
        <?php endforeach; ?>
    </select>

    <label for="id_prest">Prestataire</label>
    <select name="id_prest" id="id_prest" required>
        <?php foreach ($prestataires as $p): ?>
            <option value="<?= h($p["ID_PREST"]) ?>" <?= ($id_prest === $p["ID_PREST"]) ? 'selected' : '' ?>>
                <?= h($p["ID_PREST"]) ?> - <?= h($p["PREN_PREST"]) ?> <?= h($p["NOM_PREST"]) ?>
            </option>
        <?php endforeach; ?>
    </select>

    <button type="submit">Modifier</button>
    <a class="btn" href="liste.php">Retour</a>
</form>

<?php
oci_free_statement($stmtReparation);
oci_free_statement($stmtPersonnels);
oci_free_statement($stmtPrestataires);
oci_close($conn);
require_once(__DIR__ . "/../includes/footer.inc.php");
?>