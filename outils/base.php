<?php

// Prépare une petite base d'albums inventés pour les exercices 20 à 23.
// Elle est créée en mémoire avec SQLite : rien à installer, et elle repart de zéro à chaque chargement.
//
// Avec MySQL et MAMP, seule la connexion change :
// $bdd = new PDO('mysql:host=localhost;dbname=ma_base;charset=utf8mb4', 'root', 'root');
function ouvrirBase(): PDO
{
  $bdd = new PDO('sqlite::memory:');
  $bdd->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
  $bdd->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);

  $bdd->exec('CREATE TABLE albums (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    titre TEXT NOT NULL,
    artiste TEXT NOT NULL,
    annee INTEGER NOT NULL,
    prix REAL NOT NULL
  )');

  $bdd->exec("INSERT INTO albums (titre, artiste, annee, prix) VALUES
    ('Rive Nord', 'Ines Roche', 2004, 15),
    ('Carnets', 'Duo Lumen', 2009, 8),
    ('Rive Sud', 'Ines Roche', 2012, 18),
    ('Minuit', 'Duo Lumen', 2023, 9.5),
    ('Reflet', 'Ines Roche', 2019, 12)");

  return $bdd;
}
