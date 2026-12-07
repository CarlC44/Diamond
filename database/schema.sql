-- ============================================================
-- DIAMOND GYM : structure de la base et données de démonstration
-- À importer dans une base vide (MariaDB 10.4+ ou MySQL 8+)
-- Tous les comptes et noms ci-dessous sont fictifs.
-- ============================================================

SET NAMES utf8mb4;
SET FOREIGN_KEY_CHECKS = 0;
DROP TABLE IF EXISTS t_association, t_lien_lie, t_element_el, t_selection_sel, t_actualite_act,
                     t_presentation_pre, t_profil_pfl, t_compte_cpt;
SET FOREIGN_KEY_CHECKS = 1;

-- ------------------------------------------------------------
-- Structure
-- ------------------------------------------------------------

CREATE TABLE t_compte_cpt (
  cpt_pseudo       VARCHAR(150) CHARACTER SET utf8mb4 COLLATE utf8mb4_bin NOT NULL,
  cpt_mot_de_passe VARCHAR(255) NOT NULL,            -- empreinte password_hash()
  PRIMARY KEY (cpt_pseudo)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE t_profil_pfl (
  pfl_nom    VARCHAR(80) NOT NULL,
  pfl_prenom VARCHAR(80) NOT NULL,
  pfl_valide CHAR(1)     NOT NULL,                   -- V = validé, D = désactivé
  pfl_statut CHAR(1)     NOT NULL,                   -- A = administrateur, R = responsable
  pfl_date   DATE        NOT NULL,
  cpt_pseudo VARCHAR(150) CHARACTER SET utf8mb4 COLLATE utf8mb4_bin NOT NULL,
  PRIMARY KEY (cpt_pseudo),
  CONSTRAINT t_profil_pfl_FK FOREIGN KEY (cpt_pseudo) REFERENCES t_compte_cpt (cpt_pseudo)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE t_presentation_pre (
  pres_id               INT NOT NULL AUTO_INCREMENT,
  pres_titre            VARCHAR(80)  NOT NULL,
  pres_nom              VARCHAR(80)  NOT NULL,
  pres_adresse          VARCHAR(200) NOT NULL,
  pres_email            VARCHAR(150) NOT NULL,
  pres_telephone        VARCHAR(12)  NOT NULL,
  pres_horaire          VARCHAR(100) NOT NULL,
  pres_texte            VARCHAR(600) NOT NULL,
  pres_code_inscription CHAR(10) CHARACTER SET utf8mb4 COLLATE utf8mb4_bin NOT NULL,
  cpt_pseudo            VARCHAR(150) CHARACTER SET utf8mb4 COLLATE utf8mb4_bin NOT NULL,  -- compte du gestionnaire
  pres_logo             VARCHAR(150) NOT NULL,
  PRIMARY KEY (pres_id),
  UNIQUE KEY cpt_pseudo (cpt_pseudo),
  CONSTRAINT t_presentation_pre_FK FOREIGN KEY (cpt_pseudo) REFERENCES t_compte_cpt (cpt_pseudo)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE t_actualite_act (
  act_id     INT NOT NULL AUTO_INCREMENT,
  act_titre  VARCHAR(80)  NOT NULL,
  act_texte  VARCHAR(300) DEFAULT NULL,
  act_date   DATETIME     NOT NULL,
  act_etat   CHAR(1)      NOT NULL,                  -- L = en ligne, C = cachée
  cpt_pseudo VARCHAR(150) CHARACTER SET utf8mb4 COLLATE utf8mb4_bin NOT NULL,
  PRIMARY KEY (act_id),
  CONSTRAINT t_act_t_cpt_FK FOREIGN KEY (cpt_pseudo) REFERENCES t_compte_cpt (cpt_pseudo)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE t_selection_sel (
  sel_id       INT NOT NULL AUTO_INCREMENT,
  sel_intitule VARCHAR(150) NOT NULL,
  sel_texte    VARCHAR(300) NOT NULL,
  sel_statut   CHAR(1)      NOT NULL,                -- A = active
  sel_date     DATE         NOT NULL,
  cpt_pseudo   VARCHAR(150) CHARACTER SET utf8mb4 COLLATE utf8mb4_bin NOT NULL,
  PRIMARY KEY (sel_id),
  CONSTRAINT t_selection_sel_FK FOREIGN KEY (cpt_pseudo) REFERENCES t_compte_cpt (cpt_pseudo)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE t_element_el (
  el_id         INT NOT NULL AUTO_INCREMENT,
  el_intitule   VARCHAR(80)  NOT NULL,
  el_descriptif VARCHAR(300) DEFAULT NULL,
  el_date       DATE         NOT NULL,
  el_image      VARCHAR(150) DEFAULT NULL,
  el_etat       CHAR(1)      NOT NULL,               -- P = publié
  PRIMARY KEY (el_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE t_association (
  sel_id INT NOT NULL,
  el_id  INT NOT NULL,
  PRIMARY KEY (sel_id, el_id),
  CONSTRAINT t_association_sel_FK FOREIGN KEY (sel_id) REFERENCES t_selection_sel (sel_id),
  CONSTRAINT t_association_el_FK FOREIGN KEY (el_id) REFERENCES t_element_el (el_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE t_lien_lie (
  lie_id     INT NOT NULL AUTO_INCREMENT,
  el_id      INT NOT NULL,
  lie_titre  VARCHAR(80)  NOT NULL,
  lie_url    VARCHAR(300) NOT NULL,
  lie_auteur VARCHAR(80)  NOT NULL,
  lie_date   DATE         NOT NULL,
  PRIMARY KEY (lie_id),
  CONSTRAINT t_lien_lie_FK FOREIGN KEY (el_id) REFERENCES t_element_el (el_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- ------------------------------------------------------------
-- Données de démonstration
-- Mots de passe : gestionnaire -> Gestion2026!   tous les autres comptes -> Diamond2026!
-- ------------------------------------------------------------

INSERT INTO t_compte_cpt (cpt_pseudo, cpt_mot_de_passe) VALUES
('gestionnaire@diamond-gym.test', '$2y$10$qLWRttuHpn64vDf3XIu6POD6z/SsujRRsjiaI4QPWCMjcwmUnzez2'),
('admin@diamond-gym.test',        '$2y$10$SNW4fg5sy5WY8Xm7laP4euussVwlKEYzTO7LITj9mvJx.TK4fRPd.'),
('coach.yann@diamond-gym.test',   '$2y$10$SNW4fg5sy5WY8Xm7laP4euussVwlKEYzTO7LITj9mvJx.TK4fRPd.'),
('coach.ines@diamond-gym.test',   '$2y$10$SNW4fg5sy5WY8Xm7laP4euussVwlKEYzTO7LITj9mvJx.TK4fRPd.'),
('coach.tom@diamond-gym.test',    '$2y$10$SNW4fg5sy5WY8Xm7laP4euussVwlKEYzTO7LITj9mvJx.TK4fRPd.');

-- Le gestionnaire n'a pas de profil : il est désigné par t_presentation_pre.
INSERT INTO t_profil_pfl (pfl_nom, pfl_prenom, pfl_valide, pfl_statut, pfl_date, cpt_pseudo) VALUES
('Martin',  'Léa',  'V', 'A', '2026-02-01', 'admin@diamond-gym.test'),
('Le Bihan','Yann', 'V', 'R', '2026-02-01', 'coach.yann@diamond-gym.test'),
('Moreau',  'Inès', 'V', 'R', '2026-02-01', 'coach.ines@diamond-gym.test'),
('Garnier', 'Tom',  'D', 'R', '2026-04-01', 'coach.tom@diamond-gym.test');

INSERT INTO t_presentation_pre (pres_id, pres_titre, pres_nom, pres_adresse, pres_email, pres_telephone, pres_horaire, pres_texte, pres_code_inscription, cpt_pseudo, pres_logo) VALUES
(1, 'Bienvenue', 'DIAMOND GYM', '15 rue de la Forme, 29200 Brest', 'contact@diamond-gym.test', '0299001123',
 'Lun-Ven 08:00-20:00 / Sam 10:00-18:00',
 'Bienvenue à DIAMOND GYM. Découvrez nos coachs, nos programmes et nos conseils pour progresser et atteindre vos objectifs.',
 'INSCRp2026', 'gestionnaire@diamond-gym.test', 'logo.png');

INSERT INTO t_actualite_act (act_titre, act_texte, act_date, act_etat, cpt_pseudo) VALUES
('Ouverture de la plateforme', 'Bienvenue sur notre showroom en ligne !', '2026-02-01 15:20:43', 'L', 'gestionnaire@diamond-gym.test'),
('Nouveau coach disponible', 'Coach Lisa rejoint l’équipe (HIIT/Cardio).', '2026-02-02 10:00:00', 'L', 'coach.ines@diamond-gym.test'),
('Conseil nutrition', 'Hydratation : pensez à boire avant et après la séance.', '2026-02-03 09:30:00', 'L', 'coach.yann@diamond-gym.test'),
('Promo compléments', '10 % sur la créatine cette semaine (click & collect).', '2026-02-04 12:00:00', 'L', 'coach.yann@diamond-gym.test'),
('Nouveau programme', 'Programme Prise de masse 8 semaines disponible.', '2026-02-05 18:00:00', 'L', 'coach.ines@diamond-gym.test'),
('Nouveau programme à venir', NULL, '2026-02-06 13:12:49', 'C', 'admin@diamond-gym.test');

INSERT INTO t_selection_sel (sel_id, sel_intitule, sel_texte, sel_statut, sel_date, cpt_pseudo) VALUES
(2, 'Compléments', 'Compléments et accessoires disponibles en click & collect.', 'A', '2026-02-01', 'coach.yann@diamond-gym.test'),
(3, 'Programmes', 'Programmes d’entraînement et suivi.', 'A', '2026-02-01', 'coach.ines@diamond-gym.test'),
(6, 'Coachs', 'Découvrez nos coachs (objectif, niveau, disponibilité).', 'A', '2026-02-01', 'coach.yann@diamond-gym.test');

INSERT INTO t_element_el (el_id, el_intitule, el_descriptif, el_date, el_image, el_etat) VALUES
(13, 'Coach Sarah', 'Spécialiste remise en forme et perte de poids.', '2026-02-01', 'sarah.png', 'P'),
(14, 'Coach Sam', 'Prise de masse, force, nutrition.', '2026-02-01', 'sam.png', 'P'),
(15, 'Coach Lisa', 'Cardio, HIIT, préparation physique.', '2026-02-01', 'lisa.png', 'P'),
(16, 'Coach Hadi', 'Mobilité, posture, prévention des blessures.', '2026-02-01', 'Hadi.png', 'P'),
(17, 'Whey Isolate 2kg', 'Protéines haute qualité, récupération.', '2026-02-01', 'whey.png', 'P'),
(18, 'Créatine 300g', 'Améliore la performance en force.', '2026-02-01', 'creatine.png', 'P'),
(19, 'Pre-workout', 'Énergie avant entraînement (dose modérée).', '2026-02-01', 'preworkout.png', 'P'),
(20, 'Shaker 700ml', 'Accessoire pratique pour les mélanges.', '2026-02-01', 'shaker.png', 'P'),
(21, 'Programme Débutant 4 semaines', 'Routine full body, progression douce.', '2026-02-01', 'prog_4w.png', 'P'),
(22, 'Programme Perte de poids 6 semaines', 'Cardio, renforcement et nutrition.', '2026-02-01', 'prog_cut_6w.png', 'P'),
(23, 'Programme Prise de masse 8 semaines', 'Volume et surcharge progressive.', '2026-02-01', 'prog_bulk_8w.png', 'P'),
(24, 'Programme Mobilité 3 semaines', 'Étirements, mobilité des hanches et du dos.', '2026-02-01', 'prog_mob_3w.png', 'P');

INSERT INTO t_association (sel_id, el_id) VALUES
(2, 17), (2, 18), (2, 19), (2, 20),
(3, 21), (3, 22), (3, 23), (3, 24),
(6, 13), (6, 14), (6, 15), (6, 16);

INSERT INTO t_lien_lie (el_id, lie_titre, lie_url, lie_auteur, lie_date) VALUES
(17, 'Fiche produit', 'https://exemple.com/whey-isolate', 'coach.yann@diamond-gym.test', '2026-02-01');

ALTER TABLE t_selection_sel AUTO_INCREMENT = 7;
ALTER TABLE t_element_el AUTO_INCREMENT = 25;
