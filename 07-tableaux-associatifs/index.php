<!DOCTYPE html>
<html lang="fr">

<head>
  <meta charset="UTF-8">
  <title>07 - Tableaux associatifs et foreach</title>
</head>

<body>
  <h1>07 - Tableaux associatifs et foreach</h1>
  <pre>
<?php
// ============================================================
// ÉTAPE 1 : un exemple qui marche déjà. Lance-le et lis la page.
// ============================================================
$velo = ['marque' => 'Tourangelle', 'couleur' => 'bleu', 'vitesses' => 7, 'taille' => 'L'];

echo $velo['couleur'] . "\n";

foreach ($velo as $cle => $valeur) {
  echo "$cle : $valeur\n";
}

$velos = [
  ['marque' => 'Tourangelle', 'prix' => 250],
  ['marque' => 'Ligérienne', 'prix' => 180],
  ['marque' => 'SEBIKES', 'prix' => 500]
];
foreach ($velos as $v) {
  if ($v['prix'] < 200) {
    echo $v['marque'] . ' coûte ' . $v['prix'] . " euros\n";
  }
}

// ============================================================
// ÉTAPE 2 : modifie l'exemple ci-dessus.
// 1. Ajoute une clé 'taille' à $velo.
// 2. Ajoute un troisième vélo à $velos.
// 3. Dans la dernière boucle, n'affiche que les vélos à moins de 200 euros.
// ============================================================

// ============================================================
// ÉTAPE 3 : À toi.
// Écris ton code sous chaque « À toi ». La page doit afficher
// la valeur écrite après « attendu ».
// ============================================================
$produits = [
  ['nom' => 'Stylo', 'prix' => 2, 'stock' => 10],
  ['nom' => 'Cahier', 'prix' => 4, 'stock' => 0],
  ['nom' => 'Sac', 'prix' => 35, 'stock' => 2],
];

// À toi 1 : affiche chaque produit avec son prix
// attendu : Stylo : 2 euros
// attendu : Cahier : 4 euros
// attendu : Sac : 35 euros

foreach ($produits as $p) {
  echo $p['nom'] . ' : ' . $p['prix'] . " euros\n";
}

// À toi 2 : affiche seulement les produits qui ont du stock
// attendu : En stock : Stylo
// attendu : En stock : Sac

foreach ($produits as $p) {
  if ($p['stock'] > 0) {
    echo 'En stock : ' . $p['nom'] . "\n";
  }
}
// À toi 3 : calcule la valeur totale du stock (prix × stock, pour tous les produits)
// attendu : Valeur du stock : 90 euros
$valeursStock = 0;
foreach ($produits as $p) {
  $valeursStock = $valeursStock + $p['prix'] * $p['stock'];
}
echo 'Valeur du stock : ' . $valeursStock . ' euros';
?>
</pre>
</body>

</html>