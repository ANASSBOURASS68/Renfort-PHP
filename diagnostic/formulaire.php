<html>
    <body>
        <form action="formulaire.php" method="post">
    <label for="">Nom</label>
    <input type="text" name="nom">
    <button type="submit" name="send">send</button>
        </form>
    </body>
</html>

<?php
$nom = $_POST['nom'];
echo $nom;
?>