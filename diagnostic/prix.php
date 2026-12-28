<html>
    <body>
        <form action="prix.php" method="post">
            <label for="">entrer le prix :</label>
            <input type="text" name="prix">
            <button type="submit" name="send">send</button>
        </form>
    </body>
</html>

<?php
if (isset($_POST['send'])) {

    $prix = $_POST['prix'];

    if (empty($prix)) {
        echo "Champ obligatoire";

    } elseif (!ctype_digit($prix)) {
        echo "Valeur invalide : entrez un nombre entier";

    } elseif ($prix < 1000 || $prix > 50000) {
        echo "Erreur : le prix doit être entre 1000 et 50000";

    } else {
        echo "Prix valide";
    }

}

?>
