CREATE TABLE espece (
  id_espece VARCHAR2(50) NOT NULL,
  nom_latin VARCHAR2(50),
  nom_usuel VARCHAR2(50),
  menacee VARCHAR2(10),
  CONSTRAINT pk_esp PRIMARY KEY (id_espece)
);

CREATE TABLE zone (
  id_zone VARCHAR2(50) NOT NULL,
  nom_zone VARCHAR2(50),
  CONSTRAINT pk_zone PRIMARY KEY (id_zone)
);

CREATE TABLE soin (
  id_soin VARCHAR2(50) NOT NULL,
  dose_soin NUMBER,
  CONSTRAINT pk_soin PRIMARY KEY (id_soin)
);

CREATE TABLE visiteur (
  id_visiteur VARCHAR2(50) NOT NULL,
  nom_visit VARCHAR2(50),
  pren_visit VARCHAR2(50),
  CONSTRAINT pk_visit PRIMARY KEY (id_visiteur)
);

CREATE TABLE boutique (
  id_boutique VARCHAR2(50) NOT NULL,
  type_boutique VARCHAR2(50),
  nom_boutique VARCHAR2(50),
  CONSTRAINT pk_bout PRIMARY KEY (id_boutique)
);

CREATE TABLE nourriture (
  id_nourriture VARCHAR2(50) NOT NULL,
  type_nourriture VARCHAR2(50),
  CONSTRAINT pk_nourrit PRIMARY KEY (id_nourriture)
);

CREATE TABLE reparation (
  id_repar VARCHAR2(50) NOT NULL,
  nature_repar VARCHAR2(50),
  CONSTRAINT pk_rep PRIMARY KEY (id_repar)
);

CREATE TABLE prestataire (
  id_prest VARCHAR2(50) NOT NULL,
  nom_prest VARCHAR2(50),
  pren_prest VARCHAR2(50),
  CONSTRAINT pk_prestat PRIMARY KEY (id_prest)
);

CREATE TABLE contribution (
  id_contr VARCHAR2(50) NOT NULL,
  CONSTRAINT pk_contr PRIMARY KEY (id_contr)
);

CREATE TABLE prestation (
  id_prestation VARCHAR2(50) NOT NULL,
  libelle_prestation VARCHAR2(50),
  CONSTRAINT pk_prest PRIMARY KEY (id_prestation)
);

CREATE TABLE personnel (
  id_perso VARCHAR2(50) NOT NULL,
  nom_perso VARCHAR2(50),
  pren_perso VARCHAR2(50),
  mdph_perso VARCHAR2(255),
  dateentre_perso DATE,
  salaire NUMBER,
  type_personnel VARCHAR2(50),
  id_zone VARCHAR2(50),
  CONSTRAINT pk_perso PRIMARY KEY (id_perso),
  CONSTRAINT fk_perso_zone FOREIGN KEY (id_zone) REFERENCES zone(id_zone) ON DELETE CASCADE
);

CREATE TABLE enclos (
  id_enclos VARCHAR2(50) NOT NULL,
  emplacement VARCHAR2(50),
  surface VARCHAR2(50),
  particularite VARCHAR2(50),
  id_zone VARCHAR2(50),
  CONSTRAINT pk_encl PRIMARY KEY (id_enclos),
  CONSTRAINT fk_encl_zone FOREIGN KEY (id_zone) REFERENCES zone(id_zone) ON DELETE CASCADE
);

CREATE TABLE historique (
  id_hist VARCHAR2(50) NOT NULL,
  date_debut DATE,
  date_fin DATE,
  poste_occupe VARCHAR2(50),
  id_perso VARCHAR2(50),
  CONSTRAINT pk_hist PRIMARY KEY (id_hist),
  CONSTRAINT fk_hist_perso FOREIGN KEY (id_perso) REFERENCES personnel(id_perso) ON DELETE CASCADE
);

CREATE TABLE animal (
  id_animal VARCHAR2(50) NOT NULL,
  nom_animal VARCHAR2(50),
  date_naissance DATE,
  poids VARCHAR2(50),
  regime_alimentaire VARCHAR2(50),
  id_espece VARCHAR2(50),
  id_perso VARCHAR2(50),
  id_enclos VARCHAR2(50),
  CONSTRAINT pk_anim PRIMARY KEY (id_animal),
  CONSTRAINT fk_anim_esp FOREIGN KEY (id_espece) REFERENCES espece(id_espece) ON DELETE CASCADE,
  CONSTRAINT fk_anim_perso FOREIGN KEY (id_perso) REFERENCES personnel(id_perso) ON DELETE CASCADE,
  CONSTRAINT fk_anim_encl FOREIGN KEY (id_enclos) REFERENCES enclos(id_enclos) ON DELETE CASCADE
);

CREATE TABLE a_pour_parent (
  id_animal_est_parent_de VARCHAR2(50) NOT NULL,
  id_animal_est_parente_par VARCHAR2(50) NOT NULL,
  CONSTRAINT pk_parent PRIMARY KEY (id_animal_est_parent_de, id_animal_est_parente_par),
  CONSTRAINT fk_parent_anim1 FOREIGN KEY (id_animal_est_parent_de) REFERENCES animal(id_animal) ON DELETE CASCADE,
  CONSTRAINT fk_parent_anim2 FOREIGN KEY (id_animal_est_parente_par) REFERENCES animal(id_animal) ON DELETE CASCADE
);

CREATE TABLE cohabiter (
  id_espece_cohabite_avec VARCHAR2(50) NOT NULL,
  id_espece_est_en_cohabitation_avec VARCHAR2(50) NOT NULL,
  CONSTRAINT pk_cohab PRIMARY KEY (id_espece_cohabite_avec, id_espece_est_en_cohabitation_avec),
  CONSTRAINT fk_cohab_esp1 FOREIGN KEY (id_espece_cohabite_avec) REFERENCES espece(id_espece) ON DELETE CASCADE,
  CONSTRAINT fk_cohab_esp2 FOREIGN KEY (id_espece_est_en_cohabitation_avec) REFERENCES espece(id_espece) ON DELETE CASCADE
);

CREATE TABLE entretenir (
  id_enclos VARCHAR2(50) NOT NULL,
  id_perso VARCHAR2(50) NOT NULL,
  CONSTRAINT pk_entret PRIMARY KEY (id_enclos, id_perso),
  CONSTRAINT fk_entret_encl FOREIGN KEY (id_enclos) REFERENCES enclos(id_enclos) ON DELETE CASCADE,
  CONSTRAINT fk_entret_perso FOREIGN KEY (id_perso) REFERENCES personnel(id_perso) ON DELETE CASCADE
);

CREATE TABLE effectuer (
  id_repar VARCHAR2(50) NOT NULL,
  id_perso VARCHAR2(50) NOT NULL,
  CONSTRAINT pk_eff PRIMARY KEY (id_repar, id_perso),
  CONSTRAINT fk_eff_rep FOREIGN KEY (id_repar) REFERENCES reparation(id_repar) ON DELETE CASCADE,
  CONSTRAINT fk_eff_perso FOREIGN KEY (id_perso) REFERENCES personnel(id_perso) ON DELETE CASCADE
);

CREATE TABLE intervenir (
  id_repar VARCHAR2(50) NOT NULL,
  id_prest VARCHAR2(50) NOT NULL,
  CONSTRAINT pk_interv PRIMARY KEY (id_repar, id_prest),
  CONSTRAINT fk_interv_rep FOREIGN KEY (id_repar) REFERENCES reparation(id_repar) ON DELETE CASCADE,
  CONSTRAINT fk_interv_prestat FOREIGN KEY (id_prest) REFERENCES prestataire(id_prest) ON DELETE CASCADE
);

CREATE TABLE parrainer (
  libelle VARCHAR2(50),
  montant NUMBER,
  niveau VARCHAR2(50),
  id_visiteur VARCHAR2(50) NOT NULL,
  id_animal VARCHAR2(50) NOT NULL,
  id_contr VARCHAR2(50),
  CONSTRAINT pk_parrain PRIMARY KEY (id_visiteur, id_animal),
  CONSTRAINT fk_parrain_visit FOREIGN KEY (id_visiteur) REFERENCES visiteur(id_visiteur) ON DELETE CASCADE,
  CONSTRAINT fk_parrain_anim FOREIGN KEY (id_animal) REFERENCES animal(id_animal) ON DELETE CASCADE,
  CONSTRAINT fk_parrain_contr FOREIGN KEY (id_contr) REFERENCES contribution(id_contr) ON DELETE CASCADE
);

CREATE TABLE donner_acces (
  id_contr VARCHAR2(50) NOT NULL,
  id_prestation VARCHAR2(50) NOT NULL,
  CONSTRAINT pk_donn PRIMARY KEY (id_contr, id_prestation),
  CONSTRAINT fk_donn_contr FOREIGN KEY (id_contr) REFERENCES contribution(id_contr) ON DELETE CASCADE,
  CONSTRAINT fk_donn_prest FOREIGN KEY (id_prestation) REFERENCES prestation(id_prestation) ON DELETE CASCADE
);

CREATE TABLE selectionne (
  id_perso VARCHAR2(50) NOT NULL,
  id_nourriture VARCHAR2(50) NOT NULL,
  CONSTRAINT pk_selec PRIMARY KEY (id_perso, id_nourriture),
  CONSTRAINT fk_selec_perso FOREIGN KEY (id_perso) REFERENCES personnel(id_perso) ON DELETE CASCADE,
  CONSTRAINT fk_selec_nourrit FOREIGN KEY (id_nourriture) REFERENCES nourriture(id_nourriture) ON DELETE CASCADE
);

CREATE TABLE manger (
  id_animal VARCHAR2(50) NOT NULL,
  id_nourriture VARCHAR2(50) NOT NULL,
  date_repas DATE NOT NULL,
  dose_nourriture VARCHAR2(50),
  CONSTRAINT pk_mange PRIMARY KEY (id_animal, id_nourriture, date_repas),
  CONSTRAINT fk_mange_anim FOREIGN KEY (id_animal) REFERENCES animal(id_animal) ON DELETE CASCADE,
  CONSTRAINT fk_mange_nourrit FOREIGN KEY (id_nourriture) REFERENCES nourriture(id_nourriture) ON DELETE CASCADE
);

CREATE TABLE appliquer (
  id_animal VARCHAR2(50) NOT NULL,
  id_soin VARCHAR2(50) NOT NULL,
  id_perso VARCHAR2(50) NOT NULL,
  date_soin DATE NOT NULL,
  CONSTRAINT pk_app PRIMARY KEY (id_animal, id_soin, id_perso, date_soin),
  CONSTRAINT fk_app_anim FOREIGN KEY (id_animal) REFERENCES animal(id_animal) ON DELETE CASCADE,
  CONSTRAINT fk_app_soin FOREIGN KEY (id_soin) REFERENCES soin(id_soin) ON DELETE CASCADE,
  CONSTRAINT fk_app_perso FOREIGN KEY (id_perso) REFERENCES personnel(id_perso) ON DELETE CASCADE
);

CREATE TABLE renseigner (
  id_boutique VARCHAR2(50) NOT NULL,
  id_perso VARCHAR2(50) NOT NULL,
  chiffre_affaire NUMBER(10,2),
  date_jour DATE NOT NULL,
  CONSTRAINT pk_rens PRIMARY KEY (id_boutique, id_perso, date_jour),
  CONSTRAINT fk_rens_bout FOREIGN KEY (id_boutique) REFERENCES boutique(id_boutique) ON DELETE CASCADE,
  CONSTRAINT fk_rens_perso FOREIGN KEY (id_perso) REFERENCES personnel(id_perso) ON DELETE CASCADE
);

