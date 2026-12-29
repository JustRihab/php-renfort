<?php
try {
    $pdo = new PDO("mysql:host=localhost;dbname=velo_nador", "root", "");
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
}
catch (PDOException $e) {
    die("Erreur de connexion à la base de données.");
}
    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
        $modele = trim($_POST['modele']);
        $reference = trim($_POST['reference']);
        $prix = trim($_POST['prix_jour']);
        $sql = "INSERT INTO velos (modele, reference, prix_jour)
                VALUES (:modele, :reference, :prix_jour)";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            ':modele' => $modele,
            ':reference' => $reference,
            ':prix_jour' => $prix
        ]);
        header("Location: 5.PDO.php");
        exit;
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
    <form method="post" action="6.AjtPDO.php">
        <label for="modele">Modele</label>
        <input type="text" id="modele" name="modele"><br>
        <label for="reference">Référence</label>
        <input type="text" id="reference" name="reference"><br>
        <label for="prix_jour">Prix</label>
        <input type="text" id="prix_jour" name="prix_jour"><br>
        <button type="submit">Ajouter</button>
    </form>
</body>
</html>