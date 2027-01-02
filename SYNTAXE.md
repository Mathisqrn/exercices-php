# Ma fiche de syntaxe

Cette fiche est à remplir au fil des exercices, avec mes propres exemples : une rubrique est complète quand je peux la recopier de tête.

## Affichage et variables

Mon modèle :

```php
$prenom = 'Mathis';
$age = 21;

// Concaténation : le point colle les morceaux
echo 'Bonjour ' . $prenom . "\n";

// Interpolation : la variable est dans des guillemets doubles
echo "J'ai $age ans\n";
```

Pièges :

- `"$prenom"` affiche la valeur, `'$prenom'` affiche le texte `$prenom`.
- Le point n'ajoute pas d'espace : il faut l'écrire dans le texte, comme dans `'Bonjour '`.
- `"\n"` va à la ligne seulement entre guillemets doubles.

## Types et conversions

Mon modèle :

```php
$note = '12';

var_dump($note);         // string(2) "12"
var_dump((int) $note);   // int(12)
var_dump(12 % 5);        // int(2), le reste
var_dump($note == 12);   // bool(true)
var_dump($note === 12);  // bool(false)
```

Pièges :

- `==` peut convertir avant de comparer, `===` compare la valeur et le type.
- `/` divise, `%` donne le reste.
- Un décimal s'écrit avec un point : `3.14`.

## Conditions et boucles

Mon modèle :

```php
$age = 20;
$carte = false;

if ($age < 12) {
  echo "Tarif enfant\n";
} elseif ($age < 26 && $carte) {
  echo "Tarif réduit\n";
} else {
  echo "Plein tarif\n";
}

$taille = 'M';

switch ($taille) {
  case 'S':
    echo "Petit\n";
    break;
  case 'M':
    echo "Moyen\n";
    break;
  default:
    echo "Autre taille\n";
}

// Ternaire : condition ? valeur si vrai : valeur si faux
$acces = ($age >= 18) ? 'autorisé' : 'refusé';

// for : on connaît le nombre de tours
$total = 0;
for ($i = 1; $i <= 4; $i++) {
  $total = $total + $i;
}
echo 'Total : ' . $total . "\n";   // Total : 10

// while : on continue tant que la condition est vraie
$vies = 2;
while ($vies > 0) {
  echo 'Vies : ' . $vies . "\n";
  $vies--;
}
```

Pièges :

- `&&` : les deux conditions doivent être vraies. `||` : une seule suffit.
- `=` donne une valeur, `==` et `===` comparent.
- « 50 ou plus » s'écrit `>= 50`, pas `> 50`.
- Un seul bloc s'exécute : le premier dont la condition est vraie.
- Sans `break`, PHP continue dans le cas suivant.
- `'Samedi'` et `'samedi'` sont deux textes différents.
- Un total se met à 0 avant la boucle, jamais dedans.
- Dans un `while`, il faut modifier la variable testée, sinon la boucle est infinie.
- De `$i = 0` à `$i < 4`, il y a 4 tours : 0, 1, 2, 3.
- `do...while` s'exécute au moins une fois.

## Tableaux et foreach

Mon modèle :

```php
// Tableau numéroté
$prix = [5, 12, 7];
$prix[] = 20;                         // ajoute à la fin

echo $prix[0] . "\n";                 // 5, la première case
echo count($prix) . "\n";             // 4, le nombre de cases
echo $prix[count($prix) - 1] . "\n";  // 20, la dernière case
echo array_sum($prix) . "\n";         // 44, la somme

for ($i = 0; $i < count($prix); $i++) {
  echo $i . ' : ' . $prix[$i] . "\n";
}

// Tableau associatif : clé => valeur
$film = ['titre' => 'Azur', 'duree' => 95];
echo $film['titre'] . "\n";           // Azur

foreach ($film as $cle => $valeur) {
  echo $cle . ' : ' . $valeur . "\n";
}

// Liste de fiches : $joueur contient une fiche entière
$joueurs = [
  ['nom' => 'Lou', 'points' => 12],
  ['nom' => 'Max', 'points' => 7],
];

foreach ($joueurs as $joueur) {
  echo $joueur['nom'] . ' : ' . $joueur['points'] . "\n";
}

// Chercher : ce qu'on cherche d'abord, le tableau ensuite
$notes = ['Léa' => 14, 'Sam' => 9];
var_dump(array_key_exists('Léa', $notes));  // bool(true), la clé existe
var_dump(in_array(9, $notes));              // bool(true), la valeur existe
var_dump(array_search(9, $notes));          // string(3) "Sam", la clé trouvée
var_dump(isset($notes['Zoé']));             // bool(false)
```

Pièges :

- La première case est à l'indice 0, la dernière à `count($t) - 1`.
- Dans la boucle `for`, c'est `$i < count($t)`, pas `<=`, sinon `Undefined array key`.
- `count` donne le nombre de cases, `array_sum` leur somme.
- `array_last()` n'existe que depuis PHP 8.5.
- `=>` relie une clé à sa valeur, `->` sert aux objets.
- Dans une liste de fiches, il faut choisir une clé : `$joueur['nom']`.
- `array_search` renvoie la clé ou `false` : comparer avec `=== false`, car la clé peut valoir 0.
- `isset` répond `false` si la case vaut `null`, `array_key_exists` répond `true`.

