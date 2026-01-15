<?php error_reporting(E_ALL); ini_set("display_errors", 1); 

$host = "mysql:dbname=easycar;host=localhost";
$db_user = "root";
$db_pass = "root";

$pdo = new PDO($host, $db_user, $db_pass);

if($pdo) {
    echo "Connexion réussi ✅";
} else {
    echo "Pas de connexion à la BDD ❌";
}

?>