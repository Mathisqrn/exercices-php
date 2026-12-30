<!DOCTYPE html>
<html lang="fr">

<head>
  <meta charset="UTF-8">
  <title>12 - Transmettre par l'URL avec GET</title>
</head>

<body>
  <h1>12 - Transmettre par l'URL avec GET</h1>

  <h2>Étape 1</h2>
  <!-- Dans du HTML, le signe & s'écrit &amp; -->
  <ul>
    <li><a href="exemple.php?prenom=Tom&amp;age=25">Tom, 25 ans</a></li>
    <li><a href="exemple.php">Sans paramètre</a></li>
  </ul>

  <h2>Étape 2</h2>
  <!-- Ajoute ici un lien vers exemple.php avec un autre prénom et un autre âge -->
  <ul>
    <Li><a href="exemple.php?prenom=Mathis&amp;age=21">Mathis, 21 ans</a></Li>
  </ul>

  <h2>Étape 3</h2>
  <ul>
    <li><a href="reservation.php?ville=Tours&amp;nb=2">Deux billets pour Tours</a></li>
    <li><a href="reservation.php">Sans paramètre</a></li>
    <li><a href="reservation.php?ville=Lyon&amp;nb=abc">Nombre incorrect</a></li>
  </ul>
</body>

</html>