<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <title>Supprimer une personne</title>

    <!-- Style commun aux formulaires (voir forms.css) -->
    <link rel="stylesheet" href="style.css">
</head>

<body>

    <!--
    Cours PHP - Slides 82 à 84 et 91 à 93 : Formulaire HTML + méthode POST
    Idée : envoyer l'identifiant à supprimer avec method="POST".
    Il sera récupéré dans deletePerson.php avec $_POST (slide 91).

    TP6 - Page 9 :
    Le formulaire doit contenir un champ ID ayant l'attribut name="id".
    -->

    <div class="box">
        <form action="deletePerson.php" method="POST">

            <div class="field">
                <label for="id">ID :</label>
                <!-- name="id" => $_POST['id'] (slide 91) ; min="1" : les numéros commencent à 1 -->
                <input type="number" id="id" name="id" min="1" required>
            </div>

            <div class="buttons">
                <!-- Bouton Supprimer : envoie le formulaire vers deletePerson.php -->
                <button type="submit" class="btn">Supprimer</button>
                <!-- Bouton Annuler : retour à index.php sans rien envoyer (TP6 - Page 9) -->
                <a href="index.php" class="btn">Annuler</a>
            </div>

        </form>
    </div>

</body>
</html>