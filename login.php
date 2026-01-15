<?php require "db.php"; session_start(); require "nav_component.php" ?>

<form action="auth.php" method="post">
    <label for="email">Email</label>
    <input type="email" name="email" id="email">

    <label for="mot_de_passe">Mot de passe</label>
    <input type="password" name="mot_de_passe" id="mot_de_passe">

    <button type="submit">Se connecter</button>
</form>