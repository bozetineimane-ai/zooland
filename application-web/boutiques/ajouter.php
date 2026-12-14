<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

require_once(__DIR__ . "/../includes/session.inc.php");
require_once(__DIR__ . "/../includes/auth.inc.php");
require_once(__DIR__ . "/../includes/roles.inc.php");
require_once(__DIR__ . "/../includes/db.inc.php");
require_once(__DIR__ . "/../includes/fonctions.inc.php");
require_once(__DIR__ . "/../includes/security.inc.php");

require_role(["responsable", "responsable_boutique"]);

$conn = db_connect();
$message = "";

$sqlZones = "SELECT id_zone, nom_zone FROM zone ORDER BY nom_zone";
$stmtZones = oci_parse($conn, $sqlZones);
oci_execute($stmtZones);
$zones = [];

while ($row = oci_fetch_assoc($stmtZones)) {
    $zones[] = $row;
}

$sqlPersonnels = "SELECT id_perso, nom_perso, pren_perso, type_personnel FROM personnel ORDER BY nom_perso, pren_perso";
$stmtPersonnels = oci_parse($conn, $sqlPersonnels);
oci_execute($stmtPersonnels);
$personnels = [];

while ($row = oci_fetch_assoc($stmtPersonnels)) {
    $personnels[] = $row;
}

