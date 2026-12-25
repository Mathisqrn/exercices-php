# Exercices

Chaque section donne la consigne, le critère de réussite et quatre questions de cours (QCM). Les réponses sont repliées sous chaque série de questions : j'essaie d'abord, je déplie ensuite.

**Lancer les pages.** Dans le dossier du repo : `php -S localhost:8000`.

**Comment lire `attendu`.** Dans la zone « À toi », chaque résultat est suivi d'un commentaire `// attendu : ...`. Avec `var_dump`, PHP affiche aussi le type : `int(3)`, `bool(true)`, `string(5) "Tours"`. Le nombre d'un `string` compte les octets : une lettre accentuée en prend deux.

<!-- Les sections d'exercices sont ajoutées ci-dessous -->

## 01 - Afficher et utiliser des variables (10 min)

**Consigne**

1. Ouvre `http://localhost:8000/01-echo-variables/` et lis le code de l'ÉTAPE 1 en regardant ce qui s'affiche.
2. ÉTAPE 2 : change les valeurs, ajoute une variable, provoque une erreur de syntaxe.
3. ÉTAPE 3 : affiche les trois phrases avec les variables données.

**Critère de réussite** : la page affiche, dans l'ordre, chaque valeur indiquée après `attendu`.

**Questions de cours**

1. Où le code PHP est-il exécuté ?
   - a) dans le navigateur
   - b) sur le serveur
   - c) dans la base de données
2. Par quoi commence le nom d'une variable ?
   - a) $
   - b) #
   - c) @
3. Quel signe assemble deux textes ?
   - a) +
   - b) &
   - c) .
4. Qu'affiche `echo '$ville';` si `$ville` vaut `Tours` ?
   - a) Tours
   - b) $ville
   - c) une erreur

<details>
<summary>Réponses</summary>

1. **b** : le serveur exécute le PHP et n'envoie que le résultat, en général du HTML.
2. **a** : toutes les variables PHP commencent par `$`.
3. **c** : le point sert à concaténer. Le `+` sert à additionner des nombres.
4. **b** : les guillemets simples affichent le texte tel quel. Il faut des guillemets doubles pour remplacer la variable.

</details>

## 02 - Types et conversions (10 min)

**Consigne**

1. Ouvre `http://localhost:8000/02-types/` et lis le code de l'ÉTAPE 1 en regardant ce qui s'affiche.
2. ÉTAPE 2 : compare les types obtenus avec des divisions et des conversions.
3. ÉTAPE 3 : affiche les quatre résultats avec `var_dump`.

**Critère de réussite** : la page affiche, dans l'ordre, chaque valeur indiquée après `attendu`.

**Questions de cours**

1. À quoi sert `var_dump` ?
   - a) supprimer une variable
   - b) afficher la valeur et le type
   - c) convertir en texte
2. Que donne `10 % 3` ?
   - a) 3
   - b) 1
   - c) 3.33
3. Que compare `===` ?
   - a) la valeur et le type
   - b) la valeur seulement
   - c) le type seulement
4. Comment écrire un nombre décimal ?
   - a) 3,14
   - b) "3,14"
   - c) 3.14

<details>
<summary>Réponses</summary>

1. **b** : c'est l'outil de base pour comprendre ce que contient une variable.
2. **b** : `%` donne le reste de la division : 10 = 3 × 3 + 1.
3. **a** : `==` peut convertir avant de comparer, `===` ne convertit jamais.
4. **c** : PHP utilise la notation anglaise, avec un point.

</details>

## 03 - Conditions if, elseif, else (15 min)

**Consigne**

1. Ouvre `http://localhost:8000/03-conditions/` et lis le code de l'ÉTAPE 1 en regardant ce qui s'affiche.
2. ÉTAPE 2 : passe dans chaque branche, puis échange `&&` et `||`.
3. ÉTAPE 3 : écris les trois conditions, puis change les valeurs pour tester les autres cas.

**Critère de réussite** : la page affiche, dans l'ordre, chaque valeur indiquée après `attendu`.

**Questions de cours**

1. Que vaut `true && false` ?
   - a) true
   - b) false
   - c) null
2. Que vaut `true || false` ?
   - a) true
   - b) false
   - c) une erreur
3. Combien de blocs s'exécutent dans un if, elseif, else ?
   - a) tous ceux qui sont vrais
   - b) un seul
   - c) toujours deux
