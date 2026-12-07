<?php require_once __DIR__ . '/../includes/outils.php'; ?><!doctype html>

<!--
 // WEBSITE: https://themefisher.com
 // TWITTER: https://twitter.com/themefisher
 // FACEBOOK: https://www.facebook.com/themefisher
 // GITHUB: https://github.com/themefisher/
-->

<html lang="en">
<?php
/* Vérification ci-dessous à faire sur toutes les pages dont l'accès est
autorisé à un utilisateur connecté. */
// session démarrée dans includes/outils.php
// Connecté avec un profil validé ; le rôle A est vérifié plus bas avec un message
exiger_connexion(['A', 'R'], '../connexion/session.php');


?>

<head>
    <!--  meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="GYm,fitness,business,company,agency,multipurpose,modern,bootstrap4">

    <meta name="author" content="Themefisher.com">

    <title>DIAMOND GYM</title>

    <!-- bootstrap.min css -->
    <link rel="stylesheet" href="../plugins/bootstrap/css/bootstrap.min.css">
    <!-- Icofont Css -->
    <link rel="stylesheet" href="../plugins/icofont/icofont.min.css">
    <!-- Themify Css -->
    <link rel="stylesheet" href="../plugins/themify/css/themify-icons.css">
    <!-- animate.css -->
    <link rel="stylesheet" href="../plugins/animate-css/animate.css">
    <!-- Magnify Popup -->
    <link rel="stylesheet" href="../plugins/magnific-popup/dist/magnific-popup.css">
    <!-- Owl Carousel CSS -->
    <link rel="stylesheet" href="../plugins/slick-carousel/slick/slick.css">
    <link rel="stylesheet" href="../plugins/slick-carousel/slick/slick-theme.css">
    <!-- Main Stylesheet -->
    <link rel="stylesheet" href="../css/style.css">
    <link rel="icon" type="image/png" href="../ressources/logo.png" />

</head>

