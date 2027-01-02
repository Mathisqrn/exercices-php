<?php
session_start();

// À toi 3 : vide la session, détruis-la, puis redirige vers connexion.php
$_SESSION = [];
session_destroy();
header('Location: connexion.php');
exit;
