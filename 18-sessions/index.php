<?php
// ÉTAPE 1 : lis ce code et recharge la page plusieurs fois.
session_start();
$_SESSION['visites'] = ($_SESSION['visites'] ?? 0) + 1;
if (!isset($_SESSION['premiere_visite'])) {
  $_SESSION['premiere_visite'] = date('H:i:s');
}


// ÉTAPE 2 : garde l'heure de la première visite dans la session, puis affiche-la (indice : date('H:i:s')).
?>
<!DOCTYPE html>
<html lang="fr">

<head>
  <meta charset="UTF-8">
  <title>18 - Sessions</title>
</head>

<body>
  <h1>18 - Sessions et espace membre</h1>
  <p>Visites pendant cette session : <?= $_SESSION['visites'] ?></p>
  <p>Heure de votre première visite : <?= $_SESSION['premiere_visite'] ?></p>
  <p><a href="connexion.php">Aller à l'étape 3</a></p>
</body>

</html>