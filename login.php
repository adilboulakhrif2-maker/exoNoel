<?php 
session_start();

require "functions/authentification.php";

if (is_connected()) {
    header("Location: profile.php");
    exit;
}

$title = "Login";
$nav = "login";
$erreur = null;

if (isset($_POST["prenom"])) {
    if ($_POST["prenom"] === "Adil" && $_POST["password"] === "cfitech") {
        $_SESSION["connected"] = true;
        $_SESSION["prenom"] = $_POST["prenom"];
        header("Location: profile.php");
        exit;
    } else {
        $erreur = "Prénom ou mot de passe incorrect";
    }
}

require "includes/header.php";
?>

<h1>Login</h1>

<?php 
    if ($erreur): ?>
    <p><?php echo $erreur; ?> </p>
    <?php endif; 
?>

<form action="login.php" method="POST">
    <label for="prenom">Prénom</label>
    <input type="text" id="prenom" name="prenom">

    <label for="password">Mot de passe</label>
    <input type="password" id="password" name="password">

    <button type="submit">Se connecter</button>
</form>

<?php
require "includes/footer.php";
?>