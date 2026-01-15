<?php require 'db.php';
require 'nav_component.php';
session_start();
error_reporting(E_ALL);
ini_set("display_errors", 1); ?>

<?php $sql = "SELECT * FROM vehicules";
$request = $pdo->prepare($sql);
$request->execute();
$results = $request->fetchAll(PDO::FETCH_ASSOC); ?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="table.css">
    <title>Admin Dashboard</title>
</head>

<body>
    <table>
        <thead>
            <tr>
                <th>Immatriculation</th>
                <th>Marque</th>
                <th>Modèle</th>
                <th>Catégorie</th>
                <th>Tarif Journalier</th>
                <th>Etat</th>
                <!-- <th>Actions > Passer en maintenance</th> -->
            </tr>
        </thead>
        <tbody>
            <!-- <?php function changeEtat($value)
            {
                if ($value["etat"] === "disponible" || $value["etat"] === "loue") {
                    echo $value["etat"] === "maintenance";
                }
            } ?> -->

            <?php foreach ($results as $vehicule) {
                echo "<tr>";
                echo "<td>" . $vehicule["immatriculation"] . "</td>";
                echo "<td>" . $vehicule["marque"] . "</td>";
                echo "<td>" . $vehicule["modele"] . "</td>";
                echo "<td>" . $vehicule["categorie"] . "</td>";
                echo "<td>" . $vehicule["tarif_journalier"] . "</td>";
                echo "<td>" . $vehicule["etat"] . "</td>";
                echo "</tr>";
            } ?>
        </tbody>
    </table>

    <h2>Créer ton propre véhicule !</h2>
    <?php require "admin_create_vehicule.php"; ?>

    <a href="admin_profile.php">Retourner à la dashboard admin</a>
</body>

</html>