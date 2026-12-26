<!DOCTYPE html>
<html lang="fr">

<head>
  <meta charset="UTF-8">
  <title>03 - Conditions if, elseif, else</title>
</head>

<body>
  <h1>03 - Conditions if, elseif, else</h1>
  <pre>
<?php
// ============================================================
// ÉTAPE 1 : un exemple qui marche déjà. Lance-le et lis la page.
// ============================================================
$temperature = 22;

if ($temperature < 5) {
  echo "Il fait froid.\n";
} elseif ($temperature < 18) {
  echo "Il fait frais.\n";
} else {
  echo "Il fait bon.\n";
}

$soleil = false;
if ($temperature > 10 || $soleil) {
  echo "On peut sortir.\n";
}

// ============================================================
// ÉTAPE 2 : modifie l'exemple ci-dessus.
// 1. Change $temperature pour passer dans chaque branche.
// 2. Passe $soleil à false et recharge.
// 3. Remplace && par || et explique ce qui change.
// ============================================================

// && c'est pour "et" et || pour "ou".

// ============================================================
// ÉTAPE 3 : À toi.
// Écris ton code sous chaque « À toi ». La page doit afficher
// la valeur écrite après « attendu ».
// ============================================================
$note = 14;
$age = 17;
$accompagne = true;
$panier = 60;
$membre = true;

// À toi 1 : affiche la mention selon $note
// moins de 10 : Ajourné, moins de 12 : Passable, moins de 14 : Assez bien,
// moins de 16 : Bien, sinon : Très bien
// attendu : Bien

if ($note < 10) {
  echo "Ajourné\n";
} else if ($note < 12) {
  echo "Passable\n";
} else if ($note < 14) {
  echo "Assez bien\n";
} else if ($note < 16) {
  echo "Bien\n";
} else {
  echo "Très bien\n";
}

// À toi 2 : l'entrée est autorisée si la personne a 18 ans ou plus, ou si elle est accompagnée
// Affiche « Entrée autorisée » ou « Entrée refusée »
// attendu : Entrée autorisée

if ($age >= 18 || $accompagne) {
  echo "Entrée autorisée\n";
} else {
  echo "Entrée refusée\n";
}

// À toi 3 : la livraison est offerte aux membres dont le panier vaut 50 ou plus
// Affiche « Livraison offerte » ou « Livraison payante »
// attendu : Livraison offerte
if ($membre && $panier >= 50) {
  echo "Livraison offerte\n";
} else {
  echo "LIvraison payante\n";
}
?>
</pre>
</body>

</html>