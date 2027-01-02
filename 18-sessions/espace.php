<?php
session_start();
if (!isset($_SESSION['pseudo'])) {
  header('Location: connexion.php');
  exit;
}
$pseudo = $_SESSION['pseudo'];

// À toi 2 : si personne n'est connecté, redirige vers connexion.php.
// Sinon, mets dans $pseudo la valeur gardée en session.
?>
<!DOCTYPE html>
<html lang="fr">

<head>
  <meta charset="UTF-8">
  <title>Espace membre</title>
</head>

<body>
  <h1>Espace membre</h1>
  <p>Bonjour <?= htmlspecialchars($pseudo) ?></p>
  <p><a href="deconnexion.php">Se déconnecter</a></p>
</body>

</html>