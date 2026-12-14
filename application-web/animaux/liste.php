<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

require_once(__DIR__ . "/../includes/session.inc.php");
require_once(__DIR__ . "/../includes/auth.inc.php");
require_once(__DIR__ . "/../includes/roles.inc.php");
require_once(__DIR__ . "/../includes/db.inc.php");
require_once(__DIR__ . "/../includes/fonctions.inc.php");

require_role(["responsable", "soigneur", "soigneur_chef", "veterinaire"]);

$conn = db_connect();

$nom    = trim($_GET["nom"] ?? "");
$espece = trim($_GET["espece"] ?? "");
$zone   = trim($_GET["zone"] ?? "");

$user_id   = $_SESSION["user_id"] ?? "";
$user_role = strtolower($_SESSION["role"] ?? "");
$user_zone = $_SESSION["id_zone"] ?? "";

$sql = "SELECT a.id_animal,
               a.nom_animal,
               TO_CHAR(a.date_naissance, 'DD/MM/YYYY') AS date_naissance,
               a.poids,
               a.regime_alimentaire,
               e.nom_usuel,
               z.nom_zone,
               p.nom_perso,
               p.pren_perso
        FROM animal a
        JOIN espece e ON a.id_espece = e.id_espece
        JOIN enclos en ON a.id_enclos = en.id_enclos
        JOIN zone z ON en.id_zone = z.id_zone
        JOIN personnel p ON a.id_perso = p.id_perso
        WHERE 1=1";

if ($user_role === "soigneur") {
    $sql .= " AND a.id_perso = :user_id";
} elseif ($user_role === "soigneur_chef") {
    $sql .= " AND z.id_zone = :user_zone";
}

if ($nom !== "") {
    $sql .= " AND LOWER(a.nom_animal) LIKE '%' || LOWER(:nom) || '%'";
}

if ($espece !== "") {
    $sql .= " AND LOWER(e.nom_usuel) LIKE '%' || LOWER(:espece) || '%'";
}

if ($zone !== "") {
    $sql .= " AND LOWER(z.nom_zone) LIKE '%' || LOWER(:zone) || '%'";
}

$sql .= " ORDER BY a.nom_animal";

$stmt = oci_parse($conn, $sql);

if ($user_role === "soigneur") {
    oci_bind_by_name($stmt, ":user_id", $user_id);
} elseif ($user_role === "soigneur_chef") {
    oci_bind_by_name($stmt, ":user_zone", $user_zone);
}

if ($nom !== "") {
    oci_bind_by_name($stmt, ":nom", $nom);
}

if ($espece !== "") {
    oci_bind_by_name($stmt, ":espece", $espece);
}

if ($zone !== "") {
    oci_bind_by_name($stmt, ":zone", $zone);
}

oci_execute($stmt);

$page_title = "Liste des animaux";
require_once(__DIR__ . "/../includes/header.inc.php");
?>

<h2>Animaux du zoo</h2>

<?php if (isset($_GET["deleted"]) && $_GET["deleted"] == "1"): ?>
    <div class="message success">Animal supprimé avec succès.</div>
<?php endif; ?>

<?php if (isset($_GET["added"]) && $_GET["added"] == "1"): ?>
    <div class="message success">Animal ajouté avec succès.</div>
<?php endif; ?>

<?php if (isset($_GET["updated"]) && $_GET["updated"] == "1"): ?>
    <div class="message success">Animal modifié avec succès.</div>
<?php endif; ?>

<form method="get" action="">
    <label for="nom">Nom de l'animal</label>
    <input type="text" name="nom" id="nom" value="<?= h($nom) ?>">

    <label for="espece">Espèce</label>
    <input type="text" name="espece" id="espece" value="<?= h($espece) ?>">

    <label for="zone">Zone</label>
    <input type="text" name="zone" id="zone" value="<?= h($zone) ?>">

    <button type="submit">Rechercher</button>
    <a class="btn" href="liste.php">Réinitialiser</a>
</form>

<?php if (has_role(["responsable", "soigneur_chef"])): ?>
    <p style="margin-top:20px;">
        <a class="btn" href="ajouter.php">+ Ajouter un animal</a>
    </p>
<?php endif; ?>

<table style="margin-top:20px;">
    <tr>
        <th>ID</th>
        <th>Nom</th>
        <th>Espèce</th>
        <th>Date de naissance</th>
        <th>Poids</th>
        <th>Régime</th>
        <th>Zone</th>
        <th>Soigneur</th>
        <th>Actions</th>
    </tr>

    <?php $nb = 0; while ($row = oci_fetch_assoc($stmt)): $nb++; ?>
        <tr>
            <td><?= h($row["ID_ANIMAL"]) ?></td>
            <td><a href="detail.php?id=<?= urlencode($row["ID_ANIMAL"]) ?>"><?= h($row["NOM_ANIMAL"]) ?></a></td>
            <td><?= h($row["NOM_USUEL"]) ?></td>
            <td><?= h($row["DATE_NAISSANCE"]) ?></td>
            <td><?= h($row["POIDS"]) ?></td>
            <td><?= h($row["REGIME_ALIMENTAIRE"]) ?></td>
            <td><?= h($row["NOM_ZONE"]) ?></td>
            <td><?= h($row["PREN_PERSO"]) ?> <?= h($row["NOM_PERSO"]) ?></td>
            <td>
                <a href="detail.php?id=<?= urlencode($row["ID_ANIMAL"]) ?>">Voir</a>
                <?php if (has_role(["responsable", "soigneur_chef"])): ?>
                    | <a href="modifier.php?id=<?= urlencode($row["ID_ANIMAL"]) ?>">Modifier</a>
                    | <a href="supprimer.php?id=<?= urlencode($row["ID_ANIMAL"]) ?>" onclick="return confirm('Voulez-vous vraiment supprimer cet animal ?');">Supprimer</a>
                <?php endif; ?>
            </td>
        </tr>
    <?php endwhile; ?>
</table>

<?php if ($nb === 0): ?>
    <div class="message error" style="margin-top:20px;">
        Aucun animal trouvé pour cette recherche.
    </div>
<?php endif; ?>

<?php
oci_free_statement($stmt);
oci_close($conn);
require_once(__DIR__ . "/../includes/footer.inc.php");
?>