CREATE TABLE associer ( 
  id_zone VARCHAR2(50) NOT NULL,
  id_boutique VARCHAR2(50) NOT NULL,
  CONSTRAINT pk_assoc PRIMARY KEY (id_zone, id_boutique),
  CONSTRAINT fk_assoc_zone FOREIGN KEY (id_zone) REFERENCES zone(id_zone) ON DELETE CASCADE,
  CONSTRAINT fk_assoc_bout FOREIGN KEY (id_boutique) REFERENCES boutique(id_boutique) ON DELETE CASCADE
);

CREATE TABLE manage (
  id_perso_est VARCHAR2(50) NOT NULL,
  id_perso_par VARCHAR2(50) NOT NULL,
  CONSTRAINT pk_manager PRIMARY KEY (id_perso_est, id_perso_par),
  CONSTRAINT fk_manager_est FOREIGN KEY (id_perso_est) REFERENCES personnel(id_perso) ON DELETE CASCADE,
  CONSTRAINT fk_manager_par FOREIGN KEY (id_perso_par) REFERENCES personnel(id_perso) ON DELETE CASCADE
);


/* =========================================================
   INSERTIONS COMPLETES - ZOO
   Version finale complete
   - 30 especes
   - 50 animaux
   - plus de repas, soins, visiteurs, parrainages
   - ajout PE16 comptable
   ========================================================= */

/* ===================== ESPECE ===================== */
INSERT INTO espece (id_espece, nom_latin, nom_usuel, menacee) VALUES ('E1','loxodonta','Elephant','oui');
INSERT INTO espece (id_espece, nom_latin, nom_usuel, menacee) VALUES ('E2','equus_quagga','Zebre','non');
INSERT INTO espece (id_espece, nom_latin, nom_usuel, menacee) VALUES ('E3','ailuropoda','Panda','oui');
INSERT INTO espece (id_espece, nom_latin, nom_usuel, menacee) VALUES ('E4','aquila','Aigle','non');
INSERT INTO espece (id_espece, nom_latin, nom_usuel, menacee) VALUES ('E5','panthera_leo','Lion','oui');
INSERT INTO espece (id_espece, nom_latin, nom_usuel, menacee) VALUES ('E6','panthera_tigris','Tigre','oui');
INSERT INTO espece (id_espece, nom_latin, nom_usuel, menacee) VALUES ('E7','giraffa','Girafe','non');
INSERT INTO espece (id_espece, nom_latin, nom_usuel, menacee) VALUES ('E8','macaca','Singe','non');
INSERT INTO espece (id_espece, nom_latin, nom_usuel, menacee) VALUES ('E9','hippopotamus','Hippopotame','oui');
INSERT INTO espece (id_espece, nom_latin, nom_usuel, menacee) VALUES ('E10','crocodylus','Crocodile','oui');
INSERT INTO espece (id_espece, nom_latin, nom_usuel, menacee) VALUES ('E11','ursus_arctos','Ours','non');
INSERT INTO espece (id_espece, nom_latin, nom_usuel, menacee) VALUES ('E12','gorilla_gorilla','Gorille','oui');
INSERT INTO espece (id_espece, nom_latin, nom_usuel, menacee) VALUES ('E13','struthio_camelus','Autruche','non');
INSERT INTO espece (id_espece, nom_latin, nom_usuel, menacee) VALUES ('E14','canis_lupus','Loup','non');
INSERT INTO espece (id_espece, nom_latin, nom_usuel, menacee) VALUES ('E15','vulpes_vulpes','Renard','non');
INSERT INTO espece (id_espece, nom_latin, nom_usuel, menacee) VALUES ('E16','lemur_catta','Lemurien','oui');
INSERT INTO espece (id_espece, nom_latin, nom_usuel, menacee) VALUES ('E17','camelus_dromedarius','Dromadaire','non');
INSERT INTO espece (id_espece, nom_latin, nom_usuel, menacee) VALUES ('E18','phascolarctos_cinereus','Koala','oui');
INSERT INTO espece (id_espece, nom_latin, nom_usuel, menacee) VALUES ('E19','spheniscus_demersus','Pingouin','oui');
INSERT INTO espece (id_espece, nom_latin, nom_usuel, menacee) VALUES ('E20','rhinoceros_unicornis','Rhinoceros','oui');
INSERT INTO espece (id_espece, nom_latin, nom_usuel, menacee) VALUES ('E21','pan_troglodytes','Chimpanze','oui');
INSERT INTO espece (id_espece, nom_latin, nom_usuel, menacee) VALUES ('E22','suricata_suricatta','Suricate','non');
INSERT INTO espece (id_espece, nom_latin, nom_usuel, menacee) VALUES ('E23','pavo_cristatus','Paon','non');
INSERT INTO espece (id_espece, nom_latin, nom_usuel, menacee) VALUES ('E24','tapirus_terrestris','Tapir','oui');
INSERT INTO espece (id_espece, nom_latin, nom_usuel, menacee) VALUES ('E25','capra_ibex','Bouquetin','non');
INSERT INTO espece (id_espece, nom_latin, nom_usuel, menacee) VALUES ('E26','bison_bison','Bison','non');
INSERT INTO espece (id_espece, nom_latin, nom_usuel, menacee) VALUES ('E27','flamingo_roseus','Flamant_rose','non');
INSERT INTO espece (id_espece, nom_latin, nom_usuel, menacee) VALUES ('E28','otaria_flavescens','Otarie','non');
INSERT INTO espece (id_espece, nom_latin, nom_usuel, menacee) VALUES ('E29','python_regius','Python','non');
INSERT INTO espece (id_espece, nom_latin, nom_usuel, menacee) VALUES ('E30','varanus_komodoensis','Dragon_de_Komodo','oui');

/* ===================== ZONE ===================== */
INSERT INTO zone (id_zone, nom_zone) VALUES ('Z1','Savane');
INSERT INTO zone (id_zone, nom_zone) VALUES ('Z2','Montagne');
INSERT INTO zone (id_zone, nom_zone) VALUES ('Z3','Oiseaux');
INSERT INTO zone (id_zone, nom_zone) VALUES ('Z4','Visiteurs');
INSERT INTO zone (id_zone, nom_zone) VALUES ('Z5','Jungle');
INSERT INTO zone (id_zone, nom_zone) VALUES ('Z6','Aquatique');
INSERT INTO zone (id_zone, nom_zone) VALUES ('Z7','Reptiles');
INSERT INTO zone (id_zone, nom_zone) VALUES ('Z8','Plaine');
INSERT INTO zone (id_zone, nom_zone) VALUES ('Z9','Primates');
INSERT INTO zone (id_zone, nom_zone) VALUES ('Z10','Reserve');

/* ===================== SOIN ===================== */
INSERT INTO soin (id_soin, dose_soin) VALUES ('S1',10);
INSERT INTO soin (id_soin, dose_soin) VALUES ('S2',5);
INSERT INTO soin (id_soin, dose_soin) VALUES ('S3',3);
INSERT INTO soin (id_soin, dose_soin) VALUES ('S4',8);
INSERT INTO soin (id_soin, dose_soin) VALUES ('S5',12);
INSERT INTO soin (id_soin, dose_soin) VALUES ('S6',6);
INSERT INTO soin (id_soin, dose_soin) VALUES ('S7',4);
INSERT INTO soin (id_soin, dose_soin) VALUES ('S8',7);
INSERT INTO soin (id_soin, dose_soin) VALUES ('S9',9);
INSERT INTO soin (id_soin, dose_soin) VALUES ('S10',2);

/* ===================== VISITEUR ===================== */
INSERT INTO visiteur (id_visiteur, nom_visit, pren_visit) VALUES ('V1','Martin','Lucas');
INSERT INTO visiteur (id_visiteur, nom_visit, pren_visit) VALUES ('V2','Bernard','Emma');
INSERT INTO visiteur (id_visiteur, nom_visit, pren_visit) VALUES ('V3','Petit','Hugo');
INSERT INTO visiteur (id_visiteur, nom_visit, pren_visit) VALUES ('V4','Roux','Lina');
INSERT INTO visiteur (id_visiteur, nom_visit, pren_visit) VALUES ('V5','Dupuis','Nathan');
INSERT INTO visiteur (id_visiteur, nom_visit, pren_visit) VALUES ('V6','Garin','Chloe');
INSERT INTO visiteur (id_visiteur, nom_visit, pren_visit) VALUES ('V7','Lopez','Enzo');
INSERT INTO visiteur (id_visiteur, nom_visit, pren_visit) VALUES ('V8','Morel','Ines');
INSERT INTO visiteur (id_visiteur, nom_visit, pren_visit) VALUES ('V9','Fabre','Tom');
INSERT INTO visiteur (id_visiteur, nom_visit, pren_visit) VALUES ('V10','Colin','Jade');
INSERT INTO visiteur (id_visiteur, nom_visit, pren_visit) VALUES ('V11','Thomas','Leo');
INSERT INTO visiteur (id_visiteur, nom_visit, pren_visit) VALUES ('V12','Richard','Eva');
INSERT INTO visiteur (id_visiteur, nom_visit, pren_visit) VALUES ('V13','Dubois','Liam');
INSERT INTO visiteur (id_visiteur, nom_visit, pren_visit) VALUES ('V14','Mercier','Rose');
INSERT INTO visiteur (id_visiteur, nom_visit, pren_visit) VALUES ('V15','Blanc','Adam');
INSERT INTO visiteur (id_visiteur, nom_visit, pren_visit) VALUES ('V16','Guerin','Sarah');
INSERT INTO visiteur (id_visiteur, nom_visit, pren_visit) VALUES ('V17','Barbier','Noe');
INSERT INTO visiteur (id_visiteur, nom_visit, pren_visit) VALUES ('V18','Boyer','Mia');
INSERT INTO visiteur (id_visiteur, nom_visit, pren_visit) VALUES ('V19','Renard','Axel');
INSERT INTO visiteur (id_visiteur, nom_visit, pren_visit) VALUES ('V20','Perrin','Lola');

/* ===================== BOUTIQUE ===================== */
INSERT INTO boutique (id_boutique, type_boutique, nom_boutique) VALUES ('B1','souvenir','BoutiqueZoo');
INSERT INTO boutique (id_boutique, type_boutique, nom_boutique) VALUES ('B2','snack','SnackZoo');
INSERT INTO boutique (id_boutique, type_boutique, nom_boutique) VALUES ('B3','photo','PhotoZoo');
INSERT INTO boutique (id_boutique, type_boutique, nom_boutique) VALUES ('B4','restaurant','RestoSavane');
INSERT INTO boutique (id_boutique, type_boutique, nom_boutique) VALUES ('B5','glaces','GlacePark');
INSERT INTO boutique (id_boutique, type_boutique, nom_boutique) VALUES ('B6','librairie','LivreZoo');
INSERT INTO boutique (id_boutique, type_boutique, nom_boutique) VALUES ('B7','jouets','KidsZoo');
INSERT INTO boutique (id_boutique, type_boutique, nom_boutique) VALUES ('B8','boissons','DrinkZoo');
INSERT INTO boutique (id_boutique, type_boutique, nom_boutique) VALUES ('B9','artisanat','ArtZoo');
INSERT INTO boutique (id_boutique, type_boutique, nom_boutique) VALUES ('B10','vetements','ModeZoo');

