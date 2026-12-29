<?php 
if (isset($_POST["prix"])) {
    $prix = $_POST["prix"];
    if (is_numeric($prix) && $prix >= 1000 && $prix <= 50000 && $prix == (int)$prix) {
        echo "prix accepté";
    }
    else {
        echo "prix invalide";
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <form method="POST" action="4.Validation.php">
        <label for="prix">Prix :</label>
        <input type="text" name="prix">
        <button type="submit">Envoyer</button>
    </form>
</body>
</html>