4. Que fait `if ($a = 5)` ?
   - a) compare $a à 5
   - b) provoque toujours une erreur
   - c) donne la valeur 5 à $a

<details>
<summary>Réponses</summary>

1. **b** : avec `&&`, toutes les conditions doivent être vraies.
2. **a** : avec `||`, une seule condition vraie suffit.
3. **b** : PHP s'arrête à la première condition vraie. Le `else` prend tous les autres cas.
4. **c** : un seul `=` affecte une valeur. Pour comparer, il faut `==` ou `===`.

</details>

## 04 - Switch et condition ternaire (10 min)

**Consigne**

1. Ouvre `http://localhost:8000/04-switch-ternaire/` et lis le code de l'ÉTAPE 1 en regardant ce qui s'affiche.
2. ÉTAPE 2 : teste chaque cas, puis retire un `break`.
3. ÉTAPE 3 : écris un `switch` et une condition ternaire.

**Critère de réussite** : la page affiche, dans l'ordre, chaque valeur indiquée après `attendu`.

**Questions de cours**

1. À quoi sert `break` dans un `switch` ?
   - a) à sortir du switch
   - b) à recommencer
   - c) à afficher une erreur
2. Quand le bloc `default` est-il exécuté ?
   - a) toujours
   - b) jamais
   - c) quand aucun cas ne correspond
3. Que vaut `(5 > 3) ? 'oui' : 'non'` ?
   - a) oui
   - b) non
   - c) true
4. Quand le `switch` est-il pratique ?
   - a) pour répéter du code
   - b) pour comparer une variable à plusieurs valeurs
   - c) pour déclarer un tableau

<details>
<summary>Réponses</summary>

1. **a** : sans `break`, PHP continue dans le cas suivant.
2. **c** : c'est l'équivalent du `else`.
3. **a** : la condition est vraie, donc la première valeur est choisie.
4. **b** : il évite d'écrire plusieurs fois la même variable dans des `elseif`.

</details>

## 05 - Boucles for et while (15 min)

**Consigne**

1. Ouvre `http://localhost:8000/05-boucles/` et lis le code de l'ÉTAPE 1 en regardant ce qui s'affiche.
2. ÉTAPE 2 : change le pas, la valeur de départ et observe `do...while`.
3. ÉTAPE 3 : écris une boucle `for`, une boucle `while` et un calcul de somme.

**Critère de réussite** : la page affiche, dans l'ordre, chaque valeur indiquée après `attendu`.

**Questions de cours**

1. Quelle boucle s'exécute au moins une fois ?
   - a) for
   - b) do...while
   - c) while
2. Que se passe-t-il si la condition d'un `while` reste toujours vraie ?
   - a) la boucle est infinie
   - b) PHP corrige seul
   - c) la boucle est ignorée
3. Que fait `$i++` ?
   - a) double $i
   - b) remet $i à 0
   - c) ajoute 1 à $i
4. Combien de tours fait `for ($i = 0; $i < 4; $i++)` ?
   - a) 3
   - b) 4
   - c) 5

<details>
<summary>Réponses</summary>

1. **b** : la condition est testée à la fin du tour.
2. **a** : il faut modifier la variable testée dans la boucle.
3. **c** : c'est une incrémentation.
4. **b** : `$i` prend les valeurs 0, 1, 2 et 3.

</details>

## 06 - Tableaux numérotés (15 min)

**Consigne**

1. Ouvre `http://localhost:8000/06-tableaux/` et lis le code de l'ÉTAPE 1 en regardant ce qui s'affiche.
2. ÉTAPE 2 : ajoute et remplace des villes, puis lis une case qui n'existe pas.
3. ÉTAPE 3 : affiche les notes, la moyenne et la dernière valeur.

**Critère de réussite** : la page affiche, dans l'ordre, chaque valeur indiquée après `attendu`.

**Questions de cours**

1. Quel est l'indice de la première case ?
   - a) 1
   - b) 0
   - c) -1
2. Que renvoie `count([4, 5, 6])` ?
   - a) 3
   - b) 2
   - c) 15
3. Que fait `$t[] = 'x';` ?
   - a) vide le tableau
   - b) remplace la première case
   - c) ajoute à la fin
4. Quel est l'indice de la dernière case de `$t` numéroté depuis 0 ?
   - a) count($t)
   - b) count($t) - 1
   - c) count($t) + 1

<details>
<summary>Réponses</summary>

