
<?php
    session_start();
    require_once('../db.php');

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
                header("Location:proprietes_ajouter.php");
                
                exit();
            }

        
        
        $sql = 'INSERT INTO proprietes(titre, adresse, type_propriete, superficie, nb_pieces, prix_mensuel, proprietaire_id, statut)
         VALUES(:titre, :adresse, :type, :superficie, :nbpieces, :prix, :proprietaire_id, :statut)';
        $stmt = $pdo->prepare($sql);
        $stmt->execute(array(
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

?>



<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ajouter une Propriété</title>
    <link rel="stylesheet" href="../dist/output.css">
    <link rel="stylesheet" href="../style.css">
</head>
<body class="min-h-screen flex items-center justify-center bg-gradient-to-b from-gray-200 to-gray-300">

    <form action="" method="post" class="bg-white backdrop-blur-md rounded-xl shadow-lg p-8 max-w-lg w-full  proprietes">
        
        <h2 class="text-2xl text-center font-bold text-gray-800 mb-2  proprietes">Ajout de Propriété</h2>
        <p class="text-sm text-gray-600 mb-6 text-cente  proprietesr">Remplissez soigneusement les informations ci-dessous</p>

        <label for="titre" class="block text-gray-700 font-semibold mb-1  proprietes">Titre</label>
        <input type="text" id="titre" name="titre" 
            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-400 focus:outline-none mb-4  proprietes">
        <?php
        if(isset($_SESSION['errors']['titre'])){
            echo '<p class="text-red-500">'. $_SESSION['errors']['titre'].'</p>';
            unset($_SESSION['errors']['titre']);
        }
        ?>

        <label for="adresse" class="block text-gray-700 font-semibold mb-1  proprietes">Adresse</label>
        <input type="text" id="adresse" name="adresse" 
            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-400 focus:outline-none mb-4  proprietes">
        <?php
        if(isset($_SESSION['errors']['adresse'])){
            echo '<p class="text-red-500">'. $_SESSION['errors']['adresse'].'</p>';
            unset($_SESSION['errors']['adresse']);
        }
        ?>

        <label for="type_propriete" class="block text-gray-700 font-semibold mb-1  proprietes">Type de propriété</label>
        <select name="type_propriete" id="type_propriete" 
            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-400 focus:outline-none mb-4  proprietes">
            <option value="appartement">Appartement</option>
            <option value="maison">Maison</option>
            <option value="studio">Studio</option>
            <option value="bureau">Bureau</option>
        </select>
        <?php
        if(isset($_SESSION['errors']['type'])){
            echo '<p class="text-red-500">'. $_SESSION['errors']['type'].'</p>';
            unset($_SESSION['errors']['type']);
        }
        ?>


        <label for="superficie" class="block text-gray-700 font-semibold mb-1  proprietes">Superficie</label>
        <input type="text" id="superficie" name="superficie" 
            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-400 focus:outline-none mb-4  proprietes">
        <?php
        if(isset($_SESSION['errors']['superfice'])){
            echo '<p class="text-red-500">'. $_SESSION['errors']['superfice'].'</p>';
            unset($_SESSION['errors']['superfice']);
        }
        ?>

        <label for="nbpieces" class="block text-gray-700 font-semibold mb-1  proprietes">Nombre de pièces</label>
        <input type="text" id="nbpieces" name="nbpieces" 
            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-400 focus:outline-none mb-4  proprietes">

        <label for="prix" class="block text-gray-700 font-semibold mb-1  proprietes">Prix mensuel</label>
        <input type="text" id="prix" name="prix" 
            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-400 focus:outline-none mb-4  proprietes">
        <?php
        if(isset($_SESSION['errors']['prix'])){
            echo '<p class="text-red-500">'. $_SESSION['errors']['prix'].'</p>';
            unset($_SESSION['errors']['prix']);
        }
        ?>

        <label for="proprietaire_id" class="block text-gray-700 font-semibold mb-1  proprietes">Propriétaire</label>
        <select name="proprietaire_id" id="proprietaire_id" 
            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-400 focus:outline-none mb-4  proprietes">
            <?php
                $sql = 'SELECT * FROM proprietaires';
                $stmt = $pdo->prepare($sql);
                $stmt->execute();
                while($row = $stmt->fetch(PDO::FETCH_ASSOC)){
                    echo '<option value="'.$row['id'].'">'.$row['prenom'].'</option>';
                }
            ?>
        </select>

        <label for="statut" class="block text-gray-700 font-semibold mb-1 proprietes">Statut</label>
        <select name="statut" id="statut" 
            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-400 focus:outline-none mb-6">
            <option value="disponible" selected>Disponible</option>
            <option value="loue">Loué</option>
            <option value="maintenance">Maintenance</option>
        </select>

        <div class="flex justify-between proprietes">
            <input type="submit" name="submit" value="Ajouter" 
                class="bg-blue-600 text-white px-6 py-2 rounded-lg hover:bg-blue-700 transition-colors duration-300 cursor-pointer">
            <a href="../index.php?page=proprietes" 
                class="bg-red-500 text-white px-6 py-2 rounded-lg hover:bg-red-700 transition-colors duration-300">Annuler</a>
        </div>
    </form>

</body>
</html>