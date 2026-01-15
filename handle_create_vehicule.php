<?php require "db.php";
error_reporting(E_ALL);
ini_set("display_errors", 1);

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $immatriculation = trim($_POST["immatriculation"]);
    $marque = trim($_POST["marque"]);
    $modele = trim($_POST["modele"]);
    $categorie = trim($_POST["categorie"]);
    $tarif_journalier = trim($_POST["tarif_journalier"]);
    $etat = trim($_POST["etat"]);

    if (empty($immatriculation) || empty($marque) || empty($modele) || empty($categorie) || empty($tarif_journalier) || empty($etat)) {
        echo "Tout les champs ne sont pas remplis correctement";
        return;
    }

    $sql = "INSERT INTO vehicules (immatriculation, marque, modele, categorie, tarif_journalier, etat) VALUES (:immatriculation, :marque, :modele, :categorie, :tarif_journalier, :etat)";
    $request = $pdo->prepare($sql);
    $request->bindValue(":immatriculation", $immatriculation);
    $request->bindValue(":marque", $marque);
    $request->bindValue(":modele", $modele);
    $request->bindValue(":categorie", $categorie);
    if ($tarif_journalier > 0) {
        $request->bindValue(":tarif_journalier", $tarif_journalier);
    } else {
        echo "Le tarif journalier ne doit pas être négatif";
    }




    $request->bindValue(":etat", $etat);
    $request->execute();

    header('Location: admin_vehicules.php');
    exit;
}
