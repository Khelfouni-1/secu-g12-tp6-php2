<?php
// Cours PHP - Slides 117 à 125 : Sessions
// Idée : accéder au tableau persons conservé dans la session (slide 125).
session_start();

// Cours PHP - Slide 77 : Variable superglobale $_SERVER
// Cours PHP - Slide 67 : Les conditions (if)
// Idée : n'accepter que les requêtes POST (envoyées par formDelete.php).
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    // TP6 - Page 9 : Redirection
    header('Location: index.php');
    exit;
}

// Cours PHP - Slides 76 et 91 à 93 : Variable superglobale $_POST
// Cours PHP - Slide 62 : casting (int) pour obtenir un entier
// Idée : récupérer l'identifiant envoyé par le formulaire (name="id").
// ?? 0 : valeur par défaut si le champ est absent.
$id = (int) ($_POST['id'] ?? 0);

// Cours PHP - Slide 67 : Les conditions (if)
// Cours PHP - Slide 66 : Opérateurs logiques (&&) et de comparaison (>=, <=)
// Cours PHP - Slide 130 : isset()
// Cours PHP - Slide 65 : count() = nombre d'éléments du tableau
// Idée : vérifier que le tableau existe et que l'identifiant est valide (1 à n).
if (isset($_SESSION['persons']) && $id >= 1 && $id <= count($_SESSION['persons'])) {

    // Cours PHP - Slide 65 : Fonctions essentielles
    // Idée : array_splice() supprime un élément à partir de sa position
    // et réindexe le tableau (les numéros restent 1..n).
    // L'identifiant affiché commence à 1, l'index du tableau à 0 : d'où $id - 1.
    array_splice($_SESSION['persons'], $id - 1, 1);
}

// TP6 - Page 9 : Redirection
// Idée : retourner à la page principale après la suppression.
header('Location: index.php');
exit;