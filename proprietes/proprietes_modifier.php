



<?php

    require_once('../db.php');
    session_start();
    if(isset($_GET['id'])){

        $id = $_GET['id'];
        
        $sql = "SELECT * FROM proprietes WHERE id= :id";
        $stmt = $pdo->prepare($sql);
        $stmt->execute(array(':id'=>$id));

        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        $titre = htmlentities($row['titre']);
        $adresse = htmlentities($row['adresse']);
        $type = htmlentities($row['type_propriete']);
        $superficie = htmlentities($row['superficie']);
        $nbpieces = htmlentities($row['nb_pieces']);
        $prix = htmlentities($row['prix_mensuel']);
        $proprietaire_id = htmlentities($row['proprietaire_id']);
        $statut = htmlentities($row['statut']);
        $date_creation = htmlentities($row['date_creation']);
        
        
        if(isset($_POST['submit'])){
            
            
            $titre = htmlspecialchars($_POST['titre']);
        $adresse = htmlspecialchars($_POST['adresse']);
        $type = htmlspecialchars($_POST['type_propriete']);
        $superficie = htmlspecialchars($_POST['superficie']);
        $nbpieces = htmlspecialchars($_POST['nbpieces']);
        $prix = htmlspecialchars($_POST['prix']);
        $proprietaire_id = htmlspecialchars($_POST['proprietaire_id']);
        $statut = htmlspecialchars($_POST['statut']);

        
        $errors = [];
            if(strlen($titre)<1 ){
                $errors['titre']= 'Champ obligatoire !';
            }
            
            if(strlen($adresse)<1 ){
                $errors['adresse']= 'Champ obligatoire !';
            }
            if(strlen($type)<1 ){
                $errors['type']= 'Champ obligatoire !';
            }
            if(strlen($superficie)<1 ){
                $errors['superficie']= 'Champ obligatoire !';
            }
            if(strlen($prix)<1 ){
                $errors['prix']= 'Champ obligatoire !';
            }
        

        if(!empty($errors)){
            $_SESSION['errors'] = $errors;
            header("Location:proprietes_modifier.php?id=".$_GET['id']);
            
            exit();
        }
            $sql = 'UPDATE proprietes SET titre=:titre, adresse=:adresse, type_propriete=:type, superficie=:superficie, 
            nb_pieces=:nbpieces, prix_mensuel=:prix, proprietaire_id=:proprietaire_id, statut=:statut WHERE id=:id';
          $stmt = $pdo->prepare($sql);
        $stmt->execute(array(
            ':id'=>$id,
            ':titre'=>$titre,
            ':adresse'=>$adresse,
            ':type' =>$type,
            ':superficie' =>$superficie,
            ':nbpieces' =>$nbpieces,
            ':prix' =>$prix,
            ':proprietaire_id' =>$proprietaire_id,
            ':statut' =>$statut
        ));
        
        $_SESSION['success'] = 'utilisateur ajouté';
        header('location:../index.php?page=proprietes');
        return;
        }

        
    }

?>



<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Modifier une Propriété</title>
    <link rel="stylesheet" href="../dist/output.css">
    <link rel="stylesheet" href="../style.css">
