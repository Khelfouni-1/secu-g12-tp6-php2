<?php
// Sessions : session_start() DOIT être appelé avant tout accès à $_SESSION
session_start();

// Initialisation des personnes (une seule fois)
if (!isset($_SESSION['persons'])) {
    $_SESSION['persons'] = [
        ['nom' => 'nom1', 'prenom' => 'prenom1', 'points' => 5],
        ['nom' => 'nom2', 'prenom' => 'prenom2', 'points' => 10]
    ];
}

$persons = $_SESSION['persons'];
$totalPoints = array_sum(array_column($persons, 'points'));
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../bg-tp4-js2/etape1/style.css">
    <title>Etape 1 PHP</title>
</head>

<body>

<div class="table-container">

    <div class="form_container">
        <a href="formAdd.php" class="AddButton">Ajouter</a>
    </div>

    <table id="Table">
        <tr class="FirstRow">
            <td class="col_number">Num</td>
            <td class="col_text">Nom</td>
            <td class="col_text">Prenom</td>
            <td class="col_number">Points</td>
            <td class="col_checkbox">Select</td>
        </tr>

        <?php foreach ($persons as $index => $person): ?>
        <tr>
            <td class="col_number"><?= $index + 1 ?></td>
            <td class="col_text"><?= htmlspecialchars($person['nom']) ?></td>
            <td class="col_text"><?= htmlspecialchars($person['prenom']) ?></td>
            <td class="col_number"><?= htmlspecialchars((string)$person['points']) ?></td>
            <td class="col_checkbox"><input type="checkbox" disabled></td>
        </tr>
        <?php endforeach; ?>

    </table>

    <div id="cantair_summary">
        <p><?= count($persons) ?> ligne(s)</p>
        <p></p>
        <p>Total Point(s) = <?= $totalPoints ?></p>
    </div>

    <div class="buttons_container">
        <button class="ConsolButton" onclick="window.location.href='dataJson.php'">
            Afficher JSON
        </button>

        <a href="formDelete.php" class="SuppressionButton">Supprimer</a>
    </div>

</div>

</body>
</html>