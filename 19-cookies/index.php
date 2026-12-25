<?php
// ÉTAPE 1 : lis ce code et recharge la page plusieurs fois.
$visites = (int) ($_COOKIE['visites'] ?? 0) + 1;
setcookie('visites', (string) $visites, time() + 3600);

// ÉTAPE 2 : change la durée du cookie ci-dessus.

// ÉTAPE 3 : À toi.
$theme = 'clair';

// À toi 1 : si le formulaire envoie un thème, garde-le 30 jours dans le cookie « theme »,
// puis recharge la page avec header('Location: index.php')

// À toi 2 : si le cookie « theme » existe et vaut « clair » ou « sombre », mets sa valeur dans $theme

// À toi 3 : si le bouton « Oublier » est utilisé, supprime le cookie, puis recharge la page
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <title>19 - Cookies</title>
</head>
<body>
<h1>19 - Cookies</h1>
<p>Visites : <?= $visites ?></p>

<h2>Étape 3</h2>
<p>Thème : <?= htmlspecialchars($theme) ?></p>
<form method="post" action="index.php">
  <button type="submit" name="theme" value="clair">Clair</button>
  <button type="submit" name="theme" value="sombre">Sombre</button>
  <button type="submit" name="oublier" value="1">Oublier</button>
</form>
</body>
</html>
