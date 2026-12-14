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
$prestation = trim($_GET["prestation"] ?? "");

$sql = "
    SELECT v.id_visiteur,
           v.nom_visit,
           v.pren_visit,
           p.id_contr,
           pr.id_prestation,
           pr.libelle_prestation
    FROM visiteur v
    JOIN parrainer pa ON v.id_visiteur = pa.id_visiteur
    JOIN donner_acces p ON pa.id_contr = p.id_contr
    JOIN prestation pr ON p.id_prestation = pr.id_prestation
    WHERE (:visiteur IS NULL
           OR LOWER(v.nom_visit) LIKE '%' || LOWER(:visiteur) || '%'
           OR LOWER(v.pren_visit) LIKE '%' || LOWER(:visiteur) || '%'
           OR LOWER(v.id_visiteur) LIKE '%' || LOWER(:visiteur) || '%')
      AND (:prestation IS NULL
           OR LOWER(pr.libelle_prestation) LIKE '%' || LOWER(:prestation) || '%'
           OR LOWER(pr.id_prestation) LIKE '%' || LOWER(:prestation) || '%')
    ORDER BY v.nom_visit, pr.libelle_prestation
";

$stmt = oci_parse($conn, $sql);

$visiteur_bind = ($visiteur === "") ? null : $visiteur;
$prestation_bind = ($prestation === "") ? null : $prestation;

oci_bind_by_name($stmt, ":visiteur", $visiteur_bind);
oci_bind_by_name($stmt, ":prestation", $prestation_bind);

oci_execute($stmt);

$page_title = "Prestations visiteurs";
require_once(__DIR__ . "/../includes/header.inc.php");
?>

<h2>Prestations obtenues par les visiteurs</h2>

<form method="get" action="">
    <label for="visiteur">Visiteur</label>
    <input type="text" name="visiteur" id="visiteur" value="<?= h($visiteur) ?>">

    <label for="prestation">Prestation</label>
    <input type="text" name="prestation" id="prestation" value="<?= h($prestation) ?>">

    <button type="submit">Rechercher</button>
    <a class="btn" href="prestations.php">Réinitialiser</a>
</form>

<p style="margin-top:20px;">
    <a class="btn" href="liste.php">Retour visiteurs</a>
</p>

<table>
    <tr>
        <th>Visiteur</th>
        <th>ID visiteur</th>
        <th>ID contribution</th>
        <th>ID prestation</th>
        <th>Libellé prestation</th>
    </tr>

    <?php
    $nb = 0;
    while ($row = oci_fetch_assoc($stmt)):
        $nb++;
    ?>
        <tr>
            <td><?= h($row["PREN_VISIT"]) ?> <?= h($row["NOM_VISIT"]) ?></td>
            <td><?= h($row["ID_VISITEUR"]) ?></td>
            <td><?= h($row["ID_CONTR"]) ?></td>
            <td><?= h($row["ID_PRESTATION"]) ?></td>
            <td><?= h($row["LIBELLE_PRESTATION"]) ?></td>
        </tr>
    <?php endwhile; ?>
</table>

<?php if ($nb === 0): ?>
    <div class="message error" style="margin-top:20px;">
        Aucune prestation trouvée.
    </div>
<?php endif; ?>

<?php
oci_free_statement($stmt);
oci_close($conn);
require_once(__DIR__ . "/../includes/footer.inc.php");
?>
