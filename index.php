<?php require_once __DIR__ . '/includes/outils.php'; ?><!doctype html>


<!-- Carl Chrys Nininahazwe -->
<!-- L2 info  Groupe 4a  -->

<html lang="en">

<head>
	<!-- Required meta tags -->
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
	<meta name="description" content="GYm,fitness,business,company,agency,multipurpose,modern,bootstrap4">

	<!-- theme meta -->
	<meta name="theme-name" content="gymfit" />

	<meta name="author" content="Themefisher.com">

	<title>DIAMOND GYM</title>

	<!-- bootstrap.min css -->
	<link rel="stylesheet" href="plugins/bootstrap/css/bootstrap.min.css">
	<!-- Icofont Css -->
	<link rel="stylesheet" href="plugins/icofont/icofont.min.css">
	<!-- Themify Css -->
	<link rel="stylesheet" href="plugins/themify/css/themify-icons.css">
	<!-- animate.css -->
	<link rel="stylesheet" href="plugins/animate-css/animate.css">
	<!-- Magnify Popup -->
	<link rel="stylesheet" href="plugins/magnific-popup/dist/magnific-popup.css">
	<!-- Owl Carousel CSS -->
	<link rel="stylesheet" href="plugins/slick-carousel/slick/slick.css">
	<link rel="stylesheet" href="plugins/slick-carousel/slick/slick-theme.css">
	<!-- Main Stylesheet -->
	<link rel="stylesheet" href="css/style.css">


	<link rel="icon" type="image/png" href="ressources/logo.png" />

</head>