## Fonctions et portée

Mon modèle :

```php
// Paramètres typés, valeur par défaut, type de retour
function aire(float $largeur, float $hauteur = 1): float
{
  return $largeur * $hauteur;
}

var_dump(aire(4, 2.5));  // float(10)
var_dump(aire(4));       // float(4), hauteur vaut 1

// Une comparaison vaut déjà true ou false
function estPair(int $n): bool
{
  return $n % 2 === 0;
}

// Fonctions de texte
echo strlen('PHP') . "\n";            // 3
echo substr('Bonjour', 0, 3) . "\n";  // Bon

// Portée : on donne la variable de la page en paramètre
$quantite = 3;

function total(float $prix, int $quantite): float
{
  return $prix * $quantite;
}

echo total(5, $quantite) . "\n";      // 15

// static : la valeur est gardée entre deux appels
function visite(): int
{
  static $n = 0;
  $n++;
  return $n;
}

echo visite() . visite() . "\n";      // 12
```

Pièges :

- `return` renvoie une valeur et arrête la fonction, `echo` affiche seulement.
- Sans `return`, la fonction renvoie `null`. Avec un type de retour comme `: string`, c'est une erreur fatale.
- Une fonction jamais appelée ne s'exécute pas.
- `.` colle deux textes, `'.'` affiche un point.
- Une fonction ne voit pas les variables de la page, et la page ne voit pas les siennes.
- Dans l'appel, écrire la variable (`$quantite`), pas sa valeur à la main (`3`).
- `global` donne accès à une variable de la page, mais un paramètre est plus clair.
- Un tableau donné à une fonction est copié : l'original ne change pas.

## Inclusion de fichiers

Mon modèle :

```php
// Morceau d'affichage : peut être inclus plusieurs fois
include 'morceaux/entete.php';

// Fichier de fonctions : une seule fois
require_once 'morceaux/outils.php';

// Nombre, décimales, signe décimal, séparateur des milliers
echo number_format(2500.5, 2, ',', ' ') . " €\n";  // 2 500,50 €
```

Pièges :

- Fichier absent : `include` affiche un avertissement et continue, `require` arrête la page.
- Un fichier de fonctions inclus deux fois provoque une erreur : utiliser `require_once`.
- Un fichier inclus voit les variables de la page, une fonction ne les voit pas.
- Sans le quatrième argument, `number_format` sépare les milliers avec une virgule.

## GET et POST

Mon modèle avec GET :

```php
// Adresse : recherche.php?mot=velo&page=2

// Texte, avec une valeur de secours si le paramètre manque
$mot = $_GET['mot'] ?? 'rien';

// Nombre : convertir d'abord, vérifier ensuite
$page = (int) ($_GET['page'] ?? 1);
if ($page < 1) {
  $page = 1;
}

echo htmlspecialchars($mot) . ', page ' . $page;
```

Mon modèle avec POST :

```html
<form method="post" action="contact.php">
  <label>Sujet : <input type="text" name="sujet" /></label>
  <label>E-mail : <input type="text" name="email" /></label>
  <button type="submit">Envoyer</button>
</form>
```

```php
$erreurs = [];
$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $sujet = $_POST['sujet'] ?? '';
  $email = $_POST['email'] ?? '';

  if ($sujet === '') {
    $erreurs[] = 'Le sujet manque';
  }
  if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $erreurs[] = 'E-mail incorrect';
  }

  if (count($erreurs) === 0) {
    $message = 'Reçu : ' . $sujet;
  }
}

// Plus bas, dans le HTML
echo htmlspecialchars($message);
```

Pièges :

- `?` commence les paramètres, `&` les sépare, `=` relie le nom à la valeur.
- Tout ce qui vient de l'URL ou d'un formulaire est du texte : convertir avec `(int)`.
- `(int) 'abc'` donne 0.
- `??` agit seulement si le paramètre est absent ou `null`, pas s'il est incorrect.
- `isset` répond `true` ou `false`, il ne donne pas la valeur.
- Sans `name`, un champ n'est pas envoyé.
- `action` choisit la page qui reçoit, `method` choisit GET ou POST.
- Ranger le texte dans `$message` et l'afficher dans le HTML, pas d'`echo` avant `<!DOCTYPE html>`.
- `required` ne suffit pas : toujours vérifier en PHP.
- Apostrophe entre guillemets simples : `\'`.

## Protéger les données

Mon modèle :

```php
// Texte affiché : enlever les espaces, puis neutraliser le HTML
$avis = '  <i>Super</i> ';
echo htmlspecialchars(trim($avis)) . "\n";  // &lt;i&gt;Super&lt;/i&gt; dans le code source

// Nombre entier : la valeur convertie, ou false
$quantite = filter_var('3', FILTER_VALIDATE_INT);  // int(3)

if ($quantite === false || $quantite < 0 || $quantite > 10) {
  echo "Quantité refusée\n";
} else {
  echo "Quantité : $quantite\n";
}

// Liste blanche : accepter seulement les valeurs prévues
$couleur = $_GET['couleur'] ?? 'bleu';
if ($couleur !== 'bleu' && $couleur !== 'vert') {
  $couleur = 'bleu';
}
```

