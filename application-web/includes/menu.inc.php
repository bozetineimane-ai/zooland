<?php
require_once(__DIR__ . "/roles.inc.php");
require_once(__DIR__ . "/fonctions.inc.php");
?>

<nav>
    <a href="/~imane.bozetine/go/dashboard.php">Accueil</a>

    <?php if (has_role(["responsable", "soigneur", "soigneur_chef", "veterinaire"])): ?>
        <a href="/~imane.bozetine/go/animaux/liste.php">Animaux</a>
    <?php endif; ?>

    <?php if (has_role(["responsable"])): ?>
        <a href="/~imane.bozetine/go/personnels/liste.php">Personnel</a>
    <?php endif; ?>

    <?php if (has_role(["responsable", "veterinaire", "soigneur", "soigneur_chef"])): ?>
        <a href="/~imane.bozetine/go/soins/liste.php">Soins</a>
    <?php endif; ?>

    <?php if (has_role(["responsable", "soigneur", "soigneur_chef", "veterinaire"])): ?>
        <a href="/~imane.bozetine/go/repas/liste.php">Repas</a>
    <?php endif; ?>

    <?php if (has_role(["responsable", "soigneur_chef"])): ?>
        <a href="/~imane.bozetine/go/animaux/parrainages_zone.php">Parrainages</a>
    <?php endif; ?>

    <?php if (has_role(["responsable"])): ?>
        <a href="/~imane.bozetine/go/historiques/emplois.php">Historiques</a>
    <?php endif; ?>

    <?php if (has_role(["responsable", "accueil", "comptable"])): ?>
        <a href="/~imane.bozetine/go/boutiques/liste.php">Boutiques</a>
    <?php endif; ?>

    <?php if (has_role(["responsable", "accueil"])): ?>
        <a href="/~imane.bozetine/go/visiteurs/liste.php">Visiteurs</a>
    <?php endif; ?>

    <?php if (has_role(["responsable_boutique"])): ?>
        <a href="/~imane.bozetine/go/boutiques/liste.php">Chiffre d’affaires</a>
        <a href="/~imane.bozetine/go/personnels/liste.php">Employés</a>
    <?php endif; ?>

    <?php if (has_role(["entretien"])): ?>
        <a href="/~imane.bozetine/go/enclos/liste.php">Enclos</a>
        <a href="/~imane.bozetine/go/reparations/liste.php">Réparations</a>
        <a href="/~imane.bozetine/go/prestataires/liste.php">Prestataires</a>
    <?php endif; ?>

    <a href="/~imane.bozetine/go/change_password.php">Mot de passe</a>
    <a href="/~imane.bozetine/go/logout.php">Déconnexion</a>
</nav>
