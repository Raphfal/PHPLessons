<?php
require_once("connexion.php");
if (isset($_SESSION["pseudo"])) {
    $_pseudo = $_SESSION["pseudo"];
} else {
    $_SESSION["pseudo"] = "";
}

$msgs = $pdo->query("SELECT pseudo,date_format(date,'%m/%d/%Y %H:%i:%S') as date ,message from messages order by date desc limit 5 ");
$resultat = $msgs->fetchall(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MiniChat</title>
</head>

<body>
    <form action="insertionBddMessage.php" method="post">
        <div>
            <p>Pseudo 25 caractères max</p>
            <input type="text" name="pseudo">
            <p>Message 255 caractères max</p>
            <input type="text" name="msg">
            <input type="submit" value="Envoyer">
        </div>
    </form>
    <div name="messages">
        <?php
        if ($msgs != null) {
            foreach ($resultat as $msg) {
                echo '<p>'.$msg["pseudo"] . " " . $msg["date"] . " " . $msg["message"].'</p>';
            }
        }
        ?>
    </div>
</body>

</html>