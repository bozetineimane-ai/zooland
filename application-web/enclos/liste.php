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

$enclos = trim($_GET["enclos"] ?? "");
$zone = trim($_GET["zone"] ?? "");

$sql = "SELECT e.id_enclos,
               z.id_zone,
               z.nom_zone
        FROM enclos e
        LEFT JOIN zone z ON e.id_zone = z.id_zone
        WHERE (:enclos IS NULL
               OR LOWER(e.id_enclos) LIKE '%' || LOWER(:enclos) || '%')
          AND (:zone IS NULL
               OR LOWER(z.id_zone) LIKE '%' || LOWER(:zone) || '%'
               OR LOWER(z.nom_zone) LIKE '%' || LOWER(:zone) || '%')
        ORDER BY e.id_enclos";

$stmt = oci_parse($conn, $sql);

if (!$stmt) {
    $e = oci_error($conn);
    die("Erreur SQL préparation : " . htmlentities($e["message"], ENT_QUOTES, 'UTF-8'));
}

$enclos_bind = ($enclos === "") ? null : $enclos;
$zone_bind = ($zone === "") ? null : $zone;

oci_bind_by_name($stmt, ":enclos", $enclos_bind);
oci_bind_by_name($stmt, ":zone", $zone_bind);

if (!oci_execute($stmt)) {
    $e = oci_error($stmt);
    die("Erreur SQL exécution : " . htmlentities($e["message"], ENT_QUOTES, 'UTF-8'));
}

$page_title = "Liste des enclos";
require_once(__DIR__ . "/../includes/header.inc.php");
?>

<h2>Liste des enclos</h2>

<form method="get" action="">
    <label for="enclos">ID enclos</label>
    <input type="text" name="enclos" id="enclos" value="<?= h($enclos) ?>">

    <label for="zone">Zone</label>
    <input type="text" name="zone" id="zone" value="<?= h($zone) ?>">

    <button type="submit">Rechercher</button>
    <a class="btn" href="liste.php">Réinitialiser</a>
</form>

<table style="margin-top:20px;">
    <tr>
        <th>ID enclos</th>
        <th>ID zone</th>
        <th>Zone</th>
    </tr>

    <?php $nb = 0; while ($row = oci_fetch_assoc($stmt)): $nb++; ?>
        <tr>
            <td><?= h($row["ID_ENCLOS"]) ?></td>
            <td><?= h($row["ID_ZONE"]) ?></td>
            <td><?= h($row["NOM_ZONE"]) ?></td>
        </tr>
    <?php endwhile; ?>
</table>

<?php if ($nb === 0): ?>
    <div class="message error" style="margin-top:20px;">
        Aucun enclos trouvé.
    </div>
<?php endif; ?>

<?php
oci_free_statement($stmt);
oci_close($conn);
require_once(__DIR__ . "/../includes/footer.inc.php");
?>