Pièges :

- XSS : du code injecté dans une page, puis exécuté par le navigateur.
- `htmlspecialchars` s'utilise au moment d'afficher, pour toute donnée venue de l'extérieur, base de données comprise.
- `filter_var` renvoie `false` si la valeur est refusée : comparer avec `=== false`, car 0 est un entier valide.
- « Entre 0 et 10 » inclut les limites : `>=` et `<=`.

## Exceptions

Mon modèle :

```php
// Lancer une exception
function lireNote(int $note): int
{
  if ($note < 0 || $note > 20) {
    throw new Exception('Note impossible');
  }
  return $note;
}

// Attraper l'exception
function afficherNote(int $note): string
{
  try {
    $resultat = lireNote($note);
    return 'Note : ' . $resultat;
  } catch (Exception $e) {
    return 'Refus : ' . $e->getMessage();
  }
}

echo afficherNote(15) . "\n";  // Note : 15
echo afficherNote(25) . "\n";  // Refus : Note impossible
```

Pièges :

- `throw` lance, `try` surveille, `catch` attrape.
- Après une exception, le reste du `try` est ignoré.
- Une exception jamais attrapée provoque une erreur fatale.
- Garder le résultat de la fonction dans une variable, puis le renvoyer avec `return`.
- La fonction renvoie la donnée seule, le `"\n"` se met dans l'`echo`.
- Sur un site en ligne, les erreurs vont dans un journal, pas à l'écran.

## Fichiers et JSON

Mon modèle pour les fichiers :

```php
// Écrire : 'w' vide le fichier, 'a' ajoute à la fin
$f = fopen('score.txt', 'w');
fwrite($f, "10\n");
fwrite($f, "25\n");
fclose($f);

// Lire ligne par ligne
if (file_exists('score.txt')) {
  $total = 0;
  $f = fopen('score.txt', 'r');
  while (($ligne = fgets($f)) !== false) {
    $total = $total + (int) trim($ligne);
  }
  fclose($f);
  echo $total . "\n";  // 35
}
```

Mon modèle pour le JSON :

```php
$plats = [
  ['plat' => 'Soupe', 'prix' => 6],
  ['plat' => 'Pâtes', 'prix' => 9],
];

// Enregistrer : tableau vers texte, puis texte vers fichier
$json = json_encode($plats, JSON_UNESCAPED_UNICODE);
file_put_contents('menu.json', $json);

// Lire : fichier vers texte, puis texte vers tableau
$texte = file_get_contents('menu.json');
$menu = json_decode($texte, true);

// Garder seulement certains éléments
$petitsPrix = [];
foreach ($menu as $fiche) {
  if ($fiche['prix'] < 8) {
    $petitsPrix[] = $fiche['plat'];
  }
}
echo implode(', ', $petitsPrix);  // Soupe
```

Pièges :

- `'r'` lit, `'w'` efface tout dès l'ouverture, `'a'` écrit à la fin.
- `fgets` lit une ligne, puis renvoie `false` à la fin : comparer avec `!== false`.
- `fgets` garde le retour à la ligne : l'enlever avec `trim`.
- `file_get_contents` renvoie une chaîne, pas un tableau.
- `$chemin` est le nom du fichier, pas son contenu.
- `json_decode($json, true)` donne un tableau, sans `true` c'est un objet (`$fiche->plat`).
- `json_decode` renvoie `null` si le JSON est invalide.
- `$t[] = ...` ajoute une case, `return $t;` renvoie le tableau entier.
- Le JSON utilise toujours des guillemets doubles.

## Sessions et cookies

Mon modèle pour les sessions :

```php
// En haut de chaque page qui utilise la session, avant tout HTML
session_start();

// Garder une valeur seulement la première fois
if (!isset($_SESSION['langue'])) {
  $_SESSION['langue'] = 'fr';
}

// Compteur
$_SESSION['clics'] = ($_SESSION['clics'] ?? 0) + 1;
```

```php
// Protéger une page : rediriger, puis arrêter
session_start();
if (!isset($_SESSION['client'])) {
  header('Location: entree.php');
  exit;
}
$client = $_SESSION['client'];
```

```php
// Tout effacer
session_start();
$_SESSION = [];
session_destroy();
header('Location: entree.php');
exit;
```

Pièges :

- `session_start()` et `header` s'appellent avant tout affichage.
- Toujours `exit` après une redirection, sinon la page privée est quand même envoyée.
- Les données sont sur le serveur, le navigateur garde seulement l'identifiant dans un cookie.
- Sans `session_start()`, `$_SESSION` n'est pas disponible.
- Rediriger seulement si la saisie est bonne : `header` et `exit` vont dans le `if`.

## PDO et requêtes préparées

Mon modèle :

```php

```

Pièges :
