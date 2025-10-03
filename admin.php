<?php
require_once 'db.php';
session_start();

// Vérifie que l'utilisateur est admin
if (!isset($_SESSION['login']) || $_SESSION['login'] !== 'admin') {
    echo "Accès interdit !";
    exit;
}

// Récupère tous les utilisateurs
$stmt = $pdo->query("SELECT id, login, prenom, nom FROM utilisateurs");
$users = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
<head>
    <title>Admin - Valorant</title>
<body>

<h1>Page Admin</h1>

<p>
    <a href="profil.php">Retour au profil</a> |
    <a href="traitement.php?action=deconnexion">Se déconnecter</a>
</p>

<table border="1" cellpadding="5">
    <tr>
        <th>ID</th>
        <th>Login</th>
        <th>Prénom</th>
        <th>Nom</th>
    </tr>
    <?php foreach($users as $u): ?>
        <tr>
            <td><?= $u['id'] ?></td>
            <td><?= $u['login'] ?></td>
            <td><?= $u['prenom'] ?></td>
            <td><?= $u['nom'] ?></td>
        </tr>
    <?php endforeach; ?>
</table>

</body>
</html>