1. **b** : la numérotation commence à 0, comme en JavaScript.
2. **a** : `count` donne le nombre d'éléments.
3. **c** : PHP choisit le prochain numéro libre.
4. **b** : avec 4 cases, les indices vont de 0 à 3.

</details>

## 07 - Tableaux associatifs et foreach (20 min)

**Consigne**

1. Ouvre `http://localhost:8000/07-tableaux-associatifs/` et lis le code de l'ÉTAPE 1 en regardant ce qui s'affiche.
2. ÉTAPE 2 : ajoute des clés et des éléments, puis filtre l'affichage.
3. ÉTAPE 3 : parcours `$produits` avec `foreach` pour les trois affichages.

**Critère de réussite** : la page affiche, dans l'ordre, chaque valeur indiquée après `attendu`.

**Questions de cours**

1. Comment lire la clé `nom` de `$p` ?
   - a) $p->nom
   - b) $p['nom']
   - c) $p.nom
2. Que contient `$v` dans `foreach ($t as $c => $v)` ?
   - a) la clé
   - b) le tableau entier
   - c) la valeur
3. Quel signe relie une clé à sa valeur ?
   - a) =>
   - b) ->
   - c) =
4. Quelle boucle convient aux deux types de tableaux ?
   - a) for
   - b) foreach
   - c) aucune

<details>
<summary>Réponses</summary>

1. **b** : on met la clé entre crochets et entre guillemets.
2. **c** : `$c` contient la clé et `$v` la valeur.
3. **a** : `'nom' => 'Léa'`. La flèche `->` sert aux objets.
4. **b** : `foreach` marche avec des numéros comme avec des étiquettes.

</details>

## 08 - Chercher dans un tableau (10 min)

**Consigne**

1. Ouvre `http://localhost:8000/08-chercher-tableau/` et lis le code de l'ÉTAPE 1 en regardant ce qui s'affiche.
2. ÉTAPE 2 : cherche des clés et des valeurs absentes.
3. ÉTAPE 3 : choisis la bonne fonction pour chaque question.

**Critère de réussite** : la page affiche, dans l'ordre, chaque valeur indiquée après `attendu`.

**Questions de cours**

1. Que cherche `in_array` ?
   - a) une clé
   - b) une valeur
   - c) un type
2. Que renvoie `array_search` si elle ne trouve rien ?
   - a) 0
   - b) null
   - c) false
3. Quel est le premier argument de `array_key_exists` ?
   - a) la clé
   - b) le tableau
   - c) la valeur
4. Que renvoie `isset` sur une case qui vaut `null` ?
   - a) true
   - b) false
   - c) null

<details>
<summary>Réponses</summary>

1. **b** : `in_array(valeur, tableau)` répond par vrai ou faux.
2. **c** : compare avec `=== false`, car la clé trouvée peut valoir 0.
3. **a** : la clé d'abord, le tableau ensuite.
4. **b** : `isset` demande que la case existe et qu'elle ne soit pas `null`.

</details>

## 09 - Fonctions, paramètres et return (20 min)

**Consigne**

1. Ouvre `http://localhost:8000/09-fonctions/` et lis le code de l'ÉTAPE 1 en regardant ce qui s'affiche.
2. ÉTAPE 2 : change les arguments et la valeur par défaut, puis compare `return` et `echo`.
3. ÉTAPE 3 : complète `prixTtc`, `estMajeur` et `initiales`.

**Critère de réussite** : la page affiche, dans l'ordre, chaque valeur indiquée après `attendu`.

**Questions de cours**

1. Que fait `return` ?
   - a) affiche une valeur
   - b) renvoie une valeur et arrête la fonction
   - c) relance la fonction
2. Que se passe-t-il si une fonction n'est jamais appelée ?
   - a) son code ne s'exécute pas
   - b) elle s'exécute une fois
   - c) PHP affiche une erreur
3. Que vaut une fonction sans `return` ?
   - a) 0
   - b) false
   - c) null
4. À quoi sert `$taux = 20` dans les paramètres ?
   - a) à forcer la valeur 20
   - b) à donner une valeur par défaut
   - c) à créer une variable globale

<details>
<summary>Réponses</summary>

1. **b** : les instructions placées après `return` ne sont pas exécutées.
2. **a** : déclarer une fonction ne l'exécute pas.
3. **c** : PHP renvoie `null` par défaut.
4. **b** : l'argument devient facultatif.

</details>

## 10 - Portée des variables (15 min)

