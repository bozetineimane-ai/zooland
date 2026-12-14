<?php
require_once(__DIR__ . "/../../includes/session.inc.php");
require_once(__DIR__ . "/../../includes/auth.inc.php");
require_once(__DIR__ . "/../../includes/roles.inc.php");
require_once(__DIR__ . "/../../includes/db.inc.php");
require_once(__DIR__ . "/../../includes/fonctions.inc.php");

require_role(["responsable"]);

$conn = db_connect();

$nom = trim($_GET["nom"] ?? "");
$role = trim($_GET["role"] ?? "");
$zone = trim($_GET["zone"] ?? "");

$sql = "SELECT p.id_perso,
               p.nom_perso,
               p.pren_perso,
               p.type_personnel,
               p.salaire,
               TO_CHAR(p.dateentre_perso, 'DD/MM/YYYY') AS dateentre_perso,
               z.nom_zone
        FROM personnel p
        LEFT JOIN zone z ON p.id_zone = z.id_zone
        WHERE (:nom IS NULL OR LOWER(p.nom_perso) LIKE '%' || LOWER(:nom) || '%' OR LOWER(p.pren_perso) LIKE '%' || LOWER(:nom) || '%')
          AND (:role IS NULL OR LOWER(p.type_personnel) LIKE '%' || LOWER(:role) || '%')
          AND (:zone IS NULL OR LOWER(z.nom_zone) LIKE '%' || LOWER(:zone) || '%')
        ORDER BY p.nom_perso, p.pren_perso";

$stmt = oci_parse($conn, $sql);

$nom_bind = ($nom === "") ? null : $nom;
$role_bind = ($role === "") ? null : $role;
$zone_bind = ($zone === "") ? null : $zone;

oci_bind_by_name($stmt, ":nom", $nom_bind);
oci_bind_by_name($stmt, ":role", $role_bind);
oci_bind_by_name($stmt, ":zone", $zone_bind);

oci_execute($stmt);

$page_title = "Liste du personnel";
require_once(__DIR__ . "/../../includes/header.inc.php");
?>

<h2>Gestion du personnel</h2>

<?php if (isset($_GET["deleted"]) && $_GET["deleted"] == "1"): ?>
    <div class="message success">Personnel supprimé avec succès.</div>
<?php endif; ?>

<form method="get" action="">
    <label for="nom">Nom ou prénom</label>
    <input type="text" name="nom" id="nom" value="<?= h($nom) ?>">

    <label for="role">Rôle</label>
    <input type="text" name="role" id="role" value="<?= h($role) ?>">

    <label for="zone">Zone</label>
    <input type="text" name="zone" id="zone" value="<?= h($zone) ?>">

    <button type="submit">Rechercher</button>
    <a class="btn" href="liste.php">Réinitialiser</a>
</form>

<p style="margin-top:20px;">
    <a class="btn" href="ajouter.php">Ajouter un personnel</a>
</p>

<table>
    <tr>
        <th>ID</th>
        <th>Nom</th>
        <th>Prénom</th>
        <th>Rôle</th>
        <th>Salaire</th>
        <th>Date d'entrée</th>
        <th>Zone</th>
        <th>Actions</th>
    </tr>

    <?php
    $nb = 0;
    while ($row = oci_fetch_assoc($stmt)):
        $nb++;
    ?>
        <tr>
            <td><?= h($row["ID_PERSO"]) ?></td>
            <td><?= h($row["NOM_PERSO"]) ?></td>
            <td><?= h($row["PREN_PERSO"]) ?></td>
            <td><?= h($row["TYPE_PERSONNEL"]) ?></td>
            <td><?= h($row["SALAIRE"]) ?></td>
            <td><?= h($row["DATEENTRE_PERSO"]) ?></td>
            <td><?= h($row["NOM_ZONE"]) ?></td>
            <td>
                <a href="detail.php?id=<?= urlencode($row["ID_PERSO"]) ?>">Voir</a> |
                <a href="modifier.php?id=<?= urlencode($row["ID_PERSO"]) ?>">Modifier</a> |
                <a href="supprimer.php?id=<?= urlencode($row["ID_PERSO"]) ?>" onclick="return confirm('Voulez-vous vraiment supprimer ce personnel ?');">Supprimer</a>
            </td>
        </tr>
    <?php endwhile; ?>
</table>

<?php if ($nb === 0): ?>
    <div class="message error" style="margin-top:20px;">
        Aucun personnel trouvé.
    </div>
<?php endif; ?>

<?php
oci_free_statement($stmt);
oci_close($conn);
require_once(__DIR__ . "/../../includes/footer.inc.php");
?>
