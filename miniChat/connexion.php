<?php
$host = "localhost";
$username = "root";
$password = '';
$dbname = "heuze243_0";
try {
    $pdo = new PDO(
        "mysql:host=$host;dbname=$dbname",$username,$password
    );
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    //echo "Connexion réussie !";
} catch (PDOException $e) {
    echo "Erreur de connexion : " . $e->getMessage();
}
?>