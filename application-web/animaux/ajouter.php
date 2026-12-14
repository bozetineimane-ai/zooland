<?php
require_once(__DIR__ . "/../includes/session.inc.php");
require_once(__DIR__ . "/../includes/auth.inc.php");
require_once(__DIR__ . "/../includes/roles.inc.php");
require_once(__DIR__ . "/../includes/db.inc.php");
require_once(__DIR__ . "/../includes/fonctions.inc.php");
require_once(__DIR__ . "/../includes/security.inc.php");

require_role(["responsable", "soigneur_chef"]);

$conn = db_connect();

$message = "";
$is_soigneur_chef = has_role(["soigneur_chef"]);
$user_zone = $_SESSION["id_zone"] ?? "";

/* Espèces */
$sqlEspeces = "SELECT id_espece, nom_usuel FROM espece ORDER BY nom_usuel";
$stmtEspeces = oci_parse($conn, $sqlEspeces);
oci_execute($stmtEspeces);
$especes = [];
while ($row = oci_fetch_assoc($stmtEspeces)) {
    $especes[] = $row;
}

/* Personnels */
if ($is_soigneur_chef) {
    $sqlPersonnels = "SELECT id_perso, nom_perso, pren_perso
                      FROM personnel
                      WHERE id_zone = :id_zone
                      ORDER BY nom_perso, pren_perso";
    $stmtPersonnels = oci_parse($conn, $sqlPersonnels);
    oci_bind_by_name($stmtPersonnels, ":id_zone", $user_zone);
} else {
    $sqlPersonnels = "SELECT id_perso, nom_perso, pren_perso
                      FROM personnel
                      ORDER BY nom_perso, pren_perso";
    $stmtPersonnels = oci_parse($conn, $sqlPersonnels);
}
oci_execute($stmtPersonnels);

$personnels = [];
while ($row = oci_fetch_assoc($stmtPersonnels)) {
    $personnels[] = $row;
}

/* Enclos */
if ($is_soigneur_chef) {
    $sqlEnclos = "SELECT e.id_enclos, z.nom_zone
                  FROM enclos e
                  JOIN zone z ON e.id_zone = z.id_zone
                  WHERE z.id_zone = :id_zone
                  ORDER BY z.nom_zone, e.id_enclos";
    $stmtEnclos = oci_parse($conn, $sqlEnclos);
    oci_bind_by_name($stmtEnclos, ":id_zone", $user_zone);
} else {
    $sqlEnclos = "SELECT e.id_enclos, z.nom_zone
                  FROM enclos e
                  JOIN zone z ON e.id_zone = z.id_zone
                  ORDER BY z.nom_zone, e.id_enclos";
    $stmtEnclos = oci_parse($conn, $sqlEnclos);
}
oci_execute($stmtEnclos);

$enclosList = [];
while ($row = oci_fetch_assoc($stmtEnclos)) {
    $enclosList[] = $row;
}

