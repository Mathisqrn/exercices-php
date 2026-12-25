<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <title>01 - Afficher et utiliser des variables</title>
</head>
<body>
<h1>01 - Afficher et utiliser des variables</h1>
<pre>
<?php
// ============================================================
// ÉTAPE 1 : un exemple qui marche déjà. Lance-le et lis la page.
// ============================================================
$prenom = 'Léa';
$ville = 'Tours';
$age = 20;

echo 'Bonjour ' . $prenom . "\n";
echo "J'habite à $ville et j'ai $age ans.\n";
echo 'Avec des guillemets simples : $ville' . "\n";

// ============================================================
// ÉTAPE 2 : modifie l'exemple ci-dessus.
// 1. Change les trois valeurs et recharge la page.
// 2. Ajoute une variable $metier et affiche-la avec un point.
// 3. Retire un point-virgule, lis l'erreur, puis remets-le.
// ============================================================

// ============================================================
// ÉTAPE 3 : À toi.
// Écris ton code sous chaque « À toi ». La page doit afficher
// la valeur écrite après « attendu ».
// ============================================================
$produit = 'Casque';
$prix = 49.9;
$stock = 3;

// À toi 1 : affiche le produit avec la concaténation (le point)
// attendu : Produit : Casque

// À toi 2 : affiche le stock avec des guillemets doubles
// attendu : Il reste 3 exemplaires de Casque

// À toi 3 : calcule le prix de 2 casques dans une variable $total, puis affiche-la
// attendu : Total : 99.8 euros
?>
</pre>
</body>
</html>