$id_boutique = trim($_POST["id_boutique"] ?? "");
$nom_boutique = trim($_POST["nom_boutique"] ?? "");
$type_boutique = trim($_POST["type_boutique"] ?? "");
$id_zone = trim($_POST["id_zone"] ?? "");
$id_perso = trim($_POST["id_perso"] ?? "");
$chiffre_affaire = trim($_POST["chiffre_affaire"] ?? "");
$date_jour = trim($_POST["date_jour"] ?? date("Y-m-d"));

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    if (
        !validate_required([
            $id_boutique,
            $nom_boutique,
            $type_boutique,
            $id_zone,
            $id_perso,
            $chiffre_affaire,
            $date_jour
        ])
    ) {
        $message = "Tous les champs sont obligatoires.";
    } elseif (!is_numeric(str_replace(',', '.', $chiffre_affaire))) {
        $message = "Le chiffre d'affaires doit être un nombre valide.";
    } else {
        $chiffre_affaire_db = str_replace(',', '.', $chiffre_affaire);

        $sqlCheckBoutique = "SELECT id_boutique FROM boutique WHERE id_boutique = :id_boutique";
        $stmtCheckBoutique = oci_parse($conn, $sqlCheckBoutique);
        oci_bind_by_name($stmtCheckBoutique, ":id_boutique", $id_boutique);
        oci_execute($stmtCheckBoutique);
        $boutiqueExiste = oci_fetch_assoc($stmtCheckBoutique);
        oci_free_statement($stmtCheckBoutique);

        $sqlCheckCA = "SELECT id_boutique FROM renseigner WHERE id_boutique = :id_boutique AND id_perso = :id_perso AND TO_CHAR(date_jour, 'YYYY-MM-DD') = :date_jour";
        $stmtCheckCA = oci_parse($conn, $sqlCheckCA);
        oci_bind_by_name($stmtCheckCA, ":id_boutique", $id_boutique);
        oci_bind_by_name($stmtCheckCA, ":id_perso", $id_perso);
        oci_bind_by_name($stmtCheckCA, ":date_jour", $date_jour);
        oci_execute($stmtCheckCA);
        $caExiste = oci_fetch_assoc($stmtCheckCA);
        oci_free_statement($stmtCheckCA);

        if ($caExiste) {
            $message = "Une saisie de chiffre d'affaires existe déjà pour cette boutique, ce personnel et cette date.";
        } else {
            $ok = true;

            if (!$boutiqueExiste) {
                $stmtInsertBoutique = oci_parse(
                    $conn,
                    "INSERT INTO boutique (id_boutique, type_boutique, nom_boutique) VALUES (:id_boutique, :type_boutique, :nom_boutique)"
                );
                oci_bind_by_name($stmtInsertBoutique, ":id_boutique", $id_boutique);
                oci_bind_by_name($stmtInsertBoutique, ":type_boutique", $type_boutique);
                oci_bind_by_name($stmtInsertBoutique, ":nom_boutique", $nom_boutique);
                $ok = oci_execute($stmtInsertBoutique, OCI_NO_AUTO_COMMIT);

                if (!$ok) {
                    $e = oci_error($stmtInsertBoutique);
                    $message = "Erreur lors de l'ajout de la boutique : " . h($e["message"]);
                }

                oci_free_statement($stmtInsertBoutique);

                if ($ok) {
                    $sqlCheckAssoc = "SELECT id_boutique FROM associer WHERE id_boutique = :id_boutique AND id_zone = :id_zone";
                    $stmtCheckAssoc = oci_parse($conn, $sqlCheckAssoc);
                    oci_bind_by_name($stmtCheckAssoc, ":id_boutique", $id_boutique);
                    oci_bind_by_name($stmtCheckAssoc, ":id_zone", $id_zone);
                    oci_execute($stmtCheckAssoc);
                    $assocExiste = oci_fetch_assoc($stmtCheckAssoc);
                    oci_free_statement($stmtCheckAssoc);

                    if (!$assocExiste) {
                        $stmtAssoc = oci_parse(
                            $conn,
                            "INSERT INTO associer (id_zone, id_boutique) VALUES (:id_zone, :id_boutique)"
                        );
                        oci_bind_by_name($stmtAssoc, ":id_zone", $id_zone);
                        oci_bind_by_name($stmtAssoc, ":id_boutique", $id_boutique);
                        $ok = oci_execute($stmtAssoc, OCI_NO_AUTO_COMMIT);

                        if (!$ok) {
                            $e = oci_error($stmtAssoc);
                            $message = "Erreur lors de l'association à la zone : " . h($e["message"]);
                        }

                        oci_free_statement($stmtAssoc);
                    }
                }
            }

            if ($ok && $boutiqueExiste) {
                $stmtUpdateBoutique = oci_parse(
                    $conn,
                    "UPDATE boutique SET nom_boutique = :nom_boutique, type_boutique = :type_boutique WHERE id_boutique = :id_boutique"
                );
                oci_bind_by_name($stmtUpdateBoutique, ":nom_boutique", $nom_boutique);
                oci_bind_by_name($stmtUpdateBoutique, ":type_boutique", $type_boutique);
                oci_bind_by_name($stmtUpdateBoutique, ":id_boutique", $id_boutique);
                $ok = oci_execute($stmtUpdateBoutique, OCI_NO_AUTO_COMMIT);

                if (!$ok) {
                    $e = oci_error($stmtUpdateBoutique);
                    $message = "Erreur lors de la mise à jour de la boutique : " . h($e["message"]);
                }

                oci_free_statement($stmtUpdateBoutique);

                if ($ok) {
                    $sqlCheckAssoc = "SELECT id_boutique FROM associer WHERE id_boutique = :id_boutique AND id_zone = :id_zone";
                    $stmtCheckAssoc = oci_parse($conn, $sqlCheckAssoc);
                    oci_bind_by_name($stmtCheckAssoc, ":id_boutique", $id_boutique);
                    oci_bind_by_name($stmtCheckAssoc, ":id_zone", $id_zone);
                    oci_execute($stmtCheckAssoc);
                    $assocExiste = oci_fetch_assoc($stmtCheckAssoc);
                    oci_free_statement($stmtCheckAssoc);

                    if (!$assocExiste) {
                        $stmtAssoc = oci_parse(
                            $conn,
                            "INSERT INTO associer (id_zone, id_boutique) VALUES (:id_zone, :id_boutique)"
                        );
                        oci_bind_by_name($stmtAssoc, ":id_zone", $id_zone);
                        oci_bind_by_name($stmtAssoc, ":id_boutique", $id_boutique);
                        $ok = oci_execute($stmtAssoc, OCI_NO_AUTO_COMMIT);

                        if (!$ok) {
                            $e = oci_error($stmtAssoc);
                            $message = "Erreur lors de l'association à la zone : " . h($e["message"]);
                        }

                        oci_free_statement($stmtAssoc);
                    }
                }
            }

            if ($ok) {
                $stmtRenseigner = oci_parse(
                    $conn,
                    "INSERT INTO renseigner (id_boutique, id_perso, chiffre_affaire, date_jour) VALUES (:id_boutique, :id_perso, :chiffre_affaire, TO_DATE(:date_jour, 'YYYY-MM-DD'))"
                );
                oci_bind_by_name($stmtRenseigner, ":id_boutique", $id_boutique);
                oci_bind_by_name($stmtRenseigner, ":id_perso", $id_perso);
                oci_bind_by_name($stmtRenseigner, ":chiffre_affaire", $chiffre_affaire_db);
                oci_bind_by_name($stmtRenseigner, ":date_jour", $date_jour);
                $ok = oci_execute($stmtRenseigner, OCI_NO_AUTO_COMMIT);

                if (!$ok) {
                    $e = oci_error($stmtRenseigner);
                    $message = "Erreur lors de l'ajout du chiffre d'affaires : " . h($e["message"]);
                }

                oci_free_statement($stmtRenseigner);
            }

            if ($ok) {
                oci_commit($conn);
                oci_free_statement($stmtZones);
                oci_free_statement($stmtPersonnels);
                oci_close($conn);
                header("Location: liste.php?added=1");
                exit;
            } else {
                oci_rollback($conn);
            }
        }
    }
}

$page_title = "Ajouter une boutique";
require_once(__DIR__ . "/../includes/header.inc.php");
?>

<h2>Ajouter une boutique</h2>

<?php if ($message !== ""): ?>
    <div class="message error">
        <?= h($message) ?>
    </div>
<?php endif; ?>

<form method="post" action="">
    <label for="id_boutique">Identifiant boutique</label>
    <input type="text" name="id_boutique" id="id_boutique" value="<?= h($id_boutique) ?>" required>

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

    <label for="chiffre_affaire">Chiffre d'affaires initial</label>
    <input type="number" step="0.01" min="0" name="chiffre_affaire" id="chiffre_affaire" value="<?= h($chiffre_affaire) ?>" required>

    <label for="date_jour">Date du chiffre d'affaires</label>
    <input type="date" name="date_jour" id="date_jour" value="<?= h($date_jour) ?>" required>

    <button type="submit">Ajouter</button>
    <a class="btn" href="liste.php">Retour</a>
</form>

<?php
oci_free_statement($stmtZones);
oci_free_statement($stmtPersonnels);
oci_close($conn);

require_once(__DIR__ . "/../includes/footer.inc.php");
?>
