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

$user_id = $_SESSION["user_id"] ?? "";

if ($user_id === "") {
    die("Utilisateur introuvable.");
}

$sql = "SELECT p.id_perso,
               p.nom_perso,
               p.pren_perso,
               p.type_personnel,
               p.salaire,
               TO_CHAR(p.dateentre_perso, 'DD/MM/YYYY') AS dateentre_perso,
               z.nom_zone
        FROM manage m
        JOIN personnel p ON m.id_perso_par = p.id_perso
        LEFT JOIN zone z ON p.id_zone = z.id_zone
        WHERE m.id_perso_est = :user_id";

$stmt = oci_parse($conn, $sql);
oci_bind_by_name($stmt, ":user_id", $user_id);
oci_execute($stmt);

$manager = oci_fetch_assoc($stmt);

$page_title = "Mon manager";
require_once(__DIR__ . "/../includes/header.inc.php");
?>

<h2>Mon manager</h2>

<?php if ($manager): ?>
    <div class="info-box">
        <h3>Informations du manager</h3>
        <p><strong>ID :</strong> <?= h($manager["ID_PERSO"]) ?></p>
        <p><strong>Nom :</strong> <?= h($manager["PREN_PERSO"]) ?> <?= h($manager["NOM_PERSO"]) ?></p>
        <p><strong>Rôle :</strong> <?= h($manager["TYPE_PERSONNEL"]) ?></p>
        <p><strong>Salaire :</strong> <?= h($manager["SALAIRE"]) ?></p>
        <p><strong>Date d'entrée :</strong> <?= h($manager["DATEENTRE_PERSO"]) ?></p>
        <p><strong>Zone :</strong> <?= h($manager["NOM_ZONE"]) ?></p>
    </div>
<?php else: ?>
    <div class="message error">
        Aucun manager trouvé pour cet employé.
    </div>
<?php endif; ?>

<?php
oci_free_statement($stmt);
oci_close($conn);

require_once(__DIR__ . "/../includes/footer.inc.php");
?>
