<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

require_once(__DIR__ . "/../includes/session.inc.php");
require_once(__DIR__ . "/../includes/auth.inc.php");
require_once(__DIR__ . "/../includes/roles.inc.php");
require_once(__DIR__ . "/../includes/db.inc.php");
require_once(__DIR__ . "/../includes/fonctions.inc.php");
require_once(__DIR__ . "/../includes/security.inc.php");

require_role(["responsable", "responsable_boutique"]);

$conn = db_connect();

$message = "";
$success = false;

$is_rb = has_role(["responsable_boutique"]);
$user_zone = $_SESSION["id_zone"] ?? "";

if ($is_rb) {
    $sqlZones = "SELECT id_zone, nom_zone
                 FROM zone
                 WHERE id_zone = :user_zone
                 ORDER BY nom_zone";
    $stmtZones = oci_parse($conn, $sqlZones);
    oci_bind_by_name($stmtZones, ":user_zone", $user_zone);
} else {
    $sqlZones = "SELECT id_zone, nom_zone
                 FROM zone
                 ORDER BY nom_zone";
    $stmtZones = oci_parse($conn, $sqlZones);
}

oci_execute($stmtZones);

$zones = [];
while ($row = oci_fetch_assoc($stmtZones)) {
    $zones[] = $row;
}

$id_perso = trim($_POST["id_perso"] ?? "");
$nom_perso = trim($_POST["nom_perso"] ?? "");
$pren_perso = trim($_POST["pren_perso"] ?? "");
$password = trim($_POST["password"] ?? "");
$dateentre_perso = trim($_POST["dateentre_perso"] ?? "");
$salaire = trim($_POST["salaire"] ?? "");
$type_personnel = trim($_POST["type_personnel"] ?? "");
$id_zone = trim($_POST["id_zone"] ?? ($is_rb ? $user_zone : ""));

$roles_autorises_responsable = ["responsable", "responsable_boutique", "soigneur", "soigneur_chef", "veterinaire", "entretien", "accueil", "comptable"];
$roles_autorises_rb = ["soigneur", "soigneur_chef", "veterinaire", "entretien", "accueil", "comptable"];

$roles_autorises = $is_rb ? $roles_autorises_rb : $roles_autorises_responsable;

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    if (!validate_required([$id_perso, $nom_perso, $pren_perso, $password, $dateentre_perso, $salaire, $type_personnel, $id_zone])) {
        $message = "Tous les champs sont obligatoires.";
    } elseif (!validate_min_length($password, 3)) {
        $message = "Le mot de passe doit contenir au moins 3 caractères.";
    } elseif (!validate_date_string($dateentre_perso)) {
        $message = "La date d'entrée est invalide.";
    } elseif (!validate_positive_number((float)$salaire)) {
        $message = "Le salaire doit être positif.";
    } elseif (!in_array($type_personnel, $roles_autorises, true)) {
        $message = "Vous n'avez pas le droit d'attribuer ce rôle.";
    } elseif ($is_rb && $id_zone !== $user_zone) {
        $message = "Vous ne pouvez ajouter du personnel que dans votre zone.";
    } else {
        $sqlCheck = "SELECT id_perso FROM personnel WHERE id_perso = :id_perso";
        $stmtCheck = oci_parse($conn, $sqlCheck);
        oci_bind_by_name($stmtCheck, ":id_perso", $id_perso);
        oci_execute($stmtCheck);

        $exists = oci_fetch_assoc($stmtCheck);
        oci_free_statement($stmtCheck);

        if ($exists) {
            $message = "Cet identifiant existe déjà.";
        } else {
            $hash = password_hash($password, PASSWORD_DEFAULT);

            $sqlInsert = "INSERT INTO personnel
                          (id_perso, nom_perso, pren_perso, mdph_perso, dateentre_perso, salaire, type_personnel, id_zone)
                          VALUES
                          (:id_perso, :nom_perso, :pren_perso, :mdph_perso, TO_DATE(:dateentre_perso, 'YYYY-MM-DD'), :salaire, :type_personnel, :id_zone)";

            $stmtInsert = oci_parse($conn, $sqlInsert);

            oci_bind_by_name($stmtInsert, ":id_perso", $id_perso);
            oci_bind_by_name($stmtInsert, ":nom_perso", $nom_perso);
            oci_bind_by_name($stmtInsert, ":pren_perso", $pren_perso);
            oci_bind_by_name($stmtInsert, ":mdph_perso", $hash);
            oci_bind_by_name($stmtInsert, ":dateentre_perso", $dateentre_perso);
            oci_bind_by_name($stmtInsert, ":salaire", $salaire);
            oci_bind_by_name($stmtInsert, ":type_personnel", $type_personnel);
            oci_bind_by_name($stmtInsert, ":id_zone", $id_zone);

            if (oci_execute($stmtInsert, OCI_COMMIT_ON_SUCCESS)) {
                $message = "Personnel ajouté avec succès.";
                $success = true;

                $id_perso = "";
                $nom_perso = "";
                $pren_perso = "";
                $password = "";
                $dateentre_perso = "";
                $salaire = "";
                $type_personnel = "";
                $id_zone = $is_rb ? $user_zone : "";
            } else {
                $e = oci_error($stmtInsert);
                $message = "Erreur lors de l'ajout : " . h($e["message"]);
            }

            oci_free_statement($stmtInsert);
        }
    }
}

