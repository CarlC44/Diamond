<?php require_once __DIR__ . '/../includes/outils.php'; ?><!doctype html>
<html lang="en">
<?php
// session démarrée dans includes/outils.php
exiger_connexion(['A', 'R'], '../connexion/session.php'); // session + rôle R ou A + profil validé


  $messages = array(
    56  => "Erreur : Veuillez au moins mettre un titre à votre sélection.",
    57  => "Erreur : titre limité à 150 caractères et description à 300.");
   
?>

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>DIAMOND GYM</title>
    <link rel="stylesheet" href="../plugins/bootstrap/css/bootstrap.min.css">
    <link rel="stylesheet" href="../plugins/icofont/icofont.min.css">
    <link rel="stylesheet" href="../plugins/themify/css/themify-icons.css">
    <link rel="stylesheet" href="../plugins/animate-css/animate.css">
    <link rel="stylesheet" href="../plugins/magnific-popup/dist/magnific-popup.css">
    <link rel="stylesheet" href="../plugins/slick-carousel/slick/slick.css">
    <link rel="stylesheet" href="../plugins/slick-carousel/slick/slick-theme.css">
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
                    echo "Erreur de connexion BDD";
                    exit();
                }
                $result1 = $mysqli->query("SELECT * FROM t_presentation_pre;");
                if ($result1 == false) {
                    echo "Erreur requête";
                    exit();
                }
                $pre = $result1->fetch_assoc();
                echo "<h2 class='text-danger text-capitalize'>" . e($pre['pres_nom']) . "</h2>";
                ?>
            </a>
            <img src="../ressources/<?php echo e($pre['pres_logo']); ?>" style="width:120px; height:120px; object-fit:cover;" />
            <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarsid"
                aria-controls="navbarsid" aria-expanded="false" aria-label="Toggle navigation">
                <span class="ti-view-list"></span>
            </button>
            <div class="collapse text-center navbar-collapse" id="navbarsid">
                <ul class="navbar-nav mx-auto">
                    <li class="nav-item"><a class="nav-link" href="../index.php">Home</a></li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" data-toggle="dropdown">Produits</a>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item" href="../vitrines/sel.php">V1</a></li>
                            <li><a class="dropdown-item" href="../vitrines/select.php">V2</a></li>
                            <li><a class="dropdown-item" href="../vitrines/selection.php">V3</a></li>
                        </ul>
                    </li>
                    <li class="nav-item"><a class="nav-link" href="../connexion/session.php">Connexion</a></li>
                    <li class="nav-item active"><a class="nav-link" href="../inscription/inscription.php">Inscription</a></li>
                </ul>
                <div class="my-md-0 ml-lg-4 mt-4 mt-lg-0 ml-auto text-lg-right mb-3 mb-lg-0">
                    <h3 class="text-color mb-0"><i class="ti-mobile mr-2"></i><?= e($pre["pres_telephone"] ?? "") ?></h3>
                </div>
            </div>
        </div>
    </nav>
    <!-- Header Close -->

    <div class="main-wrapper">
        <section class="page-title bg-2">
            <div class="container">
                <div class="row">
                    <div class="col-lg-12 text-center"></div>
                </div>
            </div>
        </section>

        <section class="contact-form section">
            <div class="container">

                <!-- Titre -->
                <div class="row justify-content-center">
                    <div class="col-lg-8 text-center">
                        <div class="section-title">
                            <div class="divider mb-3"></div>
                            <h2>Sélections et éléments</h2>
                            <h6>Bienvenue <?php echo e($_SESSION['pseudo']); ?> !</h6>
                        </div>
                    </div>
                </div>

                <div class="row justify-content-center pb-5">
                    <div class="col-lg-10">
                        <?php if (isset($_GET['erreur']) && isset($messages[$_GET['erreur']])): ?>
                            <!-- on rentre dans le if (dans cette division) si une erreur est passée en paramètre et que ce paramètre correspond à un message d'erreur défini dans le tableau $messages qui est au dessus -->
                            <div class="alert alert-danger d-flex align-items-center" role="alert">
                                <i class="icofont-warning-alt mr-2" style="font-size:20px;"></i>
                                <?php echo $messages[$_GET['erreur']]; ?>
                            </div>
                        <?php endif; ?>



                        <div class="bg-light rounded p-4 mb-4">
                            <h5 class="mb-3">
                                <i class="ti-plus mr-2 text-danger"></i>Créer une nouvelle sélection
                            </h5>
                            <form method="POST" action="ajout_sel.php"><?= csrf_champ() ?>
                                <div class="form-row">
                                    <div class="form-group col-md-5">
                                        <label>Intitulé</label>
                                        <input type="text" name="sel_intitule" class="form-control" placeholder="Titre de la sélection">
                                    </div>
                                    <div class="form-group col-md-4">
                                        <label>Description</label>
                                        <input type="text" name="sel_texte" class="form-control" placeholder="Texte de présentation">
                                    </div>
                                </div>
                                <button type="submit" name="creer_selection" class="btn btn-danger px-4">
                                    <i class="ti-save mr-2"></i>ajouter
                                </button>
                            </form>
                        </div>

                        <?php
                        // -------------------------------------------------------
                        // AFFICHAGE DES SÉLECTIONS ET LEURS ÉLÉMENTS
                        // -------------------------------------------------------
                        $req_sel = $mysqli->query("SELECT * FROM t_selection_sel  ORDER BY sel_date ASC;");

                        if ($req_sel == false || $req_sel->num_rows == 0) {
                            echo "<div class='bg-light rounded p-4 text-center'>";
                            echo "<p class='mb-0 text-muted'><i class='ti-info-alt mr-2'></i>Aucune sélection pour le moment.</p>";
                            echo "</div>";
                        } else {
                            while ($sel = $req_sel->fetch_assoc()) {

                                $sel_id = $sel['sel_id'];

                                // Badge statut
                                if ($sel['sel_statut'] == 'A') { // badge actif ou inactif selon le statut de la sélection
                                    $badge = "<span class='badge badge-success'>Actif</span>";
                                } else {
                                    $badge = "<span class='badge badge-secondary'>Inactif</span>";
                                }

                                echo "<div class='bg-light rounded p-4 mb-4'>";

                                // En-tête de la sélection
                                echo "<div class='d-flex justify-content-between align-items-center mb-3'>";
                                echo "<h5 class='mb-0'><i class='ti-bookmark mr-2 text-danger'></i>" . e($sel['sel_intitule']) . " " . $badge . "</h5>";
                                echo "<div>";
                                // Bouton supprimer sélection  par un form pour envoyer en POST l'id de la sélection à supprimer
                                echo "<form method='POST' action='supp_sel.php' onsubmit=\"return confirm('Supprimer cette sélection ?');\">" . csrf_champ() . "
                                     <input type='hidden' name='catsel' value='" . $sel['sel_id'] . "'>
                                      <button type='submit' class='btn btn-sm btn-outline-danger'>
                                         <i class='ti-trash mr-1'></i>Supprimer
                                           </button>
                                      </form>";
                                echo "</div>";
                                echo "</div>";

                                // Infos de la sélection
                                echo "<p class='mb-1 text-muted' style='font-size:13px;'>";
                                echo "<i class='ti-calendar mr-1'></i>" . e($sel['sel_date']);
                                echo " &nbsp;|&nbsp; <i class='ti-user mr-1'></i>" . e($sel['cpt_pseudo']);
                                echo "</p>";
                                if (!empty($sel['sel_texte'])) {
                                    echo "<p class='mb-3' style='font-size:14px;'>" . e($sel['sel_texte']) . "</p>";
                                }

                                // Éléments liés à cette sélection
                                $req_el = $mysqli->query(
                                    "SELECT * FROM t_element_el 
                                     JOIN t_association using(el_id)
                                     WHERE sel_id = $sel_id
                                     ORDER BY el_date DESC;"
                                );

                                if ($req_el && $req_el->num_rows > 0) {
                                    echo "<div class='table-responsive'>";
                                    echo "<table class='table table-bordered table-hover mb-0'>";
                                    echo "<thead><tr class='table-danger'>";
                                    echo "<th class='text-center'>Intitulé</th>";
                                    echo "<th class='text-center'>Description</th>";
                                    echo "<th class='text-center'>Date</th>";
                                    echo "<th class='text-center'>Image</th>";
                                    echo "<th class='text-center'>État</th>";
                                    echo "</tr></thead><tbody>";

                                    while ($el = $req_el->fetch_assoc()) {
                                        $el_id = $el['el_id'];

                                        if ($etat_badge = $el['el_etat'] == 'P') { // badge actif ou inactif selon l'état de l'élément
                                            $etat_badge = "<span class='badge badge-success'>Activé</span>";
                                        } else {
                                            $etat_badge = "<span class='badge badge-secondary'>Désactivé</span>";
                                        }

                                        if ($image_cell = !empty($el['el_image'])) { // si on n'a pas d'image, on affiche un tiret
                                            $image_cell = "<img src='../ressources/" . e($el['el_image']) . "' style='width:50px;height:50px;object-fit:cover;border-radius:4px;'>";
                                        } else {
                                            $image_cell = "<span class='text-muted'>—</span>";
                                        }

                                        echo "<tr>";
                                        echo "<td class='text-center'>" . e($el['el_intitule']) . "</td>";
                                        echo "<td class='text-center'>" . e($el['el_descriptif']) . "</td>";
                                        echo "<td class='text-center'>" . e($el['el_date']) . "</td>";
                                        echo "<td class='text-center'>" . $image_cell . "</td>";
                                        echo "<td class='text-center'>" . $etat_badge . "</td>";
                                        echo "</tr>";
                                    }

                                    echo "</tbody></table>";
                                    echo "</div>";
                                } else {
                                    echo "<p class='text-muted mb-0' style='font-size:13px;'><i class='ti-info-alt mr-1'></i>Aucun élément lié à cette sélection.</p>";
                                }

                                echo "</div>"; // fin carte sélection
                            }
                        }

                        $mysqli->close();
                        ?>

                        <!-- Bouton retour -->
                        <div class="text-center mt-3">
                            <a href="../connexion/admin_accueil.php" class="btn btn-danger px-4">
                                <i class="ti-arrow-left mr-2"></i>Retourner à l'accueil
                            </a>
                        </div>

                    </div>
                </div>
            </div>
        </section>
    </div>

    <!-- Footer -->
    <footer class="footer bg-black-50">
        <div class="container">
            <div class="row">
                <div class="col-lg-4 col-md-6 mb-5 mb-lg-0">
                    <h2 class="text-white mb-4">GymFit</h2>
                    <p class="text-white"><?php echo e($pre['pres_texte']); ?></p>
                </div>
                <div class="col-lg-2 col-md-5 mb-5 mb-lg-0">
                    <div class="footer-widget">
                        <h4 class="mb-4 text-white letter-spacing text-uppercase">Quick Links</h4>
                        <ul class="list-unstyled footer-menu lh-40 mb-0">
                            <li><a href="../index.php"><i class="ti-angle-double-right mr-2"></i>Home</a></li>
                            <li><a href="../vitrines/selection.php"><i class="ti-angle-double-right mr-2"></i>Produits</a></li>
                            <li><a href="../connexion/session.php"><i class="ti-angle-double-right mr-2"></i>Connexion</a></li>
                        </ul>
                    </div>
                </div>
                <div class="col-lg-3 col-md-5">
                    <div class="footer-widget">
                        <h4 class="mb-4 text-white letter-spacing text-uppercase">Nos coordonnées</h4>
                        <p class="text-white"><?php echo e($pre['pres_adresse']); ?></p>
                        <span class="text-white"><?php echo e($pre['pres_telephone']); ?></span><br>
                        <span class="text-white"><?php echo e($pre['pres_email']); ?></span>
                    </div>
                </div>
            </div>
        </div>
    </footer>

    <script src="../plugins/jquery/jquery.js"></script>
    <script src="../plugins/bootstrap/js/bootstrap.min.js"></script>
    <script src="../plugins/slick-carousel/slick/slick.min.js"></script>
    <script src="../plugins/magnific-popup/dist/jquery.magnific-popup.min.js"></script>
    <script src="../js/script.js"></script>

</body>

</html>