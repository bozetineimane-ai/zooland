<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

require_once(__DIR__ . "/includes/session.inc.php");
require_once(__DIR__ . "/includes/auth.inc.php");
require_once(__DIR__ . "/includes/roles.inc.php");
require_once(__DIR__ . "/includes/fonctions.inc.php");

require_login();

$page_title = "Tableau de bord";
require_once(__DIR__ . "/includes/header.inc.php");
?>

<h2>Tableau de bord</h2>

<div class="message success">
    Bienvenue <?= h($_SESSION["prenom"] ?? "") ?> <?= h($_SESSION["nom"] ?? "") ?> !
</div>

<div class="info-box" style="margin-bottom: 20px;">
    <h3>Informations de session</h3>
    <p><strong>Identifiant :</strong> <?= h($_SESSION["user_id"] ?? "") ?></p>
    <p><strong>Nom :</strong> <?= h($_SESSION["nom"] ?? "") ?></p>
    <p><strong>Prénom :</strong> <?= h($_SESSION["prenom"] ?? "") ?></p>
    <p><strong>Rôle :</strong> <?= h($_SESSION["role"] ?? "") ?></p>
    <p><strong>ID zone :</strong> <?= h($_SESSION["id_zone"] ?? "") ?></p>
    <p><strong>Zone :</strong> <?= h($_SESSION["nom_zone"] ?? "") ?></p>
</div>

<div class="info-grid">

    <?php if (has_role(["responsable", "soigneur", "soigneur_chef", "veterinaire"])): ?>
        <div class="info-box">
            <h3>Animaux</h3>
            <p>Consulter la liste des animaux et leurs détails selon vos droits.</p>
            <a class="btn" href="/~imane.bozetine/go/animaux/liste.php">Accéder</a>
        </div>
    <?php endif; ?>

    <?php if (has_role(["responsable"])): ?>
        <div class="info-box">
            <h3>Personnel</h3>
            <p>Gérer les membres du personnel : ajout, modification, suppression et consultation.</p>
            <a class="btn" href="/~imane.bozetine/go/personnels/liste.php">Accéder</a>
        </div>
    <?php endif; ?>

    <?php if (has_role(["responsable", "veterinaire", "soigneur", "soigneur_chef"])): ?>
        <div class="info-box">
            <h3>Soins</h3>
            <p>Consulter les soins effectués et ajouter de nouvelles interventions selon votre rôle.</p>
            <a class="btn" href="/~imane.bozetine/go/soins/liste.php">Accéder</a>
        </div>
    <?php endif; ?>

    <?php if (has_role(["responsable", "soigneur", "soigneur_chef", "veterinaire"])): ?>
        <div class="info-box">
            <h3>Repas</h3>
            <p>Consulter les repas des animaux et enregistrer l’alimentation quotidienne.</p>
            <a class="btn" href="/~imane.bozetine/go/repas/liste.php">Accéder</a>
        </div>
    <?php endif; ?>

    <?php if (has_role(["responsable", "soigneur_chef"])): ?>
        <div class="info-box">
            <h3>Parrainages</h3>
            <p>Consulter les parrainages des animaux de votre zone.</p>
            <a class="btn" href="/~imane.bozetine/go/animaux/parrainages_zone.php">Accéder</a>
        </div>
    <?php endif; ?>

    <?php if (has_role(["responsable"])): ?>
        <div class="info-box">
            <h3>Historiques</h3>
            <p>Consulter l’historique des emplois du personnel.</p>
            <a class="btn" href="/~imane.bozetine/go/historiques/emplois.php">Accéder</a>
        </div>
    <?php endif; ?>

    <?php if (has_role(["responsable", "accueil", "comptable"])): ?>
        <div class="info-box">
            <h3>Boutiques</h3>
            <p>Consulter les boutiques et suivre le chiffre d’affaires selon les droits accordés.</p>
            <a class="btn" href="/~imane.bozetine/go/boutiques/liste.php">Accéder</a>
        </div>
    <?php endif; ?>

    <?php if (has_role(["responsable", "accueil"])): ?>
        <div class="info-box">
            <h3>Visiteurs</h3>
            <p>Consulter et gérer les visiteurs.</p>
            <a class="btn" href="/~imane.bozetine/go/visiteurs/liste.php">Accéder</a>
        </div>
    <?php endif; ?>

    <?php if (has_role(["responsable_boutique"])): ?>
        <div class="info-box">
            <h3>Chiffre d’affaires</h3>
            <p>Saisir, consulter l’historique et suivre les montants de votre zone.</p>
            <a class="btn" href="/~imane.bozetine/go/boutiques/liste.php">Accéder</a>
        </div>

        <div class="info-box">
            <h3>Employés</h3>
            <p>Consulter les employés de votre zone.</p>
            <a class="btn" href="/~imane.bozetine/go/personnels/liste.php">Accéder</a>
        </div>
    <?php endif; ?>

    <?php if (has_role(["entretien"])): ?>
        <div class="info-box">
            <h3>Enclos</h3>
            <p>Consulter tous les enclos du zoo.</p>
            <a class="btn" href="/~imane.bozetine/go/enclos/liste.php">Accéder</a>
        </div>

        <div class="info-box">
            <h3>Réparations</h3>
            <p>Consulter, ajouter et modifier les réparations.</p>
            <a class="btn" href="/~imane.bozetine/go/reparations/liste.php">Accéder</a>
        </div>

        <div class="info-box">
            <h3>Prestataires</h3>
            <p>Consulter les prestataires.</p>
            <a class="btn" href="/~imane.bozetine/go/prestataires/liste.php">Accéder</a>
        </div>
    <?php endif; ?>

    <div class="info-box">
        <h3>Mot de passe</h3>
        <p>Modifier votre mot de passe personnel en toute sécurité.</p>
        <a class="btn" href="/~imane.bozetine/go/change_password.php">Accéder</a>
    </div>

</div>

<?php
require_once(__DIR__ . "/includes/footer.inc.php");
?>
