<?php
require_once 'db.php';
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Si non connecté, renvoyer vers la page de connexion
if (!isset($_SESSION['login'])) {
    header('Location: connexion.php');
    exit;
}

$login = $_SESSION['login'];
$stmt = $pdo->prepare('SELECT login, prenom, nom FROM utilisateurs WHERE login = ?');
$stmt->execute([$login]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="assets/css/profil.css">
    <link href="https://fonts.googleapis.com/css2?family=Orbitron:wght@400;700&display=swap" rel="stylesheet">
    <title>Profil - Valorant</title>
</head>
<body>
    <header>
        <img src="assets/img/blanc logo.png" alt="" width="150px" id="logo-connexion">
        <div class="profile-header-right">
            <form id="logoutFormProfile" method="post" action="deconnexion.php" style="display:inline">
                <button class="logout-button">Se déconnecter</button>
            </form>
        </div>
    </header>

    <main class="profile-main">
        <h1>Profil</h1>

        <?php if (isset($_GET['updated']) && $_GET['updated'] == '1'): ?>
            <div class="profile-success">
                Profil mis à jour avec succès.
            </div>
        <?php endif; ?>
        <?php if ($user): ?>
            <form method="post" action="traitement.php">
                <input type="hidden" name="action" value="update_profile">
                <div class="form-row">
                    <label>Login<br>
                        <input type="text" name="login" value="<?= htmlspecialchars($user['login']) ?>" required>
                    </label>
                </div>
                <div class="form-row">
                    <label>Prénom<br>
                        <input type="text" name="prenom" value="<?= htmlspecialchars($user['prenom']) ?>" required>
                    </label>
                </div>
                <div class="form-row">
                    <label>Nom<br>
                        <input type="text" name="nom" value="<?= htmlspecialchars($user['nom']) ?>" required>
                    </label>
                </div>
                <div class="form-row">
                    <label>Nouveau mot de passe (laisser vide pour ne pas changer)<br>
                        <input type="password" name="password" placeholder="Nouveau mot de passe">
                    </label>
                </div>
                <div class="form-row">
                    <label>Confirmer le mot de passe<br>
                        <input type="password" name="password_confirm" placeholder="Confirmer le mot de passe">
                    </label>
                </div>

                <div class="profile-actions">
                    <button type="submit" class="btn-save">Enregistrer</button>
                    <a href="profil.php" class="btn-cancel">Annuler</a>
                </div>
            </form>
        <?php else: ?>
            <p>Utilisateur introuvable.</p>
        <?php endif; ?>

        
    </main>

    <footer class="footer">&copy; 2025 Valorant</footer>

                <script>
                document.getElementById('logoutFormProfile').addEventListener('submit', function(e){
                    if (!confirm('Voulez-vous vraiment vous déconnecter ?')) {
                        e.preventDefault();
                    }
                });
                </script>
</body>
</html>