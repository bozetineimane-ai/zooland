<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

require_once(__DIR__ . "/../includes/session.inc.php");
require_once(__DIR__ . "/../includes/auth.inc.php");
require_once(__DIR__ . "/../includes/roles.inc.php");
require_once(__DIR__ . "/../includes/db.inc.php");
require_once(__DIR__ . "/../includes/fonctions.inc.php");

require_role(["responsable", "entretien"]);

$conn = db_connect();

$nature = trim($_GET["nature"] ?? "");
$personnel = trim($_GET["personnel"] ?? "");
$prestataire = trim($_GET["prestataire"] ?? "");

$sql = "SELECT r.id_repar,
               r.nature_repar,
               p.id_perso,
               p.pren_perso,
               p.nom_perso,
               pr.id_prest,
               pr.pren_prest,
               pr.nom_prest
        FROM reparation r
        LEFT JOIN effectuer ef ON r.id_repar = ef.id_repar
        LEFT JOIN personnel p ON ef.id_perso = p.id_perso
        LEFT JOIN intervenir i ON r.id_repar = i.id_repar
        LEFT JOIN prestataire pr ON i.id_prest = pr.id_prest
        WHERE 1=1";

if ($nature !== "") {
    $sql .= " AND (LOWER(r.nature_repar) LIKE '%' || LOWER(:nature) || '%'
                   OR LOWER(r.id_repar) LIKE '%' || LOWER(:nature) || '%')";
}

if ($personnel !== "") {
    $sql .= " AND (LOWER(p.nom_perso) LIKE '%' || LOWER(:personnel) || '%'
                   OR LOWER(p.pren_perso) LIKE '%' || LOWER(:personnel) || '%'
                   OR LOWER(p.id_perso) LIKE '%' || LOWER(:personnel) || '%')";
}

if ($prestataire !== "") {
    $sql .= " AND (LOWER(pr.nom_prest) LIKE '%' || LOWER(:prestataire) || '%'
                   OR LOWER(pr.pren_prest) LIKE '%' || LOWER(:prestataire) || '%'
                   OR LOWER(pr.id_prest) LIKE '%' || LOWER(:prestataire) || '%')";
}

$sql .= " ORDER BY r.id_repar";

$stmt = oci_parse($conn, $sql);

if (!$stmt) {
    $e = oci_error($conn);
    die("Erreur SQL préparation : " . htmlentities($e["message"], ENT_QUOTES, 'UTF-8'));
}

if ($nature !== "") {
    oci_bind_by_name($stmt, ":nature", $nature);
}

if ($personnel !== "") {
    oci_bind_by_name($stmt, ":personnel", $personnel);
}

if ($prestataire !== "") {
    oci_bind_by_name($stmt, ":prestataire", $prestataire);
}

if (!oci_execute($stmt)) {
    $e = oci_error($stmt);
    die("Erreur SQL exécution : " . htmlentities($e["message"], ENT_QUOTES, 'UTF-8'));
}

$page_title = "Réparations";
require_once(__DIR__ . "/../includes/header.inc.php");
?>

<h2>Réparations</h2>

<?php if (isset($_GET["added"]) && $_GET["added"] == "1"): ?>
    <div class="message success">Réparation ajoutée avec succès.</div>
<?php endif; ?>

<?php if (isset($_GET["updated"]) && $_GET["updated"] == "1"): ?>
    <div class="message success">Réparation modifiée avec succès.</div>
<?php endif; ?>

<?php if (isset($_GET["deleted"]) && $_GET["deleted"] == "1"): ?>
    <div class="message success">Réparation supprimée avec succès.</div>
<?php endif; ?>

<form method="get" action="">
    <label for="nature">Nature ou ID réparation</label>
    <input type="text" name="nature" id="nature" value="<?= h($nature) ?>">

    <label for="personnel">Personnel</label>
    <input type="text" name="personnel" id="personnel" value="<?= h($personnel) ?>">

    <label for="prestataire">Prestataire</label>
    <input type="text" name="prestataire" id="prestataire" value="<?= h($prestataire) ?>">

    <button type="submit">Rechercher</button>
    <a class="btn" href="liste.php">Réinitialiser</a>
</form>

<p style="margin-top:20px;">
    <a class="btn" href="ajouter.php">Ajouter une réparation</a>
</p>

<table>
    <tr>
        <th>ID réparation</th>
        <th>Nature</th>
        <th>Personnel</th>
        <th>Prestataire</th>
        <th>Actions</th>
    </tr>

    <?php $nb = 0; ?>
    <?php while ($row = oci_fetch_assoc($stmt)): $nb++; ?>
        <tr>
            <td><?= h($row["ID_REPAR"]) ?></td>
            <td><?= h($row["NATURE_REPAR"]) ?></td>
            <td>
                <?php if (!empty($row["ID_PERSO"])): ?>
                    <?= h($row["PREN_PERSO"]) ?> <?= h($row["NOM_PERSO"]) ?> (<?= h($row["ID_PERSO"]) ?>)
                <?php else: ?>
                    -
                <?php endif; ?>
            </td>
            <td>
                <?php if (!empty($row["ID_PREST"])): ?>
                    <?= h($row["PREN_PREST"]) ?> <?= h($row["NOM_PREST"]) ?> (<?= h($row["ID_PREST"]) ?>)
                <?php else: ?>
                    -
                <?php endif; ?>
            </td>
            <td>
                <a href="modifier.php?id=<?= urlencode($row["ID_REPAR"]) ?>">Modifier</a>
                | <a href="supprimer.php?id=<?= urlencode($row["ID_REPAR"]) ?>" onclick="return confirm('Voulez-vous vraiment supprimer cette réparation ?');">Supprimer</a>
            </td>
        </tr>
    <?php endwhile; ?>
</table>

<?php if ($nb === 0): ?>
    <div class="message error" style="margin-top:20px;">
        Aucune réparation trouvée.
    </div>
<?php endif; ?>

<?php
oci_free_statement($stmt);
oci_close($conn);
require_once(__DIR__ . "/../includes/footer.inc.php");
?>