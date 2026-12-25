<?php
// S6 : Connexion à la base de données relationnelle via PDO
require_once 'db.php';

// 1. Récupération des articles avec leur catégorie associée

$stmt = $pdo->query("SELECT * from articles");
$articles = $stmt->fetchAll();

// 2. Récupération de la liste des catégories pour la navigation


// 3. Délégation de l'affichage à la vue
require 'index-template.php';
?>