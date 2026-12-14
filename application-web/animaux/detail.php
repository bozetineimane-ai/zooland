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

$id = trim($_GET["id"] ?? "");
$user_id = $_SESSION["user_id"] ?? "";
$user_role = strtolower($_SESSION["role"] ?? "");
$user_zone = $_SESSION["id_zone"] ?? "";

if ($id === "") {
    oci_close($conn);
    die("Animal introuvable.");
}

$sql = "SELECT a.id_animal,
               a.nom_animal,
               TO_CHAR(a.date_naissance, 'DD/MM/YYYY') AS date_naissance,
               a.poids,
               a.regime_alimentaire,
               e.nom_usuel,
               e.nom_latin,
               e.menacee,
               en.id_enclos,
               en.emplacement,
               en.surface,
               en.particularite,
               z.id_zone,
               z.nom_zone,
               p.id_perso,
               p.nom_perso,
               p.pren_perso
        FROM animal a
        JOIN espece e ON a.id_espece = e.id_espece
        JOIN enclos en ON a.id_enclos = en.id_enclos
        JOIN zone z ON en.id_zone = z.id_zone
        JOIN personnel p ON a.id_perso = p.id_perso
        WHERE a.id_animal = :id";

if ($user_role === "soigneur") {
    $sql .= " AND a.id_perso = :user_id";
} elseif ($user_role === "soigneur_chef") {
    $sql .= " AND z.id_zone = :user_zone";
}

$stmt = oci_parse($conn, $sql);
oci_bind_by_name($stmt, ":id", $id);

if ($user_role === "soigneur") {
    oci_bind_by_name($stmt, ":user_id", $user_id);
} elseif ($user_role === "soigneur_chef") {
    oci_bind_by_name($stmt, ":user_zone", $user_zone);
}

oci_execute($stmt);
$animal = oci_fetch_assoc($stmt);

if (!$animal) {
    oci_free_statement($stmt);
    oci_close($conn);
    die("Animal introuvable ou accès interdit.");
}

$sqlParrainages = "SELECT p.id_visiteur,
                          v.nom_visit,
                          v.pren_visit,
                          p.id_contr,
                          p.libelle,
                          p.montant,
                          p.niveau
                   FROM parrainer p
                   JOIN visiteur v ON p.id_visiteur = v.id_visiteur
                   WHERE p.id_animal = :id_animal
                   ORDER BY v.nom_visit, v.pren_visit";

$stmtParrainages = oci_parse($conn, $sqlParrainages);
oci_bind_by_name($stmtParrainages, ":id_animal", $id);
oci_execute($stmtParrainages);

$sqlSoins = "SELECT ap.id_soin,
                    s.dose_soin,
                    TO_CHAR(ap.date_soin, 'DD/MM/YYYY') AS date_soin,
                    p.id_perso,
                    p.nom_perso,
                    p.pren_perso,
                    p.type_personnel
             FROM appliquer ap
             JOIN soin s ON ap.id_soin = s.id_soin
             JOIN personnel p ON ap.id_perso = p.id_perso
             WHERE ap.id_animal = :id_animal
               AND LOWER(p.type_personnel) IN ('soigneur', 'soigneur_chef', 'veterinaire')
             ORDER BY ap.date_soin DESC, p.nom_perso, p.pren_perso";

$stmtSoins = oci_parse($conn, $sqlSoins);
oci_bind_by_name($stmtSoins, ":id_animal", $id);
oci_execute($stmtSoins);

$page_title = "Détail animal";
require_once(__DIR__ . "/../includes/header.inc.php");
?>

<h2>Détail de l'animal</h2>

