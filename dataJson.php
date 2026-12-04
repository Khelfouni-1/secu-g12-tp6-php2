<?php
// Cours PHP - Slides 117 à 125 : Sessions
// Idée : récupérer les données conservées dans la session (slide 125).
session_start();

// Cours PHP - Slide 64 : Tableaux associatifs
// Idée : $persons contient le tableau stocké dans la session.
// ?? [] : tableau vide si la session n'existe pas (accès direct à la page).
$persons = $_SESSION['persons'] ?? [];

// Cours PHP - Slide 65 : Fonctions essentielles
// Idée : count() calcule le nombre de personnes (lignes).
$lignes = count($persons);

// Cours PHP - Slides 129 et 130 : Fonctions natives
// Idée : array_column() extrait la colonne 'points' du tableau,
// array_sum() additionne ces valeurs pour obtenir le total.
$points = array_sum(array_column($persons, 'points'));

// Cours PHP - Slides 131 et 132 : JSON
// Idée : json_encode() transforme les 3 variables PHP ($persons, $lignes, $points)
// en texte JSON. JSON_PRETTY_PRINT rend le JSON lisible (slide 131).
// Cours PHP - Slide 65 : array_values() réindexe le tableau, pour que 'data'
// soit toujours une liste JSON [ ... ].
$json = json_encode([
    'data'   => array_values($persons),
    'lignes' => $lignes,
    'points' => $points
], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
?>
<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <title>dataJson</title>

    <!-- Style commun (voir forms.css) -->
    <link rel="stylesheet" href="style.css">
</head>

<body>

    <!-- TP6 - Page 10 : le JSON est affiché dans la page avec un bouton Retour -->
    <div class="box json-box">

        <!-- Cours PHP - Slide 58 : < ?= ... ? > = écriture courte de echo (slide 61)
             Slide 131 : le JSON est affiché dans une balise <pre>
             htmlspecialchars : affichage sûr du texte dans le HTML -->
        <pre><?= htmlspecialchars($json) ?></pre>

        <div class="buttons">
            <!-- Bouton Retour : revient à index.php (TP6 - Page 10) -->
            <a href="index.php" class="btn">Retour</a>
        </div>

    </div>

</body>
</html>