<?php
session_start();
session_unset();
require "functions/authentification.php";
$title = "RESET";
$nav = "reset";
require "includes/header.php";
?>

<h1>Reset</h1>
<p>Toute les sessions sont supprimer</p>

<?php
require "includes/footer.php";
?>