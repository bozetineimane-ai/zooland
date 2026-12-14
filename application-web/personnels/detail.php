<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

require_once(__DIR__ . "/../includes/session.inc.php");
require_once(__DIR__ . "/../includes/auth.inc.php");
require_once(__DIR__ . "/../includes/roles.inc.php");
require_once(__DIR__ . "/../includes/db.inc.php");
require_once(__DIR__ . "/../includes/fonctions.inc.php");

require_role(["responsable"]);

$conn = db_connect();

$id = trim($_GET["id"] ?? "");

if ($id === "") {
    oci_close($conn);
    die("Personnel introuvable.");
}

$sql = "SELECT p.id_perso,
               p.nom_perso,
               p.pren_perso,
               p.type_personnel,
               p.salaire,
               TO_CHAR(p.dateentre_perso, 'DD/MM/YYYY') AS dateentre_perso,
               z.nom_zone
        FROM personnel p
        LEFT JOIN zone z ON p.id_zone = z.id_zone
        WHERE p.id_perso = :id";

$stmt = oci_parse($conn, $sql);
oci_bind_by_name($stmt, ":id", $id);
oci_execute($stmt);

$perso = oci_fetch_assoc($stmt);

if (!$perso) {
    oci_free_statement($stmt);
    oci_close($conn);
    die("Personnel introuvable.");
}

$sqlHist = "SELECT id_hist,
                   poste_occupe,
                   TO_CHAR(date_debut, 'DD/MM/YYYY') AS date_debut,
                   TO_CHAR(date_fin, 'DD/MM/YYYY') AS date_fin
            FROM historique
            WHERE id_perso = :id
            ORDER BY date_debut DESC";

$stmtHist = oci_parse($conn, $sqlHist);
oci_bind_by_name($stmtHist, ":id", $id);
oci_execute($stmtHist);

$sqlAnimaux = "SELECT a.id_animal, a.nom_animal, e.nom_usuel
               FROM animal a
               JOIN espece e ON a.id_espece = e.id_espece
               WHERE a.id_perso = :id
               ORDER BY a.nom_animal";

$stmtAnimaux = oci_parse($conn, $sqlAnimaux);
oci_bind_by_name($stmtAnimaux, ":id", $id);
oci_execute($stmtAnimaux);

$page_title = "Détail du personnel";
require_once(__DIR__ . "/../includes/header.inc.php");
?>

<h2>Détail du personnel</h2>

<div class="info-grid">
    <div class="info-box">
        <h3>Informations générales</h3>
        <p><strong>ID :</strong> <?= h($perso["ID_PERSO"]) ?></p>
        <p><strong>Nom :</strong> <?= h($perso["NOM_PERSO"]) ?></p>
        <p><strong>Prénom :</strong> <?= h($perso["PREN_PERSO"]) ?></p>
        <p><strong>Rôle :</strong> <?= h($perso["TYPE_PERSONNEL"]) ?></p>
        <p><strong>Salaire :</strong> <?= h($perso["SALAIRE"]) ?></p>
        <p><strong>Date d'entrée :</strong> <?= h($perso["DATEENTRE_PERSO"]) ?></p>
        <p><strong>Zone :</strong> <?= h($perso["NOM_ZONE"]) ?></p>
    </div>
</div>

<div class="actions" style="margin-top:20px;">
    <a class="btn" href="liste.php">Retour à la liste</a>
    <a class="btn" href="modifier.php?id=<?= urlencode($perso["ID_PERSO"]) ?>">Modifier</a>
    <a class="btn" href="supprimer.php?id=<?= urlencode($perso["ID_PERSO"]) ?>" onclick="return confirm('Voulez-vous vraiment supprimer ce personnel ?');">Supprimer</a>
</div>

<div class="section-bloc">
    <h3>Historique des emplois</h3>
    <table>
        <tr>
            <th>ID historique</th>
            <th>Poste</th>
            <th>Date début</th>
            <th>Date fin</th>
        </tr>
        <?php
        $hasHist = false;
        while ($hist = oci_fetch_assoc($stmtHist)):
            $hasHist = true;
        ?>
            <tr>
                <td><?= h($hist["ID_HIST"]) ?></td>
                <td><?= h($hist["POSTE_OCCUPE"]) ?></td>
                <td><?= h($hist["DATE_DEBUT"]) ?></td>
                <td><?= h($hist["DATE_FIN"]) ?></td>
            </tr>
        <?php endwhile; ?>

        <?php if (!$hasHist): ?>
            <tr>
                <td colspan="4">Aucun historique trouvé.</td>
            </tr>
        <?php endif; ?>
    </table>
</div>

<div class="section-bloc">
    <h3>Animaux associés</h3>
    <table>
        <tr>
            <th>ID animal</th>
            <th>Nom</th>
            <th>Espèce</th>
        </tr>
        <?php
        $hasAnimaux = false;
        while ($animal = oci_fetch_assoc($stmtAnimaux)):
            $hasAnimaux = true;
        ?>
            <tr>
                <td><?= h($animal["ID_ANIMAL"]) ?></td>
                <td><?= h($animal["NOM_ANIMAL"]) ?></td>
                <td><?= h($animal["NOM_USUEL"]) ?></td>
            </tr>
        <?php endwhile; ?>

        <?php if (!$hasAnimaux): ?>
            <tr>
                <td colspan="3">Aucun animal associé.</td>
            </tr>
        <?php endif; ?>
    </table>
</div>

<?php
oci_free_statement($stmt);
oci_free_statement($stmtHist);
oci_free_statement($stmtAnimaux);
oci_close($conn);
require_once(__DIR__ . "/../includes/footer.inc.php");
?>