/* ===================== NOURRITURE ===================== */
INSERT INTO nourriture (id_nourriture, type_nourriture) VALUES ('N1','herbe');
INSERT INTO nourriture (id_nourriture, type_nourriture) VALUES ('N2','foin');
INSERT INTO nourriture (id_nourriture, type_nourriture) VALUES ('N3','bambou');
INSERT INTO nourriture (id_nourriture, type_nourriture) VALUES ('N4','viande');
INSERT INTO nourriture (id_nourriture, type_nourriture) VALUES ('N5','poisson');
INSERT INTO nourriture (id_nourriture, type_nourriture) VALUES ('N6','fruits');
INSERT INTO nourriture (id_nourriture, type_nourriture) VALUES ('N7','feuilles');
INSERT INTO nourriture (id_nourriture, type_nourriture) VALUES ('N8','graines');
INSERT INTO nourriture (id_nourriture, type_nourriture) VALUES ('N9','insectes');
INSERT INTO nourriture (id_nourriture, type_nourriture) VALUES ('N10','legumes');

/* ===================== REPARATION ===================== */
INSERT INTO reparation (id_repar, nature_repar) VALUES ('R1','grillage');
INSERT INTO reparation (id_repar, nature_repar) VALUES ('R2','bassin');
INSERT INTO reparation (id_repar, nature_repar) VALUES ('R3','porte');
INSERT INTO reparation (id_repar, nature_repar) VALUES ('R4','barriere');
INSERT INTO reparation (id_repar, nature_repar) VALUES ('R5','toiture');
INSERT INTO reparation (id_repar, nature_repar) VALUES ('R6','vitre');
INSERT INTO reparation (id_repar, nature_repar) VALUES ('R7','eclairage');
INSERT INTO reparation (id_repar, nature_repar) VALUES ('R8','pompe');
INSERT INTO reparation (id_repar, nature_repar) VALUES ('R9','sol');
INSERT INTO reparation (id_repar, nature_repar) VALUES ('R10','cloture');

/* ===================== PRESTATAIRE ===================== */
INSERT INTO prestataire (id_prest, nom_prest, pren_prest) VALUES ('P1','Durand','Paul');
INSERT INTO prestataire (id_prest, nom_prest, pren_prest) VALUES ('P2','Garcia','Luis');
INSERT INTO prestataire (id_prest, nom_prest, pren_prest) VALUES ('P3','Lopez','Mario');
INSERT INTO prestataire (id_prest, nom_prest, pren_prest) VALUES ('P4','Henry','Sofia');
INSERT INTO prestataire (id_prest, nom_prest, pren_prest) VALUES ('P5','Renaud','Leo');
INSERT INTO prestataire (id_prest, nom_prest, pren_prest) VALUES ('P6','Meyer','Anna');
INSERT INTO prestataire (id_prest, nom_prest, pren_prest) VALUES ('P7','Fontana','Nina');
INSERT INTO prestataire (id_prest, nom_prest, pren_prest) VALUES ('P8','Petit','Louis');
INSERT INTO prestataire (id_prest, nom_prest, pren_prest) VALUES ('P9','Marchal','Eva');
INSERT INTO prestataire (id_prest, nom_prest, pren_prest) VALUES ('P10','Gil','Adam');

/* ===================== CONTRIBUTION ===================== */
INSERT INTO contribution (id_contr) VALUES ('C1');
INSERT INTO contribution (id_contr) VALUES ('C2');
INSERT INTO contribution (id_contr) VALUES ('C3');
INSERT INTO contribution (id_contr) VALUES ('C4');
INSERT INTO contribution (id_contr) VALUES ('C5');
INSERT INTO contribution (id_contr) VALUES ('C6');
INSERT INTO contribution (id_contr) VALUES ('C7');
INSERT INTO contribution (id_contr) VALUES ('C8');
INSERT INTO contribution (id_contr) VALUES ('C9');
INSERT INTO contribution (id_contr) VALUES ('C10');
INSERT INTO contribution (id_contr) VALUES ('C11');
INSERT INTO contribution (id_contr) VALUES ('C12');
INSERT INTO contribution (id_contr) VALUES ('C13');
INSERT INTO contribution (id_contr) VALUES ('C14');
INSERT INTO contribution (id_contr) VALUES ('C15');
INSERT INTO contribution (id_contr) VALUES ('C16');
INSERT INTO contribution (id_contr) VALUES ('C17');
INSERT INTO contribution (id_contr) VALUES ('C18');
INSERT INTO contribution (id_contr) VALUES ('C19');
INSERT INTO contribution (id_contr) VALUES ('C20');

/* ===================== PRESTATION ===================== */
INSERT INTO prestation (id_prestation, libelle_prestation) VALUES ('PR1','photo');
INSERT INTO prestation (id_prestation, libelle_prestation) VALUES ('PR2','fond_ecran');
INSERT INTO prestation (id_prestation, libelle_prestation) VALUES ('PR3','visite');
INSERT INTO prestation (id_prestation, libelle_prestation) VALUES ('PR4','video');
INSERT INTO prestation (id_prestation, libelle_prestation) VALUES ('PR5','poster');
INSERT INTO prestation (id_prestation, libelle_prestation) VALUES ('PR6','badge');
INSERT INTO prestation (id_prestation, libelle_prestation) VALUES ('PR7','magnet');
INSERT INTO prestation (id_prestation, libelle_prestation) VALUES ('PR8','guide');
INSERT INTO prestation (id_prestation, libelle_prestation) VALUES ('PR9','carte_postale');
INSERT INTO prestation (id_prestation, libelle_prestation) VALUES ('PR10','autocollant');

/* ===================== PERSONNEL ===================== */
INSERT INTO personnel (id_perso, nom_perso, pren_perso, mdph_perso, dateentre_perso, salaire, type_personnel, id_zone)
VALUES ('PE1','Leroy','Marc','$2y$12$JUxe0j22bP210NThuhZL/eJE.F1Od/U7yBvPOAvCwwMPpUymJqU7i',TO_DATE('01-01-2020','DD-MM-YYYY'),2000,'soigneur','Z1');

INSERT INTO personnel (id_perso, nom_perso, pren_perso, mdph_perso, dateentre_perso, salaire, type_personnel, id_zone)
VALUES ('PE2','Moreau','Julie','$2y$12$SfqzU91BxRynLjwxYB5llOsZXpOQIw8fNrsP1ljcNhkcQ8dit8HIS',TO_DATE('01-01-2021','DD-MM-YYYY'),2100,'soigneur','Z5');

INSERT INTO personnel (id_perso, nom_perso, pren_perso, mdph_perso, dateentre_perso, salaire, type_personnel, id_zone)
VALUES ('PE3','Robert','Paul','$2y$12$IHdDKLFicNDzbxSaVhsd9uTKoHyiR2IbbMF2KGwoQAJWTtD33rx7q',TO_DATE('01-01-2019','DD-MM-YYYY'),2200,'entretien','Z4');

INSERT INTO personnel (id_perso, nom_perso, pren_perso, mdph_perso, dateentre_perso, salaire, type_personnel, id_zone)
VALUES ('PE4','Simon','Alice','$2y$12$rSBb4nwTUhprrGbXaWrJ7eJ/KL5V1dWQQLkAMRFYQhp/oHMTRWuEW',TO_DATE('15-02-2022','DD-MM-YYYY'),2300,'veterinaire','Z3');

INSERT INTO personnel (id_perso, nom_perso, pren_perso, mdph_perso, dateentre_perso, salaire, type_personnel, id_zone)
VALUES ('PE5','Michel','Louis','$2y$12$sr7RCpqRg8n3RP4VO7pKse98pSGxNwWbiZi7GVvJAIXjaVC/4E/Oq',TO_DATE('10-04-2022','DD-MM-YYYY'),1950,'soigneur','Z1');

INSERT INTO personnel (id_perso, nom_perso, pren_perso, mdph_perso, dateentre_perso, salaire, type_personnel, id_zone)
VALUES ('PE6','Faure','Lea','$2y$12$A.ls7cRVUMb5uile5rxV.ejFypyrBUBV4X48.7PZDCUFfSOB/im3i',TO_DATE('05-06-2021','DD-MM-YYYY'),2050,'entretien','Z6');

INSERT INTO personnel (id_perso, nom_perso, pren_perso, mdph_perso, dateentre_perso, salaire, type_personnel, id_zone)
VALUES ('PE7','Bernier','Hugo','$2y$12$3H202sv6PhbHbqWf1FP/l.ZPWbv5PgOXc1pxufcxsAp0/td.Qv2Au',TO_DATE('12-09-2023','DD-MM-YYYY'),1850,'accueil','Z4');

INSERT INTO personnel (id_perso, nom_perso, pren_perso, mdph_perso, dateentre_perso, salaire, type_personnel, id_zone)
VALUES ('PE8','Lambert','Manon','$2y$12$S2gm60WqSgwNCNX4NYFDEe3e9ZgJNCxwmxLJBg2x0mIDemcIgSMt2',TO_DATE('20-01-2020','DD-MM-YYYY'),2400,'veterinaire','Z7');

INSERT INTO personnel (id_perso, nom_perso, pren_perso, mdph_perso, dateentre_perso, salaire, type_personnel, id_zone)
VALUES ('PE9','Chevalier','Noa','$2y$12$2uAJlrupj67shVcer16cqO2To4Vv3mxOOeVjjVAuzUg/nttbEosr2',TO_DATE('18-03-2021','DD-MM-YYYY'),2000,'soigneur','Z8');

INSERT INTO personnel (id_perso, nom_perso, pren_perso, mdph_perso, dateentre_perso, salaire, type_personnel, id_zone)
VALUES ('PE10','Rossi','Mila','$2y$12$GMPow9poFswL0/UlUB0rjuCSdGB1mKUIVJ/1SOL4vj8LxOfvT34y6',TO_DATE('22-11-2022','DD-MM-YYYY'),2100,'soigneur','Z9');

INSERT INTO personnel VALUES (
'PE11','Dubois','Claire',
'$2y$10$PbN.hBBuYDrd/GNMh6VFVuyS5uquVwar38d9MFhdW9HMkse49EeRW',
TO_DATE('10-02-2020','DD-MM-YYYY'),2800,'responsable_global','Z1'
);

INSERT INTO personnel VALUES (
'PE12','Martin','Sofia',
'$2y$10$Un6uVtsnqYKI82i6FPMJsOn/wxeTtaAdloO.uysAouZUj0l/5fKBa',
TO_DATE('14-03-2021','DD-MM-YYYY'),2500,'technique','Z1'
);

INSERT INTO personnel VALUES (
'PE13','Petit','Nina',
'$2y$10$qlpIX0drTpfo/GHb3TeoiOdOqCTNM5p8qGpp5e6CxgUawUqOJ1MCu',
TO_DATE('20-04-2022','DD-MM-YYYY'),2300,'soigneur','Z2'
);

INSERT INTO personnel VALUES (
'PE14','Garcia','Lucas',
'$2y$10$kMaarJWdAvFN0DlB5GIVruJUEuosq9nqRs5G1OEHDQbgScs0kKhMC',
TO_DATE('07-06-2021','DD-MM-YYYY'),2400,'responsable_boutique','Z4'
);

