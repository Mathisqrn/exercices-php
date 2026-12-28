<!DOCTYPE html>
<html lang="fr">

<head>
  <meta charset="UTF-8">
  <title>05 - Boucles for et while</title>
</head>

<body>
  <h1>05 - Boucles for et while</h1>
  <pre>
<?php
// ============================================================
// ÉTAPE 1 : un exemple qui marche déjà. Lance-le et lis la page.
// ============================================================
for ($i = 1; $i <= 10; $i += 2) {
  echo "Tour numéro $i\n";
}

$places = 5;
while ($places > 0) {
  echo "Il reste $places places\n";
  $places--;
}

$essai = 10;
do {
  echo "Affiché au moins une fois\n";
} while ($essai < 5);

// ============================================================
// ÉTAPE 2 : modifie l'exemple ci-dessus.
// 1. Fais compter la première boucle de 2 en 2 jusqu'à 10.
// 2. Change la valeur de départ de $places.
// 3. Explique pourquoi le do...while affiche une ligne alors que sa condition est fausse.
// ============================================================

// car le echo est avant le while 

// ============================================================
// ÉTAPE 3 : À toi.
// Écris ton code sous chaque « À toi ». La page doit afficher
// la valeur écrite après « attendu ».
// ============================================================
// À toi 1 : avec for, affiche les trois premières lignes de la table de 7
// attendu : 7 x 1 = 7
// attendu : 7 x 2 = 14
// attendu : 7 x 3 = 21

for ($i = 1; $i <= 3; $i++) {
  echo '7 x ' . $i . ' = ' . $i * 7 . "\n";
}

// À toi 2 : avec while, affiche un compte à rebours à partir de 3, une ligne par nombre
// attendu : Départ dans 3
// attendu : Départ dans 2
// attendu : Départ dans 1
$rebours = 3;
while ($rebours > 0) {
  echo 'Départ dans ' . $rebours . "\n";
  $rebours = $rebours  - 1;
}

// À toi 3 : calcule la somme des nombres de 1 à 10 avec une boucle
// attendu : Somme : 55
$somme = 0;

for ($i = 1; $i <= 10; $i++) {
  $somme = $somme + $i;
}

echo 'Somme : ' . $somme;
?>
</pre>
</body>

</html>