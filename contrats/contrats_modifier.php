
<?php

    require_once('../db.php');
    session_start();
    if(isset($_GET['id'])){
        $id = $_GET['id'];


        $sql = 'SELECT * FROM contrats WHERE id=:id';
        $stmt = $pdo->prepare($sql);
        $stmt->execute(array(
            ':id' => $id
        ));
        
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        
        $propriete_id = htmlentities($row['propriete_id']);
        $locataire_id = htmlentities($row['locataire_id']);
        $date_debut = htmlentities($row['date_debut']);
        $date_fin = htmlentities($row['date_fin']);
        $loyer_mensuel = htmlentities($row['loyer_mensuel']);
        $depot_garantie = htmlentities($row['depot_garantie']);
        $statut = htmlentities($row['statut']);

        if(isset($_POST['submit'])){

        $propriete_id = htmlspecialchars($_POST['propriete_id']);
        $locataire_id = htmlspecialchars($_POST['locataire_id']);
        $date_debut = htmlspecialchars($_POST['date_debut']);
        $date_fin = htmlspecialchars($_POST['date_fin']);
        $loyer_mensuel = htmlspecialchars($_POST['loyer_mensuel']);
        $depot_garantie = htmlspecialchars($_POST['depot_garantie']);
        $statut = htmlspecialchars($_POST['statut']);

        $errors = [];
                if(strlen($propriete_id)<1 ){
                    $errors['propriete_id']= 'Champ obligatoire !';
                }
                
                if(strlen($locataire_id)<1 ){
                    $errors['locataire_id']= 'Champ obligatoire !';
                }
                if(empty($date_debut)){
                    $errors['date_debut']= 'Champ obligatoire !';
                }
                if(empty($date_fin)){
                    $errors['date_fin'] = 'champ obligatoire !';
                }
                if(empty($loyer_mensuel)){
                    $errors['loyer_mensuel'] = 'champ obligatoire !';
                }
             if(!empty($errors)){
                $_SESSION['errors'] = $errors;
                header("Location:contrats_modifier.php?id=".$_GET['id']);
                
                exit();
            }


            $sql = 'UPDATE contrats SET propriete_id=:propriete_id, locataire_id=:locataire_id, date_debut=:date_debut, date_fin=:date_fin, loyer_mensuel=:loyer_mensuel, depot_garantie=:depot_garantie, statut=:statut WHERE id=:id';
            $stmt = $pdo->prepare($sql);
            $stmt->execute(array(
            ':id'=> $id,
            ':propriete_id' => $propriete_id,
            ':locataire_id' => $locataire_id,
            ':date_debut' => $date_debut,
            ':date_fin' => $date_fin,
            ':loyer_mensuel' => $loyer_mensuel,
            ':depot_garantie' => $depot_garantie,
            ':statut' => $statut
            ));


            header('location:../index.php?page=contrats');
        }

    }

?>


<head>
    <link rel="stylesheet" href="../dist/output.css">
    <link rel="stylesheet" href="../style.css">
</head>
<body class="bg-gray-300">
    
    <form action="" method="POST" class="bg-white p-6 rounded-xl shadow-md max-w-lg mx-auto my-4 contrats">
        <h2 class="text-xl font-bold text-center mb-4">Modifier un Contrat</h2>

        <label for="propriete_id" class="block font-semibold mb-1">Propriété ID</label>
        <select name="propriete_id" id="propriete_id" class="border border-gray-300 rounded-lg contrats">
            <?php
            $sql = 'SELECT * FROM proprietes';
            $stmt = $pdo->prepare($sql);
            $stmt->execute();
            while($row=$stmt->fetch(PDO::FETCH_ASSOC)){
                $selected = ($row['id']==$propriete_id)? 'selected' : ''; 
                echo "<option value='{$row['id']}' {$selected}> {$row['id']} {$row['titre']} <option>";
            }
            ?>
    </select>
    <?php
        if(isset($_SESSION['errors']['propriete_id'])){
            echo '<p class="text-red-500">'. $_SESSION['errors']['propriete_id'].'</p>';
            unset($_SESSION['errors']['propriete_id']);
        }
        ?>

