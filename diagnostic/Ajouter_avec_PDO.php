<?php

$host = 'localhost';
$dbname = 'velo_nador';
$user = 'root';
$password = 'An@ss123';
try{
    $pdo = new PDO(
        "mysql:host=$host;dbname=$dbname",
        $user,
        $password
    );
    $sql = 'SELECT * FROM velos';
    $result = $pdo->query($sql);
    $velos = $result->fetchAll(PDO::FETCH_ASSOC);

    if(isset($_POST['send'])){
    $modele = $_POST['modele'];
    $reference = $_POST['reference'];
    $prix = $_POST['prix_jour'];

    $insert = 'INSERT INTO velos(modele,reference,prix_jour)
    VALUES(?,?,?)';

    $requete = $pdo->prepare($insert);
    
    $requete->execute([
    $modele,
    $reference,
    $prix
    ]);
header('Location: lire_avec_pdo.php');
exit;
}
    

    
}catch(PDOException $e){
    echo "erreur : " . $e->getMessage();
}





?>





<html>
    <body>
        <form action="" method='post'>
    <label for="">modele</label>
    <input type="text" name='modele'>
    <br>

    <label for="">reference</label>
    <input type="text" name='reference'>
    <br>

    <label for="">prix</label>
    <input type="number" name="prix_jour">
    <br>

    <button type='submit' name='send'>ajouter</button>
    </form>
    </body>
</html>