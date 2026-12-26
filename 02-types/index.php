<!DOCTYPE html>
<html lang="fr">

<head>
  <meta charset="UTF-8">
  <title>02 - Types et conversions</title>
</head>

<body>
  <h1>02 - Types et conversions</h1>
  <pre>
<?php
// ============================================================
// ÉTAPE 1 : un exemple qui marche déjà. Lance-le et lis la page.
// ============================================================

use BcMath\Number;

var_dump(20);
var_dump('20');
var_dump(3.14);
var_dump(true);
var_dump(null);
var_dump(is_int(20));
var_dump(17 % 5);
var_dump(20 / 5);
var_dump(20 / 3);
var_dump(is_int('20'));
var_dump('5' + 2);
var_dump('5' . 2);

// ============================================================
// ÉTAPE 2 : modifie l'exemple ci-dessus.
// 1. Ajoute var_dump(20 / 5) et var_dump(20 / 3) : compare les types.
// 2. Ajoute var_dump(is_int('20')).
// 3. Compare var_dump('5' + 2) et var_dump('5' . 2).
// ============================================================

// Le premier affiche int car c'est un entier l'autre afiche float czr c'est un nombre à virgules.
// ça met bool(false)
// ça met int(7) et string(2) "52"

// ============================================================
// ÉTAPE 3 : À toi.
// Écris ton code sous chaque « À toi ». La page doit afficher
// la valeur écrite après « attendu ».
// ============================================================
$saisie = '15';
$places = 4;

// À toi 1 : avec var_dump, affiche $saisie convertie en nombre entier
// attendu : int(15)
var_dump((int) $saisie);

// À toi 2 : avec var_dump, affiche le reste de la division de $saisie par $places
// attendu : int(3)

var_dump((int) $saisie % $places);
// À toi 3 : avec var_dump, compare $saisie et 15 avec ==
// attendu : bool(true)
var_dump($saisie == 15);

// À toi 4 : avec var_dump, compare $saisie et 15 avec ===
// attendu : bool(false)
var_dump($saisie === 15);
?>
</pre>
</body>

</html>