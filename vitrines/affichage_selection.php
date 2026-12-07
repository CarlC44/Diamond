<?php require_once __DIR__ . '/../includes/outils.php'; ?><!doctype html>

<!--
 // WEBSITE: https://themefisher.com
 // TWITTER: https://twitter.com/themefisher
 // FACEBOOK: https://www.facebook.com/themefisher
 // GITHUB: https://github.com/themefisher/
-->

<html lang="en">

<head>
    <!-- Required meta tags -->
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
                        </ul> -->
                    </li>
                    <li class="nav-item"><a class="nav-link" href="../inscription/inscription.php">inscription</a></li>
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
                        <ul class="list-inline mb-0">
                            <!-- <li class="list-inline-item"><a href="index.html" class="text-sm letter-spacing text-white text-uppercase font-weight-bold">Home</a></li>
                            <li class="list-inline-item"><span class="text-white">|</span></li>
                            <li class="list-inline-item"><a href="#" class="text-color text-uppercase text-sm letter-spacing">contact</a></li> -->
                        </ul>
                        <h1 class="text-lg text-white mt-2"></h1>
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
                            <h2>Elements</h2>
                        </div>
                    </div>
                </div>
                <div>

                    <?php if (isset($_GET['el_id']) && isset($_GET['sel_id'])) {

                        if (ctype_digit($_GET['el_id']) == false || ctype_digit($_GET['sel_id']) == false) {
                            echo ("<p class='text-danger'> 2 paramètres entiers attendu </p>");
                            echo "<a class='btn btn-success px-4 text-white' href='selection.php'> retour à liste des selections </a>"; // suivant
                            exit();
                        }

                        $el_id = $_GET['el_id'];
                        $sel_id = $_GET['sel_id'];


                        // 1. La sélection existe-t-elle ?
                        $reqSEL = "SELECT * FROM t_selection_sel WHERE sel_id=" . $sel_id;
                        $execSEL = $mysqli->query($reqSEL);
                        if ($execSEL == false) {
                            echo "Error: La requête a échoué - Errno: " . $mysqli->errno . " - " . $mysqli->error;
                            exit();
                        } else if ($execSEL->num_rows == 0) {
                            echo "<p class='text-danger'>Sélection introuvable dans la base de données</p>";
                            echo "<a class='btn btn-success px-4 text-white' href='selection.php'>Retour à la liste des sélections</a>";
                            exit();
                        }

                        // 2. L'élément existe-t-il ?
                        $reqEL = "SELECT * FROM t_element_el WHERE el_id=" . $el_id;
                        $execEL = $mysqli->query($reqEL);
                        if ($execEL == false) {
                            echo "Error: La requête a échoué - Errno: " . $mysqli->errno . " - " . $mysqli->error;
                            exit();
                        } else if ($execEL->num_rows == 0) {
                            echo "<p class='text-danger'>Élément introuvable dans la base de données</p>";
                            echo "<a class='btn btn-success px-4 text-white' href='selection.php'>Retour à la liste des sélections</a>";
                            exit();
                        }

                        // 3. L'élément appartient-il à cette sélection ?
                        $reqAssoc = "SELECT * FROM t_association WHERE sel_id=" . $sel_id . " AND el_id=" . $el_id;
                        $execAssoc = $mysqli->query($reqAssoc);
                        if ($execAssoc == false) {
                            echo "Error: La requête a échoué - Errno: " . $mysqli->errno . " - " . $mysqli->error;
                            exit();
                        } else if ($execAssoc->num_rows == 0) {
                            echo "<p class='text-danger'>Produit inexistant dans cette sélection</p>";
                            echo "<a class='btn btn-success px-4 text-white' href='selection.php'>Retour à la liste des sélections</a>";
                            exit();
                        }





                        $requete7 = "SELECT * FROM t_selection_sel LEFT JOIN t_association USING (sel_id) LEFT JOIN t_element_el USING (el_id) WHERE sel_id=" . $sel_id . " AND el_id=" . $el_id . " AND el_etat='P';";
                        $exec = $mysqli->query($requete7);




                        if ($exec == false) {
                            echo "Error: La requête a echoué \n";
                            echo "Errno: " . $mysqli->errno . "\n";
                            echo "Error: " . $mysqli->error . "\n";
                            exit();
                        } else {
                            if ($exec->num_rows == 0) {
                                echo "<p> Element désactivé </p>"; /// si on arrive à un élément désactivé par hasard si on tape dans la barre 
                            }

                            while ($el = $exec->fetch_assoc()) {

                                $reqT = "SELECT el_id FROM t_element_el JOIN t_association USING (el_id) JOIN t_selection_sel USING (sel_id) WHERE sel_id = " . $sel_id . " AND el_id > " . $el_id . " AND el_etat='P'  ORDER BY el_id ASC LIMIT 1;";
                                $EX = $mysqli->query($reqT);

                                $reqSuiv = "SELECT el_id FROM t_element_el JOIN t_association USING (el_id) JOIN t_selection_sel USING (sel_id) WHERE sel_id = " . $sel_id . " AND el_id < " . $el_id . "  AND el_etat='P' ORDER BY el_id DESC LIMIT 1;";
                                $EX2 = $mysqli->query($reqSuiv);

                                if ($EX == false) {
                                    echo "Error: La requête a echoué \n";
                                    echo "Errno: " . $mysqli->errno . "\n";
                                    echo "Error: " . $mysqli->error . "\n";
                                    exit();
                                }
                                $next = $EX->fetch_assoc();

                                if ($EX2 == false) {
                                    echo "Error: La requête a echoué \n";
                                    echo "Errno: " . $mysqli->errno . "\n";
                                    echo "Error: " . $mysqli->error . "\n";
                                    exit();
                                }
                                $prec = $EX2->fetch_assoc();

                                // ======= CAROUSEL CARD ======= /// carte générer par IA pour afficher les éléments de la selection
                                echo "<div class='d-flex justify-content-center'>";
                                echo "<div class='card shadow-sm' style='max-width:680px; width:100%; border-radius:12px; overflow:hidden;'>";

                                // Barre du haut
                                echo "<div class='card-header bg-dark d-flex justify-content-between align-items-center py-2 px-4'>";
                                echo "<span class='text-muted small'>Sélection : " . $sel_id . "</span>";
                                echo "<span class='text-white small font-weight-bold'>Élément : " . $el_id . "</span>";
                                echo "</div>";

                                // Corps : image + texte
                                echo "<div class='card-body text-center py-4 px-4'>";

                                if ($el['el_image'] == NULL) {
                                    echo "<div class='bg-light rounded d-flex align-items-center justify-content-center mb-4' style='height:200px;'>";
                                    echo "<span class='text-muted'>Pas d'image</span>";
                                    echo "</div>";
                                } else {
                                    echo "<img src='../ressources/" . e($el['el_image']) . "' class='img-fluid rounded mb-4' style='max-height:300px; object-fit:cover;'/>";
                                }

                                echo "<h4 class='card-title mb-2'>" . e($el['el_intitule']) . "</h4>";
                                echo "<p class='card-text text-muted'>" . e($el['el_descriptif']) . "</p>";
                                echo "</div>";

                                // Pied : boutons + points
                                if ($next != NULL || $prec != NULL) {

                                    echo "<div class='card-footer bg-white border-top d-flex justify-content-between align-items-center px-4 py-3'>";

                                    // Bouton précédent
                                    if ($prec != NULL) {
                                        echo "<a class='btn btn-outline-secondary px-4' href='affichage_selection.php?sel_id=" . $sel_id . "&el_id=" . e($prec['el_id']) . "'>← Précédent</a>";
                                    } else {
                                        echo "<button class='btn btn-outline-secondary px-4' disabled>← Précédent</button>"; //bouttons desactivé
                                    }

                                    // Points de navigation
                                    echo "<div class='d-flex align-items-center' style='gap:6px;'>";
                                    if ($prec != NULL) echo "<span class='rounded-circle bg-secondary' style='width:8px;height:8px;display:inline-block;opacity:.4;'></span>";
                                    echo "<span class='rounded-circle bg-danger' style='width:10px;height:10px;display:inline-block;'></span>";
                                    if ($next != NULL) echo "<span class='rounded-circle bg-secondary' style='width:8px;height:8px;display:inline-block;opacity:.4;'></span>";
                                    echo "</div>";

                                    // Bouton suivant
                                    if ($next != NULL) {
                                        echo "<a class='btn btn-danger px-4 text-white' href='affichage_selection.php?sel_id=" . $sel_id . "&el_id=" . e($next['el_id']) . "'>Suivant →</a>";
                                    } else {
                                        echo "<button class='btn btn-danger px-4 text-white' disabled>Suivant →</button>";
                                    }

                                    echo "</div>"; // card-footer
                                }

                                echo "</div>"; // card
                                echo "</div>"; // d-flex
                            }
                        }
                    } else {
                        echo ("<p>Vous avez oublié les paramètre !</p>");
                        echo "<br>";
                        echo "<a class='btn btn-success px-4 text-white' href='selection.php'> retour à liste des selections </a>";
                        exit();
                    }
                    ?>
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