INSERT INTO personnel VALUES (
'PE15','Bernard','Emma',
'$2y$10$ZgZK3s7MhSpjr0YzZgPzCe9Smd4nIqx9ZrVHXX.S6D6q0fLuxrWKu',
TO_DATE('01-01-2018','DD-MM-YYYY'),3200,'responsable_global','Z1'
);

INSERT INTO personnel VALUES (
'PE16','Morel','Camille',
'$2y$10$B5L1SjC0pnyCeCE7BaavYORO7nbJSTuDXWL7IelDrPmfNfjzmHVoi',
TO_DATE('15-01-2024','DD-MM-YYYY'),2600,'comptable','Z4'
);

/* ===================== ENCLOS ===================== */
INSERT INTO enclos (id_enclos, emplacement, surface, particularite, id_zone) VALUES ('EN1','nord','800','savane_arboree','Z1');
INSERT INTO enclos (id_enclos, emplacement, surface, particularite, id_zone) VALUES ('EN2','est','600','plaine_seche','Z1');
INSERT INTO enclos (id_enclos, emplacement, surface, particularite, id_zone) VALUES ('EN3','sud','350','bambouseraie','Z5');
INSERT INTO enclos (id_enclos, emplacement, surface, particularite, id_zone) VALUES ('EN4','ouest','200','voliere','Z3');
INSERT INTO enclos (id_enclos, emplacement, surface, particularite, id_zone) VALUES ('EN5','centre','500','rochers','Z1');
INSERT INTO enclos (id_enclos, emplacement, surface, particularite, id_zone) VALUES ('EN6','nord_est','450','cascade','Z5');
INSERT INTO enclos (id_enclos, emplacement, surface, particularite, id_zone) VALUES ('EN7','sud_est','700','grande_plaine','Z8');
INSERT INTO enclos (id_enclos, emplacement, surface, particularite, id_zone) VALUES ('EN8','ouest_bas','750','point_eau','Z6');
INSERT INTO enclos (id_enclos, emplacement, surface, particularite, id_zone) VALUES ('EN9','sud_ouest','300','bassin_chaud','Z7');
INSERT INTO enclos (id_enclos, emplacement, surface, particularite, id_zone) VALUES ('EN10','centre_est','280','lianes','Z9');

/* ===================== HISTORIQUE ===================== */
INSERT INTO historique (id_hist, date_debut, date_fin, poste_occupe, id_perso) VALUES ('H1',TO_DATE('01-01-2019','DD-MM-YYYY'),TO_DATE('31-12-2019','DD-MM-YYYY'),'assistant','PE1');
INSERT INTO historique (id_hist, date_debut, date_fin, poste_occupe, id_perso) VALUES ('H2',TO_DATE('01-01-2020','DD-MM-YYYY'),NULL,'soigneur','PE1');
INSERT INTO historique (id_hist, date_debut, date_fin, poste_occupe, id_perso) VALUES ('H3',TO_DATE('01-01-2021','DD-MM-YYYY'),NULL,'soigneur','PE2');
INSERT INTO historique (id_hist, date_debut, date_fin, poste_occupe, id_perso) VALUES ('H4',TO_DATE('01-01-2019','DD-MM-YYYY'),NULL,'entretien','PE3');
INSERT INTO historique (id_hist, date_debut, date_fin, poste_occupe, id_perso) VALUES ('H5',TO_DATE('15-02-2022','DD-MM-YYYY'),NULL,'veterinaire','PE4');
INSERT INTO historique (id_hist, date_debut, date_fin, poste_occupe, id_perso) VALUES ('H6',TO_DATE('10-04-2022','DD-MM-YYYY'),NULL,'soigneur','PE5');
INSERT INTO historique (id_hist, date_debut, date_fin, poste_occupe, id_perso) VALUES ('H7',TO_DATE('05-06-2021','DD-MM-YYYY'),NULL,'entretien','PE6');
INSERT INTO historique (id_hist, date_debut, date_fin, poste_occupe, id_perso) VALUES ('H8',TO_DATE('12-09-2023','DD-MM-YYYY'),NULL,'accueil','PE7');
INSERT INTO historique (id_hist, date_debut, date_fin, poste_occupe, id_perso) VALUES ('H9',TO_DATE('20-01-2020','DD-MM-YYYY'),NULL,'veterinaire','PE8');
INSERT INTO historique (id_hist, date_debut, date_fin, poste_occupe, id_perso) VALUES ('H10',TO_DATE('18-03-2021','DD-MM-YYYY'),NULL,'soigneur','PE9');
INSERT INTO historique (id_hist, date_debut, date_fin, poste_occupe, id_perso) VALUES ('H11',TO_DATE('01-01-2018','DD-MM-YYYY'),TO_DATE('31-12-2018','DD-MM-YYYY'),'stagiaire','PE2');
INSERT INTO historique (id_hist, date_debut, date_fin, poste_occupe, id_perso) VALUES ('H12',TO_DATE('01-06-2020','DD-MM-YYYY'),TO_DATE('31-12-2020','DD-MM-YYYY'),'assistant_entretien','PE6');
INSERT INTO historique (id_hist, date_debut, date_fin, poste_occupe, id_perso) VALUES ('H13',TO_DATE('01-01-2022','DD-MM-YYYY'),TO_DATE('31-08-2023','DD-MM-YYYY'),'agent_accueil','PE7');
INSERT INTO historique (id_hist, date_debut, date_fin, poste_occupe, id_perso) VALUES ('H14',TO_DATE('01-03-2019','DD-MM-YYYY'),TO_DATE('31-12-2019','DD-MM-YYYY'),'assistant_veterinaire','PE8');
INSERT INTO historique (id_hist, date_debut, date_fin, poste_occupe, id_perso) VALUES ('H15',TO_DATE('01-01-2020','DD-MM-YYYY'),TO_DATE('28-02-2021','DD-MM-YYYY'),'aide_soigneur','PE9');
INSERT INTO historique (id_hist, date_debut, date_fin, poste_occupe, id_perso) VALUES ('H16',TO_DATE('15-01-2024','DD-MM-YYYY'),NULL,'comptable','PE16');

/* ===================== ANIMAL ===================== */
INSERT INTO animal (id_animal, nom_animal, date_naissance, poids, regime_alimentaire, id_espece, id_perso, id_enclos) VALUES ('A1','Dumbo',TO_DATE('01-01-2015','DD-MM-YYYY'),'5000kg','herbivore','E1','PE1','EN1');
INSERT INTO animal (id_animal, nom_animal, date_naissance, poids, regime_alimentaire, id_espece, id_perso, id_enclos) VALUES ('A2','Raya',TO_DATE('12-03-2018','DD-MM-YYYY'),'320kg','herbivore','E2','PE1','EN2');
INSERT INTO animal (id_animal, nom_animal, date_naissance, poids, regime_alimentaire, id_espece, id_perso, id_enclos) VALUES ('A3','Bao',TO_DATE('01-07-2017','DD-MM-YYYY'),'120kg','herbivore','E3','PE2','EN3');
INSERT INTO animal (id_animal, nom_animal, date_naissance, poids, regime_alimentaire, id_espece, id_perso, id_enclos) VALUES ('A4','Aurore',TO_DATE('10-05-2019','DD-MM-YYYY'),'6kg','carnivore','E4','PE4','EN4');
INSERT INTO animal (id_animal, nom_animal, date_naissance, poids, regime_alimentaire, id_espece, id_perso, id_enclos) VALUES ('A5','Simba',TO_DATE('20-08-2016','DD-MM-YYYY'),'190kg','carnivore','E5','PE5','EN5');
INSERT INTO animal (id_animal, nom_animal, date_naissance, poids, regime_alimentaire, id_espece, id_perso, id_enclos) VALUES ('A6','Khan',TO_DATE('14-11-2016','DD-MM-YYYY'),'220kg','carnivore','E6','PE2','EN6');
INSERT INTO animal (id_animal, nom_animal, date_naissance, poids, regime_alimentaire, id_espece, id_perso, id_enclos) VALUES ('A7','LongCou',TO_DATE('09-09-2018','DD-MM-YYYY'),'800kg','herbivore','E7','PE9','EN7');
INSERT INTO animal (id_animal, nom_animal, date_naissance, poids, regime_alimentaire, id_espece, id_perso, id_enclos) VALUES ('A8','Boubou',TO_DATE('03-04-2014','DD-MM-YYYY'),'1500kg','herbivore','E9','PE9','EN8');
INSERT INTO animal (id_animal, nom_animal, date_naissance, poids, regime_alimentaire, id_espece, id_perso, id_enclos) VALUES ('A9','Croc',TO_DATE('11-02-2013','DD-MM-YYYY'),'500kg','carnivore','E10','PE8','EN9');
INSERT INTO animal (id_animal, nom_animal, date_naissance, poids, regime_alimentaire, id_espece, id_perso, id_enclos) VALUES ('A10','Kiki',TO_DATE('30-06-2020','DD-MM-YYYY'),'35kg','omnivore','E8','PE10','EN10');
INSERT INTO animal (id_animal, nom_animal, date_naissance, poids, regime_alimentaire, id_espece, id_perso, id_enclos) VALUES ('A11','Nala',TO_DATE('15-04-2019','DD-MM-YYYY'),'170kg','carnivore','E5','PE5','EN5');
INSERT INTO animal (id_animal, nom_animal, date_naissance, poids, regime_alimentaire, id_espece, id_perso, id_enclos) VALUES ('A12','Tango',TO_DATE('22-06-2017','DD-MM-YYYY'),'210kg','carnivore','E6','PE2','EN6');
INSERT INTO animal (id_animal, nom_animal, date_naissance, poids, regime_alimentaire, id_espece, id_perso, id_enclos) VALUES ('A13','Mimi',TO_DATE('03-09-2021','DD-MM-YYYY'),'28kg','omnivore','E8','PE10','EN10');
INSERT INTO animal (id_animal, nom_animal, date_naissance, poids, regime_alimentaire, id_espece, id_perso, id_enclos) VALUES ('A14','Sultan',TO_DATE('11-01-2014','DD-MM-YYYY'),'480kg','carnivore','E10','PE8','EN9');
INSERT INTO animal (id_animal, nom_animal, date_naissance, poids, regime_alimentaire, id_espece, id_perso, id_enclos) VALUES ('A15','Luna',TO_DATE('08-08-2020','DD-MM-YYYY'),'110kg','herbivore','E3','PE2','EN3');
INSERT INTO animal (id_animal, nom_animal, date_naissance, poids, regime_alimentaire, id_espece, id_perso, id_enclos) VALUES ('A16','Flash',TO_DATE('17-05-2018','DD-MM-YYYY'),'340kg','herbivore','E2','PE1','EN2');
INSERT INTO animal (id_animal, nom_animal, date_naissance, poids, regime_alimentaire, id_espece, id_perso, id_enclos) VALUES ('A17','Kara',TO_DATE('29-03-2016','DD-MM-YYYY'),'5100kg','herbivore','E1','PE1','EN1');
INSERT INTO animal (id_animal, nom_animal, date_naissance, poids, regime_alimentaire, id_espece, id_perso, id_enclos) VALUES ('A18','Azul',TO_DATE('12-12-2019','DD-MM-YYYY'),'7kg','carnivore','E4','PE4','EN4');
INSERT INTO animal (id_animal, nom_animal, date_naissance, poids, regime_alimentaire, id_espece, id_perso, id_enclos) VALUES ('A19','Mango',TO_DATE('25-07-2022','DD-MM-YYYY'),'32kg','omnivore','E8','PE10','EN10');
INSERT INTO animal (id_animal, nom_animal, date_naissance, poids, regime_alimentaire, id_espece, id_perso, id_enclos) VALUES ('A20','Rex',TO_DATE('14-10-2015','DD-MM-YYYY'),'230kg','carnivore','E6','PE2','EN6');
INSERT INTO animal (id_animal, nom_animal, date_naissance, poids, regime_alimentaire, id_espece, id_perso, id_enclos) VALUES ('A21','Perle',TO_DATE('01-02-2018','DD-MM-YYYY'),'185kg','carnivore','E5','PE5','EN5');
INSERT INTO animal (id_animal, nom_animal, date_naissance, poids, regime_alimentaire, id_espece, id_perso, id_enclos) VALUES ('A22','Biscotte',TO_DATE('19-11-2021','DD-MM-YYYY'),'36kg','omnivore','E8','PE10','EN10');
INSERT INTO animal (id_animal, nom_animal, date_naissance, poids, regime_alimentaire, id_espece, id_perso, id_enclos) VALUES ('A23','Iris',TO_DATE('09-03-2017','DD-MM-YYYY'),'130kg','herbivore','E3','PE2','EN3');
INSERT INTO animal (id_animal, nom_animal, date_naissance, poids, regime_alimentaire, id_espece, id_perso, id_enclos) VALUES ('A24','Titan',TO_DATE('27-01-2013','DD-MM-YYYY'),'520kg','carnivore','E10','PE8','EN9');
INSERT INTO animal (id_animal, nom_animal, date_naissance, poids, regime_alimentaire, id_espece, id_perso, id_enclos) VALUES ('A25','Zara',TO_DATE('30-04-2019','DD-MM-YYYY'),'780kg','herbivore','E7','PE9','EN7');
INSERT INTO animal (id_animal, nom_animal, date_naissance, poids, regime_alimentaire, id_espece, id_perso, id_enclos) VALUES ('A26','Baloo',TO_DATE('18-06-2016','DD-MM-YYYY'),'1450kg','herbivore','E9','PE9','EN8');
INSERT INTO animal (id_animal, nom_animal, date_naissance, poids, regime_alimentaire, id_espece, id_perso, id_enclos) VALUES ('A27','Nova',TO_DATE('07-07-2020','DD-MM-YYYY'),'305kg','herbivore','E2','PE1','EN2');
INSERT INTO animal (id_animal, nom_animal, date_naissance, poids, regime_alimentaire, id_espece, id_perso, id_enclos) VALUES ('A28','Coco',TO_DATE('23-05-2022','DD-MM-YYYY'),'34kg','omnivore','E8','PE10','EN10');
INSERT INTO animal (id_animal, nom_animal, date_naissance, poids, regime_alimentaire, id_espece, id_perso, id_enclos) VALUES ('A29','Goliath',TO_DATE('16-08-2014','DD-MM-YYYY'),'4950kg','herbivore','E1','PE1','EN1');
INSERT INTO animal (id_animal, nom_animal, date_naissance, poids, regime_alimentaire, id_espece, id_perso, id_enclos) VALUES ('A30','Yuki',TO_DATE('02-02-2021','DD-MM-YYYY'),'118kg','herbivore','E3','PE2','EN3');

