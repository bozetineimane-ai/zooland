<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

require_once(__DIR__ . "/../includes/session.inc.php");
require_once(__DIR__ . "/../includes/auth.inc.php");
require_once(__DIR__ . "/../includes/roles.inc.php");
require_once(__DIR__ . "/../includes/db.inc.php");
require_once(__DIR__ . "/../includes/fonctions.inc.php");

require_role(["responsable", "veterinaire", "soigneur", "soigneur_chef"]);

$conn = db_connect();

$animal = trim($_GET["animal"] ?? "");
$personnel = trim($_GET["personnel"] ?? "");
$id_soin = trim($_GET["id_soin"] ?? "");
$date_soin = trim($_GET["date_soin"] ?? "");

$is_soigneur = has_role(["soigneur"]);
$is_soigneur_chef = has_role(["soigneur_chef"]);
$user_id = $_SESSION["user_id"] ?? "";
$user_zone = $_SESSION["id_zone"] ?? "";

$sql = "SELECT ROWIDTOCHAR(ap.ROWID) AS RID,
               ap.id_animal,
               a.nom_animal,
               ap.id_soin,
               s.dose_soin,
               ap.id_perso,
               p.nom_perso,
               p.pren_perso,
               p.type_personnel,
               TO_CHAR(ap.date_soin, 'DD/MM/YYYY') AS date_soin
        FROM appliquer ap
        JOIN animal a ON ap.id_animal = a.id_animal
        JOIN enclos en ON a.id_enclos = en.id_enclos
        JOIN soin s ON ap.id_soin = s.id_soin
        JOIN personnel p ON ap.id_perso = p.id_perso
        WHERE LOWER(p.type_personnel) IN ('soigneur', 'soigneur_chef', 'veterinaire')";

if ($animal !== "") {
    $sql .= " AND (
                LOWER(a.nom_animal) LIKE '%' || LOWER(:animal) || '%'
                OR LOWER(ap.id_animal) LIKE '%' || LOWER(:animal) || '%'
              )";
}

if ($personnel !== "") {
    $sql .= " AND (
                LOWER(p.nom_perso) LIKE '%' || LOWER(:personnel) || '%'
                OR LOWER(p.pren_perso) LIKE '%' || LOWER(:personnel) || '%'
                OR LOWER(ap.id_perso) LIKE '%' || LOWER(:personnel) || '%'
              )";
}

if ($id_soin !== "") {
    $sql .= " AND LOWER(ap.id_soin) LIKE '%' || LOWER(:id_soin) || '%'";
}

if ($date_soin !== "") {
    $sql .= " AND TO_CHAR(ap.date_soin, 'YYYY-MM-DD') = :date_soin";
}

if ($is_soigneur) {
    $sql .= " AND a.id_perso = :user_id";
} elseif ($is_soigneur_chef) {
    $sql .= " AND en.id_zone = :user_zone";
}

$sql .= " ORDER BY a.nom_animal, ap.date_soin DESC, p.nom_perso, p.pren_perso";

$stmt = oci_parse($conn, $sql);

if ($animal !== "") {
    oci_bind_by_name($stmt, ":animal", $animal);
}

if ($personnel !== "") {
    oci_bind_by_name($stmt, ":personnel", $personnel);
}

if ($id_soin !== "") {
    oci_bind_by_name($stmt, ":id_soin", $id_soin);
}

if ($date_soin !== "") {
    oci_bind_by_name($stmt, ":date_soin", $date_soin);
}

if ($is_soigneur) {
    oci_bind_by_name($stmt, ":user_id", $user_id);
} elseif ($is_soigneur_chef) {
    oci_bind_by_name($stmt, ":user_zone", $user_zone);
}

if (!oci_execute($stmt)) {
    $e = oci_error($stmt);
    die("Erreur SQL : " . h($e["message"]));
}

$page_title = "Liste des soins";
require_once(__DIR__ . "/../includes/header.inc.php");
?>

<h2>Recherche des soigneurs ou vétérinaires ayant effectué des soins sur un animal</h2>

<?php if (isset($_GET["added"]) && $_GET["added"] == "1"): ?>
    <div class="message success">Soin ajouté avec succès.</div>
<?php endif; ?>

<?php if (isset($_GET["updated"]) && $_GET["updated"] == "1"): ?>
    <div class="message success">Soin modifié avec succès.</div>
<?php endif; ?>

<?php if (isset($_GET["deleted"]) && $_GET["deleted"] == "1"): ?>
    <div class="message success">Soin supprimé avec succès.</div>
<?php endif; ?>

<form method="get" action="">
    <label for="animal">Animal (nom ou ID)</label>
    <input type="text" name="animal" id="animal" value="<?= h($animal) ?>">

    <label for="personnel">Personnel soignant / vétérinaire (nom, prénom ou ID)</label>
    <input type="text" name="personnel" id="personnel" value="<?= h($personnel) ?>">

    <label for="id_soin">ID soin</label>
    <input type="text" name="id_soin" id="id_soin" value="<?= h($id_soin) ?>">

    <label for="date_soin">Date du soin</label>
    <input type="date" name="date_soin" id="date_soin" value="<?= h($date_soin) ?>">

    <button type="submit">Rechercher</button>
    <a class="btn" href="liste.php">Réinitialiser</a>
</form>

<p style="margin-top:20px;">
    <a class="btn" href="ajouter.php">Ajouter un soin</a>
</p>

<table>
    <tr>
        <th>Animal</th>
        <th>ID animal</th>
        <th>ID soin</th>
        <th>Dose</th>
        <th>Personnel</th>
        <th>Rôle</th>
        <th>ID personnel</th>
        <th>Date</th>
        <th>Actions</th>
    </tr>

    <?php
    $nb = 0;
    while ($row = oci_fetch_assoc($stmt)):
        $nb++;
    ?>
        <tr>
            <td><?= h($row["NOM_ANIMAL"]) ?></td>
            <td><?= h($row["ID_ANIMAL"]) ?></td>
            <td><?= h($row["ID_SOIN"]) ?></td>
            <td><?= h($row["DOSE_SOIN"]) ?></td>
            <td><?= h($row["PREN_PERSO"]) ?> <?= h($row["NOM_PERSO"]) ?></td>
            <td><?= h($row["TYPE_PERSONNEL"]) ?></td>
            <td><?= h($row["ID_PERSO"]) ?></td>
            <td><?= h($row["DATE_SOIN"]) ?></td>
            <td>
                <a href="modifier.php?rid=<?= urlencode($row["RID"]) ?>">Modifier</a> |
                <a href="supprimer.php?rid=<?= urlencode($row["RID"]) ?>"
                   onclick="return confirm('Voulez-vous vraiment supprimer ce soin ?');">Supprimer</a>
            </td>
        </tr>
    <?php endwhile; ?>
</table>

<?php if ($nb === 0): ?>
    <div class="message error" style="margin-top:20px;">Aucun soin trouvé.</div>
<?php endif; ?>

<?php
oci_free_statement($stmt);
oci_close($conn);
require_once(__DIR__ . "/../includes/footer.inc.php");
?>
