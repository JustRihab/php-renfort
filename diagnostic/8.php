<?php
try {
    $pdo = new PDO("mysql:host=localhost;dbname=velo_nador", "root", "");
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
}
catch (PDOException $e) {
    die("Erreur de connexion à la base de données.");
}
$sql = "SELECT locations.client, velos.modele, locations.prix_total
        FROM locations
        INNER JOIN velos ON locations.velo_id = velos.id;";
$stmt = $pdo->query($sql);
$locations = $stmt->fetchAll(PDO::FETCH_ASSOC);
foreach ($locations as $location) {
    echo htmlspecialchars($location["client"], ENT_QUOTES, "UTF-8") . " - ";
    echo htmlspecialchars($location["modele"], ENT_QUOTES, "UTF-8") . " - ";
    echo htmlspecialchars($location["prix_total"], ENT_QUOTES, "UTF-8") . "<br>";
}
?>