INSERT INTO animal (id_animal, nom_animal, date_naissance, poids, regime_alimentaire, id_espece, id_perso, id_enclos) VALUES ('A31','Bruno',TO_DATE('14-03-2015','DD-MM-YYYY'),'320kg','omnivore','E11','PE3','EN5');
INSERT INTO animal (id_animal, nom_animal, date_naissance, poids, regime_alimentaire, id_espece, id_perso, id_enclos) VALUES ('A32','Koko',TO_DATE('09-10-2018','DD-MM-YYYY'),'160kg','omnivore','E12','PE10','EN10');
INSERT INTO animal (id_animal, nom_animal, date_naissance, poids, regime_alimentaire, id_espece, id_perso, id_enclos) VALUES ('A33','Plume',TO_DATE('05-06-2020','DD-MM-YYYY'),'90kg','omnivore','E13','PE4','EN4');
INSERT INTO animal (id_animal, nom_animal, date_naissance, poids, regime_alimentaire, id_espece, id_perso, id_enclos) VALUES ('A34','Ghost',TO_DATE('21-01-2017','DD-MM-YYYY'),'55kg','carnivore','E14','PE3','EN7');
INSERT INTO animal (id_animal, nom_animal, date_naissance, poids, regime_alimentaire, id_espece, id_perso, id_enclos) VALUES ('A35','Foxy',TO_DATE('12-09-2021','DD-MM-YYYY'),'14kg','omnivore','E15','PE3','EN7');
INSERT INTO animal (id_animal, nom_animal, date_naissance, poids, regime_alimentaire, id_espece, id_perso, id_enclos) VALUES ('A36','Mada',TO_DATE('03-02-2019','DD-MM-YYYY'),'6kg','omnivore','E16','PE10','EN10');
INSERT INTO animal (id_animal, nom_animal, date_naissance, poids, regime_alimentaire, id_espece, id_perso, id_enclos) VALUES ('A37','Sirocco',TO_DATE('18-04-2016','DD-MM-YYYY'),'540kg','herbivore','E17','PE1','EN2');
INSERT INTO animal (id_animal, nom_animal, date_naissance, poids, regime_alimentaire, id_espece, id_perso, id_enclos) VALUES ('A38','Euca',TO_DATE('08-07-2020','DD-MM-YYYY'),'12kg','herbivore','E18','PE2','EN3');
INSERT INTO animal (id_animal, nom_animal, date_naissance, poids, regime_alimentaire, id_espece, id_perso, id_enclos) VALUES ('A39','Pingo',TO_DATE('25-12-2018','DD-MM-YYYY'),'18kg','carnivore','E19','PE8','EN8');
INSERT INTO animal (id_animal, nom_animal, date_naissance, poids, regime_alimentaire, id_espece, id_perso, id_enclos) VALUES ('A40','Corne',TO_DATE('30-05-2014','DD-MM-YYYY'),'2200kg','herbivore','E20','PE1','EN1');
INSERT INTO animal (id_animal, nom_animal, date_naissance, poids, regime_alimentaire, id_espece, id_perso, id_enclos) VALUES ('A41','Chipo',TO_DATE('11-11-2019','DD-MM-YYYY'),'48kg','omnivore','E21','PE10','EN10');
INSERT INTO animal (id_animal, nom_animal, date_naissance, poids, regime_alimentaire, id_espece, id_perso, id_enclos) VALUES ('A42','Suri',TO_DATE('07-08-2022','DD-MM-YYYY'),'1kg','omnivore','E22','PE10','EN10');
INSERT INTO animal (id_animal, nom_animal, date_naissance, poids, regime_alimentaire, id_espece, id_perso, id_enclos) VALUES ('A43','Royal',TO_DATE('19-03-2017','DD-MM-YYYY'),'5kg','omnivore','E23','PE4','EN4');
INSERT INTO animal (id_animal, nom_animal, date_naissance, poids, regime_alimentaire, id_espece, id_perso, id_enclos) VALUES ('A44','Topo',TO_DATE('26-06-2018','DD-MM-YYYY'),'250kg','herbivore','E24','PE2','EN6');
INSERT INTO animal (id_animal, nom_animal, date_naissance, poids, regime_alimentaire, id_espece, id_perso, id_enclos) VALUES ('A45','Alpin',TO_DATE('13-01-2016','DD-MM-YYYY'),'95kg','herbivore','E25','PE9','EN7');
INSERT INTO animal (id_animal, nom_animal, date_naissance, poids, regime_alimentaire, id_espece, id_perso, id_enclos) VALUES ('A46','Buff',TO_DATE('15-02-2015','DD-MM-YYYY'),'900kg','herbivore','E26','PE9','EN7');
INSERT INTO animal (id_animal, nom_animal, date_naissance, poids, regime_alimentaire, id_espece, id_perso, id_enclos) VALUES ('A47','Rose',TO_DATE('29-09-2020','DD-MM-YYYY'),'4kg','omnivore','E27','PE4','EN4');
INSERT INTO animal (id_animal, nom_animal, date_naissance, poids, regime_alimentaire, id_espece, id_perso, id_enclos) VALUES ('A48','Marin',TO_DATE('17-12-2017','DD-MM-YYYY'),'140kg','carnivore','E28','PE8','EN8');
INSERT INTO animal (id_animal, nom_animal, date_naissance, poids, regime_alimentaire, id_espece, id_perso, id_enclos) VALUES ('A49','Sly',TO_DATE('09-04-2021','DD-MM-YYYY'),'3kg','carnivore','E29','PE8','EN9');
INSERT INTO animal (id_animal, nom_animal, date_naissance, poids, regime_alimentaire, id_espece, id_perso, id_enclos) VALUES ('A50','Kodo',TO_DATE('22-10-2016','DD-MM-YYYY'),'70kg','carnivore','E30','PE8','EN9');

/* ===================== A_POUR_PARENT ===================== */
INSERT INTO a_pour_parent (id_animal_est_parent_de, id_animal_est_parente_par) VALUES ('A1','A8');
INSERT INTO a_pour_parent (id_animal_est_parent_de, id_animal_est_parente_par) VALUES ('A2','A7');
INSERT INTO a_pour_parent (id_animal_est_parent_de, id_animal_est_parente_par) VALUES ('A3','A10');
INSERT INTO a_pour_parent (id_animal_est_parent_de, id_animal_est_parente_par) VALUES ('A5','A6');
INSERT INTO a_pour_parent (id_animal_est_parent_de, id_animal_est_parente_par) VALUES ('A7','A2');
INSERT INTO a_pour_parent (id_animal_est_parent_de, id_animal_est_parente_par) VALUES ('A8','A1');
INSERT INTO a_pour_parent (id_animal_est_parent_de, id_animal_est_parente_par) VALUES ('A9','A6');
INSERT INTO a_pour_parent (id_animal_est_parent_de, id_animal_est_parente_par) VALUES ('A10','A3');
INSERT INTO a_pour_parent (id_animal_est_parent_de, id_animal_est_parente_par) VALUES ('A5','A10');
INSERT INTO a_pour_parent (id_animal_est_parent_de, id_animal_est_parente_par) VALUES ('A3','A6');
INSERT INTO a_pour_parent (id_animal_est_parent_de, id_animal_est_parente_par) VALUES ('A11','A5');
INSERT INTO a_pour_parent (id_animal_est_parent_de, id_animal_est_parente_par) VALUES ('A12','A6');
INSERT INTO a_pour_parent (id_animal_est_parent_de, id_animal_est_parente_par) VALUES ('A13','A10');
INSERT INTO a_pour_parent (id_animal_est_parent_de, id_animal_est_parente_par) VALUES ('A15','A3');
INSERT INTO a_pour_parent (id_animal_est_parent_de, id_animal_est_parente_par) VALUES ('A16','A2');
INSERT INTO a_pour_parent (id_animal_est_parent_de, id_animal_est_parente_par) VALUES ('A17','A1');
INSERT INTO a_pour_parent (id_animal_est_parent_de, id_animal_est_parente_par) VALUES ('A18','A4');
INSERT INTO a_pour_parent (id_animal_est_parent_de, id_animal_est_parente_par) VALUES ('A20','A6');
INSERT INTO a_pour_parent (id_animal_est_parent_de, id_animal_est_parente_par) VALUES ('A21','A5');
INSERT INTO a_pour_parent (id_animal_est_parent_de, id_animal_est_parente_par) VALUES ('A23','A3');

