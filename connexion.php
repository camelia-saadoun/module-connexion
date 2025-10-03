<?php
require_once 'db.php';
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="assets/css/style.css">
    <link href="https://fonts.googleapis.com/css2?family=Orbitron:wght@400;700&display=swap" rel="stylesheet">
    <title> Connexion - Valorant</title>
</head>
<body>
  <header>
    <a href="index.php" class="text-button back-link">Retour</a>
    <img src="assets/img/blanc logo.png" alt="" width="200px" id="logo-connexion">
  </header>
        
    <div class="container">
    <h1>Connexion</h1>
    <form method="post" action="traitement.php">
      <input type="hidden" name="action" value="login">
      <input type="text" name="login" placeholder="Login">
      <input type="password" name="password" placeholder="Mot de passe">
      <button type="submit" class="text-button">Se connecter</button>
    </form>
  </div>
  <footer class="footer">&copy; 2025 Valorant</footer>
</body>
</html>