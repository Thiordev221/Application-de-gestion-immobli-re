

<?php
        session_start();
        require_once('../db.php');
        if($_GET['id']){
        
            $id = $_GET['id'];
            $sql = "SELECT nom, prenom,  telephone, adresse from proprietaires WHERE id=:id";
            $stmt = $pdo->prepare($sql);
            $stmt->execute(array(':id'=>$id));
    
            if($row = $stmt->fetch(PDO::FETCH_ASSOC)){
                $nom = htmlentities($row['nom']);
                $prenom = htmlentities($row['prenom']);
                $telephone = htmlentities($row['telephone']);
                $adresse = htmlentities($row['adresse']);
            }
    
            
            
            if(isset($_POST['submit'])){
                $nom = htmlspecialchars($_POST['nom']);
                $prenom = htmlspecialchars($_POST['prenom']);
                $telephone = htmlspecialchars($_POST['telephone']);
                $adresse = htmlspecialchars($_POST['adresse']);
                
                $errors = [];
                if(strlen($nom)<1 ){
                    $errors['nom']= 'Champ obligatoire !';
                }
                
                if(strlen($prenom)<1 ){
                    $errors['prenom']= 'Champ obligatoire !';
                }
            

            if(!empty($errors)){
                $_SESSION['errors'] = $errors;
                header("Location: proprietaires_modifier.php?id=" . $_GET['id']);
                
                exit();
            }
            
            $sql = 'UPDATE proprietaires SET nom=:nom, prenom=:prenom,  telephone=:telephone, adresse=:adresse where id=:id';
            $stmt = $pdo->prepare($sql);
            $stmt->execute(array(
                ':id'=>$id,
                ':nom' => $nom,
                ':prenom' => $prenom,
                ':telephone' => $telephone,
                ':adresse' => $adresse,
            ));
            
            header('location:../index.php?page=proprietaires');
            
        }
        
    }


?>





<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Modifier les données</title>
    <link rel="stylesheet" href="../dist/output.css">
    <link rel="stylesheet" href="../style.css">
</head>
<body class="min-h-screen flex items-center justify-center bg-gradient-to-b from-gray-200 to-gray-300">

    <form action="" method="post" class="bg-white backdrop-blur-md rounded-xl shadow-lg p-8 max-w-lg w-full proprietaires_liste">
        <h2 class="text-2xl text-center font-bold text-gray-800 mb-2">Modifier PROPRIETAIRE</h2>
        <p class="text-sm text-gray-600 mb-6">Mettez à jour les informations ci-dessous</p>

        <label for="nom" class="block text-gray-700 font-semibold mb-1">Nom</label>
        <input type="text" id="nom" name="nom" 
               value="<?php echo $nom ?>" 
               class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-400 focus:outline-none mb-4 proprietaires_liste">
         <?php
            if (isset($_SESSION['errors']['nom'])){
        
                echo '<p class="text-red-500">'.$_SESSION['errors']['nom'].'</p>';
                unset($_SESSION['errors']['nom']);
            }
        ?>

        <label for="prenom" class="block text-gray-700 font-semibold mb-1">Prénom</label>
        <input type="text" id="prenom" name="prenom" 
               value="<?php echo $prenom ?>" 
               class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-400 focus:outline-none mb-4 proprietaires_liste">

         <?php
            if (isset($_SESSION['errors']['prenom'])){
        
                echo '<p class="text-red-500">'.$_SESSION['errors']['prenom'].'</p>';
                unset($_SESSION['errors']['prenom']);
            }
        ?>
        <label for="telephone" class="block text-gray-700 font-semibold mb-1">Téléphone</label>
        <input type="text" id="telephone" name="telephone" 
               value="<?php echo $telephone ?>" 
               class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-400 focus:outline-none mb-4 proprietaires_liste">

        <!-- Adresse -->
        <label for="adresse" class="block text-gray-700 font-semibold mb-1">Adresse</label>
        <input type="text" id="adresse" name="adresse" 
               value="<?php echo $adresse ?>" 
               class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-400 focus:outline-none mb-6 proprietaires_liste">

        <!-- Boutons -->
        <div class="flex justify-between proprietaires_liste">
            <input type="submit" name="submit" value="Modifier" 
                   class="bg-orange-600 text-white px-6 py-2 rounded-lg hover:bg-orange-700 transition-colors duration-300 cursor-pointer">
            <a href="../index.php?page=proprietaires" 
               class="bg-red-500 text-white px-6 py-2 rounded-lg hover:bg-red-700 transition-colors duration-300">
               Annuler
            </a>
        </div>
    </form>

</body>
</html>