<body>

    <!-- Header Start -->
    <nav class="navbar navbar-expand-lg navigation fixed-top" id="navbar">
        <div class="container-fluid">
            <a class="navbar-brand" href="../index.php">
                <?php
                $mysqli = connexion();
                if ($mysqli->connect_errno) {
                    // Affichage d'un message d'erreur
                    echo "Error: Problème de connexion à la BDD \n";
                    echo "Errno: " . $mysqli->connect_errno . "\n";
                    echo "Error: " . $mysqli->connect_error . "\n";
                    // Arrêt du chargement de la page
                    exit();
                }
                //echo ("Connexion BDD réussie !");
                // Préparation de la requête récupérant tous 
                $requete = "SELECT * FROM t_presentation_pre;";
                // Affichage de la requête préparée
                //echo ($requete);
                $result1 = $mysqli->query($requete);
                if ($result1 == false) //Erreur lors de l’exécution de la requête
                { // La requête a echoué
                    echo "Error: La requête a echoué \n";
                    echo "Errno: " . $mysqli->errno . "\n";
                    echo "Error: " . $mysqli->error . "\n";
                    exit();
                } else //La requête s’est bien exécutée (<=> couleur verte dans phpmyadmin)
                {

                    $pre = $result1->fetch_assoc();
                    echo ("<h2 class='text-danger text-capitalize'></i>" . e($pre['pres_nom']) . "</h2>");
                }
                ?>

            </a>
            <img src="../ressources/<?php echo (e($pre['pres_logo']));  ?>" style="width:120px; height:120px; object-fit:cover;" />
            <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarsid"
                aria-controls="navbarsid" aria-expanded="false" aria-label="Toggle navigation">
                <span class="ti-view-list"></span>
            </button>
            <div class="collapse text-center navbar-collapse" id="navbarsid">
                <ul class="navbar-nav mx-auto">
                    <li class="nav-item active">
                        <a class="nav-link" href="../index.php">Home <span class="sr-only">(current)</span></a>
                    </li>
                    <!-- <li class="nav-item dropdown">
            <a class="nav-link dropdown-toggle" href="#" data-toggle="dropdown" aria-haspopup="true"
              aria-expanded="false">Pages.</a>
            <ul class="dropdown-menu">
              <li><a class="dropdown-item" href="../about.html">About</a></li>
              <li><a class="dropdown-item" href="../trainer.html">Trainer</a></li>
              <li><a class="dropdown-item" href="../course.html">Courses</a></li>
            </ul>
          </li> -->
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" data-toggle="dropdown" aria-haspopup="true"
                            aria-expanded="false">Produits</a>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item" href="../vitrines/sel.php">V1</a></li>
                            <li><a class="dropdown-item" href="../vitrines/select.php">V2</a></li>
                            <li><a class="dropdown-item" href="../vitrines/selection.php">V3</a></li>
                        </ul>
                    </li>
                    <li class="nav-item"><a class="nav-link" href="../connexion/session.php">connexion</a></li>
                    <!-- <li class="nav-item dropdown">
            <a class="nav-link dropdown-toggle" href="#" data-toggle="dropdown" aria-haspopup="true"
              aria-expanded="false">Blog.</a>
            <ul class="dropdown-menu">
              <li><a class="dropdown-item" href="../blog.html">Blog Grid</a></li>
              <li><a class="dropdown-item" href="../blog-sidebar.html">Blog Sidebar</a></li>
              <li><a class="dropdown-item" href="../blog-single.html">Blog Details</a></li>
            </ul>
          </li> -->
                    <li class="nav-item"><a class="nav-link" href="../inscription/inscription.php">Inscription</a></li>
                </ul>
                <div class="my-md-0 ml-lg-4 mt-4 mt-lg-0 ml-auto text-lg-right mb-3 mb-lg-0">
                    <a href="../tel:+23-345-67890">
                        <h3 class="text-color mb-0"><i class="ti-mobile mr-2"></i><?= e($pre["pres_telephone"] ?? "") ?></h3>
                    </a>
                </div>
            </div>
        </div>
    </nav>


    <!-- Header Close -->

    <div class="main-wrapper ">
        <section class="page-title bg-2">
            <div class="container">
                <div class="row">
                    <div class="col-lg-12 text-center">
                        <!-- <ul class="list-inline mb-0">
              <li class="list-inline-item"><a href="index.html" class="text-sm letter-spacing text-white text-uppercase font-weight-bold">Home</a></li>
              <li class="list-inline-item"><span class="text-white">|</span></li>
              <li class="list-inline-item"><a href="#" class="text-color text-uppercase text-sm letter-spacing">contact</a></li>
            </ul> -->
                        <!-- <h1 class="text-lg text-white mt-2">Contact Us</h1> -->
                    </div>
                </div>
            </div>
        </section>


        <!-- contact form start -->
        <section class="contact-form section">
            <div class="container">
                <div class="row justify-content-center">
                    <div class="col-lg-8 text-center">
                        <div class="section-title">
                            <div class="divider mb-3"></div>
                            <h2>Espace Administrateur</h2>


                            <h6> <?php echo "Bienvenue " . e($_SESSION['pseudo']) . " !"; ?></h6>


                        </div>
                    </div>
                </div>

                <div class="row justify-content-center pb-5">
                    <div class="col-lg-12 text-center">
                        <?php
                      


                        if ($_SESSION['role'] != 'A') {
                            echo "<div class='bg-light rounded p-4 mb-4 text-center'>";
                            echo "<p class='text-danger mb-3'><i class='ti-lock mr-2'></i>Vous devez être administrateur pour accéder à cette page.</p>";
                            echo "<a href='../connexion/admin_accueil.php' class='btn btn-danger px-4'>
                    <i class='ti-arrow-left mr-2'></i>Retourner à la page précédente
                  </a>";
                            echo "</div>";
                            exit();
                        }

                        if (!isset($_SESSION['pseudo'])) {
                            header("Location: session.php");
                            exit();
                        }

                        $requete = "SELECT * FROM t_compte_cpt JOIN t_profil_pfl USING(cpt_pseudo);";
                        $result1 = $mysqli->query($requete);

                        if ($result1 == false) {
                            echo "<div class='bg-light rounded p-4 mb-4 text-left'>";
                            echo "<p class='text-danger mb-0'><i class='ti-alert mr-2'></i>Erreur lors de la récupération des utilisateurs.</p>";
                            echo "</div>";
                            exit();
                        } else {
                            echo "<div class='bg-light rounded p-4 mb-4 text-left'>";
                            echo "<h5 class='mb-3'><i class='ti-user mr-2 text-danger'></i>Liste des utilisateurs</h5>";
                            echo "<div class='table-responsive'>";
                            echo "<table class='table table-bordered table-hover mb-0'>";
                            echo "<thead>";
                            echo "<tr class='table-danger'>";
                            echo "<th class='text-center'>Pseudo</th>";
                            echo "<th class='text-center'>Nom</th>";
                            echo "<th class='text-center'>Prénom</th>";
                            echo "<th class='text-center'>Rôle</th>";
                            echo "<th class='text-center'>Validité</th>";
                            echo "<th class='text-center'>Date</th>";
                            echo "<th class='text-center'>Actions</th>";
                            echo "</tr>";
                            echo "</thead>";
                            echo "<tbody>";

                            while ($ligne = $result1->fetch_assoc()) {
                               if($ligne['cpt_pseudo'] == $_SESSION['pseudo']){ continue;} // On n'affiche pas l'utilisateur connecté

                                echo "<tr>";
                                echo "<td class='text-center'>" . e($ligne['cpt_pseudo']) . "</td>";
                                echo "<td class='text-center'>" . e($ligne['pfl_nom']) . "</td>";
                                echo "<td class='text-center'>" . e($ligne['pfl_prenom']) . "</td>";
                                echo "<td class='text-center'>" . e($ligne['pfl_statut']) . "</td>";
                                echo "<td class='text-center'>";
                                if ($ligne['pfl_valide'] == 'V') {
                                    echo "<span class='badge badge-success'>Valide</span>";
                                } else {
                                    echo "<span class='badge badge-warning'>En attente</span>";
                                }
                                echo "</td>";
                                echo "<td class='text-center'>" . e($ligne['pfl_date']) . "</td>";

                                echo "<td class='text-center'>";

                                echo "<form method='POST' action='desactiver.php'>" . csrf_champ();

                                echo "<input type='hidden' name='pseudo' value='" . e($ligne['cpt_pseudo']) . "'>";
                                echo " <button type='submit' class='btn btn-sm btn-outline-danger'>";
                                echo " activer/désactiver</button>";
                                echo "</form>";

                                echo "</td>";
                                echo "</tr>";
                            }


                            echo "</tbody>";
                            echo "</table>";
                            echo "</div>"; // table-responsive
                            echo "</div>"; // bg-light
                        }
                        ?>

                       <div class="text-center mt-3">
                            <a href="../connexion/admin_accueil.php" class="btn btn-danger px-4">
                                <i class="ti-arrow-left mr-2"></i>Retourner à l'accueil
                            </a>
                        </div>


                    </div>
                </div>
            </div>




    </div>
    </section>

    <!-- footer Start -->
    <footer class="footer bg-black-50">
        <div class="container">
            <div class="row">
                <div class="col-lg-4 col-md-6 mb-5 mb-lg-0">
                    <h2 class="text-white mb-4">GymFit</h2>

                    <p><?php echo ("<p class='text-white'>" . e($pre['pres_texte']) . "</p>"); ?></p>
                </div>



                <div class="col-lg-2 col-md-5 mb-5 mb-lg-0">
                    <div class="footer-widget">
                        <h4 class="mb-4 text-white letter-spacing text-uppercase">Quick Links</h4>
                        <ul class="list-unstyled footer-menu lh-40 mb-0">
                            <li><a href="../index.php"><i class="ti-angle-double-right mr-2"></i>Home</a></li>
                            <li><a href="../vitrines/selection.php"><i class="ti-angle-double-right mr-2"></i>Produits</a></li>
                            <li><a href="../connexion/session.php"><i class="ti-angle-double-right mr-2"></i>Connexion</a></li>
                            <li><a href="../inscription/inscription.php"><i class="ti-angle-double-right mr-2"></i>Inscription</a></li>

                        </ul>
                    </div>
                </div>
                <div class="col-lg-3 col-md-5">
                    <div class="footer-widget">
                        <h4 class="mb-4 text-white letter-spacing text-uppercase">Nos coordonnées</h4>
                        <?php

                        echo ("<p class='text-white'>" . e($pre['pres_adresse']) . "</p>");
                        echo ("<span class='text-white'>" . e($pre['pres_telephone']) . "</span>");
                        echo ("<br />");
                        echo ("<span class='text-white'>" . e($pre['pres_email']) . "</span>");

                        $mysqli->close();


                        ?>
                    </div>
                </div>
            </div>

           
        </div>
    </footer>
    </div>

    <!-- 
    Essential Scripts
    =====================================-->


    <!-- Main jQuery -->
    <script src="../plugins/jquery/jquery.js"></script>
    <!-- Bootstrap 4.3.1 -->
    <script src="../plugins/bootstrap/js/bootstrap.min.js"></script>
    <!-- Slick Slider -->
    <script src="../plugins/slick-carousel/slick/slick.min.js"></script>
    <!--  Magnific Popup-->
    <script src="../plugins/magnific-popup/dist/jquery.magnific-popup.min.js"></script>
    <!-- Form Validator -->
    <script src="http://cdnjs.cloudflare.com/ajax/libs/jquery.form/3.32/jquery.form.js"></script>
    <script src="http://cdnjs.cloudflare.com/ajax/libs/jquery-validate/1.11.1/jquery.validate.min.js"></script>
    <!-- Google Map -->
    <script src="https://maps.googleapis.com/maps/api/js?key=AIzaSyBu5nZKbeK-WHQ70oqOWo-_4VmwOwKP9YQ"></script>
    <script src="../plugins/google-map/gmap.js"></script>

    <script src="../js/script.js"></script>

</body>

</html>