<body>


	<!-- Section Menu Start -->
	<!-- Header Start -->
	<nav class="navbar navbar-expand-lg navigation fixed-top" id="navbar">
		<div class="container-fluid">
			<a class="navbar-brand" href="index.php">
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
			<img src="ressources/<?php echo (e($pre['pres_logo']));  ?>" style="width:120px; height:120px; object-fit:cover;" />

			<button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarsid"
				aria-controls="navbarsid" aria-expanded="false" aria-label="Toggle navigation">
				<span class="ti-view-list"></span>
			</button>
			<div class="collapse text-center navbar-collapse" id="navbarsid">
				<ul class="navbar-nav mx-auto">
					<li class="nav-item active">
						<a class="nav-link" href="index.php">Home <span class="sr-only">(current)</span></a>
					</li>
					<!-- <li class="nav-item dropdown">
						<a class="nav-link dropdown-toggle" href="#" data-toggle="dropdown" aria-haspopup="true"
							aria-expanded="false">Pages.</a>
						<ul class="dropdown-menu">
							<li><a class="dropdown-item" href="about.html">About</a></li>
							<li><a class="dropdown-item" href="trainer.html">Trainer</a></li>
							<li><a class="dropdown-item" href="course.html">Courses</a></li>
						</ul>
					</li> -->
					<li class="nav-item dropdown">
						<a class="nav-link dropdown-toggle" href="#" data-toggle="dropdown" aria-haspopup="true"
							aria-expanded="false">Produits</a>
						<ul class="dropdown-menu">
							<li><a class="dropdown-item" href="vitrines/sel.php">V1</a></li>
							<li><a class="dropdown-item" href="vitrines/select.php">V2</a></li>
							<li><a class="dropdown-item" href="vitrines/selection.php">V3</a></li>
						</ul>
					</li>

					<li class="nav-item"><a class="nav-link" href="connexion/session.php">connexion</a></li>
					<!-- <li class="nav-item dropdown">
						<a class="nav-link dropdown-toggle" href="#" data-toggle="dropdown" aria-haspopup="true"
							aria-expanded="false">Blog.</a>
						<ul class="dropdown-menu">
							<li><a class="dropdown-item" href="blog.html">Blog Grid</a></li>
							<li><a class="dropdown-item" href="blog-sidebar.html">Blog Sidebar</a></li>
							<li><a class="dropdown-item" href="blog-single.html">Blog Details</a></li>
						</ul>
					</li> -->
					<li class="nav-item"><a class="nav-link" href="inscription/inscription.php">Inscription</a></li>
				</ul>
				<div class="my-md-0 ml-lg-4 mt-4 mt-lg-0 ml-auto text-lg-right mb-3 mb-lg-0">
					<a href="tel:+23-345-67890">
						<h3 class="text-color mb-0"><i class="ti-mobile mr-2"></i><?= e($pre["pres_telephone"] ?? "") ?></h3>
					</a>
				</div>
			</div>
		</div>
	</nav>


	<!-- Header Close -->

	<div class="main-wrapper ">
		<!-- Section Menu End -->

		<!-- Section Slider Start -->
		<!-- Slider Start -->
		<section class="slider">
			<div class="container">
				<div class="row">
					<div class="col-md-8">
						<span class="h6 d-inline-block mb-4 subhead text-uppercase">Gym fitness club</span>
						<?php

						echo ("<h3 class='text-color '>" . e($pre['pres_texte']) . "</h3>");


						?>

						<a href="inscription/inscription.php" class="btn btn-main ">Rejoignez-nous <i class="ti-angle-right ml-3"></i></a>
					</div>
				</div>
			</div>
		</section>
		<!-- Section Slider End -->

		<!-- Section Intro Start -->
		<section class="mt-80px">
			<div class="container">
				<div class="row ">

					<div class="col-lg-4 col-md-6">
						<div class="card p-5 border-0 rounded-top border-bottom position-relative hover-style-1">
							<span class="number">01</span>
							<h3 class="mt-3">Compléments de qualités</h3>
							<p class="mt-3 mb-4">
								Nous mettons à votre disposition des Compléments alimentaires et adaptés pour vous permettre de vous entraîner dans les meilleures conditions.
							</p>
							<a href="vitrines/affichage_selection.php?sel_id=2&el_id=17" class="text-color text-uppercase font-size-13 letter-spacing font-weight-bold">
								<i class="ti-minus mr-2 "></i>En savoir plus
							</a>
						</div>
					</div>

					<div class="col-lg-4 col-md-6">
						<div class="card p-5 border-0 rounded-top hover-style-1">
							<span class="number">02</span>
							<h3 class="mt-3">Coachs professionnels</h3>
							<p class="mt-3 mb-4">
								Nos coachs qualifiés vous accompagnent avec des conseils personnalisés pour atteindre vos objectifs en toute sécurité.
							</p>
							<a href="vitrines/affichage_selection.php?sel_id=6&el_id=13" class="text-color text-uppercase font-size-13 letter-spacing font-weight-bold">
								<i class="ti-minus mr-2 "></i>En savoir plus
							</a>
						</div>
					</div>

					<div class="col-lg-4 col-md-6">
						<div class="card p-5 border-0 rounded-top hover-style-1">
							<span class="number">03</span>
							<h3 class="mt-3">Programme & nutrition</h3>
							<p class="mt-3 mb-4">
								Bénéficiez de programmes adaptés et de conseils en nutrition pour améliorer vos performances et votre bien-être.
							</p>
							<a href="vitrines/affichage_selection.php?sel_id=3&el_id=21" class="text-color text-uppercase font-size-13 letter-spacing font-weight-bold">
								<i class="ti-minus mr-2 "></i>En savoir plus
							</a>
						</div>
					</div>

				</div>
			</div>
		</section>
		<!-- Section Intro End -->

		<!-- Section About start -->
		<section class="section about">
			<div class="container">
				<div class="row justify-content-center mb-5">
					<div class="col-lg-12">
						<u>
							<h2 class="text-center"> Actualités </h2>
						</u>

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
						// echo ("Connexion BDD réussie !");
						// Préparation de la requête récupérant tous les actualités
						$req1  = "SELECT act_titre, act_texte, cpt_pseudo, act_date FROM t_actualite_act WHERE act_etat='L' ORDER BY act_date DESC LIMIT 5;";
						$requete2 = "SELECT COUNT(*)as liste FROM t_actualite_act "; //comptes les actualités
						// Affichage de la requête préparée
						//echo ($requete);

						$res = $mysqli->query($requete2);
						$result1 = $mysqli->query($req1);
						if ($result1 == false) { // Erreur lors de l'exécution de la requête
							// La requête a echoué
							echo "Error: La requête a echoué \n";
							echo "Errno: " . $mysqli->errno . "\n";
							echo "Error: " . $mysqli->error . "\n";
							exit();
						}
						if ($result1->num_rows > 0) { // La requête s’est bien exécutée (<=> couleur verte dans phpmyadmin)
							// echo "<br />";
							// echo ($result1->num_rows); // Donne le bon nombre de lignes récupérées
							// echo "<br />";
							echo "<p> On a  " . $res->fetch_assoc()['liste'] . " actualités de base ";
							echo "<table class='table table-bordered table-hover'>";
							echo "<thead><tr class='table-danger'><th class='text-center'>Titre</th><th class='text-center'>Texte</th><th class='text-center'>Auteur</th><th class='text-center'>Date</th></tr></thead>";
							echo "<tbody>";
							while ($actu = $result1->fetch_assoc()) {
								echo "<tr>";
								echo "<td class='text-center'>" . e($actu['act_titre']) . "</td>";
								echo "<td class='text-center'>" . e($actu['act_texte']) . "</td>";
								echo "<td class='text-center'>" . e($actu['cpt_pseudo']) . "</td>";
								echo "<td class='text-center'>" . e($actu['act_date']) . "</td>";
								echo "</tr>";
							}
							echo "</tbody>";
							echo "</table>";
						} else {
							
						   $requete2 = "SELECT COUNT(*)as liste FROM t_actualite_act "; //comptes les actualités
				           	$res = $mysqli->query($requete2);

							if ($res == false) { // Erreur lors de l'exécution de la requête
								// La requête a echoué
								echo "Error: La requête a echoué \n";
								echo "Errno: " . $mysqli->errno . "\n";
								echo "Error: " . $mysqli->error . "\n";
								exit();
							}

							echo "<p> On a  " . $res->fetch_assoc()['liste'] . " actualités de base ";	
							echo "<table class='table table-bordered table-hover'>";
							echo "<thead><tr class='table-danger'><th class='text-center'>Titre</th><th class='text-center'>Texte</th><th class='text-center'>Auteur</th><th class='text-center'>Date</th></tr></thead>";
							echo "<tbody>";
							echo "<tr><td colspan='4' class='text-center text-muted'>Aucune actualité en ligne</td></tr>";
							echo "</tbody></table>";
						}


						?>
					</div>
					<div class="col-lg-6">
						<img src="images/bg/bg-5.jpg" alt="" class="img-fluid rounded shadow w-100">
					</div>

					<div class="col-lg-6">
						<div class="pl-3 mt-5 mt-lg-0">
							<h2 class="mt-1 mb-3">
								Découvrez nos <span class="text-color">coachs, programmes et conseils</span>
								pour atteindre vos objectifs.
							</h2>

							<p class="mb-4">
								Profitez d’un accompagnement adapté à votre niveau, de programmes variés
								et de solutions pensées pour améliorer votre forme et votre bien-être.
							</p>

							<a href="vitrines/selection.php" class="btn btn-main">En savoir plus<i class="fa fa-angle-right ml-2"></i></a>
						</div>
					</div>
				</div>
			</div>
		</section>
		<!-- Section About End -->

		<!-- section Call To action start -->
		<section class="section cta">
			<div class="container">
				<div class="row justify-content-center">
					<div class="col-lg-8 col-md-12 col-sm-12">
						<div class="text-center">
							<span class="h6 letter-spacing text-white">Découvrez votre potentiel</span>
							<h2 class="text-lg mt-4 mb-5 text-white">
								Profitez de <span class="text-color">25% de réduction</span> dès maintenant
							</h2>

							<a href="inscription/inscription.php" class="btn btn-main text-white">Rejoignez-nous</a>
						</div>
					</div>
				</div>
			</div>
		</section>
		<!-- section Call To action start -->

		<!-- Section Services Start -->
		<section class="section services ">
			<div class="container">
				<div class="row justify-content-center">
					<div class="col-lg-8 text-center">
						<div class="section-title">
							<div class="divider mb-3"></div>
							<h2>Nos services</h2>
							<p>Découvrez nos solutions pour vous accompagner dans votre progression sportive.</p>
						</div>
					</div>
				</div>

				<div class="row no-gutters">

					<div class="col-lg-4 col-md-6 col-sm-6">
						<div class="text-center px-4 py-5 hover-style-1">
							<i class="icofont-gym-alt-2 text-lg text-color"></i>
							<h4 class="mt-3 mb-4 text-uppercase">Musculation</h4>
							<p>Améliorez votre force et développez votre masse musculaire grâce à des programmes adaptés.</p>
						</div>
					</div>

					<div class="col-lg-4 col-md-6 col-sm-6">
						<div class="text-center px-4 py-5 hover-style-1">
							<i class="icofont-cycling-alt text-lg text-color"></i>
							<h4 class="mt-3 mb-4 text-uppercase">Cardio</h4>
							<p>Boostez votre endurance avec des séances dynamiques et adaptées à votre niveau.</p>
						</div>
					</div>

					<div class="col-lg-4 col-md-6 col-sm-6">
						<div class="text-center px-4 py-5 hover-style-1">
							<i class="icofont-gym-alt-3 text-lg text-color"></i>
							<h4 class="mt-3 mb-4 text-uppercase">Yoga & bien-être</h4>
							<p>Travaillez votre souplesse et votre relaxation avec des exercices adaptés à tous.</p>
						</div>
					</div>

					<div class="col-lg-4 col-md-6 col-sm-6">
						<div class="text-center px-4 py-5 hover-style-1">
							<i class="icofont-muscle text-lg text-color"></i>
							<h4 class="mt-3 mb-4 text-uppercase">Coaching personnalisé</h4>
							<p>Bénéficiez d’un suivi personnalisé avec des coachs qualifiés pour atteindre vos objectifs.</p>
						</div>
					</div>

					<div class="col-lg-4 col-md-6 col-sm-6">
						<div class="text-center px-4 py-5 hover-style-1">
							<i class="icofont-dumbbell text-lg text-color"></i>
							<h4 class="mt-3 mb-4 text-uppercase">Programmes fitness</h4>
							<p>Accédez à des programmes adaptés à votre niveau et à vos objectifs sportifs.</p>
						</div>
					</div>

					<div class="col-lg-4 col-md-6 col-sm-6">
						<div class="text-center px-4 py-5 hover-style-1">
							<i class="icofont-gym text-lg text-color"></i>
							<h4 class="mt-3 mb-4 text-uppercase">Nutrition & compléments</h4>
							<p>Optimisez vos performances grâce à nos conseils nutritionnels et nos produits sélectionnés.</p>
						</div>
					</div>

				</div>
			</div>
		</section>

		<!-- Section Gallery END -->

		<!-- Section Testimonial Start -->
		<section class="section textimonial position-relative bg-3">
			<div class="container">
				<div class="row justify-content-center">
					<div class="col-lg-8">
						<div class="row justify-content-center">
							<div class="col-lg-12 text-center">
								<div class="section-title">
									<div class="divider mb-3"></div>
									<h2 class="text-white">Ce que nos utilisateurs pensent</h2>
								</div>
							</div>
						</div>

						<div class="testimonial-slider">
							<div class="text-center mb-4">
								<i class="ti-quote-left text-lg text-color"></i>
								<h3 class="mt-4 text-white letter-spacing">Un excellent accompagnement</h3>
								<p class="my-4 text-white-50">
									J’ai trouvé un programme adapté à mon niveau et les conseils des coachs m’ont permis de progresser rapidement.
								</p>
								<div>
									<h4 class="mb-0 text-capitalize text-white font-weight-normal">Sophie Martin</h4>
									<span class="text-white-50">Utilisatrice</span>
								</div>
							</div>

							<div class="text-center mb-4">
								<i class="ti-quote-left text-lg text-color"></i>
								<h3 class="mt-4 text-white letter-spacing">Des programmes motivants</h3>
								<p class="my-4 text-white-50">
									Les séances sont variées et bien expliquées. La plateforme est simple à utiliser et très pratique.
								</p>
								<div>
									<h4 class="mb-0 text-capitalize text-white font-weight-normal">Lucas Bernard</h4>
									<span class="text-white-50">Utilisateur</span>
								</div>
							</div>

							<div class="text-center mb-4">
								<i class="ti-quote-left text-lg text-color"></i>
								<h3 class="mt-4 text-white letter-spacing">Des coachs professionnels</h3>
								<p class="my-4 text-white-50">
									Les conseils proposés sont clairs, utiles et adaptés à différents objectifs comme la remise en forme ou la prise de masse.
								</p>
								<div>
									<h4 class="mb-0 text-capitalize text-white font-weight-normal">Inès Moreau</h4>
									<span class="text-white-50">Utilisatrice</span>
								</div>
							</div>

							<div class="text-center mb-4">
								<i class="ti-quote-left text-lg text-color"></i>
								<h3 class="mt-4 text-white letter-spacing">Une vraie aide au quotidien</h3>
								<p class="my-4 text-white-50">
									J’apprécie la combinaison entre coachs, programmes et conseils nutritionnels. C’est complet et motivant.
								</p>
								<div>
									<h4 class="mb-0 text-capitalize text-white font-weight-normal">Yanis Leroy</h4>
									<span class="text-white-50">Utilisateur</span>
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>
		</section>
		<!-- Section Testimonial END -->

		<!-- Section Course Start -->
		<section class="section course bg-gray">
			<div class="container">
				<div class="row justify-content-center">
					<div class="col-lg-8 text-center">
						<div class="section-title">
							<div class="divider mb-3"></div>
							<h2>Programmes populaires</h2>
							<p>Découvrez nos programmes les plus appréciés pour atteindre vos objectifs sportifs.</p>
						</div>
					</div>
				</div>

				<div class="row">

					<div class="col-lg-3 col-md-6">
						<div class="card border-0 rounded-0 p-0 mb-5 mb-lg-0 shadow-sm">
							<img src="images/gallery/course-1.jpg" alt="Programme débutant" class="img-fluid">
							<div class="card-body">
								<a href="#">
									<h4 class="font-secondary mb-0">Programme débutant</h4>
								</a>
								<p class="mb-2">Coach : Sarah</p>
							</div>
						</div>
					</div>

					<div class="col-lg-3 col-md-6">
						<div class="card border-0 rounded-0 p-0 mb-5 mb-lg-0 shadow-sm">
							<img src="images/gallery/course-2.jpg" alt="Perte de poids" class="img-fluid">
							<div class="card-body">
								<a href="#">
									<h4 class="font-secondary mb-0">Perte de poids</h4>
								</a>
								<p class="mb-2">Coach : Lisa</p>
							</div>
						</div>
					</div>

					<div class="col-lg-3 col-md-6">
						<div class="card border-0 rounded-0 p-0 mb-5 mb-lg-0 shadow-sm">
							<img src="images/gallery/course-3.jpg" alt="Prise de masse" class="img-fluid">
							<div class="card-body">
								<a href="#">
									<h4 class="font-secondary mb-0">Prise de masse</h4>
								</a>
								<p class="mb-2">Coach : Sam</p>
							</div>
						</div>
					</div>

					<div class="col-lg-3 col-md-6">
						<div class="card border-0 rounded-0 p-0 mb-5 mb-lg-0 shadow-sm">
							<img src="images/gallery/course-2.jpg" alt="Remise en forme" class="img-fluid">
							<div class="card-body">
								<a href="#">
									<h4 class="font-secondary mb-0">Remise en forme</h4>
								</a>
								<p class="mb-2">Coach : Hadi</p>
							</div>
						</div>
					</div>

				</div>

				<div class="row justify-content-center">
					<div class="col-lg-8">
						<div class="mt-5 text-center">
							<a href="vitrines/affichage_selection.php?sel_id=3&el_id=21" class="btn btn-main">Voir tous les programmes</a>
						</div>
					</div>
				</div>
			</div>
		</section>
		<!-- Section Course ENd -->



		<!-- Section Footer Start -->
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
								<li><a href="index.php"><i class="ti-angle-double-right mr-2"></i>Home</a></li>
								<li><a href="vitrines/selection.php"><i class="ti-angle-double-right mr-2"></i>Produits</a></li>
								<li><a href="connexion/session.php"><i class="ti-angle-double-right mr-2"></i>Connexion</a></li>
								<li><a href="inscription/inscription.php"><i class="ti-angle-double-right mr-2"></i>Inscription</a></li>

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
		<!-- Section Footer End -->

		<!-- Section Footer Scripts -->
	</div>

	<!-- 
    Essential Scripts
    =====================================-->


	<!-- Main jQuery -->
	<script src="plugins/jquery/jquery.js"></script>
	<!-- Bootstrap 4.3.1 -->
	<script src="plugins/bootstrap/js/bootstrap.min.js"></script>
	<!-- Slick Slider -->
	<script src="plugins/slick-carousel/slick/slick.min.js"></script>
	<!--  Magnific Popup-->
	<script src="plugins/magnific-popup/dist/jquery.magnific-popup.min.js"></script>
	<!-- Form Validator -->
	<script src="http://cdnjs.cloudflare.com/ajax/libs/jquery.form/3.32/jquery.form.js"></script>
	<script src="http://cdnjs.cloudflare.com/ajax/libs/jquery-validate/1.11.1/jquery.validate.min.js"></script>
	<!-- Google Map -->
	<script src="https://maps.googleapis.com/maps/api/js?key=AIzaSyBu5nZKbeK-WHQ70oqOWo-_4VmwOwKP9YQ"></script>
	<script src="plugins/google-map/gmap.js"></script>

	<script src="js/script.js"></script>

</body>

</html>