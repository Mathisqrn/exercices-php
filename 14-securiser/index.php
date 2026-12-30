<!DOCTYPE html>
<html lang="fr">

<head>
  <meta charset="UTF-8">
  <title>14 - Protéger les données reçues</title>
</head>

<body>
  <h1>14 - Protéger les données reçues</h1>
  <pre>
<?php
// ============================================================
// ÉTAPE 1 : un exemple qui marche déjà. Lance-le et lis la page.
// ============================================================
$message = '<h1>Salut</h1>';

echo $message . "\n";
echo htmlspecialchars($message) . "\n";

var_dump(filter_var('12', FILTER_VALIDATE_INT));
var_dump(filter_var('douze', FILTER_VALIDATE_INT));

// ============================================================
// ÉTAPE 2 : modifie l'exemple ci-dessus.
// 1. Affiche le code source de la page (clic droit) et compare les deux lignes.
// 2. Remplace <b> par <h1> dans $message.
// 3. Teste filter_var avec '12.5' puis avec ' 12 '.
// ============================================================

// ============================================================
// ÉTAPE 3 : À toi.
// Complète les fonctions. Chaque var_dump doit afficher
// la valeur écrite après « attendu ».
// ============================================================
function proteger(string $texte)
{
  // À toi : retourne le texte sans espaces autour, avec les balises HTML neutralisées
  // (indice : trim puis htmlspecialchars)
  $texteProteger = trim($texte);
  $texteProteger = htmlspecialchars($texteProteger);

  return $texteProteger;
}

function lireAge(string $saisie)
{
  // À toi : retourne l'âge en entier s'il est entre 0 et 120, false sinon
  if ($saisie >= 0 && $saisie <= 120) {
    return filter_var($saisie, FILTER_VALIDATE_INT);
  } else {
    return false;
  }
}

function choisirTri(string $tri)
{
  // À toi : retourne $tri s'il vaut « nom » ou « prix », et « nom » dans tous les autres cas
  if ($tri === 'nom' || $tri === 'prix') {
    return $tri;
  } else {
    $tri = 'nom';
    return $tri;
  }
}

// La fonction compte les caractères : regarde aussi le code source de la page.
var_dump(strlen(proteger('  <b>Oui</b> ') ?? '')); // attendu : int(22)
var_dump(lireAge('25')); // attendu : int(25)
var_dump(lireAge('200')); // attendu : bool(false)
var_dump(lireAge('abc')); // attendu : bool(false)
var_dump(choisirTri('prix')); // attendu : string(4) "prix"
var_dump(choisirTri('mot_de_passe')); // attendu : string(3) "nom"
?>
</pre>
</body>

</html>