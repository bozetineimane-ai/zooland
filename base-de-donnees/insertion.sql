/*espece*/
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
/*zone*/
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
/*soin*/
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
/*visiteur*/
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
/*boutique*/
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
/*nourriture*/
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
/*reparation*/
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
/*prestataire*/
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
/*contribution*/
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
/*prestation*/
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
/*personnel*/
INSERT INTO personnel (id_perso, nom_perso, pren_perso, mdph_perso, dateentre_perso, salaire, type_personnel, id_zone)
VALUES ('PE1','Leroy','Marc','hash1',TO_DATE('01-01-2020','DD-MM-YYYY'),2000,'soigneur','Z1');

INSERT INTO personnel (id_perso, nom_perso, pren_perso, mdph_perso, dateentre_perso, salaire, type_personnel, id_zone)
VALUES ('PE2','Moreau','Julie','hash2',TO_DATE('01-01-2021','DD-MM-YYYY'),2100,'soigneur','Z5');

INSERT INTO personnel (id_perso, nom_perso, pren_perso, mdph_perso, dateentre_perso, salaire, type_personnel, id_zone)
VALUES ('PE3','Robert','Paul','hash3',TO_DATE('01-01-2019','DD-MM-YYYY'),2200,'entretien','Z4');

INSERT INTO personnel (id_perso, nom_perso, pren_perso, mdph_perso, dateentre_perso, salaire, type_personnel, id_zone)
VALUES ('PE4','Simon','Alice','hash4',TO_DATE('15-02-2022','DD-MM-YYYY'),2300,'veterinaire','Z3');

INSERT INTO personnel (id_perso, nom_perso, pren_perso, mdph_perso, dateentre_perso, salaire, type_personnel, id_zone)
VALUES ('PE5','Michel','Louis','hash5',TO_DATE('10-04-2022','DD-MM-YYYY'),1950,'soigneur','Z1');

INSERT INTO personnel (id_perso, nom_perso, pren_perso, mdph_perso, dateentre_perso, salaire, type_personnel, id_zone)
VALUES ('PE6','Faure','Lea','hash6',TO_DATE('05-06-2021','DD-MM-YYYY'),2050,'entretien','Z6');

INSERT INTO personnel (id_perso, nom_perso, pren_perso, mdph_perso, dateentre_perso, salaire, type_personnel, id_zone)
VALUES ('PE7','Bernier','Hugo','hash7',TO_DATE('12-09-2023','DD-MM-YYYY'),1850,'accueil','Z4');

INSERT INTO personnel (id_perso, nom_perso, pren_perso, mdph_perso, dateentre_perso, salaire, type_personnel, id_zone)
VALUES ('PE8','Lambert','Manon','hash8',TO_DATE('20-01-2020','DD-MM-YYYY'),2400,'veterinaire','Z7');

INSERT INTO personnel (id_perso, nom_perso, pren_perso, mdph_perso, dateentre_perso, salaire, type_personnel, id_zone)
VALUES ('PE9','Chevalier','Noa','hash9',TO_DATE('18-03-2021','DD-MM-YYYY'),2000,'soigneur','Z8');

INSERT INTO personnel (id_perso, nom_perso, pren_perso, mdph_perso, dateentre_perso, salaire, type_personnel, id_zone)
VALUES ('PE10','Rossi','Mila','hash10',TO_DATE('22-11-2022','DD-MM-YYYY'),2100,'soigneur','Z9');
/*enclos*/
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
/*historique*/
INSERT INTO historique (id_hist, date_debut, date_fin, poste_occupe, id_perso)
VALUES ('H1',TO_DATE('01-01-2019','DD-MM-YYYY'),TO_DATE('31-12-2019','DD-MM-YYYY'),'assistant','PE1');

INSERT INTO historique (id_hist, date_debut, date_fin, poste_occupe, id_perso)
VALUES ('H2',TO_DATE('01-01-2020','DD-MM-YYYY'),NULL,'soigneur','PE1');

INSERT INTO historique (id_hist, date_debut, date_fin, poste_occupe, id_perso)
VALUES ('H3',TO_DATE('01-01-2021','DD-MM-YYYY'),NULL,'soigneur','PE2');

