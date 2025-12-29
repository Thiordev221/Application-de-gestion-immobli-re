

<?php
    require('db.php');

    if (isset($_POST['submit'])){
        $username = htmlspecialchars($_POST['username']);
        $email = htmlspecialchars($_POST['email']);
        $password = htmlspecialchars($_POST['password']);


       /* $errors = [];
        if(empty($username)){
            $errors['username'] = 'Champ obligatoire !'; 
        }
        if(empty($email)){
            $errors['email'] = 'Champ obligatoire !'; 
        }
        if(empty($password)){
            $errors['password'] = 'Champ obligatoire !'; 
        }

        if(!empty($errors)){
            $_SESSION['errors'] = $errors;
            header('location:pageconnexion.php');
        }*/

        $sql = 'SELECT username, email, password_hash FROM user WHERE username = :username AND email = :email AND password_hash = :password';
        $stmt = $pdo->prepare($sql);
        $stmt->execute(array(
            ':username'=>$username,
            ':email'=>$email,
            ':password'=>$password
        ));

       session_start(); // Important : doit être en tout début de fichier

        if ($stmt->rowCount() > 0) {
            $user = $stmt->fetch(PDO::FETCH_ASSOC);

            // On sauvegarde les infos de l'utilisateur dans la session
            $_SESSION['username'] = $user['username'];
            $_SESSION['email']    = $user['email'];

            header('Location: index.php?page=home');
            exit();
        } else {
            echo "Identifiants incorrects.";
        }

    }

?>


<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connexion</title>
    <link rel="stylesheet" href="dist/output.css">
    <link rel="stylesheet" href="style.css">
</head>
<body class="min-h-screen flex items-center justify-center bg-gradient-to-b from-gray-200 to-gray-300">

    <form action="" method="post" 
          class="bg-white backdrop-blur-md rounded-xl shadow-lg p-8 max-w-md w-full pagedeconnexion">
        
        <h2 class="text-2xl font-bold text-center text-gray-800 mb-6 pagedeconnexion">Connexion</h2>
        <p class="text-sm text-gray-600 text-center mb-6 pagedeconnexion">Connectez-vous à votre compte</p>

        <label for="username" class="block text-gray-700 font-semibold mb-1">Nom d'utilisateur</label>
        <input type="text" name="username" id="username" 
               class="w-full px-4 py-2 mb-4 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-400 focus:outline-none pagedeconnexion"
               placeholder="Votre nom d'utilisateur" required>

        <label for="email" class="block text-gray-700 font-semibold mb-1">Email</label>
        <input type="email" name="email" id="email" 
               class="w-full px-4 py-2 mb-4 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-400 focus:outline-none pagedeconnexion"
               placeholder="Votre email" required>

        <label for="password" class="block text-gray-700 font-semibold mb-1">Mot de passe</label>
        <input type="password" name="password" id="password" 
               class="w-full px-4 py-2 mb-6 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-400 focus:outline-none pagedeconnexion"
               placeholder="Votre mot de passe" required>

        <button type="submit" name="submit"
                class="w-full bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 transition-colors duration-300 pagedeconnexion">
            Se connecter
        </button>

        <p class="text-sm text-gray-500 text-center mt-4">
            <a href="create_user.php" class="text-blue-600 hover:underline pagedeconnexion">Creer Compte</a>
        </p>

    </form>

</body>
</html>
