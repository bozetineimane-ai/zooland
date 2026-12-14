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
$success = false;

$id = trim($_GET["id"] ?? $_POST["id_animal"] ?? "");
$is_soigneur_chef = has_role(["soigneur_chef"]);
$user_zone = $_SESSION["id_zone"] ?? "";

if ($id === "") {
    oci_close($conn);
    die("Animal introuvable.");
}

$sqlAnimal = "SELECT a.id_animal,
                     a.nom_animal,
                     TO_CHAR(a.date_naissance, 'YYYY-MM-DD') AS date_naissance,
                     a.poids,
                     a.regime_alimentaire,
                     a.id_espece,
                     a.id_perso,
                     a.id_enclos
              FROM animal a
              JOIN enclos en ON a.id_enclos = en.id_enclos
              WHERE a.id_animal = :id";

if ($is_soigneur_chef) {
    $sqlAnimal .= " AND en.id_zone = :id_zone";
}

$stmtAnimal = oci_parse($conn, $sqlAnimal);
oci_bind_by_name($stmtAnimal, ":id", $id);

if ($is_soigneur_chef) {
    oci_bind_by_name($stmtAnimal, ":id_zone", $user_zone);
}

oci_execute($stmtAnimal);
$animal = oci_fetch_assoc($stmtAnimal);

if (!$animal) {
    oci_free_statement($stmtAnimal);
    oci_close($conn);
    die("Animal introuvable ou accès interdit.");
}

$sqlEspeces = "SELECT id_espece, nom_usuel FROM espece ORDER BY nom_usuel";
$stmtEspeces = oci_parse($conn, $sqlEspeces);
oci_execute($stmtEspeces);

if ($is_soigneur_chef) {
    $sqlPersonnels = "SELECT id_perso, nom_perso, pren_perso
                      FROM personnel
                      WHERE id_zone = :id_zone
                      ORDER BY nom_perso, pren_perso";
    $stmtPersonnels = oci_parse($conn, $sqlPersonnels);
    oci_bind_by_name($stmtPersonnels, ":id_zone", $user_zone);

    $sqlEnclos = "SELECT e.id_enclos, z.nom_zone
                  FROM enclos e
                  JOIN zone z ON e.id_zone = z.id_zone
                  WHERE e.id_zone = :id_zone
                  ORDER BY e.id_enclos";
    $stmtEnclos = oci_parse($conn, $sqlEnclos);
    oci_bind_by_name($stmtEnclos, ":id_zone", $user_zone);
} else {
    $sqlPersonnels = "SELECT id_perso, nom_perso, pren_perso
                      FROM personnel
                      ORDER BY nom_perso, pren_perso";
    $stmtPersonnels = oci_parse($conn, $sqlPersonnels);

    $sqlEnclos = "SELECT e.id_enclos, z.nom_zone
                  FROM enclos e
                  JOIN zone z ON e.id_zone = z.id_zone
                  ORDER BY e.id_enclos";
    $stmtEnclos = oci_parse($conn, $sqlEnclos);
}

oci_execute($stmtPersonnels);
oci_execute($stmtEnclos);

$especes = [];
while ($row = oci_fetch_assoc($stmtEspeces)) {
    $especes[] = $row;
}

$personnels = [];
while ($row = oci_fetch_assoc($stmtPersonnels)) {
    $personnels[] = $row;
}

$enclosList = [];
while ($row = oci_fetch_assoc($stmtEnclos)) {
    $enclosList[] = $row;
}