**Consigne**

1. Ouvre `http://localhost:8000/10-portee/` et lis le code de l'ÉTAPE 1 en regardant ce qui s'affiche.
2. ÉTAPE 2 : observe une variable locale, `static` et `global`.
3. ÉTAPE 3 : répare `remise`, qui affiche un avertissement au départ, puis complète les deux autres fonctions.

**Critère de réussite** : la page affiche, dans l'ordre, chaque valeur indiquée après `attendu`.

**Questions de cours**

1. Une variable créée dans une fonction est visible...
   - a) partout
   - b) sur toutes les pages
   - c) seulement dans cette fonction
2. Quelle est la façon la plus claire de donner une valeur à une fonction ?
   - a) un paramètre
   - b) global
   - c) un cookie
3. Que fait `static` ?
   - a) rend la variable constante
   - b) garde sa valeur entre deux appels
   - c) la partage avec toute la page
4. Que vaut une variable globale lue dans une fonction, sans `global` ?
   - a) sa valeur globale
   - b) elle est non définie
   - c) 0

<details>
<summary>Réponses</summary>

1. **c** : c'est une variable locale.
2. **a** : `global` marche, mais on ne voit plus de quoi la fonction dépend.
3. **b** : la variable reste locale, mais elle n'est pas remise à zéro.
4. **b** : PHP affiche un avertissement `Undefined variable`.

</details>

## 11 - Inclure des morceaux de page (15 min)

**Consigne**

1. Ouvre `http://localhost:8000/11-inclusion/` et lis le code de l'ÉTAPE 1 en regardant ce qui s'affiche.
2. ÉTAPE 2 : modifie le menu, puis compare `include` et `require` avec un fichier absent.
3. ÉTAPE 3 : complète la fonction dans le fichier inclus, puis crée ton propre fichier à inclure.

**Critère de réussite** : la page affiche, dans l'ordre, chaque valeur indiquée après `attendu`.

**Questions de cours**

1. Quel est l'intérêt d'inclure un menu ?
   - a) la page est plus belle
   - b) on le modifie à un seul endroit
   - c) il est caché
2. Que se passe-t-il si `require` ne trouve pas le fichier ?
   - a) le script s'arrête
   - b) rien
   - c) PHP crée le fichier
3. Que fait `require_once` ?
   - a) inclut le fichier au plus une fois
   - b) inclut une seule ligne
   - c) supprime le fichier
4. Un fichier inclus peut-il utiliser les variables déjà déclarées dans la page ?
   - a) non
   - b) oui
   - c) seulement avec static

<details>
<summary>Réponses</summary>

1. **b** : toutes les pages qui l'incluent sont mises à jour.
2. **a** : `require` provoque une erreur fatale, `include` un avertissement.
3. **a** : utile pour les fichiers de fonctions, qu'on ne peut pas déclarer deux fois.
4. **b** : son code s'exécute comme s'il était écrit à cet endroit.

</details>

## 12 - Transmettre par l'URL avec GET (15 min)

**Consigne**

1. Ouvre `http://localhost:8000/12-url-get/`, clique sur les liens et regarde l'URL et le résultat de l'ÉTAPE 1.
2. ÉTAPE 2 : dans `index.php`, ajoute un lien qui envoie un autre prénom et un autre âge.
3. ÉTAPE 3 : complète `reservation.php` pour gérer les trois cas ci-dessous.

**Critère de réussite** : chaque URL affiche les deux lignes prévues.

| URL | Destination | Billets |
| --- | ----------- | ------- |
| `reservation.php?ville=Tours&nb=2` | `Destination : Tours` | `Billets : 2` |
| `reservation.php` | `Destination : inconnue` | `Billets : 1` |
| `reservation.php?ville=Lyon&nb=abc` | `Destination : Lyon` | `Billets : 1` |

**Questions de cours**

1. Dans quel tableau PHP lit-on les paramètres de l'URL ?
   - a) $_POST
   - b) $_GET
   - c) $_URL
2. Quel signe sépare la page des paramètres ?
   - a) &
   - b) =
   - c) ?
3. Pourquoi vérifier un paramètre reçu par l'URL ?
   - a) le visiteur peut le modifier
   - b) l'URL est chiffrée
   - c) PHP l'exige
4. Quel est le type de `$_GET['nb']` pour `?nb=2` ?
   - a) int
   - b) string
   - c) bool

<details>
<summary>Réponses</summary>

