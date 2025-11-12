<?php
    require_once("connexion.php");
    $_SESSION["pseudo"] = $_POST["pseudo"];
    $pseudo = $_POST["pseudo"];
    $msg = $_POST["msg"];

    $stmt = $pdo->prepare("INSERT INTO messages (pseudo, message, date) VALUES (:pseudo, :msg, now())");
    $stmt->execute(array('pseudo' => strip_tags($pseudo), 'msg' => strip_tags($msg)));
    header('Location: miniChat.php')
?>