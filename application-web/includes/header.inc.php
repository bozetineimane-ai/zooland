<?php
require_once(__DIR__ . "/session.inc.php");
require_once(__DIR__ . "/fonctions.inc.php");
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= isset($page_title) ? h($page_title) : "Zoo'Land" ?></title>
    <link rel="stylesheet" href="/~imane.bozetine/go/css/style.css">
</head>
<body class="interne-page">

<header class="site-header-interne">
    <div class="container">
        <h1>Zoo'Land</h1>
        <?php if (isset($_SESSION["connected"]) && $_SESSION["connected"] === true): ?>
            <?php require(__DIR__ . "/menu.inc.php"); ?>
        <?php endif; ?>
    </div>
</header>

<main class="page-content">
    <div class="container">
