<?php

    require_once('../db.php');

    if(isset($_GET['id'])){
        $id = $_GET['id'];



        $sql = 'DELETE from proprietes WHERE id= :id';
        $stmt = $pdo->prepare($sql);
        $stmt->execute(array(
            ':id'=>$id
        ));

        if($stmt){
            header('location:../index.php?page=proprietes');
        }
    }

?>