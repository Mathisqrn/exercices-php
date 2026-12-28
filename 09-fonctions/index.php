<!DOCTYPE html>
<html lang="fr">

<head>
  <meta charset="UTF-8">
  <title>09 - Fonctions, paramètres et return</title>
</head>

<body>
  <h1>09 - Fonctions, paramètres et return</h1>
  <pre>
<?php
// ============================================================
// ÉTAPE 1 : un exemple qui marche déjà. Lance-le et lis la page.
// ============================================================
function saluer(string $prenom, string $formule = 'Hey'): string
{
  return $formule . ' ' . $prenom;
}

var_dump(saluer('Tom'));
var_dump(saluer('Tom', 'Salut'));
var_dump(strlen('PHP'));

// ============================================================
// ÉTAPE 2 : modifie l'exemple ci-dessus.
// 1. Appelle saluer avec ton prénom.
// 2. Change la valeur par défaut de $formule.
// 3. Remplace return par echo dans la fonction et observe le var_dump.
// ============================================================

var_dump(saluer('Mathis'));
// Avec echo, la fonction affiche le texte mais ne renvoie rien. Or « : string » promet un texte, d'où l'erreur fatale.

// ============================================================
// ÉTAPE 3 : À toi.
// Complète les fonctions. Chaque var_dump doit afficher
// la valeur écrite après « attendu ».
// ============================================================
function prixTtc(float $ht, float $taux = 20)
{
  // À toi : retourne le prix hors taxe plus la taxe (ht + ht × taux / 100)
  return ($ht + $ht * $taux / 100);
}

function estMajeur(int $age)
{
  // À toi : retourne true si l'âge est de 18 ans ou plus, false sinon
  return $age >= 18;
}

function initiales(string $prenom, string $nom)
{
  // À toi : retourne la première lettre de chacun, suivie d'un point (indice : substr)
  return substr($prenom, 0, 1) . '.' . substr($nom, 0, 1) . '.';
}

var_dump(prixTtc(100)); // attendu : float(120)
var_dump(prixTtc(50, 10)); // attendu : float(55)
var_dump(estMajeur(18)); // attendu : bool(true)
var_dump(estMajeur(12)); // attendu : bool(false)
var_dump(initiales('Tom', 'Petit')); // attendu : string(4) "T.P."
?>
</pre>
</body>

</html>