INSERT INTO historique (id_hist, date_debut, date_fin, poste_occupe, id_perso)
VALUES ('H4',TO_DATE('01-01-2019','DD-MM-YYYY'),NULL,'entretien','PE3');

INSERT INTO historique (id_hist, date_debut, date_fin, poste_occupe, id_perso)
VALUES ('H5',TO_DATE('15-02-2022','DD-MM-YYYY'),NULL,'veterinaire','PE4');

INSERT INTO historique (id_hist, date_debut, date_fin, poste_occupe, id_perso)
VALUES ('H6',TO_DATE('10-04-2022','DD-MM-YYYY'),NULL,'soigneur','PE5');

INSERT INTO historique (id_hist, date_debut, date_fin, poste_occupe, id_perso)
VALUES ('H7',TO_DATE('05-06-2021','DD-MM-YYYY'),NULL,'entretien','PE6');

INSERT INTO historique (id_hist, date_debut, date_fin, poste_occupe, id_perso)
VALUES ('H8',TO_DATE('12-09-2023','DD-MM-YYYY'),NULL,'accueil','PE7');

INSERT INTO historique (id_hist, date_debut, date_fin, poste_occupe, id_perso)
VALUES ('H9',TO_DATE('20-01-2020','DD-MM-YYYY'),NULL,'veterinaire','PE8');

INSERT INTO historique (id_hist, date_debut, date_fin, poste_occupe, id_perso)
VALUES ('H10',TO_DATE('18-03-2021','DD-MM-YYYY'),NULL,'soigneur','PE9');

/*animal*/
INSERT INTO animal (id_animal, nom_animal, date_naissance, poids, regime_alimentaire, id_espece, id_perso, id_enclos)
VALUES ('A1','Dumbo',TO_DATE('01-01-2015','DD-MM-YYYY'),'5000kg','herbivore','E1','PE1','EN1');

INSERT INTO animal (id_animal, nom_animal, date_naissance, poids, regime_alimentaire, id_espece, id_perso, id_enclos)
VALUES ('A2','Raya',TO_DATE('12-03-2018','DD-MM-YYYY'),'320kg','herbivore','E2','PE1','EN2');

INSERT INTO animal (id_animal, nom_animal, date_naissance, poids, regime_alimentaire, id_espece, id_perso, id_enclos)
VALUES ('A3','Bao',TO_DATE('01-07-2017','DD-MM-YYYY'),'120kg','herbivore','E3','PE2','EN3');

INSERT INTO animal (id_animal, nom_animal, date_naissance, poids, regime_alimentaire, id_espece, id_perso, id_enclos)
VALUES ('A4','Aurore',TO_DATE('10-05-2019','DD-MM-YYYY'),'6kg','carnivore','E4','PE4','EN4');

INSERT INTO animal (id_animal, nom_animal, date_naissance, poids, regime_alimentaire, id_espece, id_perso, id_enclos)
VALUES ('A5','Simba',TO_DATE('20-08-2016','DD-MM-YYYY'),'190kg','carnivore','E5','PE5','EN5');

INSERT INTO animal (id_animal, nom_animal, date_naissance, poids, regime_alimentaire, id_espece, id_perso, id_enclos)
VALUES ('A6','Khan',TO_DATE('14-11-2016','DD-MM-YYYY'),'220kg','carnivore','E6','PE2','EN6');

INSERT INTO animal (id_animal, nom_animal, date_naissance, poids, regime_alimentaire, id_espece, id_perso, id_enclos)
VALUES ('A7','LongCou',TO_DATE('09-09-2018','DD-MM-YYYY'),'800kg','herbivore','E7','PE9','EN7');

INSERT INTO animal (id_animal, nom_animal, date_naissance, poids, regime_alimentaire, id_espece, id_perso, id_enclos)
VALUES ('A8','Boubou',TO_DATE('03-04-2014','DD-MM-YYYY'),'1500kg','herbivore','E9','PE9','EN8');

INSERT INTO animal (id_animal, nom_animal, date_naissance, poids, regime_alimentaire, id_espece, id_perso, id_enclos)
VALUES ('A9','Croc',TO_DATE('11-02-2013','DD-MM-YYYY'),'500kg','carnivore','E10','PE8','EN9');

