<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <title>Exemple GET</title>
</head>
<body>
<?php
// ÉTAPE 1 : lis ce code. Que se passe-t-il quand un paramètre manque ?
$prenom = 'inconnu';
if (isset($_GET['prenom'])) {
  $prenom = $_GET['prenom'];
}
$age = (int) ($_GET['age'] ?? 0);
?>
<!-- htmlspecialchars protège l'affichage : c'est le sujet de l'exercice 14 -->
<p>Prénom : <?= htmlspecialchars($prenom) ?></p>
<p>Âge : <?= $age ?></p>
<p><a href="index.php">Retour</a></p>
</body>
</html>
