<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

require_once(__DIR__ . "/../includes/session.inc.php");
require_once(__DIR__ . "/../includes/auth.inc.php");
require_once(__DIR__ . "/../includes/roles.inc.php");
require_once(__DIR__ . "/../includes/db.inc.php");
require_once(__DIR__ . "/../includes/fonctions.inc.php");

require_role(["entretien", "responsable"]);

$conn = db_connect();

$user_zone = $_SESSION["id_zone"] ?? "";

if ($user_zone === "") {
    die("Zone introuvable dans la session.");
}

$sqlZone = "SELECT id_zone, nom_zone
            FROM zone
            WHERE id_zone = :id_zone";

$stmtZone = oci_parse($conn, $sqlZone);
oci_bind_by_name($stmtZone, ":id_zone", $user_zone);
oci_execute($stmtZone);

$zone = oci_fetch_assoc($stmtZone);

if (!$zone) {
    oci_free_statement($stmtZone);
    oci_close($conn);
    die("Zone introuvable.");
}

$sqlPersonnel = "SELECT id_perso,
                        nom_perso,
                        pren_perso,
                        type_personnel,
                        salaire,
                        TO_CHAR(dateentre_perso, 'DD/MM/YYYY') AS dateentre_perso
                 FROM personnel
                 WHERE id_zone = :id_zone
                 ORDER BY nom_perso, pren_perso";

$stmtPersonnel = oci_parse($conn, $sqlPersonnel);
oci_bind_by_name($stmtPersonnel, ":id_zone", $user_zone);
oci_execute($stmtPersonnel);

$page_title = "Ma zone";
require_once(__DIR__ . "/../includes/header.inc.php");
?>

<h2>Informations de ma zone</h2>

<div class="info-box">
    <h3>Zone</h3>
    <p><strong>ID zone :</strong> <?= h($zone["ID_ZONE"]) ?></p>
    <p><strong>Nom zone :</strong> <?= h($zone["NOM_ZONE"]) ?></p>
</div>

<div class="section-bloc" style="margin-top:20px;">
    <h3>Personnel de la zone</h3>

    <table>
        <tr>
            <th>ID</th>
            <th>Nom</th>
            <th>Prénom</th>
            <th>Rôle</th>
            <th>Date d'entrée</th>
            <th>Salaire</th>
        </tr>

        <?php $nb = 0; ?>
        <?php while ($row = oci_fetch_assoc($stmtPersonnel)): $nb++; ?>
            <tr>
                <td><?= h($row["ID_PERSO"]) ?></td>
                <td><?= h($row["NOM_PERSO"]) ?></td>
                <td><?= h($row["PREN_PERSO"]) ?></td>
                <td><?= h($row["TYPE_PERSONNEL"]) ?></td>
                <td><?= h($row["DATEENTRE_PERSO"]) ?></td>
                <td><?= h($row["SALAIRE"]) ?></td>
            </tr>
        <?php endwhile; ?>
    </table>

    <?php if ($nb === 0): ?>
        <div class="message error" style="margin-top:20px;">
            Aucun personnel trouvé dans votre zone.
        </div>
    <?php endif; ?>
</div>

<?php
oci_free_statement($stmtZone);
oci_free_statement($stmtPersonnel);
oci_close($conn);

require_once(__DIR__ . "/../includes/footer.inc.php");
?>
