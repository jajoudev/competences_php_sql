<?php session_start();
require 'db.php';
require 'nav_component.php' ?>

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
    <title>Mes réservations</title>
</head>

<body>
    <table>
        <thead>
            <tr>
                <th>User ID</th>
                <th>Vehicule ID</th>
                <th>Date de réservation</th>
                <th>Date de début prévue</th>
                <th>Date de fin prévue</th>
                <th>Statut</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($results as $result) {
                echo "<tr>";
                echo "<td>" . $result["user_id"] . "</td>";
                echo "<td>" . $result["vehicule_id"] . "</td>";
                echo "<td>" . $result["date_reservation"] . "</td>";
                echo "<td>" . $result["date_debut_prevue"] . "</td>";
                echo "<td>" . $result["date_fin_prevue"] . "</td>";
                echo "<td>" . $result["statut"] . "</td>";
                echo "</tr>";
            } ?>
        </tbody>
    </table>
</body>

</html>