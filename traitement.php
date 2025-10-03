<?php
require_once 'db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Mise à jour du profil
    if (isset($_POST['action']) && $_POST['action'] === 'update_profile') {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        if (!isset($_SESSION['login'])) {
            header('Location: connexion.php');
            exit;
        }

        $currentLogin = $_SESSION['login'];
        $newLogin = trim($_POST['login'] ?? '');
        $prenom = trim($_POST['prenom'] ?? '');
        $nom = trim($_POST['nom'] ?? '');
        $password = trim($_POST['password'] ?? '');
        $password_confirm = trim($_POST['password_confirm'] ?? '');

        if ($newLogin === '' || $prenom === '' || $nom === '') {
            header('Location: profil.php');
            exit;
        }

        if ($password !== '' && $password !== $password_confirm) {
            // mots de passe différents
            header('Location: profil.php');
            exit;
        }

        // Si le login change, vérifier qu'il n'est pas déjà pris par un autre utilisateur
        if ($newLogin !== $currentLogin) {
            $check = $pdo->prepare('SELECT id FROM utilisateurs WHERE login = ?');
            $check->execute([$newLogin]);
            if ($check->fetch()) {
                // login déjà utilisé
                header('Location: profil.php');
                exit;
            }
        }

        if ($password === '') {
            // Ne met à jour que login, prenom, nom
            $update = $pdo->prepare('UPDATE utilisateurs SET login = ?, prenom = ?, nom = ? WHERE login = ?');
            $update->execute([$newLogin, $prenom, $nom, $currentLogin]);
        } else {
            // Met à jour aussi le mot de passe (sans hash, conforme à la demande)
            $update = $pdo->prepare('UPDATE utilisateurs SET login = ?, prenom = ?, nom = ?, password = ? WHERE login = ?');
            $update->execute([$newLogin, $prenom, $nom, $password, $currentLogin]);
        }

    // Mettre à jour la session si le login a changé
    $_SESSION['login'] = $newLogin;

    // Rediriger avec un flag de succès
    header('Location: profil.php?updated=1');
        exit;
    }
    // Inscription
    if (isset($_POST['action']) && $_POST['action'] === 'register') {
        $login = trim($_POST['login'] ?? '');
        $prenom = trim($_POST['prenom'] ?? '');
        $nom = trim($_POST['nom'] ?? '');
        $password = trim($_POST['password'] ?? '');
        $password_confirm = trim($_POST['password_confirm'] ?? '');

        // Validation simple
        if ($login === '' || $prenom === '' || $nom === '' || $password === '' || $password_confirm === '') {
            header('Location: inscription.php');
            exit;
        }

        if ($password !== $password_confirm) {
            // mots de passe différents
            header('Location: inscription.php');
            exit;
        }

        // Vérifier si le login existe déjà
        $check = $pdo->prepare('SELECT id FROM utilisateurs WHERE login = ?');
        $check->execute([$login]);
        if ($check->fetch()) {
            // login déjà utilisé
            header('Location: inscription.php');
            exit;
        }

        // Insérer en base (sans hash, comme demandé)
        $insert = $pdo->prepare('INSERT INTO utilisateurs (login, prenom, nom, password) VALUES (?, ?, ?, ?)');
        $insert->execute([$login, $prenom, $nom, $password]);

        // Après inscription, rediriger vers la page de connexion
        header('Location: connexion.php');
        exit;
    }

    // Connexion
    if (isset($_POST['login'], $_POST['password'])) {
        $login = trim($_POST['login']);
        $password = trim($_POST['password']);

        if ($login === '' || $password === '') {
            header('Location: connexion.php');
            exit;
        }

        $stmt = $pdo->prepare('SELECT * FROM utilisateurs WHERE login = ? AND password = ?');
        $stmt->execute([$login, $password]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($user) {
            if (session_status() === PHP_SESSION_NONE) {
                session_start();
            }
            $_SESSION['login'] = $user['login'];

            // Si l'utilisateur est 'admin', on redirige vers la page admin
            if (isset($user['login']) && $user['login'] === 'admin') {
                header('Location: admin.php');
                exit;
            }

            // Utilisateur normal -> profil
            header('Location: profil.php');
            exit;
        }

        // échec de l'authentification
        header('Location: connexion.php');
        exit;
    }
}

// Si accès direct sans POST valide, rediriger vers la page de connexion
header('Location: connexion.php');
exit;

?>