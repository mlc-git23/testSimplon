<?php
    $host = 'localhost';
    $dbname = 'testsimplon';
    $username = 'root';
    $password = ''; 

    $option = array(PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC);

    try{
        $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $username, $password, $option);
    }catch(PDOException $e){
        echo"Erreure de connexion: ".$e->getMessage();
    }
?>