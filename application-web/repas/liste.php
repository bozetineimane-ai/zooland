<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

require_once(__DIR__ . "/../includes/session.inc.php");
require_once(__DIR__ . "/../includes/auth.inc.php");
require_once(__DIR__ . "/../includes/roles.inc.php");
require_once(__DIR__ . "/../includes/db.inc.php");
require_once(__DIR__ . "/../includes/fonctions.inc.php");

require_role(["responsable", "soigneur", "veterinaire", "soigneur_chef"]);

$conn = db_connect();

$animal = trim($_GET["animal"] ?? "");
$nourriture = trim($_GET["nourriture"] ?? "");
$date_repas = trim($_GET["date_repas"] ?? "");

$sql = "SELECT ROWIDTOCHAR(m.ROWID) AS RID,
               m.id_animal,
               a.nom_animal,
               m.id_nourriture,
               n.type_nourriture,
               TO_CHAR(m.date_repas, 'DD/MM/YYYY') AS date_repas,
               m.dose_nourriture
        FROM manger m
        JOIN animal a ON m.id_animal = a.id_animal
        JOIN nourriture n ON m.id_nourriture = n.id_nourriture
        WHERE (:animal IS NULL
               OR LOWER(a.nom_animal) LIKE '%' || LOWER(:animal) || '%'
               OR LOWER(m.id_animal) LIKE '%' || LOWER(:animal) || '%')
          AND (:nourriture IS NULL
               OR LOWER(n.type_nourriture) LIKE '%' || LOWER(:nourriture) || '%'
               OR LOWER(m.id_nourriture) LIKE '%' || LOWER(:nourriture) || '%')
          AND (:date_repas IS NULL
               OR TO_CHAR(m.date_repas, 'YYYY-MM-DD') = :date_repas)
        ORDER BY m.date_repas DESC, a.nom_animal";

$stmt = oci_parse($conn, $sql);

if (!$stmt) {
    $e = oci_error($conn);
    die("Erreur SQL préparation : " . htmlentities($e["message"], ENT_QUOTES, 'UTF-8'));
}

$animal_bind = ($animal === "") ? null : $animal;
$nourriture_bind = ($nourriture === "") ? null : $nourriture;
$date_repas_bind = ($date_repas === "") ? null : $date_repas;

oci_bind_by_name($stmt, ":animal", $animal_bind);
oci_bind_by_name($stmt, ":nourriture", $nourriture_bind);
oci_bind_by_name($stmt, ":date_repas", $date_repas_bind);

if (!oci_execute($stmt)) {
    $e = oci_error($stmt);
    die("Erreur SQL exécution : " . htmlentities($e["message"], ENT_QUOTES, 'UTF-8'));
}

$page_title = "Liste des repas";
require_once(__DIR__ . "/../includes/header.inc.php");
?>

<h2>Gestion des repas</h2>

<?php if (isset($_GET["added"]) && $_GET["added"] == "1"): ?>
    <div class="message success">Repas ajouté avec succès.</div>
<?php endif; ?>

<?php if (isset($_GET["updated"]) && $_GET["updated"] == "1"): ?>
    <div class="message success">Repas modifié avec succès.</div>
<?php endif; ?>

<?php if (isset($_GET["deleted"]) && $_GET["deleted"] == "1"): ?>
    <div class="message success">Repas supprimé avec succès.</div>
<?php endif; ?>

<form method="get" action="">
    <label for="animal">Animal (nom ou ID)</label>
    <input type="text" name="animal" id="animal" value="<?= h($animal) ?>">

    <label for="nourriture">Nourriture (type ou ID)</label>
    <input type="text" name="nourriture" id="nourriture" value="<?= h($nourriture) ?>">

    <label for="date_repas">Date du repas</label>
    <input type="date" name="date_repas" id="date_repas" value="<?= h($date_repas) ?>">

    <button type="submit">Rechercher</button>
    <a class="btn" href="liste.php">Réinitialiser</a>
</form>

<p style="margin-top:20px;">
    <a class="btn" href="ajouter.php">Ajouter un repas</a>
</p>

<table>
    <tr>
        <th>Animal</th>
        <th>ID animal</th>
        <th>Nourriture</th>
        <th>ID nourriture</th>
        <th>Date</th>
        <th>Dose</th>
        <th>Actions</th>
    </tr>

    <?php
    $nb = 0;
    while ($row = oci_fetch_assoc($stmt)):
        $nb++;
    ?>
        <tr>
            <td><?= h($row["NOM_ANIMAL"]) ?></td>
            <td><?= h($row["ID_ANIMAL"]) ?></td>
            <td><?= h($row["TYPE_NOURRITURE"]) ?></td>
            <td><?= h($row["ID_NOURRITURE"]) ?></td>
            <td><?= h($row["DATE_REPAS"]) ?></td>
            <td><?= h($row["DOSE_NOURRITURE"]) ?></td>
            <td>
                <a href="modifier.php?rid=<?= urlencode($row["RID"]) ?>">Modifier</a> |
                <a href="supprimer.php?rid=<?= urlencode($row["RID"]) ?>" onclick="return confirm('Voulez-vous vraiment supprimer ce repas ?');">Supprimer</a>
            </td>
        </tr>
    <?php endwhile; ?>
</table>

<?php if ($nb === 0): ?>
    <div class="message error" style="margin-top:20px;">
        Aucun repas trouvé.
    </div>
<?php endif; ?>

<?php
oci_free_statement($stmt);
oci_close($conn);
require_once(__DIR__ . "/../includes/footer.inc.php");
?>
