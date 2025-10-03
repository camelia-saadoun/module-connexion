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
        <link rel="stylesheet" href="assets/css/admin.css">
        <link href="https://fonts.googleapis.com/css2?family=Orbitron:wght@400;700&display=swap" rel="stylesheet">
        <title>Admin - Valorant</title>
</head>
<body>

    <header class="header">   
        <img src="assets/img/blanc logo.png" alt="" width="200px" id="logo-connexion">     
        <div class="right">
            <form id="logoutForm" method="post" action="deconnexion.php" style="display:inline">
                <button class="logout-button">Déconnexion</button>
            </form>
        </div>
    </header>

    <main class="container">
        <h1 class="h1-admin">Page Admin</h1>

        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Login</th>
                    <th>Prénom</th>
                    <th>Nom</th>
                </tr>
            </thead>
            <tbody>
            <?php foreach($users as $u): ?>
                <tr>
                    <td><?= htmlspecialchars($u['id']) ?></td>
                    <td><?= htmlspecialchars($u['login']) ?></td>
                    <td><?= htmlspecialchars($u['prenom']) ?></td>
                    <td><?= htmlspecialchars($u['nom']) ?></td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </main>

    <footer id="footer">&copy; 2025 Valorant</footer>
</body>
<script>
document.getElementById('logoutForm').addEventListener('submit', function(e){
    if (!confirm('Voulez-vous vraiment vous déconnecter ?')) {
        e.preventDefault();
    }
});
</script>
</html>
</body>
</html>

