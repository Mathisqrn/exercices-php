<!DOCTYPE html>
<html lang="fr">

<head>
  <meta charset="UTF-8">
  <title>11 - Inclure des morceaux de page</title>
</head>

<body>
  <h1>11 - Inclure des morceaux de page</h1>
  <pre>
<?php
// ============================================================
// ÉTAPE 1 : un exemple qui marche déjà. Lance-le et lis la page.
// ============================================================
include 'includes/menu.php';
require_once 'includes/fonctions.php';

echo majuscules('texte transformé par une fonction incluse') . "\n";

include 'includes/menu.php';

// ============================================================
// ÉTAPE 2 : modifie l'exemple ci-dessus.
// 1. Ajoute un lien dans includes/menu.php et recharge la page.
// 2. Inclus le menu une deuxième fois en bas de l'exemple.
// 3. Écris include 'absent.php'; puis require 'absent.php'; et compare. Retire-les ensuite.
// ============================================================

// Avec include le site affiche juste un warning alors que require fait une erreur fatale.

// ============================================================
// ÉTAPE 3 : À toi.
// Écris ton code sous chaque « À toi ». La page doit afficher
// la valeur écrite après « attendu ».
// ============================================================
// À toi 1 : dans includes/fonctions.php, complète formaterPrix, puis affiche ici formaterPrix(12.5)
// attendu : 12,50 €

echo formaterPrix(12.5);

// À toi 2 : crée le fichier includes/pied.php avec la phrase « Site de révision PHP », puis inclus-le ici
// attendu : Site de révision PHP
include 'includes/pied.php';
?>
</pre>
</body>

</html>