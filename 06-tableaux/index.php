<!DOCTYPE html>
<html lang="fr">

<head>
  <meta charset="UTF-8">
  <title>06 - Tableaux numérotés</title>
</head>

<body>
  <h1>06 - Tableaux numérotés</h1>
  <pre>
<?php
// ============================================================
// ÉTAPE 1 : un exemple qui marche déjà. Lance-le et lis la page.
// ============================================================
$villes = ['Tours', 'Sablé', 'Lyon', 'Marseille', 'Angers'];
$villes[] = 'Lille';

echo $villes[0] . "\n";
echo count($villes) . " villes\n";

for ($i = 0; $i < count($villes); $i++) {
  echo "$i : $villes[$i]\n";
}

print_r($villes);

// ============================================================
// ÉTAPE 2 : modifie l'exemple ci-dessus.
// 1. Ajoute deux villes et recharge.
// 2. Remplace la ville numéro 1 par une autre.
// 3. Affiche $villes[10] et lis l'avertissement.
// ============================================================

echo $villes[10] . "\n";
// ============================================================
// ÉTAPE 3 : À toi.
// Écris ton code sous chaque « À toi ». La page doit afficher
// la valeur écrite après « attendu ».
// ============================================================
$notes = [12, 8, 15, 9];
// Ton code doit marcher aussi si on ajoute une note : utilise count().

// À toi 1 : affiche le nombre de notes
// attendu : Nombre : 4

echo 'Nombre : ' . count($notes) . "\n";

// À toi 2 : avec une boucle for, affiche chaque note numérotée à partir de 1
// attendu : Note 1 : 12
// attendu : Note 2 : 8
// attendu : Note 3 : 15
// attendu : Note 4 : 9

$countNotes = 1;
for ($i = 0; $i < count($notes); $i++) {
  echo 'Note ' . $countNotes . ' : ' . $notes[$i] . "\n";
  $countNotes = $countNotes + 1;
}

// À toi 3 : calcule et affiche la moyenne
// attendu : Moyenne : 11

echo 'Moyenne : ' . array_sum($notes) / count($notes) . "\n";

// À toi 4 : affiche la dernière note, sans écrire le nombre 3
// attendu : Dernière : 9

echo 'Dernière : ' . $notes[count($notes) - 1];
?>
</pre>
</body>

</html>