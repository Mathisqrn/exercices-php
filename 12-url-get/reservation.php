<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <title>Réservation</title>
</head>
<body>
<?php
// ÉTAPE 3 : À toi.
// 1. Mets dans $ville le paramètre ville. S'il manque, garde « inconnue ».
// 2. Mets dans $billets le paramètre nb, converti en entier.
//    S'il manque ou s'il est inférieur à 1, garde 1.
$ville = '';
$billets = 1;
?>
<p>Destination : <?= htmlspecialchars($ville) ?></p>
<p>Billets : <?= $billets ?></p>
<p><a href="index.php">Retour</a></p>
</body>
</html>
