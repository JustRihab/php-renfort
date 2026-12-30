<?php
try {
    $pdo = new PDO("mysql:host=localhost;dbname=velo_nador", "root", "");
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
}
catch (PDOException $e) {
    die("Erreur de connexion à la base de données.");
}
$id = $_GET['id'];
$sql = "SELECT * FROM velos WHERE id = :id";
$stmt = $pdo->prepare($sql);
$stmt->execute([
    ':id' => $id
]);
$velo = $stmt->fetch(PDO::FETCH_ASSOC);
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $modele = trim($_POST['modele']);
    $prix = trim($_POST['prix_jour']);

    $sql = "UPDATE velos
            SET modele = :modele, prix_jour = :prix
            WHERE id = :id";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        ':modele' => $modele,
        ':prix' => $prix,
        ':id' => $id
    ]);
    header("Location: 5.PDO.php");
    exit;
}
function e($value) {
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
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
    <form method="POST">
        <label for="modele">Modèle</label>
        <input type="text" name="modele" value="<?= e($velo['modele']) ?>"><br>
        <label for="prix_jour">Prix</label>
        <input type="text" name="prix_jour" value="<?= e($velo['prix_jour']) ?>">
        <br>
        <button type="submit">Modifier</button>
    </form>
</body>
</html>
