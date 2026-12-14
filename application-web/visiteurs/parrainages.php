<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

require_once(__DIR__ . "/../includes/session.inc.php");
require_once(__DIR__ . "/../includes/auth.inc.php");
require_once(__DIR__ . "/../includes/roles.inc.php");
require_once(__DIR__ . "/../includes/db.inc.php");
require_once(__DIR__ . "/../includes/fonctions.inc.php");

require_role(["responsable", "accueil"]);

$conn = db_connect();

$visiteur = trim($_GET["visiteur"] ?? "");
$animal = trim($_GET["animal"] ?? "");
$niveau = trim($_GET["niveau"] ?? "");

$sql = "
    SELECT p.id_visiteur,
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
    WHERE (:visiteur IS NULL
           OR LOWER(v.nom_visit) LIKE '%' || LOWER(:visiteur) || '%'
           OR LOWER(v.pren_visit) LIKE '%' || LOWER(:visiteur) || '%'
           OR LOWER(p.id_visiteur) LIKE '%' || LOWER(:visiteur) || '%')
      AND (:animal IS NULL
           OR LOWER(a.nom_animal) LIKE '%' || LOWER(:animal) || '%'
           OR LOWER(p.id_animal) LIKE '%' || LOWER(:animal) || '%')
      AND (:niveau IS NULL
           OR LOWER(p.niveau) LIKE '%' || LOWER(:niveau) || '%')
    ORDER BY v.nom_visit, a.nom_animal
";

$stmt = oci_parse($conn, $sql);

$visiteur_bind = ($visiteur === "") ? null : $visiteur;
$animal_bind = ($animal === "") ? null : $animal;
$niveau_bind = ($niveau === "") ? null : $niveau;

oci_bind_by_name($stmt, ":visiteur", $visiteur_bind);
oci_bind_by_name($stmt, ":animal", $animal_bind);
oci_bind_by_name($stmt, ":niveau", $niveau_bind);

oci_execute($stmt);

$page_title = "Parrainages";
require_once(__DIR__ . "/../includes/header.inc.php");
?>

<h2>Parrainages des visiteurs</h2>

<form method="get" action="">
    <label for="visiteur">Visiteur</label>
    <input type="text" name="visiteur" id="visiteur" value="<?= h($visiteur) ?>">

    <label for="animal">Animal</label>
    <input type="text" name="animal" id="animal" value="<?= h($animal) ?>">

    <label for="niveau">Niveau</label>
    <input type="text" name="niveau" id="niveau" value="<?= h($niveau) ?>">

    <button type="submit">Rechercher</button>
    <a class="btn" href="parrainages.php">Réinitialiser</a>
</form>

<p style="margin-top:20px;">
    <a class="btn" href="liste.php">Retour visiteurs</a>
</p>

<table>
    <tr>
        <th>Visiteur</th>
        <th>ID visiteur</th>
        <th>Animal</th>
        <th>ID animal</th>
        <th>ID contribution</th>
        <th>Libellé</th>
        <th>Montant</th>
        <th>Niveau</th>
    </tr>

    <?php
    $nb = 0;
    while ($row = oci_fetch_assoc($stmt)):
        $nb++;
    ?>
        <tr>
            <td><?= h($row["PREN_VISIT"]) ?> <?= h($row["NOM_VISIT"]) ?></td>
            <td><?= h($row["ID_VISITEUR"]) ?></td>
            <td><?= h($row["NOM_ANIMAL"]) ?></td>
            <td><?= h($row["ID_ANIMAL"]) ?></td>
            <td><?= h($row["ID_CONTR"]) ?></td>
            <td><?= h($row["LIBELLE"]) ?></td>
            <td><?= h($row["MONTANT"]) ?></td>
            <td><?= h($row["NIVEAU"]) ?></td>
        </tr>
    <?php endwhile; ?>
</table>

<?php if ($nb === 0): ?>
    <div class="message error" style="margin-top:20px;">
        Aucun parrainage trouvé.
    </div>
<?php endif; ?>

<?php
oci_free_statement($stmt);
oci_close($conn);
require_once(__DIR__ . "/../includes/footer.inc.php");
?>
