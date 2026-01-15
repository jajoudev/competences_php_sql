<?php session_start();
require "db.php";
require "nav_component.php"; ?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>

<body>
    <?php if (isset($_SESSION["user"])) {
        echo "<h1>Bienvenue " . $_SESSION["user"]["nom"] . " " . $_SESSION["user"]["prenom"] . " " . " vous êtes connecté en tant que " . $_SESSION["user"]["role"] . "</h1>";
    }  ?>
    
    <?php if($_SESSION["user"]["role"] === "client") {
        echo "<a href='profile.php'>Profile</a>";
    } ?>

    <?php if($_SESSION["user"]["role"] === "admin") {
        echo "<a href='admin_profile.php'>Profil Admin</a>";
    } ?>
</body>
</html>