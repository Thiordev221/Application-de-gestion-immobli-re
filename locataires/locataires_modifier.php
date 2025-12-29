
<?php

     require_once('../db.php');
     session_start();
    if(isset($_GET['id'])){
        $id = $_GET['id'];
        
    $sql = 'SELECT * FROM locataires';
    $stmt = $pdo->prepare($sql);
    $stmt->execute();

    $row = $stmt->fetch(PDO::FETCH_ASSOC);

    $nom = htmlentities($row['nom']);
    $prenom = htmlentities($row['prenom']);
    $telephone = htmlentities($row['telephone']);
    $profession = htmlentities($row['profession']);
    $salaire = htmlentities($row['salaire']);
    $date_naissance = htmlentities($row['date_naissance']);



    if(isset($_POST['submit'])){
        $nom = htmlspecialchars($_POST['nom']);
        $prenom = htmlspecialchars($_POST['prenom']);
        $telephone = htmlspecialchars($_POST['telephone']);
        $profession = htmlspecialchars($_POST['profession']);
        $salaire = htmlspecialchars($_POST['salaire']);
        $date_naissance = htmlspecialchars($_POST['date_naissance']);

         $errors = [];
                if(strlen($nom)<1 ){
                    $errors['nom']= 'Champ obligatoire !';
                }
                
                if(strlen($prenom)<1 ){
                    $errors['prenom']= 'Champ obligatoire !';
                }          

            if(!empty($errors)){
                $_SESSION['errors'] = $errors;
                header("Location:locataires_modifier.php?id=".$_GET['id']);
                
                exit();
            }
        
        
        $sql = 'UPDATE locataires SET nom=:nom, prenom=:prenom,  telephone=:telephone, profession=:profession, salaire=:salaire, date_naissance=:date_naissance WHERE id=:id';
        $stmt = $pdo->prepare($sql);
        $stmt->execute(array(
            ':id'=>$id,
            ':nom'=>$nom,
            ':prenom'=>$prenom,
            ':telephone' =>$telephone,
            ':profession' =>$profession,
            ':salaire' =>$salaire,
            ':date_naissance' =>$date_naissance
        ));

        header('location:../index.php?page=locataires');
        return;
    }
    }

?>





<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Modifier un Propriétaire</title>
    <link rel="stylesheet" href="../dist/output.css">
    <link rel="stylesheet" href="../style.css">
</head>
<body class="min-h-screen flex items-center justify-center bg-gradient-to-b from-gray-200 to-gray-300">

    <form action="" method="post" class="bg-white backdrop-blur-md rounded-xl shadow-lg p-8 max-w-lg w-full locataires_liste">
        <h2 class="text-2xl text-center font-bold text-gray-800 mb-2">Modifier LOCATAIRE</h2>
        <p class="text-sm text-gray-600 mb-6 text-center">Mettez à jour les informations nécessaires</p>

        <label for="nom" class="block text-gray-700 font-semibold mb-1">Nom</label>
        <input type="text" id="nom" name="nom" value="<?php echo htmlspecialchars($nom); ?>" 
               class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-400 focus:outline-none mb-4 locataires_liste">
       <?php
        if(isset($_SESSION['errors']['nom'])){
            echo '<p class="text-red-500">'. $_SESSION['errors']['nom'].'</p>';
            unset($_SESSION['errors']['nom']);
        }
        ?>

        <label for="prenom" class="block text-gray-700 font-semibold mb-1">Prénom</label>
        <input type="text" id="prenom" name="prenom" value="<?php echo htmlspecialchars($prenom); ?>" 
               class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-400 focus:outline-none mb-4 locataires_liste">
        <?php
        if(isset($_SESSION['errors']['prenom'])){
            echo '<p class="text-red-500">'. $_SESSION['errors']['prenom'].'</p>';
            unset($_SESSION['errors']['prenom']);
        }
        ?>

        <label for="telephone" class="block text-gray-700 font-semibold mb-1">Téléphone</label>
        <input type="text" id="telephone" name="telephone" value="<?php echo htmlspecialchars($telephone); ?>" 
               class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-400 focus:outline-none mb-4 locataires_liste">
         
        <label for="profession" class="block text-gray-700 font-semibold mb-1">Profession</label>
        <input type="text" id="profession" name="profession" value="<?php echo htmlspecialchars($profession); ?>" 
               class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-400 focus:outline-none mb-4 locataires_liste">

        <label for="salaire" class="block text-gray-700 font-semibold mb-1">Salaire</label>
        <input type="text" id="salaire" name="salaire" value="<?php echo htmlspecialchars($salaire); ?>" 
               class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-400 focus:outline-none mb-4 locataires_liste">

        <label for="date_naissance" class="block text-gray-700 font-semibold mb-1">Date de naissance</label>
        <input type="date" id="date_naissance" name="date_naissance" value="<?php echo htmlspecialchars($date_naissance); ?>" 
               class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-400 focus:outline-none mb-6 locataires_liste">

        <div class="flex justify-between locataires_liste">
            <input type="submit" name="submit" value="Modifier" 
                   class="bg-orange-500 text-white px-6 py-2 rounded-lg hover:bg-orange-700 transition-colors duration-300 cursor-pointer">
            <a href="../index.php?page=locataires" 
               class="bg-red-500 text-white px-6 py-2 rounded-lg hover:bg-red-700 transition-colors duration-300">Annuler</a>
        </div>
    </form>

</body>
</html>
