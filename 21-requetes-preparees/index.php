<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <title>21 - Requêtes préparées</title>
</head>
<body>
<h1>21 - Requêtes préparées</h1>
<pre>
<?php
// ============================================================
// ÉTAPE 1 : un exemple qui marche déjà. Lance-le et lis la page.
// ============================================================
require '../outils/base.php';
$bdd = ouvrirBase();

$requete = $bdd->prepare('SELECT titre FROM albums WHERE artiste = ?');
$requete->execute(['Ines Roche']);
while ($album = $requete->fetch()) {
  echo $album['titre'] . "\n";
}

// Pourquoi préparer ? Avec un texte collé dans la requête, le visiteur peut la modifier.
$saisie = "rien' OR '1' = '1";
$dangereuse = $bdd->query("SELECT COUNT(*) AS nb FROM albums WHERE artiste = '$saisie'");
echo 'Requête dangereuse : ' . $dangereuse->fetch()['nb'] . " albums trouvés\n";

$requete->execute([$saisie]);
var_dump($requete->fetch());

// ============================================================
// ÉTAPE 2 : modifie l'exemple ci-dessus.
// 1. Cherche l'autre artiste de la table.
// 2. Affiche le texte de la requête dangereuse avec echo et relis-la.
// 3. Remplace ? par :artiste, et le tableau par ['artiste' => 'Ines Roche'].
// ============================================================

// ============================================================
// ÉTAPE 3 : À toi.
// Complète les fonctions. Chaque var_dump doit afficher
// la valeur écrite après « attendu ».
// ============================================================
function titresDe(PDO $bdd, string $artiste)
{
  // À toi : retourne les titres de cet artiste, dans l'ordre des id
  return [];
}

function titresEntre(PDO $bdd, float $min, float $max)
{
  // À toi : retourne les titres dont le prix est entre $min et $max, du moins cher au plus cher
  return [];
}

function trouverAlbum(PDO $bdd, int $id)
{
  // À toi : retourne le titre de l'album, ou « Album introuvable »
}

var_dump(implode(', ', titresDe($bdd, 'Duo Lumen'))); // attendu : string(15) "Carnets, Minuit"
var_dump(implode(', ', titresEntre($bdd, 10, 15))); // attendu : string(17) "Reflet, Rive Nord"
var_dump(trouverAlbum($bdd, 4)); // attendu : string(6) "Minuit"
var_dump(trouverAlbum($bdd, 99)); // attendu : string(17) "Album introuvable"
?>
</pre>
</body>
</html>
