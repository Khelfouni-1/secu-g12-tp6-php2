<?php
// Cours PHP - Slides 117 à 125 : Sessions
// Idée : récupérer la même session que celle d'index.php (slide 125)
// pour pouvoir modifier le tableau persons.
session_start();

// Cours PHP - Slide 77 : Variable superglobale $_SERVER
// Cours PHP - Slide 67 : Les conditions (if)
// Idée : n'accepter que les requêtes envoyées avec POST (par le formulaire).
// Sinon (accès direct à l'URL), on retourne à la page principale.
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    // TP6 - Page 8 : Redirection avec header('Location: ...')
    header('Location: index.php');
    exit;
}

// Cours PHP - Slides 76 et 91 à 93 : Variable superglobale $_POST
// Idée : récupérer les données envoyées par formAdd.php (name="nom", etc.).
// L'opérateur ?? donne une valeur par défaut si le champ est absent
// (même idée que isset(), slide 130).
// Cours PHP - Slide 130 : trim() supprime les espaces au début et à la fin.
$nom    = trim($_POST['nom'] ?? '');
$prenom = trim($_POST['prenom'] ?? '');
$points = ($_POST['points'] ?? -1);

// Cours PHP - Slide 67 : Les conditions (if)
// Cours PHP - Slide 66 : Opérateurs logiques (&&) et de comparaison (!==, >=)
// Cours PHP - Slides 62 et 130 : casting (float) et vérification de type is_numeric()
// Idée : valider les données avant l'insertion.
if ($nom !== '' && $prenom !== '' && is_numeric($points) && (float)$points >= 0) {

    // Cours PHP - Slide 130 : isset() / Slide 63 : tableaux
    // Idée : créer le tableau de session s'il n'existe pas encore.
    if (!isset($_SESSION['persons'])) {
        $_SESSION['persons'] = [];
    }

    // Cours PHP - Slide 64 : Tableaux associatifs
    // Idée : créer une nouvelle personne avec ses attributs
    // et l'ajouter à la fin du tableau stocké dans la session ($tableau[] = ...).
    $_SESSION['persons'][] = [
        'nom'    => $nom,
        'prenom' => $prenom,
        'points' => (float)$points      // Slide 62 : casting en nombre
    ];
}

// TP6 - Page 8 : Redirection vers index.php
// Idée : après l'insertion, retourner à la page principale.
header('Location: index.php');
exit;