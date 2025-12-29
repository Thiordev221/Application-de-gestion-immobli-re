<body class="overflow-x-hidden bg-gradient-to-r from-yellow-900 via-amber-300 to-stone-300">
    <!-- Background avec linear-gradient et image -->
    <div class=" absolute w-[20em] h-[20em] top-22 -left-10  " id="img">
        <img src="img/maison.png" width="500" alt="">
    </div>


    <div class="w-full flex justify-center relative">
        <div class="w-full max-w-5xl my-24" id="proprietes_liste">
            <!-- Titre -->
            <div class="w-full mb-5 text-center">
                <h2 class="text-stone-700 text-3xl font-bold">LISTE DES PROPRIÉTÉS</h2>
            </div>

            <?php
            require_once('db.php');

            $sql = 'SELECT * FROM proprietes';
            $stmt = $pdo->query($sql);

            // Bouton Ajouter
            echo "<div class='w-full flex justify-end mb-4'>";
            echo "<a href='proprietes/proprietes_ajouter.php' class='bg-green-700 text-white px-3 py-2 rounded-lg hover:bg-green-500 transition-colors duration-300'>AJOUTER</a>";
            echo "</div>";

            // Ligne d'en-tête
            echo "<div class='flex justify-between bg-white my-2 p-4 rounded-lg shadow-md font-bold text-center text-sm'>";
            echo "<div>ID</div>";
            echo "<div>TITRE</div>";
            echo "<div class='relative left-26'>ADRESSE</div>";
            echo "<div class='relative left-30 '>TYPE <br> PROPRIÉTÉ</div>";
            echo "<div class='relative left-20 '>SUPERFICIE</div>";
            echo "<div class='relative left-10'>NB <br> PIÈCES</div>";
            echo "<div>PRIX <br> MENSUEL</div>";
            echo "<div class='relative right-10'>PROPRIÉTAIRE <br> ID</div>";
            echo "<div class='relative right-20'>STATUT</div>";
            echo "<div class='relative right-20'>DATE <br> CRÉATION</div>";
            echo "</div>";

            // Lignes avec les données
            while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                echo "<div class='flex justify-between bg-white my-2 p-4 rounded-lg shadow-md'>";
                echo "<div>" . htmlentities($row['id']) . "</div>";
                echo "<div>" . htmlentities($row['titre']) . "</div>";
                echo "<div>" . htmlentities($row['adresse']) . "</div>";
                echo "<div>" . htmlentities($row['type_propriete']) . "</div>";
                echo "<div>" . htmlentities($row['superficie']) . "</div>";
                echo "<div>" . htmlentities($row['nb_pieces']) . "</div>";
                echo "<div>" . htmlentities($row['prix_mensuel']) . "</div>";
                echo "<div>" . htmlentities($row['proprietaire_id']) . "</div>";
                echo "<div>" . htmlentities($row['statut']) . "</div>";
                echo "<div>" . htmlentities($row['date_creation']) . "</div>";
                echo "<div class='flex'>";
                echo "</div>";
                echo "</div>";
                echo "<div class='my-4'>";
                echo "<a href='proprietes/proprietes_modifier.php?id=" . $row['id'] . "' class='bg-blue-400 px-2 py-2 mr-2 font-bold text-white rounded-lg hover:bg-blue-700 transition-colors duration-300'>Modifier</a>";
                echo "<a href='proprietes/proprietes_supprimer.php?id=" . $row['id'] . "' class='bg-red-400 px-2 py-2 font-bold text-white rounded-lg hover:bg-red-700 transition-colors duration-300'>Supprimer</a>";
                echo "</div>";
            }
            ?>
        </div>
    </div>
</body>