1. **b** : `$_GET` est un tableau associatif, créé par PHP.
2. **c** : `?` commence la liste, `&` sépare les paramètres.
3. **a** : il suffit de changer l'adresse dans le navigateur.
4. **b** : tout ce qui vient de l'URL est du texte. Il faut convertir.

</details>

## 13 - Formulaire avec POST (25 min)

**Consigne**

1. Ouvre `http://localhost:8000/13-formulaire-post/`, envoie le formulaire de l'ÉTAPE 1 et lis le code.
2. ÉTAPE 2 : ajoute un champ « ville » au formulaire et affiche-le. Passe ensuite `method` à `get` et regarde l'URL.
3. ÉTAPE 3 : dans `inscription.php`, complète le traitement et ajoute le champ e-mail.

**Critère de réussite** : `inscription.php` affiche le bon message dans chaque cas.

| Pseudo | E-mail | Message |
| ------ | ------ | ------- |
| Tom | tom@exemple.fr | `Bienvenue Tom` |
| vide | tom@exemple.fr | `Le pseudo est obligatoire` |
| Tom | bonjour | `L'adresse e-mail est invalide` |
| vide | bonjour | les deux messages d'erreur |

**Questions de cours**

1. Où apparaissent les données envoyées en POST ?
   - a) dans l'URL
   - b) dans le corps de la requête
   - c) dans un cookie
2. Quel attribut HTML devient la clé dans `$_POST` ?
   - a) id
   - b) class
   - c) name
3. À quoi sert l'attribut `action` ?
   - a) à choisir la page qui reçoit les données
   - b) à choisir GET ou POST
   - c) à valider les champs
4. L'attribut HTML `required` suffit-il ?
   - a) oui
   - b) non, il faut aussi vérifier en PHP
   - c) seulement en POST

<details>
<summary>Réponses</summary>

1. **b** : elles ne se voient pas dans l'URL, mais elles ne sont pas secrètes pour autant.
2. **c** : sans `name`, le champ n'est pas envoyé.
3. **a** : `method` choisit GET ou POST.
4. **b** : le visiteur peut retirer `required` ou envoyer sa propre requête.

</details>

## 14 - Protéger les données reçues (15 min)

**Consigne**

1. Ouvre `http://localhost:8000/14-securiser/` et lis le code de l'ÉTAPE 1 en regardant ce qui s'affiche.
2. ÉTAPE 2 : compare l'affichage et le code source, puis teste d'autres saisies.
3. ÉTAPE 3 : complète `proteger`, `lireAge` et `choisirTri`.

**Critère de réussite** : la page affiche, dans l'ordre, chaque valeur indiquée après `attendu`.

**Questions de cours**

1. Qu'est-ce qu'une faille XSS ?
   - a) une panne du serveur
   - b) l'exécution de code injecté dans une page
   - c) un mot de passe faible
2. Que fait `htmlspecialchars` ?
   - a) remplace les caractères spéciaux du HTML
   - b) supprime le texte
   - c) chiffre le texte
3. Quand faut-il protéger l'affichage ?
   - a) jamais en POST
   - b) seulement avec GET
   - c) dès qu'une donnée vient de l'extérieur
4. Que renvoie `filter_var('abc', FILTER_VALIDATE_INT)` ?
   - a) 0
   - b) false
   - c) une erreur

<details>
<summary>Réponses</summary>

1. **b** : un visiteur envoie une balise, par exemple `script`, et les autres navigateurs l'exécutent.
2. **a** : `<` devient `&lt;`, donc le navigateur l'affiche au lieu de l'interpréter.
3. **c** : formulaire, URL, cookie et base de données peuvent contenir du code.
4. **b** : compare avec `=== false`, car 0 est un entier valide.

</details>

## 15 - Erreurs et exceptions (20 min)

**Consigne**

1. Ouvre `http://localhost:8000/15-exceptions/` et lis le code de l'ÉTAPE 1 en regardant ce qui s'affiche.
2. ÉTAPE 2 : fais disparaître l'erreur, puis provoque une exception sans `try`.
3. ÉTAPE 3 : complète `retirer` et `essayerRetrait`.

**Critère de réussite** : la page affiche, dans l'ordre, chaque valeur indiquée après `attendu`.

**Questions de cours**

1. Quel mot-clé déclenche une exception ?
   - a) catch
   - b) throw
   - c) try
