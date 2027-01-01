<?php
session_start();
unset($_SESSION["connected"]);
unset($_SESSION["prenom"]);
header("Location: index.php");
exit;
?>