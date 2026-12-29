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
    $sql = 'SELECT modele, prix_jour FROM velos';
    $result = $pdo->query($sql);
    $velos = $result->fetchAll(PDO::FETCH_ASSOC);
    

    
}catch(PDOException $e){
    echo "erreur : " . $e->getMessage();
}
?>

<html>
    <body>
        <table border=1>
    <thead>
        <tr>
            <th>modele</th>
            <th>prix</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach($velos as $velo){?>
        <tr>
            <td><?= $velo['modele']?></td>
            <td><?= $velo['prix_jour']?></td>
        </tr>
        <?php }?>
    </tbody>
        </table>
    </body>
</html>