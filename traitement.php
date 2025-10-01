<?php
require_once 'db.php';
if (isset($_POST['login']) && isset($_POST['password'])) { //vérifier les données du formulaire sont présents.
   if ($_POST['login']!= '' && $_POST['password'] != ''){  //véirifer que les données du formulaire ne sont pas vides.
   
    $stmt=$pdo->prepare("select * from utilisateurs where login = ? and password = ?;"); //préparation de la requête avec PDO
   $stmt->execute([$_POST['login'], $_POST['password']]);
   $result=$stmt->fetch(PDO::FETCH_ASSOC);
   // var_dump($result); // debug
    
    session_start();// Démarre la session 
    $_SESSION["login"] = $result["login"];// créer des propriétés dans la superglobal ex. : $_SESSION["login"] = $result["login"];
    header("Location: index.php");// Redirigé l'utilisateur ex. : header("Location: /index.php") à rediriger sur le profil;
}}                  
?>