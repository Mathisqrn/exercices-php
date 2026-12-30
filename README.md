# Exercices PHP

## Pourquoi ce repo

Je suis étudiant en 2e année de Licence Pro Métiers de l'Internet (Application Web) à l'Université de Limoges, en formation à distance.

Ce repo a deux buts :

- réviser le PHP et les bases de données de l'UE L204 pour l'examen ;
- montrer ma progression : chaque exercice est petit, lisible, avec sa consigne.

## Comment ça marche

- Les consignes, les questions de cours (QCM) et les réponses sont dans [EXERCICES.md](EXERCICES.md).
- Un dossier par exercice (`01-echo-variables`, `02-types`, ...), avec un `index.php` à ouvrir.
- Un commit par exercice, avec le numéro dans le message (par exemple `01 - Afficher et utiliser des variables`).
- Claude Code joue le rôle de tuteur : il prépare les énoncés, explique, donne des indices et relit mon code, mais il n'écrit pas les solutions (règles dans [CLAUDE.md](CLAUDE.md)).
- Je vérifie la syntaxe et les fonctions sur [php.net](https://www.php.net/manual/fr/).
- [SYNTAXE.md](SYNTAXE.md) est ma fiche personnelle, remplie au fil des exercices.

## Compétences par bloc

| Bloc | Exercices | Thème                 | Compétences visées                                                       |
| ---- | --------- | --------------------- | ------------------------------------------------------------------------ |
| 1    | 01 à 05   | Bases du langage      | affichage, variables, types, conditions, boucles                         |
| 2    | 06 à 11   | Tableaux et fonctions | tableaux, foreach, fonctions, portée, inclusion de fichiers              |
| 3    | 12 à 15   | Données et erreurs    | GET, POST, protection des données, exceptions                            |
| 4    | 16 à 19   | Garder des données    | fichiers, JSON, sessions, cookies                                        |
| 5    | 20 à 23   | Base de données       | PDO, requêtes préparées, ajout, modification, suppression, fonctions SQL |

## Lancer un exercice

1. Ouvrir un terminal dans le dossier du repo.
2. Lancer le serveur de PHP :

   ```bash
   php -S localhost:8000
   ```

3. Ouvrir <http://localhost:8000/01-echo-variables/> dans le navigateur.
4. Modifier `index.php`, enregistrer, recharger la page.

On peut aussi placer le dossier dans `htdocs` avec MAMP. Aucune base n'est à installer : les exercices 20 à 23 utilisent SQLite, en mémoire. La ligne à changer pour MySQL est indiquée dans `outils/base.php`.

Si les erreurs ne s'affichent pas, lancer `php -d display_errors=1 -S localhost:8000`.

## Suivi

| N°  | Notion                             | Statut  |
| --- | ---------------------------------- | ------- |
| 01  | Afficher et utiliser des variables | Fait    |
| 02  | Types et conversions               | Fait    |
| 03  | Conditions if, elseif, else        | Fait    |
| 04  | Switch et condition ternaire       | Fait    |
| 05  | Boucles for et while               | Fait    |
| 06  | Tableaux numérotés                 | Fait    |
| 07  | Tableaux associatifs et foreach    | Fait    |
| 08  | Chercher dans un tableau           | Fait    |
| 09  | Fonctions, paramètres et return    | Fait    |
| 10  | Portée des variables               | Fait    |
| 11  | Inclure des morceaux de page       | Fait    |
| 12  | Transmettre par l'URL avec GET     | Fait    |
| 13  | Formulaire avec POST               | Fait    |
| 14  | Protéger les données reçues        | Fait    |
| 15  | Erreurs et exceptions              | Fait    |
| 16  | Lire et écrire dans un fichier     | À faire |
| 17  | Lire et écrire du JSON             | À faire |
| 18  | Sessions et espace membre          | À faire |
| 19  | Cookies                            | À faire |
| 20  | Lire une base de données           | À faire |
| 21  | Requêtes préparées                 | À faire |
| 22  | Ajouter, modifier, supprimer       | À faire |
| 23  | Fonctions SQL                      | À faire |