2. Que se passe-t-il dans le `try` après une exception ?
   - a) le reste du bloc est ignoré
   - b) le bloc recommence
   - c) rien ne change
3. Que renvoie `$e->getMessage()` ?
   - a) le numéro de ligne
   - b) le nom du fichier
   - c) le texte donné à l'exception
4. Faut-il afficher les erreurs PHP sur un site en ligne ?
   - a) oui, pour aider les visiteurs
   - b) non, on les écrit dans un journal
   - c) seulement la nuit

<details>
<summary>Réponses</summary>

1. **b** : `throw` lance, `catch` attrape.
2. **a** : PHP passe directement au `catch`.
3. **c** : c'est le texte écrit dans `new Exception('...')`.
4. **b** : elles peuvent dévoiler des chemins et des failles. En développement, on les affiche.

</details>

## 16 - Lire et écrire dans un fichier (20 min)

**Consigne**

1. Ouvre `http://localhost:8000/16-fichiers/` et lis le code de l'ÉTAPE 1 en regardant ce qui s'affiche.
2. ÉTAPE 2 : modifie `villes.txt`, puis remets ses trois lignes de départ.
3. ÉTAPE 3 : complète `ajouterLigne`, `compterLignes` et `premiereLigne`.

**Critère de réussite** : la page affiche, dans l'ordre, chaque valeur indiquée après `attendu`.

**Questions de cours**

1. Que fait le mode `'a'` de `fopen` ?
   - a) efface le fichier
   - b) écrit à la fin
   - c) lit seulement
2. Que fait le mode `'w'` sur un fichier existant ?
   - a) vide son contenu
   - b) ajoute à la fin
   - c) provoque une erreur
3. Que renvoie `fgets` à la fin du fichier ?
   - a) une chaîne vide
   - b) 0
   - c) false
4. Que renvoie `file_get_contents` ?
   - a) un tableau de lignes
   - b) tout le fichier dans une chaîne
   - c) la taille du fichier

<details>
<summary>Réponses</summary>

1. **b** : `a` vient de « append », ajouter. Le fichier est créé s'il n'existe pas.
2. **a** : attention, le contenu est perdu dès l'ouverture.
3. **c** : c'est ce qui arrête la boucle `while`.
4. **b** : pratique pour un petit fichier lu en une fois.

</details>

## 17 - Lire et écrire du JSON (20 min)

**Consigne**

1. Ouvre `http://localhost:8000/17-json/` et lis le code de l'ÉTAPE 1 en regardant ce qui s'affiche.
2. ÉTAPE 2 : compare un tableau et un objet, puis encode une liste.
3. ÉTAPE 3 : complète les trois fonctions, puis ouvre `copie.json` pour vérifier son contenu.

**Critère de réussite** : la page affiche, dans l'ordre, chaque valeur indiquée après `attendu`.

**Questions de cours**

1. Que fait `json_encode` ?
   - a) lit un fichier
   - b) transforme une variable PHP en texte JSON
   - c) transforme du JSON en variable PHP
2. À quoi sert `true` dans `json_decode($json, true)` ?
   - a) à obtenir un tableau associatif
   - b) à vérifier le JSON
   - c) à trier les clés
3. Que renvoie `json_decode` sur un JSON invalide ?
   - a) false
   - b) un tableau vide
   - c) null
4. Quels guillemets utilise le JSON ?
   - a) simples
   - b) doubles
   - c) les deux

<details>
<summary>Réponses</summary>

1. **b** : `json_decode` fait l'inverse.
2. **a** : sans `true`, on obtient un objet.
3. **c** : on peut lire le détail avec `json_last_error_msg()`.
4. **b** : les clés et les textes sont toujours entre guillemets doubles.

</details>

## 18 - Sessions et espace membre (25 min)

**Consigne**

1. Ouvre `http://localhost:8000/18-sessions/` et recharge plusieurs fois : le compteur de l'ÉTAPE 1 augmente.
2. ÉTAPE 2 : ajoute dans la session l'heure de la première visite, sans la changer aux visites suivantes. Ouvre ensuite une fenêtre privée et compare.
3. ÉTAPE 3 : complète `connexion.php`, `espace.php` et `deconnexion.php`.

**Critère de réussite** : les cinq actions donnent le bon résultat, dans l'ordre.

