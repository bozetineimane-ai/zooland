/* 1. Personnel ayant le salaire maximum */
SELECT id_perso, nom_perso, salaire
FROM personnel
WHERE salaire >= ALL (
    SELECT salaire
    FROM personnel
);

/* 2. Chiffre d'affaire total par boutique */
SELECT b.id_boutique, b.nom_boutique, SUM(r.chiffre_affaire) AS ca_total
FROM boutique b
JOIN renseigner r ON b.id_boutique = r.id_boutique
GROUP BY b.id_boutique, b.nom_boutique;

/* 3. Visiteurs et animaux parrainés */
SELECT v.nom_visit, v.pren_visit, a.nom_animal
FROM visiteur v
JOIN parrainer p ON v.id_visiteur = p.id_visiteur
JOIN animal a ON p.id_animal = a.id_animal;

/* 4. Personnel n’ayant appliqué aucun soin */
SELECT id_perso
FROM personnel
MINUS
SELECT DISTINCT id_perso
FROM appliquer;

/* 5. Animaux n’ayant reçu aucun soin */
SELECT a.id_animal, a.nom_animal
FROM animal a
WHERE NOT EXISTS (
  SELECT 1
  FROM appliquer ap
  WHERE ap.id_animal = a.id_animal
);

/* 6. Animaux situés dans la zone Savane */
SELECT a.nom_animal
FROM animal a
JOIN enclos en ON a.id_enclos = en.id_enclos
JOIN zone z ON en.id_zone = z.id_zone
WHERE z.nom_zone = 'Savane';

/* 7. Espèces ayant au moins un animal */
SELECT e.id_espece, e.nom_usuel, COUNT(a.id_animal) AS nb_animaux
FROM espece e
JOIN animal a ON e.id_espece = a.id_espece
GROUP BY e.id_espece, e.nom_usuel
HAVING COUNT(a.id_animal) >= 1;

/* 8. Animaux dans les enclos de la zone Z1 */
SELECT id_animal, nom_animal
FROM animal
WHERE id_enclos IN (
  SELECT id_enclos
  FROM enclos
  WHERE id_zone = 'Z1'
);

/* 9. Personnel ayant un salaire supérieur à au moins un soigneur */
SELECT id_perso, nom_perso, salaire
FROM personnel
WHERE salaire > ANY (
  SELECT salaire
  FROM personnel
  WHERE type_personnel = 'soigneur'
);

/* 10. Espèces menacées qui cohabitent */
SELECT id_espece
FROM espece
WHERE menacee = 'oui'
INTERSECT
SELECT id_espece_cohabite_avec
FROM cohabiter;

/* 11. Personnel présent dans animal ou entretenir */
SELECT id_perso
FROM animal
UNION
SELECT id_perso
FROM entretenir;

/* 12. Personnel ayant appliqué tous les soins reçus par l’animal A3 */
SELECT p.id_perso, p.nom_perso
FROM personnel p
WHERE NOT EXISTS (
  SELECT ap1.id_soin
  FROM appliquer ap1
  WHERE ap1.id_animal = 'A3'
    AND NOT EXISTS (
      SELECT 1
      FROM appliquer ap2
      WHERE ap2.id_perso = p.id_perso
        AND ap2.id_soin = ap1.id_soin
        AND ap2.id_animal = 'A3'
    )
);

/* 13. Identifiants distincts du personnel responsable d’animaux */
SELECT DISTINCT id_perso
FROM animal;

/* 14. Animaux dont le nom commence par B */
SELECT id_animal, nom_animal
FROM animal
WHERE nom_animal LIKE 'B%';

/* 15. Personnel avec salaire entre 2000 et 2200 */
SELECT id_perso, nom_perso, salaire
FROM personnel
WHERE salaire BETWEEN 2000 AND 2200;

/* 16. Historique en cours */
SELECT id_hist, poste_occupe
FROM historique
WHERE date_fin IS NULL;

/* 17. Historique terminé */
SELECT id_hist, poste_occupe
FROM historique
WHERE date_fin IS NOT NULL;

/* 18. Chiffre d’affaire total */
SELECT SUM(chiffre_affaire) AS ca_total
FROM renseigner;

/* 19. Salaire moyen */
SELECT AVG(salaire) AS salaire_moyen
FROM personnel;

/* 20. Historique avec fin de poste affichée */
SELECT id_hist,
       poste_occupe,
       NVL(TO_CHAR(date_fin, 'DD-MM-YYYY'), 'EN COURS') AS fin_poste
FROM historique;

/* 21. Mise à jour du salaire de PE3 */
UPDATE personnel
SET salaire = salaire + 100
WHERE id_perso = 'PE3';

/* 22. Animaux d’espèces menacées */
SELECT a.nom_animal, e.nom_usuel
FROM animal a
JOIN espece e ON a.id_espece = e.id_espece
WHERE e.menacee = 'oui';

/* 23. Nombre de parrains par animal */
SELECT a.nom_animal, COUNT(p.id_visiteur) AS nb_parrains
FROM animal a
LEFT JOIN parrainer p ON a.id_animal = p.id_animal
GROUP BY a.nom_animal
ORDER BY nb_parrains DESC;

/* 24. Animaux suivis par le personnel ayant le salaire maximum */
SELECT a.nom_animal, p.nom_perso
FROM animal a
JOIN personnel p ON a.id_perso = p.id_perso
WHERE p.salaire = (
    SELECT MAX(salaire)
    FROM personnel
);

/* 25. Personnel avec salaire supérieur à la moyenne */
SELECT id_perso, nom_perso
FROM personnel
WHERE salaire > (
    SELECT AVG(salaire)
    FROM personnel
);

/* 26. Salaire minimum */
SELECT MIN(salaire) AS salaire_min
FROM personnel;

/* 27. Personnel ayant au moins 2 animaux */
SELECT id_perso, COUNT(*) AS nb_animaux
FROM animal
GROUP BY id_perso
HAVING COUNT(*) >= 2;

/* 28. Afficher les noms des animaux en majuscules */
SELECT id_animal, UPPER(nom_animal) AS nom_animal_majuscule
FROM animal;

/* 29. Afficher les noms usuels des espèces en minuscules */
SELECT id_espece, LOWER(nom_usuel) AS nom_usuel_minuscule
FROM espece;

/* 30. Afficher les personnels entrés après le 01-01-2021 */
SELECT id_perso, nom_perso, pren_perso, dateentre_perso
FROM personnel
WHERE dateentre_perso > TO_DATE('01-01-2021','DD-MM-YYYY');

/* 31. Afficher tous les animaux et leur éventuel parrainage avec RIGHT OUTER JOIN */
SELECT p.id_visiteur, p.id_animal, a.nom_animal
FROM parrainer p
RIGHT OUTER JOIN animal a ON p.id_animal = a.id_animal;

/* 32. Afficher les repas pris le 10-01-2024 */
SELECT id_animal, id_nourriture, date_repas, dose_nourriture
FROM manger
WHERE date_repas = TO_DATE('10-01-2024','DD-MM-YYYY');