<label for="locataire_id" class="block font-semibold mb-1">Locataire ID</label>
<select name="locataire_id" id="locataire_id" class="border border-gray-300 rounded-lg contrats">
    <?php
            $sql = 'SELECT * FROM locataires';
            $stmt = $pdo->prepare($sql);
            $stmt->execute();
            while($row=$stmt->fetch(PDO::FETCH_ASSOC)){
                $selected = ($row['id']==$locataire_id)? 'selected' : ''; 
                echo "<option value='{$row['id']}' {$selected}> {$row['id']} {$row['prenom']} <option>";
                
            }
            ?>
    </select>
    <?php
        if(isset($_SESSION['errors']['locataire_id'])){
            echo '<p class="text-red-500">'. $_SESSION['errors']['locataire_id'].'</p>';
            unset($_SESSION['errors']['locataire_id']);
        }
        ?>

<label for="date_debut" class="block font-semibold mb-1">Date début</label>
<input type="date" name="date_debut" id="date_debut" value="<?php echo htmlspecialchars($date_debut); ?>" class="w-full mb-4 p-2 border border-gray-300 focus:ring-2 focus:ring-blue-400 focus:outline-none rounded-lg contrats">
<?php
        if(isset($_SESSION['errors']['date_debut'])){
            echo '<p class="text-red-500">'. $_SESSION['errors']['date_debut'].'</p>';
            unset($_SESSION['errors']['date_debut']);
        }
        ?>

    <label for="date_fin" class="block font-semibold mb-1">Date fin</label>
    <input type="date" name="date_fin" id="date_fin" value="<?php echo htmlspecialchars($date_fin); ?>" class="w-full mb-4 p-2 border border-gray-300 focus:ring-2 focus:ring-blue-400 focus:outline-none rounded-lg contrats">
    <?php
        if(isset($_SESSION['errors']['date_fin'])){
            echo '<p class="text-red-500">'. $_SESSION['errors']['date_fin'].'</p>';
            unset($_SESSION['errors']['date_fin']);
        }
        ?>

<label for="loyer_mensuel" class="block font-semibold mb-1">Loyer mensuel</label>
<input type="text" name="loyer_mensuel" id="loyer_mensuel" value="<?php echo htmlspecialchars($loyer_mensuel); ?>" class="w-full mb-4 p-2 border border-gray-300 focus:ring-2 focus:ring-blue-400 focus:outline-none rounded-lg contrats">
<?php
        if(isset($_SESSION['errors']['loyer_mensuel'])){
            echo '<p class="text-red-500">'. $_SESSION['errors']['loyer_mensuel'].'</p>';
            unset($_SESSION['errors']['loyer_mensuel']);
        }
        ?>
    <label for="depot_garantie" class="block font-semibold mb-1">Dépôt garanti</label>
    <input type="text" name="depot_garantie" id="depot_garantie" value="<?php echo htmlspecialchars($depot_garantie); ?>" class="w-full mb-4 p-2 border border-gray-300 focus:ring-2 focus:ring-blue-400 focus:outline-none rounded-lg contrats">
    
    <label for="statut" class="block font-semibold mb-1">Statut</label>
    <select name="statut" id="statut" class="w-full mb-6 p-2 border border-gray-300 focus:ring-2 focus:ring-blue-400 focus:outline-none rounded-lg contrats">
        <option value="actif" <?php if($statut == 'actif') echo 'selected'; ?>>Actif</option>
        <option value="expire" <?php if($statut == 'expire') echo 'selected'; ?>>Expiré</option>
        <option value="resilie" <?php if($statut == 'resilie') echo 'selected'; ?>>Resilié</option>
    </select>
    <div class="flex justify-between contrats">
        <input type="submit" name="submit" value="Modifier" class="bg-orange-500 text-white px-4  py-2 rounded-lg hover:bg-orange-700 cursor-pointer">
        <a href="../index.php?page=contrats" class="bg-red-500 px-4 py-2 rounded-lg text-white hover:bg-red-700 ">Annuler</a>
    </div>
</form>

</body>