INSERT INTO animal (id_animal, nom_animal, date_naissance, poids, regime_alimentaire, id_espece, id_perso, id_enclos)
VALUES ('A10','Kiki',TO_DATE('30-06-2020','DD-MM-YYYY'),'35kg','omnivore','E8','PE10','EN10');
/*a_pour_parent*/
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
/*cohabiter*/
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
/*entretenir*/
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
/*effectuer*/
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
/*intervenir*/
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
/*parrainer*/
INSERT INTO parrainer (libelle, montant, niveau, id_visiteur, id_animal, id_contr)
VALUES ('Parrainage Argent',70,'argent','V1','A1','C1');

INSERT INTO parrainer (libelle, montant, niveau, id_visiteur, id_animal, id_contr)
VALUES ('Parrainage Bronze',30,'bronze','V2','A2','C2');

INSERT INTO parrainer (libelle, montant, niveau, id_visiteur, id_animal, id_contr)
VALUES ('Parrainage Or',100,'or','V3','A3','C3');

INSERT INTO parrainer (libelle, montant, niveau, id_visiteur, id_animal, id_contr)
VALUES ('Parrainage Argent',70,'argent','V4','A4','C4');

INSERT INTO parrainer (libelle, montant, niveau, id_visiteur, id_animal, id_contr)
VALUES ('Parrainage Bronze',30,'bronze','V5','A5','C5');

INSERT INTO parrainer (libelle, montant, niveau, id_visiteur, id_animal, id_contr)
VALUES ('Parrainage Or',100,'or','V6','A6','C6');

INSERT INTO parrainer (libelle, montant, niveau, id_visiteur, id_animal, id_contr)
VALUES ('Parrainage Argent',70,'argent','V7','A7','C7');

INSERT INTO parrainer (libelle, montant, niveau, id_visiteur, id_animal, id_contr)
VALUES ('Parrainage Bronze',30,'bronze','V8','A8','C8');

INSERT INTO parrainer (libelle, montant, niveau, id_visiteur, id_animal, id_contr)
VALUES ('Parrainage Or',100,'or','V9','A9','C9');

INSERT INTO parrainer (libelle, montant, niveau, id_visiteur, id_animal, id_contr)
VALUES ('Parrainage Argent',70,'argent','V10','A10','C10');
/*donner_acces*/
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
/*selectionne*/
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
/*manger*/
INSERT INTO manger (id_animal, id_nourriture, date_repas, dose_nourriture)
VALUES ('A1','N1',TO_DATE('10-01-2024','DD-MM-YYYY'),'25kg');

INSERT INTO manger (id_animal, id_nourriture, date_repas, dose_nourriture)
VALUES ('A2','N2',TO_DATE('10-01-2024','DD-MM-YYYY'),'12kg');

INSERT INTO manger (id_animal, id_nourriture, date_repas, dose_nourriture)
VALUES ('A3','N3',TO_DATE('10-01-2024','DD-MM-YYYY'),'8kg');

INSERT INTO manger (id_animal, id_nourriture, date_repas, dose_nourriture)
VALUES ('A4','N5',TO_DATE('10-01-2024','DD-MM-YYYY'),'1kg');

INSERT INTO manger (id_animal, id_nourriture, date_repas, dose_nourriture)
VALUES ('A5','N4',TO_DATE('10-01-2024','DD-MM-YYYY'),'7kg');

INSERT INTO manger (id_animal, id_nourriture, date_repas, dose_nourriture)
VALUES ('A6','N4',TO_DATE('11-01-2024','DD-MM-YYYY'),'8kg');

INSERT INTO manger (id_animal, id_nourriture, date_repas, dose_nourriture)
VALUES ('A7','N7',TO_DATE('10-01-2024','DD-MM-YYYY'),'15kg');

INSERT INTO manger (id_animal, id_nourriture, date_repas, dose_nourriture)
VALUES ('A8','N10',TO_DATE('10-01-2024','DD-MM-YYYY'),'20kg');

INSERT INTO manger (id_animal, id_nourriture, date_repas, dose_nourriture)
VALUES ('A9','N5',TO_DATE('11-01-2024','DD-MM-YYYY'),'10kg');

