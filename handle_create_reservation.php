<?php require "db.php";
error_reporting(E_ALL);
ini_set("display_errors", 1);

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $user = trim($_POST["user"]);
    $vehicule_id = trim($_POST["vehicule_id"]);
    $date_reservation = trim($_POST["date_reservation"]);
    $date_debut_prevue = trim($_POST["date_debut_prevue"]);
    $date_fin_prevue = trim($_POST["date_fin_prevue"]);
    $statut = trim($_POST["statut"]);

    if (empty($user) || empty($vehicule_id) || empty($date_reservation) || empty($date_debut_prevue) || empty($date_fin_prevue) || empty($statut)) {
        echo "Tout les champs ne sont pas remplis correctement";
        return;
    }

    $sql = "INSERT INTO reservations (user_id, vehicule_id, date_reservation, date_debut_prevue, date_fin_prevue, statut) VALUES (:user, :vehicule_id, :date_reservation, :date_debut_prevue, :date_fin_prevue, :statut)";
    $request = $pdo->prepare($sql);
    $request->bindValue(":user", $user);
    $request->bindValue(":vehicule_id", $vehicule_id);
    $request->bindValue(":date_reservation", $date_reservation);
    if ($date_fin_prevue >= $date_debut_prevue) {
        $request->bindValue(":date_debut_prevue", $date_debut_prevue);
        $request->bindValue(":date_fin_prevue", $date_fin_prevue);
    } else {
        echo "La date de fin doit être supérieure à la date du début";
    }

    $request->bindValue(":statut", $statut);
    $request->execute();

    header('Location: admin_reservations.php');
    exit;
}
