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

$id = trim($_GET["id"] ?? $_POST["id_boutique"] ?? "");

if ($id === "") {
    oci_close($conn);
    die("Boutique introuvable.");
}

$sqlZones = "SELECT id_zone, nom_zone
             FROM zone
             ORDER BY nom_zone";
$stmtZones = oci_parse($conn, $sqlZones);
oci_execute($stmtZones);

$zones = [];
while ($row = oci_fetch_assoc($stmtZones)) {
    $zones[] = $row;
}

$sqlPersonnels = "SELECT id_perso, nom_perso, pren_perso, type_personnel
                  FROM personnel
                  ORDER BY nom_perso, pren_perso";
$stmtPersonnels = oci_parse($conn, $sqlPersonnels);
oci_execute($stmtPersonnels);

$personnels = [];
while ($row = oci_fetch_assoc($stmtPersonnels)) {
    $personnels[] = $row;
}

$sqlBoutique = "SELECT b.id_boutique,
                       b.nom_boutique,
                       b.type_boutique,
                       a.id_zone
                FROM boutique b
                LEFT JOIN associer a ON b.id_boutique = a.id_boutique
                WHERE b.id_boutique = :id";

$stmtBoutique = oci_parse($conn, $sqlBoutique);
oci_bind_by_name($stmtBoutique, ":id", $id);
oci_execute($stmtBoutique);

$boutique = oci_fetch_assoc($stmtBoutique);

if (!$boutique) {
    oci_free_statement($stmtBoutique);
    oci_free_statement($stmtZones);
    oci_free_statement($stmtPersonnels);
    oci_close($conn);
    die("Boutique introuvable.");
}

$sqlCA = "SELECT id_perso,
                 chiffre_affaire,
                 TO_CHAR(date_jour, 'YYYY-MM-DD') AS date_jour
          FROM (
              SELECT r.id_perso,
                     r.chiffre_affaire,
                     r.date_jour
              FROM renseigner r
              WHERE r.id_boutique = :id
              ORDER BY r.date_jour DESC
          )
          WHERE ROWNUM = 1";

$stmtCA = oci_parse($conn, $sqlCA);
oci_bind_by_name($stmtCA, ":id", $id);
oci_execute($stmtCA);

$ca = oci_fetch_assoc($stmtCA);

$id_boutique      = $boutique["ID_BOUTIQUE"];
$nom_boutique     = $boutique["NOM_BOUTIQUE"];
$type_boutique    = $boutique["TYPE_BOUTIQUE"];
$id_zone          = $boutique["ID_ZONE"] ?? "";