$id_animal          = trim($_POST["id_animal"] ?? "");
$nom_animal         = trim($_POST["nom_animal"] ?? "");
$date_naissance     = trim($_POST["date_naissance"] ?? "");
$poids              = trim($_POST["poids"] ?? "");
$regime_alimentaire = trim($_POST["regime_alimentaire"] ?? "");
$id_espece          = trim($_POST["id_espece"] ?? "");
$id_perso           = trim($_POST["id_perso"] ?? "");
$id_enclos          = trim($_POST["id_enclos"] ?? "");

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    if (!validate_required([$id_animal, $nom_animal, $date_naissance, $poids, $regime_alimentaire, $id_espece, $id_perso, $id_enclos])) {
        $message = "Tous les champs sont obligatoires.";

    } elseif (!validate_date_string($date_naissance)) {
        $message = "La date de naissance est invalide (format attendu : AAAA-MM-JJ).";

    } elseif (!validate_positive_number((float)$poids)) {
        $message = "Le poids doit être un nombre positif.";

    } else {
        if ($is_soigneur_chef) {
            $sqlCheckZone = "SELECT COUNT(*) AS NB
                             FROM enclos e
                             JOIN personnel p ON p.id_zone = e.id_zone
                             WHERE e.id_enclos = :id_enclos
                               AND p.id_perso = :user_id";
            $stmtCheckZone = oci_parse($conn, $sqlCheckZone);
            $user_id = $_SESSION["user_id"];
            oci_bind_by_name($stmtCheckZone, ":id_enclos", $id_enclos);
            oci_bind_by_name($stmtCheckZone, ":user_id", $user_id);
            oci_execute($stmtCheckZone);
            $rowCheckZone = oci_fetch_assoc($stmtCheckZone);
            oci_free_statement($stmtCheckZone);

            if ((int)($rowCheckZone["NB"] ?? 0) === 0) {
                $message = "Vous ne pouvez ajouter un animal que dans votre zone.";
            }
        }

        if ($message === "") {
            $stmtCheck = oci_parse($conn, "SELECT id_animal FROM animal WHERE id_animal = :id");
            oci_bind_by_name($stmtCheck, ":id", $id_animal);
            oci_execute($stmtCheck);
            $exists = oci_fetch_assoc($stmtCheck);
            oci_free_statement($stmtCheck);

            if ($exists) {
                $message = "Cet identifiant d'animal existe déjà.";
            } else {
                $sqlInsert = "INSERT INTO animal
                              (id_animal, nom_animal, date_naissance, poids, regime_alimentaire, id_espece, id_perso, id_enclos)
                              VALUES
                              (:id_animal, :nom_animal, TO_DATE(:date_naissance, 'YYYY-MM-DD'), :poids, :regime_alimentaire, :id_espece, :id_perso, :id_enclos)";

                $stmtInsert = oci_parse($conn, $sqlInsert);
                oci_bind_by_name($stmtInsert, ":id_animal", $id_animal);
                oci_bind_by_name($stmtInsert, ":nom_animal", $nom_animal);
                oci_bind_by_name($stmtInsert, ":date_naissance", $date_naissance);
                oci_bind_by_name($stmtInsert, ":poids", $poids);
                oci_bind_by_name($stmtInsert, ":regime_alimentaire", $regime_alimentaire);
                oci_bind_by_name($stmtInsert, ":id_espece", $id_espece);
                oci_bind_by_name($stmtInsert, ":id_perso", $id_perso);
                oci_bind_by_name($stmtInsert, ":id_enclos", $id_enclos);

                if (oci_execute($stmtInsert, OCI_COMMIT_ON_SUCCESS)) {
                    oci_free_statement($stmtInsert);
                    oci_free_statement($stmtEspeces);
                    oci_free_statement($stmtPersonnels);
                    oci_free_statement($stmtEnclos);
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
}

$page_title = "Ajouter un animal";
require_once(__DIR__ . "/../includes/header.inc.php");
?>

<h2>Ajouter un animal</h2>

<?php if ($message !== ""): ?>
    <div class="message error">
        <?= h($message) ?>
    </div>
<?php endif; ?>

<form method="post" action="">

    <label for="id_animal">Identifiant de l'animal</label>
    <input type="text" name="id_animal" id="id_animal" value="<?= h($id_animal) ?>" required>

    <label for="nom_animal">Nom de l'animal</label>
    <input type="text" name="nom_animal" id="nom_animal" value="<?= h($nom_animal) ?>" required>

    <label for="date_naissance">Date de naissance</label>
    <input type="date" name="date_naissance" id="date_naissance" value="<?= h($date_naissance) ?>" required>

    <label for="poids">Poids (kg)</label>
    <input type="number" step="0.01" min="0" name="poids" id="poids" value="<?= h($poids) ?>" required>

    <label for="regime_alimentaire">Régime alimentaire</label>
    <input type="text" name="regime_alimentaire" id="regime_alimentaire" value="<?= h($regime_alimentaire) ?>" required>

    <label for="id_espece">Espèce</label>
    <select name="id_espece" id="id_espece" required>
        <option value="">-- Choisir une espèce --</option>
        <?php foreach ($especes as $e): ?>
            <option value="<?= h($e["ID_ESPECE"]) ?>" <?= ($id_espece === $e["ID_ESPECE"]) ? 'selected' : '' ?>>
                <?= h($e["ID_ESPECE"]) ?> - <?= h($e["NOM_USUEL"]) ?>
            </option>
        <?php endforeach; ?>
    </select>

    <label for="id_perso">Personnel responsable</label>
    <select name="id_perso" id="id_perso" required>
        <option value="">-- Choisir un personnel --</option>
        <?php foreach ($personnels as $p): ?>
            <option value="<?= h($p["ID_PERSO"]) ?>" <?= ($id_perso === $p["ID_PERSO"]) ? 'selected' : '' ?>>
                <?= h($p["ID_PERSO"]) ?> - <?= h($p["PREN_PERSO"]) ?> <?= h($p["NOM_PERSO"]) ?>
            </option>
        <?php endforeach; ?>
    </select>

    <label for="id_enclos">Enclos</label>
    <select name="id_enclos" id="id_enclos" required>
        <option value="">-- Choisir un enclos --</option>
        <?php foreach ($enclosList as $en): ?>
            <option value="<?= h($en["ID_ENCLOS"]) ?>" <?= ($id_enclos === $en["ID_ENCLOS"]) ? 'selected' : '' ?>>
                <?= h($en["ID_ENCLOS"]) ?> — <?= h($en["NOM_ZONE"]) ?>
            </option>
        <?php endforeach; ?>
    </select>

    <button type="submit">Ajouter l'animal</button>
    <a class="btn" href="liste.php">Annuler</a>

</form>

<?php
oci_free_statement($stmtEspeces);
oci_free_statement($stmtPersonnels);
oci_free_statement($stmtEnclos);
oci_close($conn);
require_once(__DIR__ . "/../includes/footer.inc.php");
?>