1. Ouvrir `espace.php` sans être connecté renvoie vers `connexion.php`.
2. Envoyer un pseudo vide reste sur `connexion.php`.
3. Envoyer le pseudo « Tom » affiche `Bonjour Tom` dans `espace.php`.
4. Recharger `espace.php` affiche encore `Bonjour Tom`.
5. Se déconnecter, puis rouvrir `espace.php`, renvoie vers `connexion.php`.

**Questions de cours**

1. Où sont stockées les données d'une session ?
   - a) sur le serveur
   - b) dans l'URL
   - c) dans le navigateur
2. Où placer `session_start()` ?
   - a) en bas de la page
   - b) avant tout affichage
   - c) dans le formulaire
3. Faut-il appeler `session_start()` sur chaque page qui utilise la session ?
   - a) non
   - b) seulement sur l'accueil
   - c) oui
4. Que faire après `header('Location: ...')` ?
   - a) appeler exit
   - b) afficher un message
   - c) rien

<details>
<summary>Réponses</summary>

1. **a** : le navigateur garde seulement l'identifiant de session, dans un cookie.
2. **b** : la fonction envoie un cookie, donc rien ne doit être affiché avant.
3. **c** : sans cet appel, `$_SESSION` n'est pas disponible.
4. **a** : sans `exit`, le reste de la page continue de s'exécuter.

</details>

## 19 - Cookies (15 min)

**Consigne**

1. Ouvre `http://localhost:8000/19-cookies/`, recharge la page et trouve le cookie `visites` dans les outils du navigateur (F12, onglet Application ou Stockage).
2. ÉTAPE 2 : change la durée du cookie à 10 secondes, attends, puis recharge.
3. ÉTAPE 3 : complète le choix du thème, sa lecture et sa suppression.

**Critère de réussite** : les quatre actions donnent le bon résultat.

1. Sans cookie, la page affiche `Thème : clair`.
2. Choisir « sombre » affiche `Thème : sombre`, même après avoir fermé puis rouvert l'onglet.
3. Modifier le cookie à la main avec une autre valeur affiche `Thème : clair`.
4. Le bouton « Oublier » supprime le cookie et affiche `Thème : clair`.

**Questions de cours**

1. Où est stocké un cookie ?
   - a) sur le serveur
   - b) dans le navigateur
   - c) dans la base de données
2. Quand appeler `setcookie` ?
   - a) avant tout affichage
   - b) après le HTML
   - c) n'importe quand
3. Quand `$_COOKIE` contient-il un nouveau cookie ?
   - a) tout de suite
   - b) jamais
   - c) à la requête suivante
4. Comment supprimer un cookie ?
   - a) avec delete
   - b) avec une date d'expiration passée
   - c) en fermant la page

<details>
<summary>Réponses</summary>

1. **b** : le visiteur peut donc le lire, le modifier ou le supprimer.
2. **a** : le cookie part dans les en-têtes HTTP, avant le contenu.
3. **c** : le navigateur reçoit d'abord le cookie, puis le renvoie avec la page suivante.
4. **b** : on rappelle `setcookie` avec le même nom et une date passée.

</details>

## 20 - Lire une base de données (20 min)

**Consigne**

1. Ouvre `http://localhost:8000/20-bdd-lire/` et lis le code de l'ÉTAPE 1 en regardant ce qui s'affiche.
2. ÉTAPE 2 : filtre et trie la liste des albums.
3. ÉTAPE 3 : complète les trois fonctions avec `query` et `fetch`.

**Critère de réussite** : la page affiche, dans l'ordre, chaque valeur indiquée après `attendu`.

**Questions de cours**

1. À quoi sert PDO ?
   - a) à dessiner une page
   - b) à dialoguer avec une base de données
   - c) à lire un fichier texte
2. Que renvoie `fetch()` quand il n'y a plus de ligne ?
   - a) false
   - b) 0
   - c) une ligne vide
3. Que fait `ORDER BY annee DESC` ?
   - a) supprime les années
   - b) trie du plus ancien au plus récent
   - c) trie du plus récent au plus ancien
4. Quel est le rôle de la clé primaire ?
   - a) protéger la base
   - b) identifier chaque ligne de façon unique
   - c) trier les colonnes

<details>
<summary>Réponses</summary>

1. **b** : PDO fonctionne avec plusieurs bases : MySQL, SQLite, PostgreSQL.
2. **a** : c'est ce qui arrête la boucle `while`.
3. **c** : `DESC` trie dans l'ordre décroissant.
4. **b** : c'est souvent un champ `id` en auto-incrémentation.

</details>

