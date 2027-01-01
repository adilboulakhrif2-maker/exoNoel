<?php
session_start();
unset($_SESSION["connected"]);
unset($_SESSION["prenom"]);
unset($_SESSION["sauvegarde"]);
header("Location: index.php");
exit;
?>