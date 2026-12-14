<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

require_once(__DIR__ . "/../includes/session.inc.php");
require_once(__DIR__ . "/../includes/auth.inc.php");
require_once(__DIR__ . "/../includes/roles.inc.php");
require_once(__DIR__ . "/../includes/db.inc.php");
require_once(__DIR__ . "/../includes/fonctions.inc.php");

require_role(["responsable", "soigneur_chef"]);

$conn = db_connect();

$user_id = $_SESSION["user_id"] ?? "";
$user_zone = $_SESSION["id_zone"] ?? "";
$is_responsable = has_role(["responsable"]);

$animal = trim($_GET["animal"] ?? "");
$visiteur = trim($_GET["visiteur"] ?? "");
$niveau = trim($_GET["niveau"] ?? "");

$sql = "SELECT p.id_visiteur,
               v.nom_visit,
               v.pren_visit,
               p.id_animal,
               a.nom_animal,
               p.id_contr,
               p.libelle,
               p.montant,
               p.niveau
        FROM parrainer p
        JOIN visiteur v ON p.id_visiteur = v.id_visiteur
        JOIN animal a ON p.id_animal = a.id_animal
        JOIN enclos en ON a.id_enclos = en.id_enclos
        WHERE 1=1";

if (!$is_responsable) {
    $sql .= " AND en.id_zone = :user_zone";
}

if ($animal !== "") {
    $sql .= " AND (LOWER(a.nom_animal) LIKE '%' || LOWER(:animal) || '%'
                   OR LOWER(a.id_animal) LIKE '%' || LOWER(:animal) || '%')";
}

if ($visiteur !== "") {
    $sql .= " AND (LOWER(v.nom_visit) LIKE '%' || LOWER(:visiteur) || '%'
                   OR LOWER(v.pren_visit) LIKE '%' || LOWER(:visiteur) || '%'
                   OR LOWER(v.id_visiteur) LIKE '%' || LOWER(:visiteur) || '%')";
}

if ($niveau !== "") {
    $sql .= " AND LOWER(p.niveau) LIKE '%' || LOWER(:niveau) || '%'";
}

$sql .= " ORDER BY a.nom_animal, v.nom_visit";

$stmt = oci_parse($conn, $sql);

if (!$is_responsable) {
    oci_bind_by_name($stmt, ":user_zone", $user_zone);
}

if ($animal !== "") {
    oci_bind_by_name($stmt, ":animal", $animal);
}

if ($visiteur !== "") {
    oci_bind_by_name($stmt, ":visiteur", $visiteur);
}

if ($niveau !== "") {
    oci_bind_by_name($stmt, ":niveau", $niveau);
}

oci_execute($stmt);

$page_title = $is_responsable ? "Tous les parrainages" : "Parrainages de ma zone";
require_once(__DIR__ . "/../includes/header.inc.php");
?>

<h2><?= $is_responsable ? "Tous les parrainages" : "Parrainages des animaux de ma zone" ?></h2>

<form method="get" action="">
    <label for="animal">Animal</label>
    <input type="text" name="animal" id="animal" value="<?= h($animal) ?>">

    <label for="visiteur">Visiteur</label>
    <input type="text" name="visiteur" id="visiteur" value="<?= h($visiteur) ?>">

    <label for="niveau">Niveau</label>
    <input type="text" name="niveau" id="niveau" value="<?= h($niveau) ?>">

    <button type="submit">Rechercher</button>
    <a class="btn" href="parrainages_zone.php">Réinitialiser</a>
</form>

<table>
    <tr>
        <th>Animal</th>
        <th>ID animal</th>
        <th>Visiteur</th>
        <th>ID visiteur</th>
        <th>ID contribution</th>
        <th>Libellé</th>
        <th>Montant</th>
        <th>Niveau</th>
    </tr>

    <?php $nb = 0; while ($row = oci_fetch_assoc($stmt)): $nb++; ?>
        <tr>
            <td><?= h($row["NOM_ANIMAL"]) ?></td>
            <td><?= h($row["ID_ANIMAL"]) ?></td>
            <td><?= h($row["PREN_VISIT"]) ?> <?= h($row["NOM_VISIT"]) ?></td>
            <td><?= h($row["ID_VISITEUR"]) ?></td>
            <td><?= h($row["ID_CONTR"]) ?></td>
            <td><?= h($row["LIBELLE"]) ?></td>
            <td><?= h($row["MONTANT"]) ?></td>
            <td><?= h($row["NIVEAU"]) ?></td>
        </tr>
    <?php endwhile; ?>
</table>

<?php if ($nb === 0): ?>
    <div class="message error" style="margin-top:20px;">Aucun parrainage trouvé.</div>
<?php endif; ?>

<?php
oci_free_statement($stmt);
oci_close($conn);
require_once(__DIR__ . "/../includes/footer.inc.php");
?>
