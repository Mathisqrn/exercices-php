<?php
// ÉTAPE 3 : À toi.
$erreurs = [];
$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  // À toi 1 : récupère pseudo et email dans $_POST, sans avertissement s'ils manquent
  // À toi 2 : ajoute les messages utiles dans $erreurs (indice : filter_var et FILTER_VALIDATE_EMAIL)
  // À toi 3 : sans erreur, mets « Bienvenue » et le pseudo dans $message
  $pseudo = $_POST['pseudo'] ?? '';
  $email = $_POST['email'] ?? '';

  if ($pseudo === '') {
    $erreurs[] = 'Le pseudo est obligatoire';
  }
  if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $erreurs[] = 'L\'adresse e-mail est invalide';
  }

  if (count($erreurs) === 0) {
    $message = 'Bienvenue ' . $pseudo;
  }
}
?>
<!DOCTYPE html>
<html lang="fr">

<head>
  <meta charset="UTF-8">
  <title>Inscription</title>
</head>

<body>
  <h1>Inscription</h1>

  <?php if ($message !== ''): ?>
    <p><?= htmlspecialchars($message) ?></p>
  <?php endif; ?>

  <?php foreach ($erreurs as $erreur): ?>
    <p><?= $erreur ?></p>
  <?php endforeach; ?>

  <form method="post" action="inscription.php">
    <label>Pseudo : <input type="text" name="pseudo"></label>
    <!-- À toi 4 : ajoute un champ texte nommé « email » -->
    <label>Email : <input type="text" name="email"></label>
    <button type="submit">S'inscrire</button>
  </form>
</body>

</html>