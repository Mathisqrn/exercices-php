<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <title>20 - Lire une base de données</title>
</head>
<body>
<h1>20 - Lire une base de données</h1>
<pre>
<?php
// ============================================================
// ÉTAPE 1 : un exemple qui marche déjà. Lance-le et lis la page.
// ============================================================
require '../outils/base.php';
$bdd = ouvrirBase();

// La base est recréée à chaque chargement : tu peux tout essayer.
$requete = $bdd->query('SELECT * FROM albums');
while ($album = $requete->fetch()) {
  echo $album['id'] . ' : ' . $album['titre'] . ' (' . $album['annee'] . ")\n";
}
$requete->closeCursor();

// ============================================================
// ÉTAPE 2 : modifie l'exemple ci-dessus.
// 1. Affiche aussi l'artiste et le prix de chaque album.
// 2. Ajoute WHERE annee > 2010 à la requête.
// 3. Ajoute ORDER BY prix, puis ORDER BY prix DESC.
// ============================================================

// ============================================================
// ÉTAPE 3 : À toi.
// Complète les fonctions. Chaque var_dump doit afficher
// la valeur écrite après « attendu ».
// ============================================================
function titres(PDO $bdd)
{
  // À toi : retourne un tableau avec tous les titres, dans l'ordre des id
  return [];
}

function titresRecents(PDO $bdd)
{
  // À toi : retourne les titres des deux albums les plus récents (ORDER BY et LIMIT)
  return [];
}

function albumLeMoinsCher(PDO $bdd)
{
  // À toi : retourne la ligne de l'album le moins cher
  return ['titre' => ''];
}

var_dump(implode(', ', titres($bdd))); // attendu : string(44) "Rive Nord, Carnets, Rive Sud, Minuit, Reflet"
var_dump(implode(', ', titresRecents($bdd))); // attendu : string(14) "Minuit, Reflet"
var_dump(albumLeMoinsCher($bdd)['titre']); // attendu : string(7) "Carnets"
?>
</pre>
</body>
</html>
