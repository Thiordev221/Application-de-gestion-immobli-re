<?php
    require_once('../db.php');
    session_start();
    if(isset($_POST['submit'])){
        $nom = htmlspecialchars($_POST['nom']);
        $prenom = htmlspecialchars($_POST['prenom']);
        $email = htmlspecialchars($_POST['email']);
        $telephone = htmlspecialchars($_POST['telephone']);
        $adresse = htmlspecialchars($_POST['adresse']);

        $errors = [];
         if(strlen($nom)<1 ){
                $errors['nom']= 'Champ obligatoire !';
            }
        
         if(strlen($prenom)<1 ){
                $errors['prenom']= 'Champ obligatoire !';
            }
        
         if(strlen($email)<1 ){
                $errors['email']= 'Champ obligatoire !';
            }

        if(!empty($errors)){
            $_SESSION['errors'] = $errors;
            header('location:proprietaires_ajouter.php');
            exit();
        }
        
        
        $sql = 'INSERT INTO proprietaires(nom, prenom, email, telephone, adresse)
         VALUES(:nom, :prenom, :email, :telephone, :adresse)';
        $stmt = $pdo->prepare($sql);
        $stmt->execute(array(
            ':nom'=>$nom,
            ':prenom'=>$prenom,
            ':email' =>$email,
            ':telephone' =>$telephone,
            ':adresse' =>$adresse
        ));

        $_SESSION['success'] = 'utilisateur ajouté';
        header('location:../index.php?page=proprietaires');
        return;
    }

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="../dist/output.css">
    <link rel="stylesheet" href="../style.css" type="text/css">
</head>

<body class="min-h-screen flex items-center justify-center bg-gradient-to-b from-gray-200 to-gray-300">
    <form action="" method="post" class="bg-white backdrop-blur-md rounded-xl shadow-lg p-8  max-w-lg w-full proprietaires_liste">
        <h2 class="text-2xl text-center font-bold text-gray-800 mb-2">Ajout de PROPRIETAIRE</h2>
        <p class="text-sm text-gray-600 mb-6">Remplissez soigneusement le formulaire ci-dessous</p>

        <label for="nom" class="block text-gray-700 font-semibold mb-1 proprietaires_liste">Nom</label>
        <input type="text" id="nom" name="nom" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-400 focus:outline-none mb-4 proprietaires_liste">
        <?php
            if (isset($_SESSION['errors']['nom'])){
        
                echo '<p class="text-red-500">'.$_SESSION['errors']['nom'].'</p>';
                unset($_SESSION['errors']['nom']);
            }
        ?>

        <label for="prenom" class="block text-gray-700 font-semibold mb-1 proprietaires_liste">Prénom</label>
        <input type="text" id="prenom" name="prenom" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-400 focus:outline-none mb-4 proprietaires_liste">
            <?php
            
            if (isset($_SESSION['errors']['prenom'])){
        
                echo '<p class="text-red-500">'.$_SESSION['errors']['prenom'].'</p>';
                unset($_SESSION['errors']['prenom']);
            }
        ?>
        <label for="email" class="block text-gray-700 font-semibold mb-1 proprietaires_liste">Email</label>
        <input type="email" id="email" name="email" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-400 focus:outline-none mb-4 proprietaires_liste">

         <?php
            if (isset($_SESSION['errors']['email'])){
        
                echo '<p class="text-red-500">'.$_SESSION['errors']['email'].'</p>';
                unset($_SESSION['errors']['email']);
            }
        ?>
        <label for="telephone" class="block text-gray-700 font-semibold mb-1 proprietaires_liste">Téléphone</label>
        <input type="text" id="telephone" name="telephone" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-400 focus:outline-none mb-4 proprietaires_liste">

        <label for="adresse" class="block text-gray-700 font-semibold mb-1 proprietaires_liste">Adresse</label>
        <input type="text" id="adresse" name="adresse" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-400 focus:outline-none mb-6">

        <div class="flex justify-between">
            <input type="submit" name="submit" value="Ajouter" class="bg-blue-600 text-white px-6 py-2 rounded-lg hover:bg-blue-700 transition-colors duration-300 cursor-pointer">
            <a href="../index.php?page=proprietaires" class="bg-red-500 text-white px-6 py-2 rounded-lg hover:bg-red-700 transition-colors duration-300">Annuler</a>
        </div>
    </form>
</body>
</html>



