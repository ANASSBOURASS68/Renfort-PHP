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
    echo "connexion reusite";
}catch(PDOException $e){
    echo "erreur : " . $e->getMessage();
}
?>