$id_perso         = $ca["ID_PERSO"] ?? "";
$chiffre_affaire  = isset($ca["CHIFFRE_AFFAIRE"]) ? $ca["CHIFFRE_AFFAIRE"] : "";
$date_jour        = $ca["DATE_JOUR"] ?? date("Y-m-d");

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $id_boutique      = trim($_POST["id_boutique"] ?? "");
    $nom_boutique     = trim($_POST["nom_boutique"] ?? "");
    $type_boutique    = trim($_POST["type_boutique"] ?? "");
    $id_zone          = trim($_POST["id_zone"] ?? "");
    $id_perso         = trim($_POST["id_perso"] ?? "");
    $chiffre_affaire  = trim($_POST["chiffre_affaire"] ?? "");
    $date_jour        = trim($_POST["date_jour"] ?? "");

    if (!validate_required([
        $id_boutique,
        $nom_boutique,
        $type_boutique,
        $id_zone,
        $id_perso,
        $chiffre_affaire,
        $date_jour
    ])) {
        $message = "Tous les champs sont obligatoires.";
    } elseif (!is_numeric(str_replace(',', '.', $chiffre_affaire))) {
        $message = "Le chiffre d'affaires doit être un nombre valide.";
    } else {
        $chiffre_affaire_db = str_replace(',', '.', $chiffre_affaire);
        $ok = true;

        $stmtUpdateBoutique = oci_parse($conn, "UPDATE boutique
                                                SET nom_boutique = :nom_boutique,
                                                    type_boutique = :type_boutique
                                                WHERE id_boutique = :id_boutique");
        oci_bind_by_name($stmtUpdateBoutique, ":nom_boutique", $nom_boutique);
        oci_bind_by_name($stmtUpdateBoutique, ":type_boutique", $type_boutique);
        oci_bind_by_name($stmtUpdateBoutique, ":id_boutique", $id_boutique);

        $ok = oci_execute($stmtUpdateBoutique, OCI_NO_AUTO_COMMIT);

        if (!$ok) {
            $e = oci_error($stmtUpdateBoutique);
            $message = "Erreur lors de la modification de la boutique : " . h($e["message"]);
        }

        oci_free_statement($stmtUpdateBoutique);

        if ($ok) {
            $stmtDeleteAssoc = oci_parse($conn, "DELETE FROM associer
                                                 WHERE id_boutique = :id_boutique");
            oci_bind_by_name($stmtDeleteAssoc, ":id_boutique", $id_boutique);

            $ok = oci_execute($stmtDeleteAssoc, OCI_NO_AUTO_COMMIT);

            if (!$ok) {
                $e = oci_error($stmtDeleteAssoc);
                $message = "Erreur lors de la suppression de l'ancienne zone : " . h($e["message"]);
            }

            oci_free_statement($stmtDeleteAssoc);
        }

        if ($ok) {
            $stmtInsertAssoc = oci_parse($conn, "INSERT INTO associer (id_zone, id_boutique)
                                                 VALUES (:id_zone, :id_boutique)");
            oci_bind_by_name($stmtInsertAssoc, ":id_zone", $id_zone);
            oci_bind_by_name($stmtInsertAssoc, ":id_boutique", $id_boutique);

            $ok = oci_execute($stmtInsertAssoc, OCI_NO_AUTO_COMMIT);

            if (!$ok) {
                $e = oci_error($stmtInsertAssoc);
                $message = "Erreur lors de l'association à la nouvelle zone : " . h($e["message"]);
            }

            oci_free_statement($stmtInsertAssoc);
        }

        if ($ok) {
            $stmtDeleteCA = oci_parse($conn, "DELETE FROM renseigner
                                              WHERE id_boutique = :id_boutique");
            oci_bind_by_name($stmtDeleteCA, ":id_boutique", $id_boutique);

            $ok = oci_execute($stmtDeleteCA, OCI_NO_AUTO_COMMIT);

            if (!$ok) {
                $e = oci_error($stmtDeleteCA);
                $message = "Erreur lors de la suppression de l'ancien chiffre d'affaires : " . h($e["message"]);
            }

            oci_free_statement($stmtDeleteCA);
        }

        if ($ok) {
            $stmtInsertCA = oci_parse($conn, "INSERT INTO renseigner (id_boutique, id_perso, chiffre_affaire, date_jour)
                                              VALUES (:id_boutique, :id_perso, :chiffre_affaire, TO_DATE(:date_jour, 'YYYY-MM-DD'))");
            oci_bind_by_name($stmtInsertCA, ":id_boutique", $id_boutique);
            oci_bind_by_name($stmtInsertCA, ":id_perso", $id_perso);
            oci_bind_by_name($stmtInsertCA, ":chiffre_affaire", $chiffre_affaire_db);
            oci_bind_by_name($stmtInsertCA, ":date_jour", $date_jour);

            $ok = oci_execute($stmtInsertCA, OCI_NO_AUTO_COMMIT);

            if (!$ok) {
                $e = oci_error($stmtInsertCA);
                $message = "Erreur lors de la mise à jour du chiffre d'affaires : " . h($e["message"]);
            }

            oci_free_statement($stmtInsertCA);
        }

        if ($ok) {
            oci_commit($conn);

            oci_free_statement($stmtBoutique);
            oci_free_statement($stmtCA);
            oci_free_statement($stmtZones);
            oci_free_statement($stmtPersonnels);
            oci_close($conn);

            header("Location: liste.php?updated=1");
            exit;
        } else {
            oci_rollback($conn);
        }
    }
}

$page_title = "Modifier une boutique";
require_once(__DIR__ . "/../includes/header.inc.php");
?>

<h2>Modifier une boutique</h2>

<?php if ($message !== ""): ?>
    <div class="message error">
        <?= h($message) ?>
    </div>
<?php endif; ?>

<form method="post" action="">
    <label for="id_boutique">Identifiant boutique</label>
    <input type="text" name="id_boutique" id="id_boutique" value="<?= h($id_boutique) ?>" readonly>

    <label for="nom_boutique">Nom de la boutique</label>
    <input type="text" name="nom_boutique" id="nom_boutique" value="<?= h($nom_boutique) ?>" required>

    <label for="type_boutique">Type de boutique</label>
    <input type="text" name="type_boutique" id="type_boutique" value="<?= h($type_boutique) ?>" required>

    <label for="id_zone">Zone</label>
    <select name="id_zone" id="id_zone" required>
        <option value="">-- Choisir une zone --</option>
        <?php foreach ($zones as $z): ?>
            <option value="<?= h($z["ID_ZONE"]) ?>" <?= ($id_zone === $z["ID_ZONE"]) ? 'selected' : '' ?>>
                <?= h($z["ID_ZONE"]) ?> - <?= h($z["NOM_ZONE"]) ?>
            </option>
        <?php endforeach; ?>
    </select>

    <label for="id_perso">Personnel responsable de la saisie</label>
    <select name="id_perso" id="id_perso" required>
        <option value="">-- Choisir un personnel --</option>
        <?php foreach ($personnels as $p): ?>
            <option value="<?= h($p["ID_PERSO"]) ?>" <?= ($id_perso === $p["ID_PERSO"]) ? 'selected' : '' ?>>
                <?= h($p["ID_PERSO"]) ?> - <?= h($p["PREN_PERSO"]) ?> <?= h($p["NOM_PERSO"]) ?> (<?= h($p["TYPE_PERSONNEL"]) ?>)
            </option>
        <?php endforeach; ?>
    </select>

    <label for="chiffre_affaire">Chiffre d'affaires</label>
    <input type="number" step="0.01" min="0" name="chiffre_affaire" id="chiffre_affaire" value="<?= h($chiffre_affaire) ?>" required>

    <label for="date_jour">Date du chiffre d'affaires</label>
    <input type="date" name="date_jour" id="date_jour" value="<?= h($date_jour) ?>" required>

    <button type="submit">Modifier</button>
    <a class="btn" href="liste.php">Retour</a>
</form>

<?php
oci_free_statement($stmtBoutique);
oci_free_statement($stmtCA);
oci_free_statement($stmtZones);
oci_free_statement($stmtPersonnels);
oci_close($conn);
require_once(__DIR__ . "/../includes/footer.inc.php");
?>
