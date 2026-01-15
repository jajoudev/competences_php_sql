<?php require "db.php"; ?>

<?php $sql = "SELECT * FROM users JOIN vehicules ON users.id = vehicules.id JOIN reservations ON users.id = reservations.id";
$request = $pdo->prepare($sql);
$request->execute();
$results = $request->fetchAll(PDO::FETCH_ASSOC); ?>

<form action="handle_create_reservation.php" method="post">
    <select name="user" id="user">

        <?php foreach ($results as $reservation) {
            echo "<option value='" . $reservation['user_id'] . "'>" . $reservation['prenom'] . "" . $reservation['nom'] . "</option>";
        } ?>
    </select>

    <!-- <label for="marque">Marque</label>
    <input type="text" name="marque" id="marque"> -->

    <label for="vehicule_id">Vehicule ID</label>
    <input type="number" name="vehicule_id" id="vehicule_id">

    <label for="date_reservation">Date de réservation</label>
    <input type="date" name="date_reservation" id="date_reservation" value="<?= date('Y-m-d') ?>">

    <label for="date_debut_prevue">Date de début prévue</label>
    <input type="date" name="date_debut_prevue" id="date_debut_prevue">

    <label for="date_fin_prevue">Date de fin prévue</label>
    <input type="date" name="date_fin_prevue" id="date_fin_prevue">

    <label for="statut">Statut</label>
    <input type="text" name="statut" id="statut" value="en_attente">

    <button type="submit">Créer une réservation</button>
</form>