<div class="info-grid">

    <div class="info-box">
        <h3>Informations générales</h3>
        <p><strong>ID :</strong> <?= h($animal["ID_ANIMAL"]) ?></p>
        <p><strong>Nom :</strong> <?= h($animal["NOM_ANIMAL"]) ?></p>
        <p><strong>Espèce :</strong> <?= h($animal["NOM_USUEL"]) ?></p>
        <p><strong>Nom latin :</strong> <?= h($animal["NOM_LATIN"]) ?></p>
        <p><strong>Espèce menacée :</strong> <?= h($animal["MENACEE"]) ?></p>
        <p><strong>Date de naissance :</strong> <?= h($animal["DATE_NAISSANCE"]) ?></p>
        <p><strong>Poids :</strong> <?= h($animal["POIDS"]) ?></p>
        <p><strong>Régime alimentaire :</strong> <?= h($animal["REGIME_ALIMENTAIRE"]) ?></p>
    </div>

    <div class="info-box">
        <h3>Enclos et zone</h3>
        <p><strong>ID enclos :</strong> <?= h($animal["ID_ENCLOS"]) ?></p>
        <p><strong>Emplacement :</strong> <?= h($animal["EMPLACEMENT"]) ?></p>
        <p><strong>Surface :</strong> <?= h($animal["SURFACE"]) ?></p>
        <p><strong>Particularité :</strong> <?= h($animal["PARTICULARITE"]) ?></p>
        <p><strong>ID zone :</strong> <?= h($animal["ID_ZONE"]) ?></p>
        <p><strong>Nom zone :</strong> <?= h($animal["NOM_ZONE"]) ?></p>
    </div>

    <div class="info-box">
        <h3>Soigneur responsable</h3>
        <p><strong>ID personnel :</strong> <?= h($animal["ID_PERSO"]) ?></p>
        <p><strong>Nom :</strong> <?= h($animal["PREN_PERSO"]) ?> <?= h($animal["NOM_PERSO"]) ?></p>
    </div>

</div>

<div class="info-box" style="margin-top:25px;">
    <h3>Soigneurs ou vétérinaires ayant effectué des soins sur cet animal</h3>

    <table>
        <tr>
            <th>ID soin</th>
            <th>Dose</th>
            <th>Date</th>
            <th>Personnel</th>
            <th>Rôle</th>
            <th>ID personnel</th>
        </tr>

        <?php $nbSoins = 0; while ($row = oci_fetch_assoc($stmtSoins)): $nbSoins++; ?>
            <tr>
                <td><?= h($row["ID_SOIN"]) ?></td>
                <td><?= h($row["DOSE_SOIN"]) ?></td>
                <td><?= h($row["DATE_SOIN"]) ?></td>
                <td><?= h($row["PREN_PERSO"]) ?> <?= h($row["NOM_PERSO"]) ?></td>
                <td><?= h($row["TYPE_PERSONNEL"]) ?></td>
                <td><?= h($row["ID_PERSO"]) ?></td>
            </tr>
        <?php endwhile; ?>
    </table>

    <?php if ($nbSoins === 0): ?>
        <div class="message error" style="margin-top:20px;">
            Aucun soin trouvé pour cet animal.
        </div>
    <?php endif; ?>
</div>

<div class="info-box" style="margin-top:25px;">
    <h3>Parrainages liés à cet animal</h3>

    <table>
        <tr>
            <th>Visiteur</th>
            <th>ID visiteur</th>
            <th>ID contribution</th>
            <th>Libellé</th>
            <th>Montant</th>
            <th>Niveau</th>
        </tr>

        <?php $nbParrainages = 0; while ($row = oci_fetch_assoc($stmtParrainages)): $nbParrainages++; ?>
            <tr>
                <td><?= h($row["PREN_VISIT"]) ?> <?= h($row["NOM_VISIT"]) ?></td>
                <td><?= h($row["ID_VISITEUR"]) ?></td>
                <td><?= h($row["ID_CONTR"]) ?></td>
                <td><?= h($row["LIBELLE"]) ?></td>
                <td><?= h($row["MONTANT"]) ?></td>
                <td><?= h($row["NIVEAU"]) ?></td>
            </tr>
        <?php endwhile; ?>
    </table>

    <?php if ($nbParrainages === 0): ?>
        <div class="message error" style="margin-top:20px;">
            Aucun parrainage lié à cet animal.
        </div>
    <?php endif; ?>
</div>

<p style="margin-top:20px;">
    <a class="btn" href="liste.php">Retour à la liste</a>

    <?php if (has_role(["responsable", "soigneur_chef"])): ?>
        <a class="btn" href="modifier.php?id=<?= urlencode($animal["ID_ANIMAL"]) ?>">Modifier</a>
        <a class="btn" href="supprimer.php?id=<?= urlencode($animal["ID_ANIMAL"]) ?>" onclick="return confirm('Voulez-vous vraiment supprimer cet animal ?');">Supprimer</a>
    <?php endif; ?>
</p>

<?php
oci_free_statement($stmt);
oci_free_statement($stmtParrainages);
oci_free_statement($stmtSoins);
oci_close($conn);
require_once(__DIR__ . "/../includes/footer.inc.php");
?>
