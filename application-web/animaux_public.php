<?php
require_once(__DIR__ . "/includes/db.inc.php");
require_once(__DIR__ . "/includes/fonctions.inc.php");

$conn = db_connect();

$nom = trim($_GET["nom"] ?? "");
$espece = trim($_GET["espece"] ?? "");

$sql = "SELECT a.id_animal,
               a.nom_animal,
               TO_CHAR(a.date_naissance, 'DD/MM/YYYY') AS date_naissance,
               a.regime_alimentaire,
               e.nom_usuel,
               z.nom_zone
        FROM animal a
        JOIN espece e ON a.id_espece = e.id_espece
        JOIN enclos en ON a.id_enclos = en.id_enclos
        JOIN zone z ON en.id_zone = z.id_zone
        WHERE (:nom IS NULL OR LOWER(a.nom_animal) LIKE '%' || LOWER(:nom) || '%')
          AND (:espece IS NULL OR LOWER(e.nom_usuel) LIKE '%' || LOWER(:espece) || '%')
        ORDER BY a.nom_animal";

$stmt = oci_parse($conn, $sql);

$nom_bind = ($nom === "") ? null : $nom;
$espece_bind = ($espece === "") ? null : $espece;

oci_bind_by_name($stmt, ":nom", $nom_bind);
oci_bind_by_name($stmt, ":espece", $espece_bind);

oci_execute($stmt);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Animaux - Zoo'Land</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body class="landing-page">

<div class="bg-orb orb-1"></div>
<div class="bg-orb orb-2"></div>
<div class="bg-grid"></div>

<header class="site-header">
    <div class="container header-inner">
        <a href="index.php" class="brand">
            <span class="brand-icon">🐾</span>
            <span class="brand-text">Zoo'Land</span>
        </a>

        <nav class="main-nav">
            <a href="index.php">Accueil</a>
            <a href="animaux_public.php">Animaux</a>
            <a href="parrainages_public.php">Parrainages</a>
            <a href="login.php" class="nav-cta">Espace personnel</a>
        </nav>
    </div>
</header>

<main class="section">
    <div class="container">
        <div class="section-heading">
            <span class="section-tag">Animaux</span>
            <h2>Découvrir les animaux du zoo</h2>
            <p>Page publique accessible aux visiteurs du site.</p>
        </div>

        <form method="get" action="">
            <label for="nom">Nom</label>
            <input type="text" name="nom" id="nom" value="<?= h($nom) ?>">

            <label for="espece">Espèce</label>
            <input type="text" name="espece" id="espece" value="<?= h($espece) ?>">

            <button type="submit">Rechercher</button>
            <a class="btn" href="animaux_public.php">Réinitialiser</a>
        </form>

        <table style="margin-top:20px;">
            <tr>
                <th>ID</th>
                <th>Nom</th>
                <th>Espèce</th>
                <th>Date de naissance</th>
                <th>Régime</th>
                <th>Zone</th>
            </tr>

            <?php $nb = 0; while ($row = oci_fetch_assoc($stmt)): $nb++; ?>
                <tr>
                    <td><?= h($row["ID_ANIMAL"]) ?></td>
                    <td><?= h($row["NOM_ANIMAL"]) ?></td>
                    <td><?= h($row["NOM_USUEL"]) ?></td>
                    <td><?= h($row["DATE_NAISSANCE"]) ?></td>
                    <td><?= h($row["REGIME_ALIMENTAIRE"]) ?></td>
                    <td><?= h($row["NOM_ZONE"]) ?></td>
                </tr>
            <?php endwhile; ?>
        </table>

        <?php if ($nb === 0): ?>
            <div class="message error" style="margin-top:20px;">Aucun animal trouvé.</div>
        <?php endif; ?>
    </div>
</main>

<footer class="site-footer">
    <div class="container footer-inner">
        <p>© <?php echo date('Y'); ?> Zoo'Land</p>
        <div class="footer-links">
            <a href="index.php">Accueil</a>
            <a href="parrainages_public.php">Parrainages</a>
            <a href="login.php">Espace personnel</a>
        </div>
    </div>
</footer>

</body>
</html>
<?php
oci_free_statement($stmt);
oci_close($conn);
?>
