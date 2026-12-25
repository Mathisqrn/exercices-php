<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <title>22 - Ajouter, modifier, supprimer</title>
</head>
<body>
<h1>22 - Ajouter, modifier, supprimer</h1>
<pre>
<?php
// ============================================================
// ÉTAPE 1 : un exemple qui marche déjà. Lance-le et lis la page.
// ============================================================
require '../outils/base.php';
$bdd = ouvrirBase();

// La base est recréée à chaque chargement : tu peux tout essayer.
$requete = $bdd->prepare('INSERT INTO albums (titre, artiste, annee, prix) VALUES (?, ?, ?, ?)');
$requete->execute(['Horizon', 'Tom Petit', 2024, 14]);
echo 'Album ajouté avec l\'id ' . $bdd->lastInsertId() . "\n";

$requete = $bdd->prepare('UPDATE albums SET prix = ? WHERE titre = ?');
$requete->execute([11, 'Horizon']);

$requete = $bdd->prepare('DELETE FROM albums WHERE titre = ?');
$requete->execute(['Horizon']);
echo $requete->rowCount() . " ligne supprimée\n";

// ============================================================
// ÉTAPE 2 : modifie l'exemple ci-dessus.
// 1. Ajoute un deuxième album et affiche son id.
// 2. Relis le prix de l'album après UPDATE avec un SELECT.
// 3. Retire le WHERE de UPDATE et regarde tous les prix, puis remets-le.
// ============================================================

// ============================================================
// ÉTAPE 3 : À toi.
// Complète les fonctions. Chaque var_dump doit afficher
// la valeur écrite après « attendu ».
// ============================================================
$bdd = ouvrirBase(); // on repart de cinq albums

function ajouterAlbum(PDO $bdd, string $titre, string $artiste, int $annee, float $prix)
{
  // À toi : ajoute l'album et retourne son id en entier
}

function changerPrix(PDO $bdd, int $id, float $prix)
{
  // À toi : change le prix de cet album et retourne le nombre de lignes modifiées
}

function supprimerAlbum(PDO $bdd, int $id)
{
  // À toi : supprime cet album et retourne true si une ligne a été supprimée, false sinon
}

var_dump(ajouterAlbum($bdd, 'Départ', 'Tom Petit', 2025, 13)); // attendu : int(6)
var_dump(changerPrix($bdd, 1, 9)); // attendu : int(1)
var_dump(changerPrix($bdd, 99, 9)); // attendu : int(0)
var_dump(supprimerAlbum($bdd, 2)); // attendu : bool(true)
var_dump(supprimerAlbum($bdd, 2)); // attendu : bool(false)
?>
</pre>
</body>
</html>
