<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <title>Ajouter une personne</title>

    <!-- Style commun aux formulaires (voir forms.css) -->
    <link rel="stylesheet" href="style.css">
</head>

<body>

    <!--
    Cours PHP - Slides 82 à 84 et 91 à 93 : Formulaire HTML + méthode POST
    Idée : le formulaire envoie les données au serveur avec method="POST".
    Elles seront récupérées dans addPerson.php avec $_POST (slide 91).

    TP6 - Page 8 :
    Les champs doivent avoir les noms nom, prenom et points.
    L'attribut action indique la page PHP qui traite le formulaire.
    -->

    <div class="box">
        <form action="addPerson.php" method="POST">

            <div class="field">
                <label for="nom">Nom :</label>
                <!-- name="nom" => $_POST['nom'] (slide 91) -->
                <input type="text" id="nom" name="nom" required>
            </div>

            <div class="field">
                <label for="prenom">Prénom :</label>
                <!-- name="prenom" => $_POST['prenom'] -->
                <input type="text" id="prenom" name="prenom" required>
            </div>

            <div class="field">
                <label for="points">Points :</label>
                <!-- name="points" => $_POST['points'] ; min="0" : pas de points négatifs -->
                <input type="number" id="points" name="points" min="0" required>
            </div>

            <div class="buttons">
                <!-- Bouton Ajouter : envoie le formulaire vers addPerson.php -->
                <button type="submit" class="btn">Ajouter</button>
                <!-- Bouton Annuler : retour à index.php sans rien envoyer (TP6 - Page 8) -->
                <a href="index.php" class="btn">Annuler</a>
            </div>

        </form>
    </div>

</body>
</html>