/* ===================== COHABITER ===================== */
INSERT INTO cohabiter (id_espece_cohabite_avec, id_espece_est_en_cohabitation_avec) VALUES ('E1','E2');
INSERT INTO cohabiter (id_espece_cohabite_avec, id_espece_est_en_cohabitation_avec) VALUES ('E2','E1');
INSERT INTO cohabiter (id_espece_cohabite_avec, id_espece_est_en_cohabitation_avec) VALUES ('E1','E7');
INSERT INTO cohabiter (id_espece_cohabite_avec, id_espece_est_en_cohabitation_avec) VALUES ('E7','E1');
INSERT INTO cohabiter (id_espece_cohabite_avec, id_espece_est_en_cohabitation_avec) VALUES ('E2','E7');
INSERT INTO cohabiter (id_espece_cohabite_avec, id_espece_est_en_cohabitation_avec) VALUES ('E7','E2');
INSERT INTO cohabiter (id_espece_cohabite_avec, id_espece_est_en_cohabitation_avec) VALUES ('E8','E7');
INSERT INTO cohabiter (id_espece_cohabite_avec, id_espece_est_en_cohabitation_avec) VALUES ('E7','E8');
INSERT INTO cohabiter (id_espece_cohabite_avec, id_espece_est_en_cohabitation_avec) VALUES ('E9','E10');
INSERT INTO cohabiter (id_espece_cohabite_avec, id_espece_est_en_cohabitation_avec) VALUES ('E10','E9');

/* ===================== ENTRETENIR ===================== */
INSERT INTO entretenir (id_enclos, id_perso) VALUES ('EN1','PE3');
INSERT INTO entretenir (id_enclos, id_perso) VALUES ('EN2','PE3');
INSERT INTO entretenir (id_enclos, id_perso) VALUES ('EN3','PE6');
INSERT INTO entretenir (id_enclos, id_perso) VALUES ('EN4','PE6');
INSERT INTO entretenir (id_enclos, id_perso) VALUES ('EN5','PE3');
INSERT INTO entretenir (id_enclos, id_perso) VALUES ('EN6','PE6');
INSERT INTO entretenir (id_enclos, id_perso) VALUES ('EN7','PE3');
INSERT INTO entretenir (id_enclos, id_perso) VALUES ('EN8','PE6');
INSERT INTO entretenir (id_enclos, id_perso) VALUES ('EN9','PE3');
INSERT INTO entretenir (id_enclos, id_perso) VALUES ('EN10','PE6');

/* ===================== EFFECTUER ===================== */
INSERT INTO effectuer (id_repar, id_perso) VALUES ('R1','PE3');
INSERT INTO effectuer (id_repar, id_perso) VALUES ('R2','PE3');
INSERT INTO effectuer (id_repar, id_perso) VALUES ('R3','PE6');
INSERT INTO effectuer (id_repar, id_perso) VALUES ('R4','PE6');
INSERT INTO effectuer (id_repar, id_perso) VALUES ('R5','PE3');
INSERT INTO effectuer (id_repar, id_perso) VALUES ('R6','PE6');
INSERT INTO effectuer (id_repar, id_perso) VALUES ('R7','PE3');
INSERT INTO effectuer (id_repar, id_perso) VALUES ('R8','PE6');
INSERT INTO effectuer (id_repar, id_perso) VALUES ('R9','PE3');
INSERT INTO effectuer (id_repar, id_perso) VALUES ('R10','PE6');

/* ===================== INTERVENIR ===================== */
INSERT INTO intervenir (id_repar, id_prest) VALUES ('R1','P1');
INSERT INTO intervenir (id_repar, id_prest) VALUES ('R2','P2');
INSERT INTO intervenir (id_repar, id_prest) VALUES ('R3','P3');
INSERT INTO intervenir (id_repar, id_prest) VALUES ('R4','P4');
INSERT INTO intervenir (id_repar, id_prest) VALUES ('R5','P5');
INSERT INTO intervenir (id_repar, id_prest) VALUES ('R6','P6');
INSERT INTO intervenir (id_repar, id_prest) VALUES ('R7','P7');
INSERT INTO intervenir (id_repar, id_prest) VALUES ('R8','P8');
INSERT INTO intervenir (id_repar, id_prest) VALUES ('R9','P9');
INSERT INTO intervenir (id_repar, id_prest) VALUES ('R10','P10');

/* ===================== PARRAINER ===================== */
INSERT INTO parrainer (libelle, montant, niveau, id_visiteur, id_animal, id_contr) VALUES ('Parrainage Argent',70,'argent','V1','A1','C1');
INSERT INTO parrainer (libelle, montant, niveau, id_visiteur, id_animal, id_contr) VALUES ('Parrainage Bronze',30,'bronze','V2','A2','C2');
INSERT INTO parrainer (libelle, montant, niveau, id_visiteur, id_animal, id_contr) VALUES ('Parrainage Or',100,'or','V3','A3','C3');
INSERT INTO parrainer (libelle, montant, niveau, id_visiteur, id_animal, id_contr) VALUES ('Parrainage Argent',70,'argent','V4','A4','C4');
INSERT INTO parrainer (libelle, montant, niveau, id_visiteur, id_animal, id_contr) VALUES ('Parrainage Bronze',30,'bronze','V5','A5','C5');
INSERT INTO parrainer (libelle, montant, niveau, id_visiteur, id_animal, id_contr) VALUES ('Parrainage Or',100,'or','V6','A6','C6');
INSERT INTO parrainer (libelle, montant, niveau, id_visiteur, id_animal, id_contr) VALUES ('Parrainage Argent',70,'argent','V7','A7','C7');
INSERT INTO parrainer (libelle, montant, niveau, id_visiteur, id_animal, id_contr) VALUES ('Parrainage Bronze',30,'bronze','V8','A8','C8');
INSERT INTO parrainer (libelle, montant, niveau, id_visiteur, id_animal, id_contr) VALUES ('Parrainage Or',100,'or','V9','A9','C9');
INSERT INTO parrainer (libelle, montant, niveau, id_visiteur, id_animal, id_contr) VALUES ('Parrainage Argent',70,'argent','V10','A10','C10');
INSERT INTO parrainer (libelle, montant, niveau, id_visiteur, id_animal, id_contr) VALUES ('Parrainage Or',100,'or','V11','A11','C11');
INSERT INTO parrainer (libelle, montant, niveau, id_visiteur, id_animal, id_contr) VALUES ('Parrainage Argent',70,'argent','V12','A12','C12');
INSERT INTO parrainer (libelle, montant, niveau, id_visiteur, id_animal, id_contr) VALUES ('Parrainage Bronze',30,'bronze','V13','A13','C13');
INSERT INTO parrainer (libelle, montant, niveau, id_visiteur, id_animal, id_contr) VALUES ('Parrainage Or',100,'or','V14','A14','C14');
INSERT INTO parrainer (libelle, montant, niveau, id_visiteur, id_animal, id_contr) VALUES ('Parrainage Argent',70,'argent','V15','A15','C15');
INSERT INTO parrainer (libelle, montant, niveau, id_visiteur, id_animal, id_contr) VALUES ('Parrainage Bronze',30,'bronze','V16','A16','C16');
INSERT INTO parrainer (libelle, montant, niveau, id_visiteur, id_animal, id_contr) VALUES ('Parrainage Or',100,'or','V17','A17','C17');
INSERT INTO parrainer (libelle, montant, niveau, id_visiteur, id_animal, id_contr) VALUES ('Parrainage Argent',70,'argent','V18','A18','C18');
INSERT INTO parrainer (libelle, montant, niveau, id_visiteur, id_animal, id_contr) VALUES ('Parrainage Bronze',30,'bronze','V19','A19','C19');
INSERT INTO parrainer (libelle, montant, niveau, id_visiteur, id_animal, id_contr) VALUES ('Parrainage Or',100,'or','V20','A20','C20');

/* ===================== DONNER_ACCES ===================== */
INSERT INTO donner_acces (id_contr, id_prestation) VALUES ('C1','PR1');
INSERT INTO donner_acces (id_contr, id_prestation) VALUES ('C2','PR2');
INSERT INTO donner_acces (id_contr, id_prestation) VALUES ('C3','PR3');
INSERT INTO donner_acces (id_contr, id_prestation) VALUES ('C4','PR4');
INSERT INTO donner_acces (id_contr, id_prestation) VALUES ('C5','PR5');
INSERT INTO donner_acces (id_contr, id_prestation) VALUES ('C6','PR6');
INSERT INTO donner_acces (id_contr, id_prestation) VALUES ('C7','PR7');
INSERT INTO donner_acces (id_contr, id_prestation) VALUES ('C8','PR8');
INSERT INTO donner_acces (id_contr, id_prestation) VALUES ('C9','PR9');
INSERT INTO donner_acces (id_contr, id_prestation) VALUES ('C10','PR10');
INSERT INTO donner_acces (id_contr, id_prestation) VALUES ('C11','PR1');
INSERT INTO donner_acces (id_contr, id_prestation) VALUES ('C12','PR2');
INSERT INTO donner_acces (id_contr, id_prestation) VALUES ('C13','PR3');
INSERT INTO donner_acces (id_contr, id_prestation) VALUES ('C14','PR4');
INSERT INTO donner_acces (id_contr, id_prestation) VALUES ('C15','PR5');
INSERT INTO donner_acces (id_contr, id_prestation) VALUES ('C16','PR6');
INSERT INTO donner_acces (id_contr, id_prestation) VALUES ('C17','PR7');
INSERT INTO donner_acces (id_contr, id_prestation) VALUES ('C18','PR8');
INSERT INTO donner_acces (id_contr, id_prestation) VALUES ('C19','PR9');
INSERT INTO donner_acces (id_contr, id_prestation) VALUES ('C20','PR10');

/* ===================== SELECTIONNE ===================== */
INSERT INTO selectionne (id_perso, id_nourriture) VALUES ('PE1','N1');
INSERT INTO selectionne (id_perso, id_nourriture) VALUES ('PE2','N3');
INSERT INTO selectionne (id_perso, id_nourriture) VALUES ('PE3','N10');
INSERT INTO selectionne (id_perso, id_nourriture) VALUES ('PE4','N5');
INSERT INTO selectionne (id_perso, id_nourriture) VALUES ('PE5','N4');
INSERT INTO selectionne (id_perso, id_nourriture) VALUES ('PE6','N2');
INSERT INTO selectionne (id_perso, id_nourriture) VALUES ('PE7','N6');
INSERT INTO selectionne (id_perso, id_nourriture) VALUES ('PE8','N9');
INSERT INTO selectionne (id_perso, id_nourriture) VALUES ('PE9','N7');
INSERT INTO selectionne (id_perso, id_nourriture) VALUES ('PE10','N8');

