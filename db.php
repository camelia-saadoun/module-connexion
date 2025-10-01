<?php
try{
/** @var PDO $pdo */
$pdo = new PDO("mysql:host=localhost;dbname=moduleconnexion", "root", "");
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    // Si une erreur se produit (connexion ou requête), tu récupères le message d’erreur
    echo "Erreur : " . $e->getMessage();
}
?>
