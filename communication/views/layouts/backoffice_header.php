<?php
if (!defined('BASE_URL')) {
    $BASE = preg_replace('#/communication.*$#', '', dirname($_SERVER['SCRIPT_NAME']));
    $BASE = $BASE === '/' ? '' : $BASE;
} else {
    $BASE = BASE_URL;
}
?>
<!doctype html>
<html lang="fr">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Backoffice - Webclasse</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <?php
  // Use BASE_URL when available; otherwise fall back to the project folder '/webclasse'.
  // This ensures the asset link resolves when running under http://localhost/webclasse
  $assetBase = defined('BASE_URL') ? BASE_URL : '/webclasse';
  $assetBase = rtrim($assetBase, '/');
  $assetHref = $assetBase . '/communication/assets/css/backoffice.css';
  ?>
  <!-- Backoffice CSS loaded from: <?= htmlspecialchars($assetHref) ?> -->
  <link href="<?= $assetHref ?>" rel="stylesheet">
</head>
<body class="be-backoffice">
<aside class="bo-sidebar">
  <div class="bo-brand">VOICECITOYEN — BACKOFFICE</div>
  <nav>
    <ul>
      <li><a href="<?= $BASE ?>/index.php">Accueil</a></li>
      <li><a href="<?= $BASE ?>/index.php?controller=intervention&action=backoffice">Interventions</a></li>
      <li><a href="<?= $BASE ?>/index.php?controller=plainte&action=index">Plaintes</a></li>
    </ul>
  </nav>
</aside>
<main class="bo-main">
  <header class="bo-header"> 
    <div class="bo-header-left">Dashboard – Interventions</div>
    <div class="bo-header-right">Admin</div>
  </header>