INSERT INTO manger (id_animal, id_nourriture, date_repas, dose_nourriture)
VALUES ('A10','N6',TO_DATE('10-01-2024','DD-MM-YYYY'),'4kg');

INSERT INTO appliquer (id_animal, id_soin, id_perso, date_soin)
VALUES ('A1','S1','PE1',TO_DATE('01-02-2024','DD-MM-YYYY'));

INSERT INTO appliquer (id_animal, id_soin, id_perso, date_soin)
VALUES ('A2','S2','PE1',TO_DATE('02-02-2024','DD-MM-YYYY'));

INSERT INTO appliquer (id_animal, id_soin, id_perso, date_soin)
VALUES ('A3','S3','PE2',TO_DATE('03-02-2024','DD-MM-YYYY'));

INSERT INTO appliquer (id_animal, id_soin, id_perso, date_soin)
VALUES ('A4','S4','PE4',TO_DATE('04-02-2024','DD-MM-YYYY'));

INSERT INTO appliquer (id_animal, id_soin, id_perso, date_soin)
VALUES ('A5','S5','PE5',TO_DATE('05-02-2024','DD-MM-YYYY'));

INSERT INTO appliquer (id_animal, id_soin, id_perso, date_soin)
VALUES ('A6','S6','PE2',TO_DATE('06-02-2024','DD-MM-YYYY'));

INSERT INTO appliquer (id_animal, id_soin, id_perso, date_soin)
VALUES ('A7','S7','PE9',TO_DATE('07-02-2024','DD-MM-YYYY'));

INSERT INTO appliquer (id_animal, id_soin, id_perso, date_soin)
VALUES ('A8','S8','PE9',TO_DATE('08-02-2024','DD-MM-YYYY'));

INSERT INTO appliquer (id_animal, id_soin, id_perso, date_soin)
VALUES ('A9','S9','PE8',TO_DATE('09-02-2024','DD-MM-YYYY'));

INSERT INTO appliquer (id_animal, id_soin, id_perso, date_soin)
VALUES ('A10','S10','PE10',TO_DATE('10-02-2024','DD-MM-YYYY'));

INSERT INTO renseigner (id_boutique, id_perso, chiffre_affaire, date_jour)
VALUES ('B1','PE7',1200,TO_DATE('01-03-2024','DD-MM-YYYY'));

INSERT INTO renseigner (id_boutique, id_perso, chiffre_affaire, date_jour)
VALUES ('B2','PE7',650,TO_DATE('01-03-2024','DD-MM-YYYY'));

INSERT INTO renseigner (id_boutique, id_perso, chiffre_affaire, date_jour)
VALUES ('B3','PE7',900,TO_DATE('02-03-2024','DD-MM-YYYY'));

INSERT INTO renseigner (id_boutique, id_perso, chiffre_affaire, date_jour)
VALUES ('B4','PE3',1500,TO_DATE('02-03-2024','DD-MM-YYYY'));

INSERT INTO renseigner (id_boutique, id_perso, chiffre_affaire, date_jour)
VALUES ('B5','PE7',500,TO_DATE('03-03-2024','DD-MM-YYYY'));

INSERT INTO renseigner (id_boutique, id_perso, chiffre_affaire, date_jour)
VALUES ('B6','PE3',700,TO_DATE('03-03-2024','DD-MM-YYYY'));

INSERT INTO renseigner (id_boutique, id_perso, chiffre_affaire, date_jour)
VALUES ('B7','PE7',950,TO_DATE('04-03-2024','DD-MM-YYYY'));

INSERT INTO renseigner (id_boutique, id_perso, chiffre_affaire, date_jour)
VALUES ('B8','PE3',800,TO_DATE('04-03-2024','DD-MM-YYYY'));

INSERT INTO renseigner (id_boutique, id_perso, chiffre_affaire, date_jour)
VALUES ('B9','PE7',1100,TO_DATE('05-03-2024','DD-MM-YYYY'));

INSERT INTO renseigner (id_boutique, id_perso, chiffre_affaire, date_jour)
VALUES ('B10','PE3',980,TO_DATE('05-03-2024','DD-MM-YYYY'));
/*associer*/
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
/*manage*/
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
