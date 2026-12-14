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
