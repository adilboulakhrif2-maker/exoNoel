<?php
session_start();
require "functions/authentification.php";
$title = "Home";
$nav ="index";
require "includes/header.php";
?>

<section>
    <h1>Bienvenue sur MathPlay</h1>
    <img src="images/accueil.jpg" alt="" width="500">
    <p>MathPlay est un site pour faire tes calculs facilement : addition, soustraction, multiplication et division. Connecte-toi pour utiliser la calculatrice et retrouver tous tes résultats dans ton profil.</p>
</section>



<?php
require "includes/footer.php";
?>