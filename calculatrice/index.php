<?php
if (isset($_POST["val1"]) && isset($_POST["val2"]) && isset($_POST["operation"])) {
    $valeur1 = number_format( num: $_POST["val1"]);
    $valeur2 = number_format(num: $_POST["val2"]);
    $operation = $_POST["operation"];
    $resultat = 0;
    switch ($operation) {
        case "addition":
            $resultat = $valeur1 + $valeur2;
            break;
        case "soustraction":
            $resultat = $valeur1 - $valeur2;
            break;
        case "multiplication":
            $resultat = $valeur1 * $valeur2;
            break;
        case "division":
            $resultat = $valeur1 / $valeur2;
            break;
        default:
            break;
    }
}
?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="wnameth=device-wnameth, initial-scale=1.0">
    <title>Calculatrice</title>
</head>

<body>
    <form action="" method="POST">
        <label for="val1">Valeur 1 :</label>
        <input type="text" name="val1" size="10">
        <label for="val2">Valeur 2 :</label>
        <input type="text" name="val2" size="10">
        <div>
            <label>Operation : </label>
            <input type="radio" name="operation" value="addition" />
            <label for="addition">Addition</label>
            <input type="radio" name="operation" value="soustraction" />
            <label for="soustraction">Soustraction</label>
            <input type="radio" name="operation" value="multiplication" />
            <label for="multiplication">Multiplication</label>
            <input type="radio" name="operation" value="division" />
            <label for="division">Division</label>
        </div>
        <input type="submit" value="Calculer">
    </form>
    <h2><?php echo htmlspecialchars(string: $resultat ?? '')?></h2>
</body>

</html>