<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

require_once(__DIR__ . "/../includes/session.inc.php");
require_once(__DIR__ . "/../includes/auth.inc.php");
require_once(__DIR__ . "/../includes/roles.inc.php");
require_once(__DIR__ . "/../includes/db.inc.php");
require_once(__DIR__ . "/../includes/fonctions.inc.php");

require_role(["responsable", "entretien", "veterinaire"]);

$conn = db_connect();

$perso   = trim($_GET["perso"] ?? "");
$poste   = trim($_GET["poste"] ?? "");
$encours = trim($_GET["encours"] ?? "");

$is_entretien = has_role(["entretien"]);
$user_zone = $_SESSION["id_zone"] ?? "";

$sql = "SELECT h.id_hist,
               TO_CHAR(h.date_debut, 'DD/MM/YYYY') AS date_debut,
               TO_CHAR(h.date_fin, 'DD/MM/YYYY') AS date_fin,
               h.poste_occupe,
               p.id_perso,
               p.nom_perso,
               p.pren_perso,
               p.type_personnel
        FROM historique h
        JOIN personnel p ON h.id_perso = p.id_perso
        WHERE 1=1";

if ($perso !== "") {
    $sql .= " AND (
                LOWER(p.id_perso) LIKE '%' || LOWER(:perso) || '%'
                OR LOWER(p.nom_perso) LIKE '%' || LOWER(:perso) || '%'
                OR LOWER(p.pren_perso) LIKE '%' || LOWER(:perso) || '%'
              )";
}

if ($poste !== "") {
    $sql .= " AND LOWER(h.poste_occupe) LIKE '%' || LOWER(:poste) || '%'";
}

if ($encours === "1") {
    $sql .= " AND h.date_fin IS NULL";
}

if ($is_entretien) {
    $sql .= " AND p.id_zone = :user_zone";
}

$sql .= " ORDER BY p.nom_perso, p.pren_perso, h.date_debut DESC";

$stmt = oci_parse($conn, $sql);

if ($perso !== "") {
    oci_bind_by_name($stmt, ":perso", $perso);
}

if ($poste !== "") {
    oci_bind_by_name($stmt, ":poste", $poste);
}

if ($is_entretien) {
    oci_bind_by_name($stmt, ":user_zone", $user_zone);
}

if (!oci_execute($stmt)) {
    $e = oci_error($stmt);
    die("Erreur SQL exécution : " . htmlentities($e["message"], ENT_QUOTES, 'UTF-8'));
}

$page_title = "Historique des emplois";
require_once(__DIR__ . "/../includes/header.inc.php");
?>

<h2>Historique des postes occupés par un employé</h2>

<form method="get" action="">
    <label for="perso">Employé (ID, nom ou prénom)</label>
    <input type="text" name="perso" id="perso" value="<?= h($perso) ?>">

    <label for="poste">Poste occupé</label>
    <input type="text" name="poste" id="poste" value="<?= h($poste) ?>">

    <label>
        <input type="checkbox" name="encours" value="1" <?= ($encours === "1") ? 'checked' : '' ?>>
        Postes en cours uniquement
    </label>

    <button type="submit">Rechercher</button>
    <a class="btn" href="emplois.php">Réinitialiser</a>
</form>

<?php if (has_role(["responsable"])): ?>
    <p style="margin-top:20px;">
        <a class="btn" href="ajouter.php">+ Ajouter un historique</a>
    </p>
<?php endif; ?>

<table style="margin-top:20px;">
    <tr>
        <th>ID historique</th>
        <th>Employé</th>
        <th>ID employé</th>
        <th>Rôle actuel</th>
        <th>Poste occupé</th>
        <th>Date début</th>
        <th>Date fin</th>
        <?php if (has_role(["responsable"])): ?>
            <th>Actions</th>
        <?php endif; ?>
    </tr>

    <?php $nb = 0; ?>
    <?php while ($row = oci_fetch_assoc($stmt)): $nb++; ?>
        <tr>
            <td><?= h($row["ID_HIST"]) ?></td>
            <td><?= h($row["PREN_PERSO"]) ?> <?= h($row["NOM_PERSO"]) ?></td>
            <td><?= h($row["ID_PERSO"]) ?></td>
            <td><?= h($row["TYPE_PERSONNEL"]) ?></td>
            <td><?= h($row["POSTE_OCCUPE"]) ?></td>
            <td><?= h($row["DATE_DEBUT"]) ?></td>
            <td>
                <?php if (!empty($row["DATE_FIN"])): ?>
                    <?= h($row["DATE_FIN"]) ?>
                <?php else: ?>
                    <span style="color:green; font-weight:bold;">EN COURS</span>
                <?php endif; ?>
            </td>
            <?php if (has_role(["responsable"])): ?>
                <td>
                    <a href="ajouter.php?id_perso=<?= urlencode($row["ID_PERSO"]) ?>">Ajouter pour ce personnel</a> |
                    <a href="modifier.php?id=<?= urlencode($row["ID_HIST"]) ?>">Modifier</a> |
                    <a href="supprimer.php?id=<?= urlencode($row["ID_HIST"]) ?>" onclick="return confirm('Voulez-vous vraiment supprimer cet historique ?');">Supprimer</a>
                </td>
            <?php endif; ?>
        </tr>
    <?php endwhile; ?>
</table>

<?php if ($nb === 0): ?>
    <div class="message error" style="margin-top:20px;">
        Aucun historique trouvé pour cette recherche.
    </div>
<?php endif; ?>

<?php
oci_free_statement($stmt);
oci_close($conn);
require_once(__DIR__ . "/../includes/footer.inc.php");
?>