</head>
<body class="min-h-screen flex items-center justify-center bg-gradient-to-b from-gray-200 to-gray-300">

    <form action="" method="post" class="bg-white backdrop-blur-md rounded-xl shadow-lg p-8 max-w-lg w-full my-4 proprietes">
        <h2 class="text-2xl text-center font-bold text-gray-800 mb-2">Modifier Propriété</h2>
        <p class="text-sm text-gray-600 mb-6 text-center">Mettez à jour les informations ci-dessous</p>

    

        <label for="titre" class="block text-gray-700 font-semibold mb-1">Titre</label>
        <input type="text" id="titre" name="titre" value="<?php echo $titre ?>" 
            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-400 focus:outline-none mb-4 proprietes">
         <?php
        if(isset($_SESSION['errors']['titre'])){
            echo '<p class="text-red-500">'. $_SESSION['errors']['titre'].'</p>';
            unset($_SESSION['errors']['titre']);
        }
        ?>

        <label for="adresse" class="block text-gray-700 font-semibold mb-1">Adresse</label>
        <input type="text" id="adresse" name="adresse" value="<?php echo $adresse ?>" 
            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-400 focus:outline-none mb-4 proprietes">
          <?php
        if(isset($_SESSION['errors']['adresse'])){
            echo '<p class="text-red-500">'. $_SESSION['errors']['adresse'].'</p>';
            unset($_SESSION['errors']['adresse']);
        }
        ?>
        

        <label for="type_propriete" class="block text-gray-700 font-semibold mb-1">Type de propriété</label>
        <select name="type_propriete" id="type_propriete" 
            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-400 focus:outline-none mb-4 proprietes">
            <option value="appartement" <?php if($type=='appartement') echo 'selected'; ?>>Appartement</option>
            <option value="maison" <?php if($type=='maison') echo 'selected'; ?>>Maison</option>
            <option value="studio" <?php if($type=='studio') echo 'selected'; ?>>Studio</option>
            <option value="bureau" <?php if($type=='bureau') echo 'selected'; ?>>Bureau</option>
        </select>
          <?php
        if(isset($_SESSION['errors']['type'])){
            echo '<p class="text-red-500">'. $_SESSION['errors']['type'].'</p>';
            unset($_SESSION['errors']['type']);
        }
        ?>

        <label for="superficie" class="block text-gray-700 font-semibold mb-1">Superficie</label>
        <input type="text" id="superficie" name="superficie" value="<?php echo $superficie ?>" 
            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-400 focus:outline-none mb-4 proprietes">
          <?php
        if(isset($_SESSION['errors']['superficie'])){
            echo '<p class="text-red-500">'. $_SESSION['errors']['superficie'].'</p>';
            unset($_SESSION['errors']['superficie']);
        }
        ?>


        <label for="nbpieces" class="block text-gray-700 font-semibold mb-1">Nombre de pièces</label>
        <input type="text" id="nbpieces" name="nbpieces" value="<?php echo $nbpieces ?>" 
            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-400 focus:outline-none mb-4 proprietes">
        <label for="prix" class="block text-gray-700 font-semibold mb-1">Prix mensuel</label>
        <input type="text" id="prix" name="prix" value="<?php echo $prix ?>" 
            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-400 focus:outline-none mb-4 proprietes">
          <?php
        if(isset($_SESSION['errors']['prix'])){
            echo '<p class="text-red-500">'. $_SESSION['errors']['prix'].'</p>';
            unset($_SESSION['errors']['prix']);
        }
        ?>
        <label for="proprietaire_id" class="block text-gray-700 font-semibold mb-1">Propriétaire</label>
        <select name="proprietaire_id" id="proprietaire_id" 
            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-400 focus:outline-none mb-4 proprietes">
            <?php
                $sql = 'SELECT * FROM proprietaires';
                $stmt = $pdo->prepare($sql);
                $stmt->execute();
                while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                    $selected = ($row['id'] == $proprietaire_id) ? 'selected' : '';
                    echo "<option value='{$row['id']}' {$selected}>{$row['id']} {$row['prenom']}</option>";
                }
            ?>
        </select>


        <label for="statut" class="block text-gray-700 font-semibold mb-1">Statut</label>
        <select name="statut" id="statut" 
            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-400 focus:outline-none mb-6 proprietes">
            <option value="disponible" <?php if($statut=='disponible') echo 'selected'; ?>>Disponible</option>
            <option value="loue" <?php if($statut=='loue') echo 'selected'; ?>>Loué</option>
            <option value="maintenance" <?php if($statut=='maintenance') echo 'selected'; ?>>Maintenance</option>
        </select>

    
        <div class="flex justify-between proprietes">
            <input type="submit" name="submit" value="Modifier" 
                class="bg-orange-500 text-white px-6 py-2 rounded-lg hover:bg-orange-700 transition-colors duration-300 cursor-pointer">
            <a href="../index.php?page=proprietes" 
                class="bg-red-500 text-white px-6 py-2 rounded-lg hover:bg-red-700 transition-colors duration-300">Annuler</a>
        </div>
    </form>

</body>
</html>
