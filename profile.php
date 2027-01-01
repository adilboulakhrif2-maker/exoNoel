<?php
session_start();

require "functions/authentification.php";

if (!is_connected()) {
    header("Location: login.php");
    exit;
}

$title = "Mon Profile";
$nav = "profile";
require "includes/header.php";
?>

<h1>Mon Profile</h1>
<p>Bienvenue <?php echo $_SESSION["prenom"]; ?> dans ta page de profil</p>

<?php if (isset($_SESSION["compteur"])): ?>
    <p>Vous avez fait <?php echo $_SESSION["compteur"]; ?> opérations mathématiques</p>
<?php else: ?>
    <p>Vous n'avez pas encore fait d'opération</p>
<?php endif; ?>

<?php if (isset($_SESSION["sauvegarde"])): ?>
    <h2>Toutes mes opérations</h2>
    <table>
        <tr>
            <th>Opérations</th>
            <th>Nombre 1</th>
            <th>Nombre 2</th>
            <th>Résultat</th>
        </tr>

        <?php foreach ($_SESSION["sauvegarde"] as $calcul) { ?>
            <tr>
                <td><?php echo $calcul["sauvegarde"]; ?></td>
                <td><?php echo $calcul["nb1"]; ?></td>
                <td><?php echo $calcul["nb2"]; ?></td>
                <td><?php echo $calcul["resultat"]; ?></td>
            </tr>
        <?php } ?>
    </table>
<?php endif; ?>


<?php
require "includes/footer.php";
?>