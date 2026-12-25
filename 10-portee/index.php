<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <title>10 - Portée des variables</title>
</head>
<body>
<h1>10 - Portée des variables</h1>
<pre>
<?php
// ============================================================
// ÉTAPE 1 : un exemple qui marche déjà. Lance-le et lis la page.
// ============================================================
$message = 'Je suis à l\'extérieur';

function interieur(): string
{
  $message = 'Je suis à l\'intérieur';
  return $message;
}

echo interieur() . "\n";
echo $message . "\n";

function compteur(): int
{
  static $n = 0;
  $n++;
  return $n;
}

echo compteur() . compteur() . compteur() . "\n";

// ============================================================
// ÉTAPE 2 : modifie l'exemple ci-dessus.
// 1. Crée une variable dans interieur() et essaie de l'afficher à l'extérieur.
// 2. Retire le mot static dans compteur() et explique le résultat.
// 3. Dans interieur(), écris global $message; en première ligne. Qu'est-ce qui change ?
// ============================================================

// ============================================================
// ÉTAPE 3 : À toi.
// Complète les fonctions. Chaque var_dump doit afficher
// la valeur écrite après « attendu ».
// ============================================================
$taux = 10;

function remise(float $prix)
{
  // À toi : $taux n'existe pas dans la fonction. Ajoute-le en paramètre, ici et dans les deux appels.
  return $prix - $prix * $taux / 100;
}

function ajouterArticle(array $panier, string $article)
{
  // À toi : ajoute l'article à $panier et retourne le tableau
  return $panier;
}

function numeroTicket()
{
  // À toi : retourne 1 au premier appel, 2 au deuxième, etc. (indice : static)
}

var_dump(remise(200)); // attendu : float(180)
var_dump(remise(50)); // attendu : float(45)

$panier = ['Stylo'];
$nouveau = ajouterArticle($panier, 'Sac');
var_dump(count($nouveau)); // attendu : int(2)
var_dump(count($panier)); // attendu : int(1)

var_dump(numeroTicket()); // attendu : int(1)
var_dump(numeroTicket()); // attendu : int(2)
?>
</pre>
</body>
</html>
