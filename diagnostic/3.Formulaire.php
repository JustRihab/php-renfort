<?php
$nom = "";
if ($_SERVER['REQUEST_METHOD'] === "POST"){
    $nom = $_POST["nom"] ?? "";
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
    <form method="POST" action="3.Formulaire.php">
        <label for="nom">Nom :</label>
        <input type="text" name="nom" value="<?= htmlspecialchars($nom) ?>">
        <button type="submit">Envoyer</button>
    </form>
    <?php
    if ($nom != "") {
        echo "Bonjour " . htmlspecialchars($nom);
    }
    ?>
</body>
</html>
