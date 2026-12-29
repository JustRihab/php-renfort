<?php
$pdo = new PDO("mysql:host=localhost;dbname=velo_nador", "root", "");
$sql = "SELECT modele, prix_jour FROM velos";
$stmt = $pdo->query($sql);
$velos = $stmt->fetchAll(PDO::FETCH_ASSOC);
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
        <table border="1">
            <tr>
                <th>Modele</th>
                <th>Prix</th>
            </tr>
            <?php foreach ($velos as $velo) { ?>
                <tr>
                    <td><?= e($velo["modele"]) ?></td>
                    <td><?= e($velo["prix_jour"]/100) ?> MAD</td>
                </tr>
            <?php } ?>
        </table>
        </body>
</html>