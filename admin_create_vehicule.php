<?php require "db.php" ?>

<form action="handle_create_vehicule.php" method="post">
    <label for="immatriculation">Immatriculation</label>
    <input type="text" name="immatriculation" id="immatriculation">

    <label for="marque">Marque</label>
    <input type="text" name="marque" id="marque">

    <label for="modele">Modele</label>
    <input type="text" name="modele" id="modele">

    <label for="modele">Catégorie</label>
    <input type="text" name="categorie" id="categorie">

    <label for="tarif_journalier">Tarif Journalier</label>
    <input type="number" name="tarif_journalier" id="tarif_journalier">

    <select name="etat" id="etat">
        <option value="disponible">disponible</option>
        <option value="loue">loue</option>
        <option value="maintenance">maintenance</option>
    </select>

    <button type="submit">Créer ton véhicule</button>
</form>