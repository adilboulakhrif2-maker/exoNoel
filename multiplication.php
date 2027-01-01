<?php
session_start();
require "functions/authentification.php";
require "functions/functionsMath.php";

if (!is_connected()) {
    header("Location: login.php");
    exit;
}

$title = "Multiplication";
$nav = "multiplication";
$erreur = null;
$nb1 = "";
$nb2 = "";
$resultat = "";

if (isset($_POST["nb1"])) {
    if (is_numeric($_POST["nb1"]) && is_numeric($_POST["nb2"])) {
        $nb1 = $_POST["nb1"];
        $nb2 = $_POST["nb2"];
        $resultat = multiplication($nb1, $nb2);

        $_SESSION["sauvegarde"][] = [
            "sauvegarde" => "Multiplication",
            "nb1" => $nb1,
            "nb2" => $nb2,
            "resultat" => $resultat
        ];

        if (isset($_SESSION["compteur"])) {
            $_SESSION["compteur"]++;
        } else {
            $_SESSION["compteur"] = 1;
        }
    } else {
        $erreur = "Vous devez introduire 2 nombres";
    }
}

require "includes/header.php";
?>

<h1>Multiplication</h1>

<?php if ($erreur): ?>
    <p><?php echo $erreur; ?></p>
<?php endif; ?>


<form action="multiplication.php" method="POST">
    <label for="nb1">Nombre 1</label>
    <input type="number" id="nb1" name="nb1" value="<?php echo $nb1; ?>">

    <label for="nb2">Nombre 2</label>
    <input type="number" id="nb2" name="nb2" value="<?php echo $nb2; ?>">

    <label for="resultat">Résultat</label>
    <input type="text" id="resultat" value="<?php echo $resultat; ?>">

    <button type="submit">Calculer</button>
</form>

<?php
require "includes/footer.php";
?>