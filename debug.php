<?php
session_start();
require "functions/authentification.php";
$title = "DEBUG";
$nav = "debug";
require "includes/header.php";
?>

<h1>DEBUG</h1>
<?php var_dump($_SESSION); ?>


<?php
require "includes/footer.php";
?>