$id_animal = $animal["ID_ANIMAL"];
$nom_animal = $animal["NOM_ANIMAL"];
$date_naissance = $animal["DATE_NAISSANCE"];
$poids = $animal["POIDS"];
$regime_alimentaire = $animal["REGIME_ALIMENTAIRE"];
$id_espece = $animal["ID_ESPECE"];
$id_perso = $animal["ID_PERSO"];
$id_enclos = $animal["ID_ENCLOS"];

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $id_animal = trim($_POST["id_animal"] ?? "");
    $nom_animal = trim($_POST["nom_animal"] ?? "");
    $date_naissance = trim($_POST["date_naissance"] ?? "");
    $poids = trim($_POST["poids"] ?? "");
    $regime_alimentaire = trim($_POST["regime_alimentaire"] ?? "");
    $id_espece = trim($_POST["id_espece"] ?? "");
    $id_perso = trim($_POST["id_perso"] ?? "");
    $id_enclos = trim($_POST["id_enclos"] ?? "");

    if (!validate_required([$id_animal, $nom_animal, $date_naissance, $poids, $regime_alimentaire, $id_espece, $id_perso, $id_enclos])) {
        $message = "Tous les champs sont obligatoires.";
    } elseif (!validate_date_string($date_naissance)) {
        $message = "La date de naissance est invalide.";
    } elseif (!validate_positive_number((float)$poids)) {
        $message = "Le poids doit être un nombre positif.";
    } else {
        if ($is_soigneur_chef) {
            $sqlCheckZone = "SELECT COUNT(*) AS NB
                             FROM enclos
                             WHERE id_enclos = :id_enclos
                               AND id_zone = :id_zone";
            $stmtCheckZone = oci_parse($conn, $sqlCheckZone);
            oci_bind_by_name($stmtCheckZone, ":id_enclos", $id_enclos);
            oci_bind_by_name($stmtCheckZone, ":id_zone", $user_zone);
            oci_execute($stmtCheckZone);
            $rowCheckZone = oci_fetch_assoc($stmtCheckZone);
            oci_free_statement($stmtCheckZone);

            if ((int)($rowCheckZone["NB"] ?? 0) === 0) {
                $message = "Vous ne pouvez modifier un animal que dans votre zone.";
            }
        }

        if ($message === "") {
            $sqlUpdate = "UPDATE animal
                          SET nom_animal = :nom_animal,
                              date_naissance = TO_DATE(:date_naissance, 'YYYY-MM-DD'),
                              poids = :poids,
                              regime_alimentaire = :regime_alimentaire,
                              id_espece = :id_espece,
                              id_perso = :id_perso,
                              id_enclos = :id_enclos
                          WHERE id_animal = :id_animal";

            $stmtUpdate = oci_parse($conn, $sqlUpdate);

            oci_bind_by_name($stmtUpdate, ":nom_animal", $nom_animal);
            oci_bind_by_name($stmtUpdate, ":date_naissance", $date_naissance);
            oci_bind_by_name($stmtUpdate, ":poids", $poids);
            oci_bind_by_name($stmtUpdate, ":regime_alimentaire", $regime_alimentaire);
            oci_bind_by_name($stmtUpdate, ":id_espece", $id_espece);
            oci_bind_by_name($stmtUpdate, ":id_perso", $id_perso);
            oci_bind_by_name($stmtUpdate, ":id_enclos", $id_enclos);
            oci_bind_by_name($stmtUpdate, ":id_animal", $id_animal);

            if (oci_execute($stmtUpdate, OCI_COMMIT_ON_SUCCESS)) {
                oci_free_statement($stmtUpdate);
                oci_free_statement($stmtAnimal);
                oci_free_statement($stmtEspeces);
                oci_free_statement($stmtPersonnels);
                oci_free_statement($stmtEnclos);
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

$page_title = "Modifier un animal";
require_once(__DIR__ . "/../includes/header.inc.php");
?>

<h2>Modifier un animal</h2>

<?php if ($message !== ""): ?>
    <div class="message error">
        <?= h($message) ?>
    </div>
<?php endif; ?>

<form method="post" action="">
    <input type="hidden" name="id_animal" value="<?= h($id_animal) ?>">

    <label for="id_affiche">Identifiant</label>
    <input type="text" id="id_affiche" value="<?= h($id_animal) ?>" disabled>

    <label for="nom_animal">Nom de l'animal</label>
    <input type="text" name="nom_animal" id="nom_animal" value="<?= h($nom_animal) ?>" required>

    <label for="date_naissance">Date de naissance</label>
    <input type="date" name="date_naissance" id="date_naissance" value="<?= h($date_naissance) ?>" required>

    <label for="poids">Poids</label>
    <input type="text" name="poids" id="poids" value="<?= h($poids) ?>" required>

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

    <button type="submit">Modifier</button>
    <a class="btn" href="liste.php">Retour</a>
</form>

<?php
oci_free_statement($stmtAnimal);
oci_free_statement($stmtEspeces);
oci_free_statement($stmtPersonnels);
oci_free_statement($stmtEnclos);
oci_close($conn);
require_once(__DIR__ . "/../includes/footer.inc.php");
?>