/* ===================== MANGER ===================== */
INSERT INTO manger (id_animal, id_nourriture, date_repas, dose_nourriture) VALUES ('A1','N1',TO_DATE('10-01-2024','DD-MM-YYYY'),'25kg');
INSERT INTO manger (id_animal, id_nourriture, date_repas, dose_nourriture) VALUES ('A2','N2',TO_DATE('10-01-2024','DD-MM-YYYY'),'12kg');
INSERT INTO manger (id_animal, id_nourriture, date_repas, dose_nourriture) VALUES ('A3','N3',TO_DATE('10-01-2024','DD-MM-YYYY'),'8kg');
INSERT INTO manger (id_animal, id_nourriture, date_repas, dose_nourriture) VALUES ('A4','N5',TO_DATE('10-01-2024','DD-MM-YYYY'),'1kg');
INSERT INTO manger (id_animal, id_nourriture, date_repas, dose_nourriture) VALUES ('A5','N4',TO_DATE('10-01-2024','DD-MM-YYYY'),'7kg');
INSERT INTO manger (id_animal, id_nourriture, date_repas, dose_nourriture) VALUES ('A6','N4',TO_DATE('11-01-2024','DD-MM-YYYY'),'8kg');
INSERT INTO manger (id_animal, id_nourriture, date_repas, dose_nourriture) VALUES ('A7','N7',TO_DATE('10-01-2024','DD-MM-YYYY'),'15kg');
INSERT INTO manger (id_animal, id_nourriture, date_repas, dose_nourriture) VALUES ('A8','N10',TO_DATE('10-01-2024','DD-MM-YYYY'),'20kg');
INSERT INTO manger (id_animal, id_nourriture, date_repas, dose_nourriture) VALUES ('A9','N5',TO_DATE('11-01-2024','DD-MM-YYYY'),'10kg');
INSERT INTO manger (id_animal, id_nourriture, date_repas, dose_nourriture) VALUES ('A10','N6',TO_DATE('10-01-2024','DD-MM-YYYY'),'4kg');
INSERT INTO manger (id_animal, id_nourriture, date_repas, dose_nourriture) VALUES ('A11','N4',TO_DATE('12-01-2024','DD-MM-YYYY'),'6kg');
INSERT INTO manger (id_animal, id_nourriture, date_repas, dose_nourriture) VALUES ('A12','N4',TO_DATE('12-01-2024','DD-MM-YYYY'),'9kg');
INSERT INTO manger (id_animal, id_nourriture, date_repas, dose_nourriture) VALUES ('A13','N6',TO_DATE('12-01-2024','DD-MM-YYYY'),'3kg');
INSERT INTO manger (id_animal, id_nourriture, date_repas, dose_nourriture) VALUES ('A14','N5',TO_DATE('13-01-2024','DD-MM-YYYY'),'11kg');
INSERT INTO manger (id_animal, id_nourriture, date_repas, dose_nourriture) VALUES ('A15','N3',TO_DATE('13-01-2024','DD-MM-YYYY'),'9kg');
INSERT INTO manger (id_animal, id_nourriture, date_repas, dose_nourriture) VALUES ('A16','N2',TO_DATE('13-01-2024','DD-MM-YYYY'),'13kg');
INSERT INTO manger (id_animal, id_nourriture, date_repas, dose_nourriture) VALUES ('A17','N1',TO_DATE('14-01-2024','DD-MM-YYYY'),'27kg');
INSERT INTO manger (id_animal, id_nourriture, date_repas, dose_nourriture) VALUES ('A18','N8',TO_DATE('14-01-2024','DD-MM-YYYY'),'2kg');
INSERT INTO manger (id_animal, id_nourriture, date_repas, dose_nourriture) VALUES ('A19','N6',TO_DATE('14-01-2024','DD-MM-YYYY'),'4kg');
INSERT INTO manger (id_animal, id_nourriture, date_repas, dose_nourriture) VALUES ('A20','N4',TO_DATE('15-01-2024','DD-MM-YYYY'),'8kg');
INSERT INTO manger (id_animal, id_nourriture, date_repas, dose_nourriture) VALUES ('A21','N4',TO_DATE('15-01-2024','DD-MM-YYYY'),'7kg');
INSERT INTO manger (id_animal, id_nourriture, date_repas, dose_nourriture) VALUES ('A22','N10',TO_DATE('15-01-2024','DD-MM-YYYY'),'3kg');
INSERT INTO manger (id_animal, id_nourriture, date_repas, dose_nourriture) VALUES ('A23','N3',TO_DATE('16-01-2024','DD-MM-YYYY'),'8kg');
INSERT INTO manger (id_animal, id_nourriture, date_repas, dose_nourriture) VALUES ('A24','N5',TO_DATE('16-01-2024','DD-MM-YYYY'),'12kg');
INSERT INTO manger (id_animal, id_nourriture, date_repas, dose_nourriture) VALUES ('A25','N7',TO_DATE('16-01-2024','DD-MM-YYYY'),'16kg');
INSERT INTO manger (id_animal, id_nourriture, date_repas, dose_nourriture) VALUES ('A26','N10',TO_DATE('17-01-2024','DD-MM-YYYY'),'22kg');
INSERT INTO manger (id_animal, id_nourriture, date_repas, dose_nourriture) VALUES ('A27','N2',TO_DATE('17-01-2024','DD-MM-YYYY'),'11kg');
INSERT INTO manger (id_animal, id_nourriture, date_repas, dose_nourriture) VALUES ('A28','N6',TO_DATE('17-01-2024','DD-MM-YYYY'),'3kg');
INSERT INTO manger (id_animal, id_nourriture, date_repas, dose_nourriture) VALUES ('A29','N1',TO_DATE('18-01-2024','DD-MM-YYYY'),'26kg');
INSERT INTO manger (id_animal, id_nourriture, date_repas, dose_nourriture) VALUES ('A30','N3',TO_DATE('18-01-2024','DD-MM-YYYY'),'7kg');
INSERT INTO manger (id_animal, id_nourriture, date_repas, dose_nourriture) VALUES ('A31','N4',TO_DATE('19-01-2024','DD-MM-YYYY'),'10kg');
INSERT INTO manger (id_animal, id_nourriture, date_repas, dose_nourriture) VALUES ('A32','N6',TO_DATE('19-01-2024','DD-MM-YYYY'),'5kg');
INSERT INTO manger (id_animal, id_nourriture, date_repas, dose_nourriture) VALUES ('A33','N8',TO_DATE('19-01-2024','DD-MM-YYYY'),'2kg');
INSERT INTO manger (id_animal, id_nourriture, date_repas, dose_nourriture) VALUES ('A34','N4',TO_DATE('20-01-2024','DD-MM-YYYY'),'4kg');
INSERT INTO manger (id_animal, id_nourriture, date_repas, dose_nourriture) VALUES ('A35','N9',TO_DATE('20-01-2024','DD-MM-YYYY'),'2kg');
INSERT INTO manger (id_animal, id_nourriture, date_repas, dose_nourriture) VALUES ('A36','N6',TO_DATE('20-01-2024','DD-MM-YYYY'),'1kg');
INSERT INTO manger (id_animal, id_nourriture, date_repas, dose_nourriture) VALUES ('A37','N2',TO_DATE('21-01-2024','DD-MM-YYYY'),'14kg');
INSERT INTO manger (id_animal, id_nourriture, date_repas, dose_nourriture) VALUES ('A38','N7',TO_DATE('21-01-2024','DD-MM-YYYY'),'3kg');
INSERT INTO manger (id_animal, id_nourriture, date_repas, dose_nourriture) VALUES ('A39','N5',TO_DATE('21-01-2024','DD-MM-YYYY'),'2kg');
INSERT INTO manger (id_animal, id_nourriture, date_repas, dose_nourriture) VALUES ('A40','N1',TO_DATE('22-01-2024','DD-MM-YYYY'),'24kg');
INSERT INTO manger (id_animal, id_nourriture, date_repas, dose_nourriture) VALUES ('A41','N6',TO_DATE('22-01-2024','DD-MM-YYYY'),'4kg');
INSERT INTO manger (id_animal, id_nourriture, date_repas, dose_nourriture) VALUES ('A42','N9',TO_DATE('22-01-2024','DD-MM-YYYY'),'1kg');
INSERT INTO manger (id_animal, id_nourriture, date_repas, dose_nourriture) VALUES ('A43','N8',TO_DATE('23-01-2024','DD-MM-YYYY'),'1kg');
INSERT INTO manger (id_animal, id_nourriture, date_repas, dose_nourriture) VALUES ('A44','N10',TO_DATE('23-01-2024','DD-MM-YYYY'),'7kg');
INSERT INTO manger (id_animal, id_nourriture, date_repas, dose_nourriture) VALUES ('A45','N7',TO_DATE('23-01-2024','DD-MM-YYYY'),'5kg');
INSERT INTO manger (id_animal, id_nourriture, date_repas, dose_nourriture) VALUES ('A46','N1',TO_DATE('24-01-2024','DD-MM-YYYY'),'18kg');
INSERT INTO manger (id_animal, id_nourriture, date_repas, dose_nourriture) VALUES ('A47','N8',TO_DATE('24-01-2024','DD-MM-YYYY'),'1kg');
INSERT INTO manger (id_animal, id_nourriture, date_repas, dose_nourriture) VALUES ('A48','N5',TO_DATE('24-01-2024','DD-MM-YYYY'),'6kg');
INSERT INTO manger (id_animal, id_nourriture, date_repas, dose_nourriture) VALUES ('A49','N4',TO_DATE('25-01-2024','DD-MM-YYYY'),'1kg');
INSERT INTO manger (id_animal, id_nourriture, date_repas, dose_nourriture) VALUES ('A50','N4',TO_DATE('25-01-2024','DD-MM-YYYY'),'5kg');

