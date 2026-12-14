<?php
require_once(__DIR__ . "/includes/db.inc.php");
require_once(__DIR__ . "/includes/fonctions.inc.php");

$conn = db_connect();

$animal = trim($_GET["animal"] ?? "");
$niveau = trim($_GET["niveau"] ?? "");

$sql = "SELECT a.nom_animal,
               p.libelle,
               p.montant,
               p.niveau
        FROM parrainer p
        JOIN animal a ON p.id_animal = a.id_animal
        WHERE (:animal IS NULL
               OR LOWER(a.nom_animal) LIKE '%' || LOWER(:animal) || '%')
          AND (:niveau IS NULL
               OR LOWER(p.niveau) LIKE '%' || LOWER(:niveau) || '%')
        ORDER BY a.nom_animal";

$stmt = oci_parse($conn, $sql);

$animal_bind = ($animal === "") ? null : $animal;
$niveau_bind = ($niveau === "") ? null : $niveau;

oci_bind_by_name($stmt, ":animal", $animal_bind);
oci_bind_by_name($stmt, ":niveau", $niveau_bind);

oci_execute($stmt);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Parrainages - Zoo'Land</title>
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
            <span class="section-tag">Parrainages</span>
            <h2>Parrainer un animal</h2>
            <p>Page publique accessible aux visiteurs du site.</p>
        </div>

        <form method="get" action="">
            <label for="animal">Animal</label>
            <input type="text" name="animal" id="animal" value="<?= h($animal) ?>">

            <label for="niveau">Niveau</label>
            <input type="text" name="niveau" id="niveau" value="<?= h($niveau) ?>">

            <button type="submit">Rechercher</button>
            <a class="btn" href="parrainages_public.php">Réinitialiser</a>
        </form>

        <table style="margin-top:20px;">
            <tr>
                <th>Animal</th>
                <th>Libellé</th>
                <th>Montant</th>
                <th>Niveau</th>
            </tr>

            <?php $nb = 0; while ($row = oci_fetch_assoc($stmt)): $nb++; ?>
                <tr>
                    <td><?= h($row["NOM_ANIMAL"]) ?></td>
                    <td><?= h($row["LIBELLE"]) ?></td>
                    <td><?= h($row["MONTANT"]) ?></td>
                    <td><?= h($row["NIVEAU"]) ?></td>
                </tr>
            <?php endwhile; ?>
        </table>

        <?php if ($nb === 0): ?>
            <div class="message error" style="margin-top:20px;">Aucun parrainage trouvé.</div>
        <?php endif; ?>
    </div>
</main>

<footer class="site-footer">
    <div class="container footer-inner">
        <p>© <?php echo date('Y'); ?> Zoo'Land</p>
        <div class="footer-links">
            <a href="index.php">Accueil</a>
            <a href="animaux_public.php">Animaux</a>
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
