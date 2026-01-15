<?php require 'db.php';
require 'nav_component.php';
session_start();
error_reporting(E_ALL);
ini_set("display_errors", 1); ?>

<?php $sql = "SELECT * FROM reservations";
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
                <th>Date de la réservation</th>
                <th>Date de début prévue</th>
                <th>Date de fin prévue</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($results as $reservation) {
                echo "<tr>";
                echo "<td>" . $reservation["date_reservation"] . "</td>";
                echo "<td>" . $reservation["date_debut_prevue"] . "</td>";
                echo "<td>" . $reservation["date_fin_prevue"] . "</td>";
                echo "</tr>";
            } ?>
        </tbody>
    </table>

    <?php require "admin_create_reservation.php" ?>
    <a href="admin_profile.php">Retourner à la dashboard admin</a>
</body>

</html>