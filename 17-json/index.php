<!DOCTYPE html>
<html lang="fr">

<head>
  <meta charset="UTF-8">
  <title>17 - Lire et écrire du JSON</title>
</head>

<body>
  <h1>17 - Lire et écrire du JSON</h1>
  <pre>
<?php
// ============================================================
// ÉTAPE 1 : un exemple qui marche déjà. Lance-le et lis la page.
// ============================================================
$livre = ['titre' => 'Carnet de route', 'pages' => 120, 'disponible' => true];

$json = json_encode($livre);
echo $json . "\n";

$retour = json_decode($json, true);
var_dump($retour['titre'] . "\n");

// ============================================================
// ÉTAPE 2 : modifie l'exemple ci-dessus.
// 1. Ajoute une clé 'disponible' qui vaut true et regarde le JSON.
// 2. Retire true dans json_decode et affiche $retour avec var_dump.
// 3. Encode un tableau numéroté, par exemple [1, 2, 3].
// ============================================================
$numero = [1, 2, 3];
$jsonNumero = json_encode($numero);
echo $jsonNumero . "\n";

// ============================================================
// ÉTAPE 3 : À toi.
// Complète les fonctions. Chaque var_dump doit afficher
// la valeur écrite après « attendu ».
// ============================================================
function lireConcerts(string $chemin)
{
  // À toi : lis le fichier et retourne un tableau associatif
  $texte = file_get_contents($chemin);
  $concerts = json_decode($texte, true);
  return $concerts;
}

function concertsDans(array $concerts, string $ville)
{
  // À toi : retourne un tableau avec le nom des artistes qui jouent dans cette ville
  $concertVille = [];
  foreach ($concerts as $concert) {
    if ($concert['ville'] == $ville) {
      $concertVille[] = $concert['artiste'];
    }
  }
  return $concertVille;
}

function enregistrer(string $chemin, array $concerts)
{
  // À toi : transforme le tableau en JSON et écris-le dans le fichier (indice : file_put_contents)
  $jsonConcert = json_encode($concerts, true);
  file_put_contents($chemin, $jsonConcert);
}

$concerts = lireConcerts('concerts.json');
var_dump(count($concerts)); // attendu : int(3)
var_dump(implode(', ', concertsDans($concerts, 'Tours'))); // attendu : string(24) "Nova Trio, Les Riverains"

$concerts[] = ['artiste' => 'Ligne 4', 'ville' => 'Tours'];
enregistrer('copie.json', $concerts);
var_dump(count(lireConcerts('copie.json'))); // attendu : int(4)
?>
</pre>
</body>

</html>