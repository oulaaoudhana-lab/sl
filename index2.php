<!DOCTYPE html>
<html>
<head>
    <title>Exercices PHP</title>
</head>
<body>

<?php
// Exercice 1
?>
<form method="post" action="">
    Email : <input type="email" name="email"><br>
    Mot de passe : <input type="password" name="motdepasse"><br>
    <input type="submit" name="env1" value="Envoyer">
</form>

<?php
if (isset($_POST['env1'])) {
    echo $_POST['email'] . "<br>";
    echo $_POST['motdepasse'] . "<br>";
}
?>

<hr>

<?php
// Exercice 2
?>
<form method="get" action="">
    Recherche : <input type="text" name="recherche">
    <input type="submit" value="Chercher">
</form>

<?php
if ($_GET) {
    echo $_GET['recherche'];
}
?>

<hr>

<?php
// Exercice 3
?>
<form method="post" action="">
    <input type="submit" name="btn3" value="Tester méthode">
</form>

<?php
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['btn3'])) {
    echo "C'est POST";
}
?>

<hr>

<?php
// Exercice 4
?>
<form method="get" action="">
    Nom : <input type="text" name="nom">
    <input type="submit" name="btnNom" value="Envoyer nom">
</form>

<form method="post" action="">
    Prénom : <input type="text" name="prenom">
    <input type="submit" name="btnPrenom" value="Envoyer prénom">
</form>

<?php
if ($_REQUEST) {
    echo $_REQUEST['nom'] . "<br>";
    echo $_REQUEST['prenom'] . "<br>";
}
?>

<hr>

<?php
// Exercice 5
?>
<form method="post" action="">
    <input type="submit" name="btn5" value="Afficher infos">
</form>

<?php
if (isset($_POST['btn5'])) {
    echo $_SERVER['REMOTE_ADDR'] . "<br>";
    echo $_SERVER['HTTP_USER_AGENT'] . "<br>";
    echo $_SERVER['REQUEST_URI'] . "<br>";
}
?>

</body>
</html>
