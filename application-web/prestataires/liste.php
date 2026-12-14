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

$prestataire = trim($_GET["prestataire"] ?? "");

$sql = "SELECT id_prest,
               nom_prest,
               pren_prest
        FROM prestataire
        WHERE (:prestataire IS NULL
               OR LOWER(id_prest) LIKE '%' || LOWER(:prestataire) || '%'
               OR LOWER(nom_prest) LIKE '%' || LOWER(:prestataire) || '%'
               OR LOWER(pren_prest) LIKE '%' || LOWER(:prestataire) || '%')
        ORDER BY nom_prest, pren_prest";

$stmt = oci_parse($conn, $sql);

if (!$stmt) {
    $e = oci_error($conn);
    die("Erreur SQL préparation : " . htmlentities($e["message"], ENT_QUOTES, 'UTF-8'));
}

$prestataire_bind = ($prestataire === "") ? null : $prestataire;
oci_bind_by_name($stmt, ":prestataire", $prestataire_bind);

if (!oci_execute($stmt)) {
    $e = oci_error($stmt);
    die("Erreur SQL exécution : " . htmlentities($e["message"], ENT_QUOTES, 'UTF-8'));
}

$page_title = "Liste des prestataires";
require_once(__DIR__ . "/../includes/header.inc.php");
?>

<h2>Liste des prestataires</h2>

<form method="get" action="">
    <label for="prestataire">ID, nom ou prénom</label>
    <input type="text" name="prestataire" id="prestataire" value="<?= h($prestataire) ?>">

    <button type="submit">Rechercher</button>
    <a class="btn" href="liste.php">Réinitialiser</a>
</form>

<table style="margin-top:20px;">
    <tr>
        <th>ID prestataire</th>
        <th>Nom</th>
        <th>Prénom</th>
    </tr>

    <?php $nb = 0; while ($row = oci_fetch_assoc($stmt)): $nb++; ?>
        <tr>
            <td><?= h($row["ID_PREST"]) ?></td>
            <td><?= h($row["NOM_PREST"]) ?></td>
            <td><?= h($row["PREN_PREST"]) ?></td>
        </tr>
    <?php endwhile; ?>
</table>

<?php if ($nb === 0): ?>
    <div class="message error" style="margin-top:20px;">
        Aucun prestataire trouvé.
    </div>
<?php endif; ?>

<?php
oci_free_statement($stmt);
oci_close($conn);
require_once(__DIR__ . "/../includes/footer.inc.php");
?>