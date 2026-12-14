<?php
require_once(__DIR__ . "/../includes/session.inc.php");
require_once(__DIR__ . "/../includes/auth.inc.php");
require_once(__DIR__ . "/../includes/roles.inc.php");
require_once(__DIR__ . "/../includes/db.inc.php");
require_once(__DIR__ . "/../includes/fonctions.inc.php");

require_role(["responsable", "soigneur_chef"]);

$conn = db_connect();

$id = trim($_GET["id"] ?? $_POST["id_animal"] ?? "");
$message = "";
$is_soigneur_chef = has_role(["soigneur_chef"]);
$user_zone = $_SESSION["id_zone"] ?? "";

if ($id === "") {
    oci_close($conn);
    die("Animal introuvable.");
}

$sqlAnimal = "SELECT a.id_animal,
                     a.nom_animal,
                     e.nom_usuel
              FROM animal a
              JOIN espece e ON a.id_espece = e.id_espece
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

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $id_animal = trim($_POST["id_animal"] ?? "");

    $sqlCheckSoin = "SELECT COUNT(*) AS NB FROM appliquer WHERE id_animal = :id";
    $stmtCheckSoin = oci_parse($conn, $sqlCheckSoin);
    oci_bind_by_name($stmtCheckSoin, ":id", $id_animal);
    oci_execute($stmtCheckSoin);
    $rowSoin = oci_fetch_assoc($stmtCheckSoin);
    $nbSoins = (int)($rowSoin["NB"] ?? 0);
    oci_free_statement($stmtCheckSoin);

    $sqlCheckRepas = "SELECT COUNT(*) AS NB FROM manger WHERE id_animal = :id";
    $stmtCheckRepas = oci_parse($conn, $sqlCheckRepas);
    oci_bind_by_name($stmtCheckRepas, ":id", $id_animal);
    oci_execute($stmtCheckRepas);
    $rowRepas = oci_fetch_assoc($stmtCheckRepas);
    $nbRepas = (int)($rowRepas["NB"] ?? 0);
    oci_free_statement($stmtCheckRepas);

    $sqlCheckParrain = "SELECT COUNT(*) AS NB FROM parrainer WHERE id_animal = :id";
    $stmtCheckParrain = oci_parse($conn, $sqlCheckParrain);
    oci_bind_by_name($stmtCheckParrain, ":id", $id_animal);
    oci_execute($stmtCheckParrain);
    $rowParrain = oci_fetch_assoc($stmtCheckParrain);
    $nbParrain = (int)($rowParrain["NB"] ?? 0);
    oci_free_statement($stmtCheckParrain);

    $sqlCheckParent1 = "SELECT COUNT(*) AS NB FROM a_pour_parent WHERE id_animal_est_parent_de = :id";
    $stmtCheckParent1 = oci_parse($conn, $sqlCheckParent1);
    oci_bind_by_name($stmtCheckParent1, ":id", $id_animal);
    oci_execute($stmtCheckParent1);
    $rowParent1 = oci_fetch_assoc($stmtCheckParent1);
    $nbParent1 = (int)($rowParent1["NB"] ?? 0);
    oci_free_statement($stmtCheckParent1);

    $sqlCheckParent2 = "SELECT COUNT(*) AS NB FROM a_pour_parent WHERE id_animal_est_parente_par = :id";
    $stmtCheckParent2 = oci_parse($conn, $sqlCheckParent2);
    oci_bind_by_name($stmtCheckParent2, ":id", $id_animal);
    oci_execute($stmtCheckParent2);
    $rowParent2 = oci_fetch_assoc($stmtCheckParent2);
    $nbParent2 = (int)($rowParent2["NB"] ?? 0);
    oci_free_statement($stmtCheckParent2);

    if ($nbSoins > 0 || $nbRepas > 0 || $nbParrain > 0 || $nbParent1 > 0 || $nbParent2 > 0) {
        $message = "Suppression impossible : cet animal est encore lié à des soins, repas, parrainages ou liens de parenté.";
    } else {
        $sqlDelete = "DELETE FROM animal WHERE id_animal = :id";
        $stmtDelete = oci_parse($conn, $sqlDelete);
        oci_bind_by_name($stmtDelete, ":id", $id_animal);

        if (oci_execute($stmtDelete, OCI_COMMIT_ON_SUCCESS)) {
            oci_free_statement($stmtDelete);
            oci_free_statement($stmtAnimal);
            oci_close($conn);
            header("Location: liste.php?deleted=1");
            exit;
        } else {
            $e = oci_error($stmtDelete);
            $message = "Erreur lors de la suppression : " . h($e["message"]);
        }

        oci_free_statement($stmtDelete);
    }
}

$page_title = "Supprimer un animal";
require_once(__DIR__ . "/../includes/header.inc.php");
?>

<h2>Supprimer un animal</h2>

<?php if ($message !== ""): ?>
    <div class="message error">
        <?= h($message) ?>
    </div>
<?php endif; ?>

<div class="info-box">
    <h3>Confirmation</h3>
    <p><strong>ID :</strong> <?= h($animal["ID_ANIMAL"]) ?></p>
    <p><strong>Nom :</strong> <?= h($animal["NOM_ANIMAL"]) ?></p>
    <p><strong>Espèce :</strong> <?= h($animal["NOM_USUEL"]) ?></p>
    <p>Voulez-vous vraiment supprimer cet animal ?</p>
</div>

<form method="post" action="">
    <input type="hidden" name="id_animal" value="<?= h($animal["ID_ANIMAL"]) ?>">
    <button type="submit">Confirmer la suppression</button>
    <a class="btn" href="liste.php">Annuler</a>
</form>

<?php
oci_free_statement($stmtAnimal);
oci_close($conn);
require_once(__DIR__ . "/../includes/footer.inc.php");
?>