$page_title = "Ajouter un personnel";
require_once(__DIR__ . "/../includes/header.inc.php");
?>

<h2>Ajouter un personnel</h2>

<?php if ($message !== ""): ?>
    <div class="message <?= $success ? 'success' : 'error' ?>">
        <?= h($message) ?>
    </div>
<?php endif; ?>

<?php if ($is_rb): ?>
    <div class="info-box" style="margin-bottom:20px;">
        <p><strong>Zone imposée :</strong> <?= h($_SESSION["nom_zone"] ?? "") ?></p>
    </div>
<?php endif; ?>

<form method="post" action="">
    <label for="id_perso">Identifiant</label>
    <input type="text" name="id_perso" id="id_perso" value="<?= h($id_perso) ?>" required>

    <label for="nom_perso">Nom</label>
    <input type="text" name="nom_perso" id="nom_perso" value="<?= h($nom_perso) ?>" required>

    <label for="pren_perso">Prénom</label>
    <input type="text" name="pren_perso" id="pren_perso" value="<?= h($pren_perso) ?>" required>

    <label for="password">Mot de passe</label>
    <input type="password" name="password" id="password" required>

    <label for="dateentre_perso">Date d'entrée</label>
    <input type="date" name="dateentre_perso" id="dateentre_perso" value="<?= h($dateentre_perso) ?>" required>

    <label for="salaire">Salaire</label>
    <input type="text" name="salaire" id="salaire" value="<?= h($salaire) ?>" required>

    <label for="type_personnel">Type de personnel</label>
    <select name="type_personnel" id="type_personnel" required>
        <option value="">-- Choisir un rôle --</option>
        <?php foreach ($roles_autorises as $r): ?>
            <option value="<?= h($r) ?>" <?= ($type_personnel === $r) ? 'selected' : '' ?>><?= h($r) ?></option>
        <?php endforeach; ?>
    </select>

    <label for="id_zone">Zone</label>
    <?php if ($is_rb): ?>
        <input type="hidden" name="id_zone" value="<?= h($id_zone) ?>">
        <select id="id_zone_affiche" disabled>
            <?php foreach ($zones as $z): ?>
                <option value="<?= h($z["ID_ZONE"]) ?>" <?= ($id_zone === $z["ID_ZONE"]) ? 'selected' : '' ?>>
                    <?= h($z["ID_ZONE"]) ?> - <?= h($z["NOM_ZONE"]) ?>
                </option>
            <?php endforeach; ?>
        </select>
    <?php else: ?>
        <select name="id_zone" id="id_zone" required>
            <option value="">-- Choisir une zone --</option>
            <?php foreach ($zones as $z): ?>
                <option value="<?= h($z["ID_ZONE"]) ?>" <?= ($id_zone === $z["ID_ZONE"]) ? 'selected' : '' ?>>
                    <?= h($z["ID_ZONE"]) ?> - <?= h($z["NOM_ZONE"]) ?>
                </option>
            <?php endforeach; ?>
        </select>
    <?php endif; ?>

    <button type="submit">Ajouter</button>
    <a class="btn" href="liste.php">Retour</a>
</form>

<?php
oci_free_statement($stmtZones);
oci_close($conn);
require_once(__DIR__ . "/../includes/footer.inc.php");
?>
