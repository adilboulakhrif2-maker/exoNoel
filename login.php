<?php 
$title = "Login";
$nav = "login";
require "includes/header.php";
?>

<h1>Login</h1>

<form action="login.php" method="post">
    <label for="prenom">Prénom</label>
    <input type="text" id="prenom" name="prenom">

    <label for="password">Mot de passe</label>
    <input type="password" id="password" name="password">

    <button type="submit">Se connecter</button>
</form>

<?php
require "includes/footer.php";
?>