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
  global $message;
  $test = 'test';
  return $message;
}
echo $test;
echo interieur() . "\n";
echo $message . "\n";

function compteur(): int
{
  $n = 0;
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

// Cela affiche undefined variable car la variable vit uniquement dans interieur().
// Cela affiche 111 au lieu de 123 car le compteur ne change plus.
// ça affiche la variable $message = 'Je suis à l'exterieur'.


// ============================================================
// ÉTAPE 3 : À toi.
// Complète les fonctions. Chaque var_dump doit afficher
// la valeur écrite après « attendu ».
// ============================================================
$taux = 10;

function remise(float $prix, float $taux)
{
  // À toi : $taux n'existe pas dans la fonction. Ajoute-le en paramètre, ici et dans les deux appels.
  return $prix - $prix * $taux / 100;
}

function ajouterArticle(array $panier, string $article)
{
  // À toi : ajoute l'article à $panier et retourne le tableau
  $panier[] = $article;
  return $panier;
}

function numeroTicket()
{
  // À toi : retourne 1 au premier appel, 2 au deuxième, etc. (indice : static)
  static $numero = 0;
  $numero++;

  return $numero;
}

var_dump(remise(200, $taux)); // attendu : float(180)
var_dump(remise(50, $taux)); // attendu : float(45)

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