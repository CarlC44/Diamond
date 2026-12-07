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



                mysqli_report(MYSQLI_REPORT_OFF);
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
					</li>>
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
                    <li class="nav-item"><a class="nav-link" href="inscription.php">Inscription</a></li>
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
                    <!-- <div class="col-lg-12 text-center">
                        <ul class="list-inline mb-0">
                            <li class="list-inline-item"><a href="index.html" class="text-sm letter-spacing text-white text-uppercase font-weight-bold">Home</a></li>
                            <li class="list-inline-item"><span class="text-white">|</span></li>
                            <li class="list-inline-item"><a href="#" class="text-color text-uppercase text-sm letter-spacing">contact</a></li>
                        </ul>
                        <h1 class="text-lg text-white mt-2">Contact Us</h1>
                    </div> -->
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
                            <h2>Inscription</h2>

                        </div>
                    </div>
                </div>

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

                $sqlC = "SELECT * FROM t_presentation_pre;";   ////recupération du code d'inscription
                $resultC = $mysqli->query($sqlC);

                // Vérification du jeton du formulaire
                if (!hash_equals(csrf_jeton(), (string) ($_POST['csrf'] ?? ''))) {
                    echo ("<p>Formulaire expiré, veuillez réessayer.</p>");
                    echo ("<br><br><a class='btn btn-success px-4 text-white' href='inscription.php'>Retour au formulaire</a>");
                    exit();
                }

                if (!empty($_POST["pseudo"]) && !empty($_POST["mdp"]) && !empty($_POST["nom"]) && !empty($_POST["prenom"]) && !empty($_POST["mdp2"]) && !empty($_POST["code"])) {
                    // Plus besoin de real_escape_string : toutes les requêtes ci-dessous sont préparées
                    $id = trim($_POST['pseudo']);
                    $mdp = $_POST["mdp"];
                    $mdp2 = $_POST["mdp2"];
                    $nom = trim($_POST["nom"]);
                    $prenom = trim($_POST["prenom"]);
                    $code = $_POST["code"];
                } else {
                    echo ("<p>Veuillez compléter tous les champs</p>");
                    echo ("<br><br><a class='btn btn-success px-4 text-white' href='inscription.php'>Retour au formulaire</a>");
                    exit();
                }

                $pre_inscription = $resultC ? $resultC->fetch_assoc() : null;

                if (!filter_var($id, FILTER_VALIDATE_EMAIL) || strlen($id) > 150) {
                    echo ("<p>Le pseudo doit être une adresse e-mail valide.</p>");
                    echo ("<br><br><a class='btn btn-success px-4 text-white' href='inscription.php'>Retour au formulaire</a>");
                    exit();
                } else if (strlen($mdp) < 8) {
                    echo ("<p>Le mot de passe doit contenir au moins 8 caractères.</p>");
                    echo ("<br><br><a class='btn btn-success px-4 text-white' href='inscription.php'>Retour au formulaire</a>");
                    exit();
                } else if ($mdp !== $mdp2) {
                    echo ("<p> Les mots de passe ne correspondent pas </p>");
                    echo ("<br><br><a class='btn btn-success px-4 text-white' href='inscription.php'>Retour au formulaire</a>");
                    exit();
                } else if (!$pre_inscription || !hash_equals($pre_inscription['pres_code_inscription'], $code)) {
                    echo ("<p> Code d'inscription incorrect </p>");
                    echo ("<br><br><a class='btn btn-success px-4 text-white' href='inscription.php'>Retour au formulaire</a>");
                    exit();
                } else {
                    // voir si le pseudo existe déjà
                    $req_id = $mysqli->prepare("SELECT cpt_pseudo FROM t_compte_cpt WHERE cpt_pseudo = ?");
                    $req_id->bind_param('s', $id);
                    $req_id->execute();
                    if ($req_id->get_result()->num_rows > 0) {
                        echo ("<p> Pseudo déjà pris </p>");
                        echo ("<br><br><a class='btn btn-success px-4 text-white' href='inscription.php'>Retour au formulaire</a>");
                        exit();
                    }

                    // Le compte et le profil sont créés ensemble : si l'un échoue, rien n'est enregistré
                    $empreinte = password_hash($mdp, PASSWORD_DEFAULT);
                    $mysqli->begin_transaction();
                    $sql = $mysqli->prepare("INSERT INTO t_compte_cpt (cpt_pseudo, cpt_mot_de_passe) VALUES (?, ?)");
                    $sql->bind_param('ss', $id, $empreinte);
                    $sql2 = $mysqli->prepare("INSERT INTO t_profil_pfl (pfl_nom, pfl_prenom, pfl_valide, pfl_statut, pfl_date, cpt_pseudo) VALUES (?, ?, 'D', 'R', CURRENT_DATE(), ?)");
                    $sql2->bind_param('sss', $nom, $prenom, $id);

                    if (!$sql->execute() || !$sql2->execute()) {
                        $mysqli->rollback();
                        echo ("<p>Erreur lors de la création du compte.</p>");
                        echo ("<br><br><a class='btn btn-success px-4 text-white' href='inscription.php'>Retour au formulaire</a>");
                        exit();
                    }
                    $mysqli->commit();

                    echo ("<p> Inscription réussie ! </p>");
                    echo ("<p>Bienvenue " . e($prenom) . "</p>");
                    echo ("<p>Votre pseudo est : " . e($id) . "</p>");
                    echo ("<p>Votre compte est en attente de validation par l'administrateur, veuillez patienter.</p>");
                    echo ("<br><a class='btn btn-success px-4 text-white' href='../connexion/session.php'>Aller à la connexion</a>");
                }

                ?>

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
                            <li><a href="pricing.html"><i class="ti-angle-double-right mr-2"></i>Connexion</a></li>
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

            <div class="row align-items-center mt-5 px-3 bg-black mx-1">
                <div class="col-lg-4">
                    <p class="text-white mt-3">Gymfit © 2019 , Theme By <a href="https://themefisher.com/" class="text-color">Themefisher.com</a></p>
                </div>
                <div class="col-lg-6 ml-auto text-right">
                    <ul class="list-inline mb-0 footer-socials">
                        <li class="list-inline-item"><a href="https://www.facebook.com/themefisher"><i class="ti-facebook"></i></a></li>
                        <li class="list-inline-item"><a href="https://twitter.com/themefisher"><i class="ti-twitter"></i></a></li>
                        <li class="list-inline-item"><a href="https://github.com/themefisher/"><i class="ti-github"></i></a></li>
                    </ul>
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