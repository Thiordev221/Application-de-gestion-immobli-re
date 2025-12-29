<body class="overflow-x-hidden bg-gradient-to-r from-black via-gray-700 to-black">
    <!-- Fond avec dégradé + image -->
    <div class="bg-[linear-gradient(to_right,rgba(0,0,0,0.3),rgba(0,0,0,0.5)),url('../img/locataires_liste.jpg')] bg-no-repeat bg-cover absolute w-full h-full top-0 "></div>

    <div class="w-full flex justify-center">
        <div class="max-w-5xl w-full my-14 relative pt-20" id="locataires_liste">
            
            <!-- Titre -->
            <div class="w-full mb-5 text-center">
                <h2 class="text-white text-3xl font-bold">LISTE DES LOCATAIRES</h2>
            </div>

            <?php
            require_once('db.php');

            $sql = 'SELECT * FROM locataires';
            $stmt = $pdo->prepare($sql);
            $stmt->execute();

            // Bouton ajouter
            echo "<div class='w-full flex justify-end mb-4'>";
            echo "<button class='btn bg-green-700 text-white px-4 py-2 rounded-lg hover:bg-green-500 transition-colors duration-300'>
                    <a href='locataires/locataires_ajouter.php'>AJOUTER</a>
                  </button>";
            echo "</div>";

            // En-tête
            echo "<div class='flex justify-between bg-white my-2 p-4 rounded-lg shadow-md font-bold'>";
            echo "<div>Id</div>";
            echo "<div>NOM</div>";
            echo "<div>PRENOM</div>";
            echo "<div>EMAIL</div>";
            echo "<div>TELEPHONE</div>";
            echo "<div>PROFESSION</div>";
            echo "<div>SALAIRE</div>";
            echo "<div>DATE DE <br> NAISSANCE</div>";
            echo "<div>DATE DE CREATION</div>";
            echo "</div>";

            // Lignes
            while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                echo "<div class='flex justify-between items-center bg-white my-2 p-4 rounded-lg shadow-md'>";
                echo "<div>" . htmlentities($row['id']) . "</div>";
                echo "<div>" . htmlentities($row['nom']) . "</div>";
                echo "<div>" . htmlentities($row['prenom']) . "</div>";
                echo "<div>" . htmlentities($row['email']) . "</div>";
                echo "<div>" . htmlentities($row['telephone']) . "</div>";
                echo "<div>" . htmlentities($row['profession']) . "</div>";
                echo "<div>" . htmlentities($row['salaire']) . "</div>";
                echo "<div>" . htmlentities($row['date_naissance']) . "</div>";
                echo "<div>" . htmlentities($row['created_at']) . "</div>";

                // Boutons modifier / supprimer
                
                echo "</div>";
                echo "<div class='flex gap-2'>";
                echo "<button class='btn bg-blue-500 text-white px-2 py-2 rounded-lg hover:bg-blue-700 transition-colors duration-300'>
                        <a href='locataires/locataires_modifier.php?id=" . $row['id'] . "'>Modifier</a>
                      </button>";
                echo "<button class='btn bg-red-500 text-white px-2 py-2 rounded-lg hover:bg-red-700 transition-colors duration-300'>
                        <a href='locataires/locataires_supprimer.php?id=" . $row['id'] . "'>Supprimer</a>
                      </button>";
                echo "</div>";
            }
            ?>
        </div>
    </div>
</body>
