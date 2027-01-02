<?php
// ÉTAPE 3 : À toi. Un vrai site demanderait aussi un mot de passe.
session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  // À toi 1 : si le pseudo n'est pas vide, garde-le dans la session,
  // puis redirige vers espace.php (indice : header et exit)
  $pseudo = $_POST['pseudo'];
  if ($pseudo !== '') {
    $_SESSION['pseudo'] = $pseudo;
    header('Location: espace.php');
    exit;
  }
}
?>
<!DOCTYPE html>
<html lang="fr">

<head>
  <meta charset="UTF-8">
  <title>Connexion</title>
</head>

<body>
  <h1>Connexion</h1>
  <form method="post" action="connexion.php">
    <label>Pseudo : <input type="text" name="pseudo"></label>
    <button type="submit">Se connecter</button>
  </form>
</body>

</html>