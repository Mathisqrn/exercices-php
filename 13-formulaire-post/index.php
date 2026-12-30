<!DOCTYPE html>
<html lang="fr">

<head>
  <meta charset="UTF-8">
  <title>13 - Formulaire avec POST</title>
</head>

<body>
  <h1>13 - Formulaire avec POST</h1>

  <!-- ÉTAPE 1 : la page s'envoie les données à elle-même. -->
  <form method="post" action="index.php">
    <label>Plat préféré : <input type="text" name="plat"></label>
    <label>Ville : <input type="text" name="ville"></label>
    <button type="submit">Envoyer</button>
  </form>

  <?php
  if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $plat = $_POST['plat'] ?? '';
    echo '<p>Tu aimes : ' . htmlspecialchars($plat) . '</p>';
    $ville = $_POST['ville'] ?? '';
    echo '<p>Tu habites : ' . htmlspecialchars($ville) . '</p>';
  }
  ?>

  <!-- ÉTAPE 2 : ajoute un champ « ville » et affiche sa valeur. -->


  <p><a href="inscription.php">Aller à l'étape 3</a></p>
</body>

</html>