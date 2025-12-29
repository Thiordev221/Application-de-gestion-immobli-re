<?php

    $hostname = 'localhost';
    $dbname = 'dbimmobilier';
    $username = 'root';
    $password = '';
    $charset = 'utf8mb4';

    //try{
        $pdo = new PDO("mysql:$hostname hostname=$hostname; dbname=$dbname; charset=$charset", $username, $password);

        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        $pdo->setAttribute(PDO::ATTR_EMULATE_PREPARES, false);


       /*     echo "connexion reusiie !";
    }catch(PDOExepction $e){
        die("une erreur est survenue : ". $e->getMessage());
    }*/

   

?>