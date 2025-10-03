<?php
require_once 'db.php';
session_start();

?>

<!DOCTYPE html>
<html lang="fr">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="stylesheet" href="assets/css/index.css">
  <link href="https://fonts.googleapis.com/css2?family=Orbitron:wght@400;700&display=swap" rel="stylesheet">
  <title>Valorant</title>
</head>

<body>
  <header class="header">
    <img src="assets/img/blanc logo.png" alt="" width="150px" id="logo-connexion">
  </header>

  <main>
  <div class="welcome-container">
    <h1 class="welcome-text">
      <img src="assets/img/valorant.png" alt="Valorant" class="logo-valorant" />
    </h1>
  </div>

  <div class="btn-group">
    <a href="connexion.php" class="btn-connexion">Connexion</a>
    <a href="inscription.php" class="btn-inscription">Inscription</a>
  </div>
</main>
  <footer>&copy;2025 Valorant</footer>
</body>

</html>