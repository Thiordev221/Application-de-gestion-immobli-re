<?php
    require_once('../db.php');

    if(isset($_GET['id'])){
        $id = $_GET['id'];

        $sql = 'DELETE FROM contrats WHERE id=:id';
        $stmt = $pdo->prepare($sql);
        $stmt->execute(array(
            ':id'=>$id
        ));

    header('location:../index.php?page=contrats');
    }

?>