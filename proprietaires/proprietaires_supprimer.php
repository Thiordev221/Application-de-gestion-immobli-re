<?php
        require_once('../db.php');
        if($_GET['id']){

        $id = $_GET['id'];

        $sql = 'DELETE from proprietaires where id= :id';
        $stmt = $pdo->prepare($sql);
        $stmt->execute(array(':id'=>$id));
        header('location:../index.php?page=proprietaires');
    }
?>