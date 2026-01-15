<?php
require "db.php";
error_reporting(E_ALL);
ini_set("display_errors", 1);

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $email = trim($_POST["email"]);
    $password = trim($_POST["mot_de_passe"]);

    if (empty($email) || empty($password)) {
        echo "Tout les champs ne sont pas correctement remplis";
        return;
    } else {
        $sql = "SELECT * FROM users WHERE users.email = :email";
        $request = $pdo->prepare($sql);
        $request->bindValue(":email", $email);
        $request->execute();
        $result = $request->fetchAll(PDO::FETCH_ASSOC);

        if (count($result) > 0) {
            $user = $result[0];
            if ($user['password'] === $password) {
                echo "Le mot de passe correspond";
                session_start();

                $_SESSION["user"]["id"] = $user["id"];
                $_SESSION["user"]["nom"] = $user["nom"];
                $_SESSION["user"]["prenom"] = $user["prenom"];
                $_SESSION["user"]["email"] = $user["email"];
                $_SESSION["user"]["role"] = $user["role"];

                var_dump($user["id"]);

                if ($user["role"] === "client") {
                    header('Location: index.php');
                } else if ($user["role"] === "admin") {
                    header('Location: admin_profile.php');
                }
            }
        }
    }
}
