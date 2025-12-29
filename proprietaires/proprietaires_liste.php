
<body class=" overflow-x-hidden  bg-gradient-to-r from-black via-blue-900 to-black "> <!---->
    <div class=" bg-[linear-gradient(to_right,rgba(0,0,0,0.3),rgba(0,0,0,0.5)),url('../img/proprietaires_liste.jpg')] bg-no-repeat bg-cover absolute  w-full h-full top-0 left-0">
    </div>


        <div class="w-full   flex justify-center">
        <div class=" w-5xl   my-24 relative pt-20" id="proprietaires_liste">
            <div class="w-full mb-5 text-center  "><h2 class="text-white text-3xl font-bold ">LISTE DES PROPRIETAIRES</h2></div>
    <?php
        
        require_once('db.php');
        
        $sql = 'SELECT * from proprietaires';
        $stmt = $pdo->prepare($sql);
        $stmt->execute();
        echo "<div class='w-full flex justify-end'>";
        echo "<button class='  btn bg-green-700 text-white px-2 py-2 rounded-lg hover:bg-green-500 hover:text-white transition-colors duration-300'><a href='proprietaires/proprietaires_ajouter.php'>AJOUTER</a></button>";
        echo "</div>";
        echo "<div class='flex justify-between bg-white my-2 p-4 rounded-lg shadow-md '>";
        echo "<div>Id</div>";
        echo "<div>NOM</div>";
        echo "<div>PRENOM</div>";
        echo "<div>EMAIL</div>";
        echo "<div>TELEPHONE</div>";
        echo "<div>ADRESSE</div>";
        echo "<div>DATE DE CREATION</div>";
        echo "</div>";
        while($row = $stmt->fetch(PDO::FETCH_ASSOC)){
            echo "<div class='flex justify-between bg-white my-2 p-4 rounded-lg shadow-md '>";
            echo "<div>".htmlentities($row['id'])."</div>";
            echo "<div>".htmlentities($row['nom'])."</div>";
            echo "<div>".htmlentities($row['prenom'])."</div>";
            echo "<div>".htmlentities($row['email'])."</div>";
            echo "<div>".htmlentities($row['telephone'])."</div>";
            echo "<div>".htmlentities($row['adresse'])."</div>";
            echo "<div>".htmlentities($row['created_at'])."</div>";
            echo "</div>";
            echo '<div><button class=" btn bg-blue-400 px-2 py-2 mr-2 font-bold text-white rounded-lg hover:bg-blue-700 hover:text-white transition-colors duration-300"> <a  href="proprietaires/proprietaires_modifier.php?id='.$row['id'].'">Modifier</a></button>';
            echo '<button class=" btn bg-red-400 text-white px-2 py-2 rounded-lg hover:bg-red-700 hover:text-white font-bold transition-colors duration-300"><a  href="proprietaires/proprietaires_supprimer.php?id='.$row['id'].'">Supprimer</a></button> </div>';
            
        }
    ?>
        
            </div>
            </div>
</body>
   
   
   
   
   
   
