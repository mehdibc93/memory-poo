<?php
// templates/header.php
if (session_status() === PHP_SESSION_NONE) session_start();
?>
<!doctype html>
<html lang="fr">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Memory Game</title>
  <link rel="stylesheet" href="public/assets/css/fansite.css">
</head>
<body>
<header class="site-header">
  <div class="container">
    <h1><a href="./">Memory Game</a></h1>
    <nav>
      <a href="./">Accueil</a>
      <a href="?page=leaderboard">Classement</a>
      <a href="?page=profile">Profil</a>
      <a href="?page=about">À propos</a>
    </nav>
    <div class="user-area">
      <?php if (!empty($_SESSION['user'])): ?>
        <span>Bonjour, <?= htmlspecialchars($_SESSION['user']['display_name'] ?? $_SESSION['user']['username']) ?></span>
        <a href="api/auth.php?action=logout">Se déconnecter</a>
      <?php else: ?>
        <a href="?page=login">Connexion</a> | <a href="?page=register">Inscription</a>
      <?php endif; ?>
    </div>
  </div>
</header>
<main class="container">
