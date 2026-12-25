<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <title>23 - Fonctions SQL</title>
</head>
<body>
<h1>23 - Fonctions SQL</h1>
<pre>
<?php
// ============================================================
// ÉTAPE 1 : un exemple qui marche déjà. Lance-le et lis la page.
// ============================================================
require '../outils/base.php';
$bdd = ouvrirBase();

$ligne = $bdd->query('SELECT COUNT(*) AS nb, MAX(prix) AS maxi FROM albums')->fetch();
echo $ligne['nb'] . ' albums, le plus cher coûte ' . $ligne['maxi'] . " euros\n";

$requete = $bdd->query('SELECT UPPER(titre) AS grand, LENGTH(titre) AS taille FROM albums');
while ($album = $requete->fetch()) {
  echo $album['grand'] . ' : ' . $album['taille'] . " caractères\n";
}

// ============================================================
// ÉTAPE 2 : modifie l'exemple ci-dessus.
// 1. Affiche aussi le prix le plus bas avec MIN.
// 2. Remplace UPPER par LOWER.
// 3. Affiche la somme des prix avec SUM.
// ============================================================

// ============================================================
// ÉTAPE 3 : À toi.
// Complète les fonctions. Chaque var_dump doit afficher
// la valeur écrite après « attendu ».
// ============================================================
function nombreDe(PDO $bdd, string $artiste)
{
  // À toi : retourne le nombre d'albums de cet artiste, en entier
}

function prixMoyen(PDO $bdd)
{
  // À toi : retourne le prix moyen, arrondi à une décimale par la requête SQL (AVG et ROUND)
}

function anneeDuPremier(PDO $bdd)
{
  // À toi : retourne l'année de l'album le plus ancien, en entier
}

var_dump(nombreDe($bdd, 'Ines Roche')); // attendu : int(3)
var_dump((float) prixMoyen($bdd)); // attendu : float(12.5)
var_dump(anneeDuPremier($bdd)); // attendu : int(2004)
?>
</pre>
</body>
</html>
