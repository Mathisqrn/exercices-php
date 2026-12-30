<!DOCTYPE html>
<html lang="fr">

<head>
  <meta charset="UTF-8">
  <title>16 - Lire et écrire dans un fichier</title>
</head>

<body>
  <h1>16 - Lire et écrire dans un fichier</h1>
  <pre>
<?php
// ============================================================
// ÉTAPE 1 : un exemple qui marche déjà. Lance-le et lis la page.
// ============================================================
$fichier = fopen('villes.txt', 'r');
while (($ligne = fgets($fichier)) !== false) {
  static $numeroLigne = 0;
  $numeroLigne++;
  echo $numeroLigne . '. ' . trim($ligne) . "\n";
}
fclose($fichier);

echo strlen(file_get_contents('villes.txt')) . " octets\n";

// ============================================================
// ÉTAPE 2 : modifie l'exemple ci-dessus.
// 1. Ajoute une ville dans villes.txt et recharge la page.
// 2. Affiche le numéro de chaque ligne.
// 3. Teste file_exists('absent.txt') avec var_dump.
// ============================================================
var_dump(file_exists('absent.txt'));
// ============================================================
// ÉTAPE 3 : À toi.
// Complète les fonctions. Chaque var_dump doit afficher
// la valeur écrite après « attendu ».
// ============================================================
function ajouterLigne(string $chemin, string $texte)
{
  // À toi : ouvre le fichier en mode ajout, écris le texte suivi de "\n", puis ferme le fichier
  $note = fopen($chemin, 'a');
  fwrite($note, $texte . "\n");
  fclose($note);
}

function compterLignes(string $chemin)
{
  // À toi : retourne le nombre de lignes du fichier, en le lisant avec fgets
  $total = 0;
  $f = fopen($chemin, 'r');
  while (($ligne = fgets($f)) !== false) {
    $total = $total + 1;
  }
  fclose($f);
  return $total;
}


function premiereLigne(string $chemin)
{
  // À toi : retourne la première ligne sans le saut de ligne, ou null si le fichier n'existe pas
  if (!file_exists($chemin)) {
    return null;
  }
  $f = fopen($chemin, 'r');
  $ligne = fgets($f);
  fclose($f);
  return trim($ligne);
}

// Le fichier notes.txt est vidé à chaque chargement, pour repartir de zéro.
fclose(fopen('notes.txt', 'w'));
ajouterLigne('notes.txt', 'Réviser PHP');
ajouterLigne('notes.txt', 'Dormir');

var_dump(compterLignes('notes.txt')); // attendu : int(2)
var_dump(compterLignes('villes.txt')); // attendu : int(3)
var_dump(premiereLigne('villes.txt')); // attendu : string(5) "Tours"
var_dump(premiereLigne('absent.txt')); // attendu : NULL
?>
</pre>
</body>

</html>