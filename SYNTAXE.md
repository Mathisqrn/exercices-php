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

Pièges :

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
```

Pièges :

- `&&` : les deux conditions doivent être vraies. `||` : une seule suffit.
- `=` donne une valeur, `==` et `===` comparent.
- « 50 ou plus » s'écrit `>= 50`, pas `> 50`.
- Un seul bloc s'exécute : le premier dont la condition est vraie.

Pièges :

## Tableaux et foreach

Mon modèle :

```php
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
```

Pièges :

- Sans `break`, PHP continue dans le cas suivant.
- `'Samedi'` et `'samedi'` sont deux textes différents.

## Fonctions et portée

Mon modèle :

```php

```

Pièges :

## Inclusion de fichiers

Mon modèle :

```php

```

Pièges :

## GET et POST

Mon modèle :

```php

```

Pièges :

## Protéger les données

Mon modèle :

```php

```

Pièges :

## Exceptions

Mon modèle :

```php

```

Pièges :

## Fichiers et JSON

Mon modèle :

```php

```

Pièges :

## Sessions et cookies

Mon modèle :

```php

```

Pièges :

## PDO et requêtes préparées

Mon modèle :

```php

```

Pièges :