## 21 - Requêtes préparées (20 min)

**Consigne**

1. Ouvre `http://localhost:8000/21-requetes-preparees/` et lis le code de l'ÉTAPE 1 en regardant ce qui s'affiche.
2. ÉTAPE 2 : change la recherche, puis utilise un paramètre nommé.
3. ÉTAPE 3 : complète les trois fonctions avec `prepare` et `execute`.

**Critère de réussite** : la page affiche, dans l'ordre, chaque valeur indiquée après `attendu`.

**Questions de cours**

1. Contre quoi protège une requête préparée ?
   - a) la perte de données
   - b) l'injection SQL
   - c) la faille XSS
2. Quelle méthode envoie les valeurs ?
   - a) prepare
   - b) fetch
   - c) execute
3. Combien de valeurs donner pour une requête avec deux `?` ?
   - a) deux, dans le même ordre
   - b) une seule
   - c) autant que de colonnes
4. Une requête préparée remplace-t-elle `htmlspecialchars` ?
   - a) oui
   - b) non, ce sont deux protections différentes
   - c) seulement avec MySQL

<details>
<summary>Réponses</summary>

1. **b** : la valeur reste une donnée, elle ne peut pas changer la requête.
2. **c** : `prepare` reçoit la requête avec des `?`, `execute` reçoit les valeurs.
3. **a** : chaque `?` correspond à une valeur du tableau.
4. **b** : l'une protège la base, l'autre protège l'affichage.

</details>

## 22 - Ajouter, modifier, supprimer (25 min)

**Consigne**

1. Ouvre `http://localhost:8000/22-bdd-ecrire/` et lis le code de l'ÉTAPE 1 en regardant ce qui s'affiche.
2. ÉTAPE 2 : ajoute un album, relis un prix, puis observe un `UPDATE` sans `WHERE`.
3. ÉTAPE 3 : complète les trois fonctions avec des requêtes préparées.

**Critère de réussite** : la page affiche, dans l'ordre, chaque valeur indiquée après `attendu`.

**Questions de cours**

1. Que fait `DELETE FROM albums` sans `WHERE` ?
   - a) rien
   - b) supprime toutes les lignes
   - c) supprime la première ligne
2. Faut-il donner l'id dans un `INSERT` avec auto-incrémentation ?
   - a) non
   - b) oui
   - c) seulement la première fois
3. Que renvoie `rowCount()` après un `UPDATE` ?
   - a) le nombre de colonnes
   - b) le nombre total de lignes
   - c) le nombre de lignes touchées
4. Dans quel ordre écrire les valeurs d'un `INSERT` ?
   - a) par ordre alphabétique
   - b) dans l'ordre des champs indiqués
   - c) dans n'importe quel ordre

<details>
<summary>Réponses</summary>

1. **b** : même danger avec `UPDATE` : sans `WHERE`, toutes les lignes changent.
2. **a** : la base choisit le numéro suivant.
3. **c** : 0 signifie qu'aucune ligne n'a été modifiée.
4. **b** : la première valeur va dans le premier champ, et ainsi de suite.

</details>

## 23 - Fonctions SQL (15 min)

**Consigne**

1. Ouvre `http://localhost:8000/23-fonctions-sql/` et lis le code de l'ÉTAPE 1 en regardant ce qui s'affiche.
2. ÉTAPE 2 : teste `MIN`, `LOWER` et `SUM`.
3. ÉTAPE 3 : complète les trois fonctions en laissant SQL faire les calculs.

**Critère de réussite** : la page affiche, dans l'ordre, chaque valeur indiquée après `attendu`.

**Questions de cours**

1. Que calcule `AVG` ?
   - a) la somme
   - b) la moyenne
   - c) le maximum
2. Combien de lignes renvoie `SELECT COUNT(*) FROM albums` ?
   - a) une seule
   - b) une par album
   - c) aucune
3. `UPPER(titre)` modifie-t-il la table ?
   - a) oui
   - b) seulement avec MySQL
   - c) non
4. À quoi sert `AS nb` ?
   - a) à filtrer
   - b) à donner un nom à la colonne du résultat
   - c) à trier

<details>
<summary>Réponses</summary>

1. **b** : `AVG` vient de « average », moyenne.
2. **a** : une fonction d'agrégat résume la table en une valeur.
3. **c** : la conversion concerne seulement le résultat de la requête.
4. **b** : on peut ensuite lire `$ligne['nb']`.

</details>
