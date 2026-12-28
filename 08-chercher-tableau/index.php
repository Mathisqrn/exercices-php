<!DOCTYPE html>
<html lang="fr">

<head>
  <meta charset="UTF-8">
  <title>08 - Chercher dans un tableau</title>
</head>

<body>
  <h1>08 - Chercher dans un tableau</h1>
  <pre>
<?php
// ============================================================
// ÉTAPE 1 : un exemple qui marche déjà. Lance-le et lis la page.
// ============================================================
$capitales = ['France' => 'Paris', 'Italie' => 'Rome', 'Espagne' => 'Madrid', 'Allemagne' => 'Berlin'];

var_dump(array_key_exists('Italie', $capitales));
var_dump(in_array('Rome', $capitales));
var_dump(array_search('Madrid', $capitales));
var_dump(array_search('Berlin', $capitales));

// ============================================================
// ÉTAPE 2 : modifie l'exemple ci-dessus.
// 1. Cherche une clé qui n'existe pas.
// 2. Cherche une valeur avec array_key_exists : que se passe-t-il ?
// 3. Ajoute l'Allemagne et relance la recherche de Berlin.
// ============================================================

var_dump(array_search('Londres', $capitales));
var_dump(array_key_exists('Angleterre', $capitales));

// ============================================================
// ÉTAPE 3 : À toi.
// Écris ton code sous chaque « À toi ». La page doit afficher
// la valeur écrite après « attendu ».
// ============================================================
$fruits = ['pomme' => 5, 'poire' => 0, 'kiwi' => 12];
$contact = ['nom' => 'Ines', 'tel' => null];

// Affiche chaque résultat avec var_dump.

// À toi 1 : la clé « poire » existe-t-elle dans $fruits ?
// attendu : bool(true)

var_dump(array_key_exists('poire', $fruits));


// À toi 2 : la valeur 7 est-elle dans $fruits ?
// attendu : bool(false)

var_dump(in_array(7, $fruits));

// À toi 3 : quelle clé correspond à la valeur 12 ?
// attendu : string(4) "kiwi"

var_dump(array_search(12, $fruits));

// À toi 4 : teste la clé « tel » de $contact avec isset
// attendu : bool(false)

var_dump(isset($contact['tel']));

// À toi 5 : teste la même clé avec array_key_exists
// attendu : bool(true)

var_dump(array_key_exists('tel', $contact));
?>
</pre>
</body>

</html>