<?php
session_start();
$title = "Mon Profile";
$nav = "profile";
require "includes/header.php";
?>

<h1>Mon Profile</h1>
<p>Bienvenue <?php echo $_SESSION["prenom"]; ?> dans ta page de profil</p>

<?php
require "includes/footer.php";
?>