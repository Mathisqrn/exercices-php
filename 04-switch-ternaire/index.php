<!DOCTYPE html>
<html lang="fr">

<head>
  <meta charset="UTF-8">
  <title>04 - Switch et condition ternaire</title>
</head>

<body>
  <h1>04 - Switch et condition ternaire</h1>
  <pre>
<?php
// ============================================================
// ÉTAPE 1 : un exemple qui marche déjà. Lance-le et lis la page.
// ============================================================
$feu = 'bleu';

switch ($feu) {
  case 'vert':
    echo "Passe.\n";
    break;
  case 'orange':
    echo "Ralentis.\n";
    break;
  default:
    echo "Stop.\n";
}

$age = 17;
$statut = ($age >= 18) ? 'majeur' : 'mineur';
echo "Statut : $statut\n";

// ============================================================
// ÉTAPE 2 : modifie l'exemple ci-dessus.
// 1. Donne à $feu les valeurs 'vert', 'rouge', puis 'bleu'.
// 2. Avec 'vert', retire le premier break et observe.
// 3. Change $age pour obtenir « mineur ».
// ============================================================

// ============================================================
// ÉTAPE 3 : À toi.
// Écris ton code sous chaque « À toi ». La page doit afficher
// la valeur écrite après « attendu ».
// ============================================================
$jour = 'samedi';
$stock = 0;

// À toi 1 : avec un switch sur $jour, affiche
// « Week-end » pour samedi et dimanche, « Reprise » pour lundi, « Semaine » sinon
// attendu : Week-end
switch ($jour) {
  case 'lundi':
    echo "Reprise\n";
    break;
  case 'samedi':
    echo "Week-end\n";
    break;
  case 'dimanche':
    echo "Week-end\n";
    break;
  default:
    echo "Semaine\n";
}

// À toi 2 : avec une condition ternaire, affiche « Rupture » si $stock vaut 0, « En stock » sinon
// attendu : Rupture
$statut = ($stock == 0) ? 'Rupture' : 'En stock';
echo $statut;
?>
</pre>
</body>

</html>