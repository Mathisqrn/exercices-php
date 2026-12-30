<!DOCTYPE html>
<html lang="fr">

<head>
  <meta charset="UTF-8">
  <title>15 - Erreurs et exceptions</title>
</head>

<body>
  <h1>15 - Erreurs et exceptions</h1>
  <pre>
<?php
// ============================================================
// ÉTAPE 1 : un exemple qui marche déjà. Lance-le et lis la page.
// ============================================================
function diviser(float $a, float $b): float
{
  if ($b == 0) {
    throw new Exception('Division par zéro impossible !!!');
  }
  return $a / $b;
}

try {
  echo diviser(10, 4) . "\n";
  echo diviser(10, 5) . "\n";
  echo "Cette ligne n'est jamais affichée\n";
} catch (Exception $e) {
  echo 'Erreur : ' . $e->getMessage() . "\n";
}
echo "La page continue\n";

// ============================================================
// ÉTAPE 2 : modifie l'exemple ci-dessus.
// 1. Change les nombres pour qu'il n'y ait plus d'erreur.
// 2. Change le message de l'exception.
// 3. Appelle diviser(1, 0) en dehors du try, lis l'erreur, puis retire l'appel.
// ============================================================

// Si il n'y a plus d'erreur la ligne 'Cette ligne n'est jamais affichée' s'affiche car le code continue.
// Cela fait une erreur fatale on voit le message de l'exception dans l'erreur.

// ============================================================
// ÉTAPE 3 : À toi.
// Complète les fonctions. Chaque var_dump doit afficher
// la valeur écrite après « attendu ».
// ============================================================
function retirer(float $solde, float $montant)
{
  // À toi : lance une exception « Montant invalide » si le montant est inférieur ou égal à 0,
  // une exception « Solde insuffisant » s'il dépasse le solde, sinon retourne le nouveau solde
  if ($montant <= 0) {
    throw new Exception('Montant invalide');
  } else if ($montant > $solde) {
    throw new Exception('Solde insuffisant');
  } else {
    $solde = $solde - $montant;
    return $solde;
  }
}


function essayerRetrait(float $solde, float $montant)
{
  // À toi : appelle retirer dans un try
  // Retourne « Reste : <solde> », ou « Erreur : <message> » si une exception arrive
  try {
    $resultat = retirer($solde, $montant);
    return 'Reste : ' . $resultat;
  } catch (Exception $e) {
    return 'Erreur : ' . $e->getMessage();
  }
}

var_dump(retirer(100, 30)); // attendu : float(70)
var_dump(essayerRetrait(100, 30)); // attendu : string(10) "Reste : 70"
var_dump(essayerRetrait(100, 150)); // attendu : string(26) "Erreur : Solde insuffisant"
var_dump(essayerRetrait(100, 0)); // attendu : string(25) "Erreur : Montant invalide"
?>
</pre>
</body>

</html>