/* ===================== APPLIQUER ===================== */
INSERT INTO appliquer (id_animal, id_soin, id_perso, date_soin) VALUES ('A1','S1','PE1',TO_DATE('01-02-2024','DD-MM-YYYY'));
INSERT INTO appliquer (id_animal, id_soin, id_perso, date_soin) VALUES ('A2','S2','PE1',TO_DATE('02-02-2024','DD-MM-YYYY'));
INSERT INTO appliquer (id_animal, id_soin, id_perso, date_soin) VALUES ('A3','S3','PE2',TO_DATE('03-02-2024','DD-MM-YYYY'));
INSERT INTO appliquer (id_animal, id_soin, id_perso, date_soin) VALUES ('A4','S4','PE4',TO_DATE('04-02-2024','DD-MM-YYYY'));
INSERT INTO appliquer (id_animal, id_soin, id_perso, date_soin) VALUES ('A5','S5','PE5',TO_DATE('05-02-2024','DD-MM-YYYY'));
INSERT INTO appliquer (id_animal, id_soin, id_perso, date_soin) VALUES ('A6','S6','PE2',TO_DATE('06-02-2024','DD-MM-YYYY'));
INSERT INTO appliquer (id_animal, id_soin, id_perso, date_soin) VALUES ('A7','S7','PE9',TO_DATE('07-02-2024','DD-MM-YYYY'));
INSERT INTO appliquer (id_animal, id_soin, id_perso, date_soin) VALUES ('A8','S8','PE9',TO_DATE('08-02-2024','DD-MM-YYYY'));
INSERT INTO appliquer (id_animal, id_soin, id_perso, date_soin) VALUES ('A9','S9','PE8',TO_DATE('09-02-2024','DD-MM-YYYY'));
INSERT INTO appliquer (id_animal, id_soin, id_perso, date_soin) VALUES ('A10','S10','PE10',TO_DATE('10-02-2024','DD-MM-YYYY'));
INSERT INTO appliquer (id_animal, id_soin, id_perso, date_soin) VALUES ('A11','S5','PE5',TO_DATE('11-02-2024','DD-MM-YYYY'));
INSERT INTO appliquer (id_animal, id_soin, id_perso, date_soin) VALUES ('A12','S6','PE2',TO_DATE('12-02-2024','DD-MM-YYYY'));
INSERT INTO appliquer (id_animal, id_soin, id_perso, date_soin) VALUES ('A13','S10','PE10',TO_DATE('13-02-2024','DD-MM-YYYY'));
INSERT INTO appliquer (id_animal, id_soin, id_perso, date_soin) VALUES ('A14','S9','PE8',TO_DATE('14-02-2024','DD-MM-YYYY'));
INSERT INTO appliquer (id_animal, id_soin, id_perso, date_soin) VALUES ('A15','S3','PE2',TO_DATE('15-02-2024','DD-MM-YYYY'));
INSERT INTO appliquer (id_animal, id_soin, id_perso, date_soin) VALUES ('A16','S2','PE1',TO_DATE('16-02-2024','DD-MM-YYYY'));
INSERT INTO appliquer (id_animal, id_soin, id_perso, date_soin) VALUES ('A17','S1','PE1',TO_DATE('17-02-2024','DD-MM-YYYY'));
INSERT INTO appliquer (id_animal, id_soin, id_perso, date_soin) VALUES ('A18','S4','PE4',TO_DATE('18-02-2024','DD-MM-YYYY'));
INSERT INTO appliquer (id_animal, id_soin, id_perso, date_soin) VALUES ('A19','S10','PE10',TO_DATE('19-02-2024','DD-MM-YYYY'));
INSERT INTO appliquer (id_animal, id_soin, id_perso, date_soin) VALUES ('A20','S6','PE2',TO_DATE('20-02-2024','DD-MM-YYYY'));
INSERT INTO appliquer (id_animal, id_soin, id_perso, date_soin) VALUES ('A21','S5','PE5',TO_DATE('21-02-2024','DD-MM-YYYY'));
INSERT INTO appliquer (id_animal, id_soin, id_perso, date_soin) VALUES ('A22','S7','PE10',TO_DATE('22-02-2024','DD-MM-YYYY'));
INSERT INTO appliquer (id_animal, id_soin, id_perso, date_soin) VALUES ('A23','S3','PE2',TO_DATE('23-02-2024','DD-MM-YYYY'));
INSERT INTO appliquer (id_animal, id_soin, id_perso, date_soin) VALUES ('A24','S9','PE8',TO_DATE('24-02-2024','DD-MM-YYYY'));
INSERT INTO appliquer (id_animal, id_soin, id_perso, date_soin) VALUES ('A25','S7','PE9',TO_DATE('25-02-2024','DD-MM-YYYY'));
INSERT INTO appliquer (id_animal, id_soin, id_perso, date_soin) VALUES ('A26','S8','PE9',TO_DATE('26-02-2024','DD-MM-YYYY'));
INSERT INTO appliquer (id_animal, id_soin, id_perso, date_soin) VALUES ('A27','S2','PE1',TO_DATE('27-02-2024','DD-MM-YYYY'));
INSERT INTO appliquer (id_animal, id_soin, id_perso, date_soin) VALUES ('A28','S10','PE10',TO_DATE('28-02-2024','DD-MM-YYYY'));
INSERT INTO appliquer (id_animal, id_soin, id_perso, date_soin) VALUES ('A29','S1','PE1',TO_DATE('29-02-2024','DD-MM-YYYY'));
INSERT INTO appliquer (id_animal, id_soin, id_perso, date_soin) VALUES ('A30','S3','PE2',TO_DATE('01-03-2024','DD-MM-YYYY'));
INSERT INTO appliquer (id_animal, id_soin, id_perso, date_soin) VALUES ('A31','S5','PE3',TO_DATE('02-03-2024','DD-MM-YYYY'));
INSERT INTO appliquer (id_animal, id_soin, id_perso, date_soin) VALUES ('A32','S7','PE10',TO_DATE('03-03-2024','DD-MM-YYYY'));
INSERT INTO appliquer (id_animal, id_soin, id_perso, date_soin) VALUES ('A33','S4','PE4',TO_DATE('04-03-2024','DD-MM-YYYY'));
INSERT INTO appliquer (id_animal, id_soin, id_perso, date_soin) VALUES ('A34','S6','PE3',TO_DATE('05-03-2024','DD-MM-YYYY'));
INSERT INTO appliquer (id_animal, id_soin, id_perso, date_soin) VALUES ('A35','S2','PE3',TO_DATE('06-03-2024','DD-MM-YYYY'));
INSERT INTO appliquer (id_animal, id_soin, id_perso, date_soin) VALUES ('A36','S3','PE10',TO_DATE('07-03-2024','DD-MM-YYYY'));
INSERT INTO appliquer (id_animal, id_soin, id_perso, date_soin) VALUES ('A37','S1','PE1',TO_DATE('08-03-2024','DD-MM-YYYY'));
INSERT INTO appliquer (id_animal, id_soin, id_perso, date_soin) VALUES ('A38','S3','PE2',TO_DATE('09-03-2024','DD-MM-YYYY'));
INSERT INTO appliquer (id_animal, id_soin, id_perso, date_soin) VALUES ('A39','S8','PE8',TO_DATE('10-03-2024','DD-MM-YYYY'));
INSERT INTO appliquer (id_animal, id_soin, id_perso, date_soin) VALUES ('A40','S1','PE1',TO_DATE('11-03-2024','DD-MM-YYYY'));
INSERT INTO appliquer (id_animal, id_soin, id_perso, date_soin) VALUES ('A41','S7','PE10',TO_DATE('12-03-2024','DD-MM-YYYY'));
INSERT INTO appliquer (id_animal, id_soin, id_perso, date_soin) VALUES ('A42','S10','PE10',TO_DATE('13-03-2024','DD-MM-YYYY'));
INSERT INTO appliquer (id_animal, id_soin, id_perso, date_soin) VALUES ('A43','S4','PE4',TO_DATE('14-03-2024','DD-MM-YYYY'));
INSERT INTO appliquer (id_animal, id_soin, id_perso, date_soin) VALUES ('A44','S6','PE2',TO_DATE('15-03-2024','DD-MM-YYYY'));
INSERT INTO appliquer (id_animal, id_soin, id_perso, date_soin) VALUES ('A45','S7','PE9',TO_DATE('16-03-2024','DD-MM-YYYY'));
INSERT INTO appliquer (id_animal, id_soin, id_perso, date_soin) VALUES ('A46','S8','PE9',TO_DATE('17-03-2024','DD-MM-YYYY'));
INSERT INTO appliquer (id_animal, id_soin, id_perso, date_soin) VALUES ('A47','S4','PE4',TO_DATE('18-03-2024','DD-MM-YYYY'));
INSERT INTO appliquer (id_animal, id_soin, id_perso, date_soin) VALUES ('A48','S8','PE8',TO_DATE('19-03-2024','DD-MM-YYYY'));
INSERT INTO appliquer (id_animal, id_soin, id_perso, date_soin) VALUES ('A49','S9','PE8',TO_DATE('20-03-2024','DD-MM-YYYY'));
INSERT INTO appliquer (id_animal, id_soin, id_perso, date_soin) VALUES ('A50','S9','PE8',TO_DATE('21-03-2024','DD-MM-YYYY'));

/* ===================== RENSEIGNER ===================== */
INSERT INTO renseigner (id_boutique, id_perso, chiffre_affaire, date_jour) VALUES ('B1','PE7',1200,TO_DATE('01-03-2024','DD-MM-YYYY'));
INSERT INTO renseigner (id_boutique, id_perso, chiffre_affaire, date_jour) VALUES ('B2','PE7',650,TO_DATE('01-03-2024','DD-MM-YYYY'));
INSERT INTO renseigner (id_boutique, id_perso, chiffre_affaire, date_jour) VALUES ('B3','PE7',900,TO_DATE('02-03-2024','DD-MM-YYYY'));
INSERT INTO renseigner (id_boutique, id_perso, chiffre_affaire, date_jour) VALUES ('B4','PE3',1500,TO_DATE('02-03-2024','DD-MM-YYYY'));
INSERT INTO renseigner (id_boutique, id_perso, chiffre_affaire, date_jour) VALUES ('B5','PE7',500,TO_DATE('03-03-2024','DD-MM-YYYY'));
INSERT INTO renseigner (id_boutique, id_perso, chiffre_affaire, date_jour) VALUES ('B6','PE3',700,TO_DATE('03-03-2024','DD-MM-YYYY'));
INSERT INTO renseigner (id_boutique, id_perso, chiffre_affaire, date_jour) VALUES ('B7','PE7',950,TO_DATE('04-03-2024','DD-MM-YYYY'));
INSERT INTO renseigner (id_boutique, id_perso, chiffre_affaire, date_jour) VALUES ('B8','PE3',800,TO_DATE('04-03-2024','DD-MM-YYYY'));
INSERT INTO renseigner (id_boutique, id_perso, chiffre_affaire, date_jour) VALUES ('B9','PE7',1100,TO_DATE('05-03-2024','DD-MM-YYYY'));
INSERT INTO renseigner (id_boutique, id_perso, chiffre_affaire, date_jour) VALUES ('B10','PE3',980,TO_DATE('05-03-2024','DD-MM-YYYY'));

/* ===================== ASSOCIER ===================== */
INSERT INTO associer (id_zone, id_boutique) VALUES ('Z4','B1');
INSERT INTO associer (id_zone, id_boutique) VALUES ('Z4','B2');
INSERT INTO associer (id_zone, id_boutique) VALUES ('Z4','B3');
INSERT INTO associer (id_zone, id_boutique) VALUES ('Z4','B4');
INSERT INTO associer (id_zone, id_boutique) VALUES ('Z4','B5');
INSERT INTO associer (id_zone, id_boutique) VALUES ('Z4','B6');
INSERT INTO associer (id_zone, id_boutique) VALUES ('Z4','B7');
INSERT INTO associer (id_zone, id_boutique) VALUES ('Z4','B8');
INSERT INTO associer (id_zone, id_boutique) VALUES ('Z4','B9');
INSERT INTO associer (id_zone, id_boutique) VALUES ('Z4','B10');

/* ===================== MANAGE ===================== */
INSERT INTO manage (id_perso_est, id_perso_par) VALUES ('PE1','PE3');
INSERT INTO manage (id_perso_est, id_perso_par) VALUES ('PE2','PE3');
INSERT INTO manage (id_perso_est, id_perso_par) VALUES ('PE4','PE8');
INSERT INTO manage (id_perso_est, id_perso_par) VALUES ('PE5','PE3');
INSERT INTO manage (id_perso_est, id_perso_par) VALUES ('PE6','PE3');
INSERT INTO manage (id_perso_est, id_perso_par) VALUES ('PE7','PE3');
INSERT INTO manage (id_perso_est, id_perso_par) VALUES ('PE8','PE3');
INSERT INTO manage (id_perso_est, id_perso_par) VALUES ('PE9','PE8');
INSERT INTO manage (id_perso_est, id_perso_par) VALUES ('PE10','PE8');
INSERT INTO manage (id_perso_est, id_perso_par) VALUES ('PE3','PE7');
INSERT INTO manage (id_perso_est, id_perso_par) VALUES ('PE16','PE11');

COMMIT;