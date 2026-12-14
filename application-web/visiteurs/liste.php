<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

require_once(__DIR__ . "/../includes/session.inc.php");
require_once(__DIR__ . "/../includes/auth.inc.php");
require_once(__DIR__ . "/../includes/roles.inc.php");
require_once(__DIR__ . "/../includes/db.inc.php");
require_once(__DIR__ . "/../includes/fonctions.inc.php");

require_role(["responsable", "accueil"]);

$conn = db_connect();

$nom = trim($_GET["nom"] ?? "");
$prenom = trim($_GET["prenom"] ?? "");

$sql = "
    SELECT id_visiteur,
           nom_visit,
           pren_visit
    FROM visiteur
    WHERE (:nom IS NULL
           OR LOWER(id_visiteur) LIKE '%' || LOWER(:nom) || '%'
           OR LOWER(nom_visit) LIKE '%' || LOWER(:nom) || '%')
      AND (:prenom IS NULL
           OR LOWER(pren_visit) LIKE '%' || LOWER(:prenom) || '%')
    ORDER BY nom_visit, pren_visit
";

$stmt = oci_parse($conn, $sql);

if (!$stmt) {
    $e = oci_error($conn);
    die("Erreur SQL préparation : " . htmlentities($e["message"], ENT_QUOTES, 'UTF-8'));
}

$nom_bind = ($nom === "") ? null : $nom;
$prenom_bind = ($prenom === "") ? null : $prenom;

oci_bind_by_name($stmt, ":nom", $nom_bind);
oci_bind_by_name($stmt, ":prenom", $prenom_bind);

if (!oci_execute($stmt)) {
    $e = oci_error($stmt);
    die("Erreur SQL exécution : " . htmlentities($e["message"], ENT_QUOTES, 'UTF-8'));
}

$page_title = "Liste des visiteurs";
require_once(__DIR__ . "/../includes/header.inc.php");
?>

<h2>Liste des visiteurs</h2>

<?php if (isset($_GET["added"]) && $_GET["added"] == "1"): ?>
    <div class="message success">Visiteur ajouté avec succès.</div>
<?php endif; ?>

<?php if (isset($_GET["updated"]) && $_GET["updated"] == "1"): ?>
    <div class="message success">Visiteur modifié avec succès.</div>
<?php endif; ?>

<?php if (isset($_GET["deleted"]) && $_GET["deleted"] == "1"): ?>
    <div class="message success">Visiteur supprimé avec succès.</div>
<?php endif; ?>

<form method="get" action="">
    <label for="nom">ID ou nom</label>
    <input type="text" name="nom" id="nom" value="<?= h($nom) ?>">

    <label for="prenom">Prénom</label>
    <input type="text" name="prenom" id="prenom" value="<?= h($prenom) ?>">

    <button type="submit">Rechercher</button>
    <a class="btn" href="liste.php">Réinitialiser</a>
</form>

<p style="margin-top:20px;">
    <a class="btn" href="parrainages.php">Voir les parrainages</a>
    <a class="btn" href="prestations.php">Voir les prestations</a>
    <?php if (has_role(["responsable", "accueil"])): ?>
        <a class="btn" href="ajouter.php">+ Ajouter un visiteur</a>
    <?php endif; ?>
</p>

<table>
    <tr>
        <th>ID visiteur</th>
        <th>Nom</th>
        <th>Prénom</th>
        <?php if (has_role(["responsable", "accueil"])): ?>
            <th>Actions</th>
        <?php endif; ?>
    </tr>

    <?php
    $nb = 0;
    while ($row = oci_fetch_assoc($stmt)):
        $nb++;
    ?>
        <tr>
            <td><?= h($row["ID_VISITEUR"]) ?></td>
            <td><?= h($row["NOM_VISIT"]) ?></td>
            <td><?= h($row["PREN_VISIT"]) ?></td>

            <?php if (has_role(["responsable", "accueil"])): ?>
                <td>
                    <a href="modifier.php?id=<?= urlencode($row["ID_VISITEUR"]) ?>">Modifier</a> |
                    <a href="supprimer.php?id=<?= urlencode($row["ID_VISITEUR"]) ?>"
                       onclick="return confirm('Voulez-vous vraiment supprimer ce visiteur ?');">
                        Supprimer
                    </a>
                </td>
            <?php endif; ?>
        </tr>
    <?php endwhile; ?>
</table>

<?php if ($nb === 0): ?>
    <div class="message error" style="margin-top:20px;">
        Aucun visiteur trouvé.
    </div>
<?php endif; ?>

<?php
oci_free_statement($stmt);
oci_close($conn);
require_once(__DIR__ . "/../includes/footer.inc.php");
?>
