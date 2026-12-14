<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

require_once(__DIR__ . "/../includes/session.inc.php");
require_once(__DIR__ . "/../includes/auth.inc.php");
require_once(__DIR__ . "/../includes/roles.inc.php");
require_once(__DIR__ . "/../includes/db.inc.php");
require_once(__DIR__ . "/../includes/fonctions.inc.php");

require_role(["responsable", "accueil", "responsable_boutique", "comptable"]);

$conn = db_connect();

$boutique   = trim($_GET["boutique"] ?? "");
$date_jour  = trim($_GET["date_jour"] ?? "");
$date_debut = trim($_GET["date_debut"] ?? "");
$date_fin   = trim($_GET["date_fin"] ?? "");
$vue        = trim($_GET["vue"] ?? "detail");

$user_zone = $_SESSION["id_zone"] ?? "";
$is_rb = has_role(["responsable_boutique"]);

$boutique_bind   = ($boutique === "") ? null : $boutique;
$date_jour_bind  = ($date_jour === "") ? null : $date_jour;
$date_debut_bind = ($date_debut === "") ? null : $date_debut;
$date_fin_bind   = ($date_fin === "") ? null : $date_fin;

/* =========================================================
   Requête détail
========================================================= */
$sqlDetail = "SELECT b.id_boutique,
                     b.nom_boutique,
                     b.type_boutique,
                     z.id_zone,
                     z.nom_zone,
                     r.id_perso,
                     p.pren_perso,
                     p.nom_perso,
                     r.chiffre_affaire,
                     TO_CHAR(r.date_jour, 'DD/MM/YYYY') AS date_jour
              FROM renseigner r
              JOIN boutique b ON r.id_boutique = b.id_boutique
              JOIN personnel p ON r.id_perso = p.id_perso
              LEFT JOIN associer a ON b.id_boutique = a.id_boutique
              LEFT JOIN zone z ON a.id_zone = z.id_zone
              WHERE (:boutique IS NULL
                     OR LOWER(b.nom_boutique) LIKE '%' || LOWER(:boutique) || '%'
                     OR LOWER(r.id_boutique) LIKE '%' || LOWER(:boutique) || '%')
                AND (:date_jour IS NULL
                     OR TO_CHAR(r.date_jour, 'YYYY-MM-DD') = :date_jour)
                AND (:date_debut IS NULL
                     OR TRUNC(r.date_jour) >= TO_DATE(:date_debut, 'YYYY-MM-DD'))
                AND (:date_fin IS NULL
                     OR TRUNC(r.date_jour) <= TO_DATE(:date_fin, 'YYYY-MM-DD'))";

if ($is_rb) {
    $sqlDetail .= " AND a.id_zone = :user_zone";
}

$sqlDetail .= " ORDER BY r.date_jour DESC, b.nom_boutique";

/* =========================================================
   Requête agrégée par boutique
========================================================= */
$sqlAgregee = "SELECT b.id_boutique,
                      b.nom_boutique,
                      b.type_boutique,
                      z.id_zone,
                      z.nom_zone,
                      NVL(SUM(r.chiffre_affaire), 0) AS ca_total,
                      COUNT(r.date_jour) AS nb_saisies,
                      NVL(AVG(r.chiffre_affaire), 0) AS moyenne_ca
               FROM boutique b
               LEFT JOIN renseigner r ON b.id_boutique = r.id_boutique
               LEFT JOIN associer a ON b.id_boutique = a.id_boutique
               LEFT JOIN zone z ON a.id_zone = z.id_zone
               WHERE (:boutique IS NULL
                      OR LOWER(b.nom_boutique) LIKE '%' || LOWER(:boutique) || '%'
                      OR LOWER(b.id_boutique) LIKE '%' || LOWER(:boutique) || '%')
                 AND (:date_jour IS NULL
                      OR TO_CHAR(r.date_jour, 'YYYY-MM-DD') = :date_jour)
                 AND (:date_debut IS NULL
                      OR TRUNC(r.date_jour) >= TO_DATE(:date_debut, 'YYYY-MM-DD'))
                 AND (:date_fin IS NULL
                      OR TRUNC(r.date_jour) <= TO_DATE(:date_fin, 'YYYY-MM-DD'))";

if ($is_rb) {
    $sqlAgregee .= " AND a.id_zone = :user_zone";
}

$sqlAgregee .= " GROUP BY b.id_boutique, b.nom_boutique, b.type_boutique, z.id_zone, z.nom_zone
                 ORDER BY b.id_boutique";

/* =========================================================
   Requête mensuelle
========================================================= */
$sqlMensuelle = "SELECT TO_CHAR(r.date_jour, 'MM/YYYY') AS mois_affiche,
                        TO_CHAR(r.date_jour, 'YYYY-MM') AS mois_tri,
                        NVL(SUM(r.chiffre_affaire), 0) AS total_mois,
                        COUNT(r.date_jour) AS nb_saisies,
                        NVL(AVG(r.chiffre_affaire), 0) AS moyenne_mois
                 FROM renseigner r
                 JOIN boutique b ON r.id_boutique = b.id_boutique
                 LEFT JOIN associer a ON b.id_boutique = a.id_boutique
                 WHERE (:boutique IS NULL
                        OR LOWER(b.nom_boutique) LIKE '%' || LOWER(:boutique) || '%'
                        OR LOWER(b.id_boutique) LIKE '%' || LOWER(:boutique) || '%')
                   AND (:date_jour IS NULL
                        OR TO_CHAR(r.date_jour, 'YYYY-MM-DD') = :date_jour)
                   AND (:date_debut IS NULL
                        OR TRUNC(r.date_jour) >= TO_DATE(:date_debut, 'YYYY-MM-DD'))
                   AND (:date_fin IS NULL
                        OR TRUNC(r.date_jour) <= TO_DATE(:date_fin, 'YYYY-MM-DD'))";

if ($is_rb) {
    $sqlMensuelle .= " AND a.id_zone = :user_zone";
}

$sqlMensuelle .= " GROUP BY TO_CHAR(r.date_jour, 'MM/YYYY'), TO_CHAR(r.date_jour, 'YYYY-MM')
                   ORDER BY TO_CHAR(r.date_jour, 'YYYY-MM') DESC";

/* =========================================================
   Choix de la vue
========================================================= */
if ($vue === "agregee") {
    $stmt = oci_parse($conn, $sqlAgregee);
} elseif ($vue === "mensuelle") {
    $stmt = oci_parse($conn, $sqlMensuelle);
} else {
    $stmt = oci_parse($conn, $sqlDetail);
    $vue = "detail";
}

/* =========================================================
   Bind commun
========================================================= */
oci_bind_by_name($stmt, ":boutique", $boutique_bind);
oci_bind_by_name($stmt, ":date_jour", $date_jour_bind);
oci_bind_by_name($stmt, ":date_debut", $date_debut_bind);
oci_bind_by_name($stmt, ":date_fin", $date_fin_bind);

if ($is_rb) {
    oci_bind_by_name($stmt, ":user_zone", $user_zone);
}

if (!oci_execute($stmt)) {
    $e = oci_error($stmt);
    die("Erreur SQL : " . h($e["message"]));
}

/* =========================================================
   Statistiques
========================================================= */

/* Total journalier :
   - si date_jour est saisie => total de cette date
   - sinon => total du jour courant
*/
$sqlStatsJour = "SELECT NVL(SUM(r.chiffre_affaire), 0) AS total_journalier
                 FROM renseigner r
                 JOIN boutique b ON r.id_boutique = b.id_boutique
                 LEFT JOIN associer a ON b.id_boutique = a.id_boutique
                 WHERE (:boutique IS NULL
                        OR LOWER(b.nom_boutique) LIKE '%' || LOWER(:boutique) || '%'
                        OR LOWER(b.id_boutique) LIKE '%' || LOWER(:boutique) || '%')";

if ($date_jour !== "") {
    $sqlStatsJour .= " AND TO_CHAR(r.date_jour, 'YYYY-MM-DD') = :date_jour";
} else {
    $sqlStatsJour .= " AND TRUNC(r.date_jour) = TRUNC(SYSDATE)";
}

if ($is_rb) {
    $sqlStatsJour .= " AND a.id_zone = :user_zone";
}

$stmtStatsJour = oci_parse($conn, $sqlStatsJour);
oci_bind_by_name($stmtStatsJour, ":boutique", $boutique_bind);

if ($date_jour !== "") {
    oci_bind_by_name($stmtStatsJour, ":date_jour", $date_jour_bind);
}

if ($is_rb) {
    oci_bind_by_name($stmtStatsJour, ":user_zone", $user_zone);
}

oci_execute($stmtStatsJour);
$statsJour = oci_fetch_assoc($stmtStatsJour);
$total_journalier = (float)($statsJour["TOTAL_JOURNALIER"] ?? 0);

/* Total période filtrée */
$sqlStatsPeriode = "SELECT NVL(SUM(r.chiffre_affaire), 0) AS total_periode
                    FROM renseigner r
                    JOIN boutique b ON r.id_boutique = b.id_boutique
                    LEFT JOIN associer a ON b.id_boutique = a.id_boutique
                    WHERE (:boutique IS NULL
                           OR LOWER(b.nom_boutique) LIKE '%' || LOWER(:boutique) || '%'
                           OR LOWER(b.id_boutique) LIKE '%' || LOWER(:boutique) || '%')
                      AND (:date_jour IS NULL
                           OR TO_CHAR(r.date_jour, 'YYYY-MM-DD') = :date_jour)
                      AND (:date_debut IS NULL
                           OR TRUNC(r.date_jour) >= TO_DATE(:date_debut, 'YYYY-MM-DD'))
                      AND (:date_fin IS NULL
                           OR TRUNC(r.date_jour) <= TO_DATE(:date_fin, 'YYYY-MM-DD'))";

if ($is_rb) {
    $sqlStatsPeriode .= " AND a.id_zone = :user_zone";
}

$stmtStatsPeriode = oci_parse($conn, $sqlStatsPeriode);
oci_bind_by_name($stmtStatsPeriode, ":boutique", $boutique_bind);
oci_bind_by_name($stmtStatsPeriode, ":date_jour", $date_jour_bind);
oci_bind_by_name($stmtStatsPeriode, ":date_debut", $date_debut_bind);
oci_bind_by_name($stmtStatsPeriode, ":date_fin", $date_fin_bind);

if ($is_rb) {
    oci_bind_by_name($stmtStatsPeriode, ":user_zone", $user_zone);
}

oci_execute($stmtStatsPeriode);
$statsPeriode = oci_fetch_assoc($stmtStatsPeriode);
$total_periode = (float)($statsPeriode["TOTAL_PERIODE"] ?? 0);

/* Total mensuel courant */
$sqlStatsMois = "SELECT NVL(SUM(r.chiffre_affaire), 0) AS total_mensuel
                 FROM renseigner r
                 JOIN boutique b ON r.id_boutique = b.id_boutique
                 LEFT JOIN associer a ON b.id_boutique = a.id_boutique
                 WHERE (:boutique IS NULL
                        OR LOWER(b.nom_boutique) LIKE '%' || LOWER(:boutique) || '%'
                        OR LOWER(b.id_boutique) LIKE '%' || LOWER(:boutique) || '%')
                   AND TO_CHAR(r.date_jour, 'YYYY-MM') = TO_CHAR(SYSDATE, 'YYYY-MM')";

if ($is_rb) {
    $sqlStatsMois .= " AND a.id_zone = :user_zone";
}

$stmtStatsMois = oci_parse($conn, $sqlStatsMois);
oci_bind_by_name($stmtStatsMois, ":boutique", $boutique_bind);

if ($is_rb) {
    oci_bind_by_name($stmtStatsMois, ":user_zone", $user_zone);
}

oci_execute($stmtStatsMois);
$statsMois = oci_fetch_assoc($stmtStatsMois);
$total_mensuel = (float)($statsMois["TOTAL_MENSUEL"] ?? 0);

/* Total annuel courant */
$sqlStatsAnnee = "SELECT NVL(SUM(r.chiffre_affaire), 0) AS total_annuel
                  FROM renseigner r
                  JOIN boutique b ON r.id_boutique = b.id_boutique
                  LEFT JOIN associer a ON b.id_boutique = a.id_boutique
                  WHERE (:boutique IS NULL
                         OR LOWER(b.nom_boutique) LIKE '%' || LOWER(:boutique) || '%'
                         OR LOWER(b.id_boutique) LIKE '%' || LOWER(:boutique) || '%')
                    AND TO_CHAR(r.date_jour, 'YYYY') = TO_CHAR(SYSDATE, 'YYYY')";

if ($is_rb) {
    $sqlStatsAnnee .= " AND a.id_zone = :user_zone";
}

$stmtStatsAnnee = oci_parse($conn, $sqlStatsAnnee);
oci_bind_by_name($stmtStatsAnnee, ":boutique", $boutique_bind);

if ($is_rb) {
    oci_bind_by_name($stmtStatsAnnee, ":user_zone", $user_zone);
}

oci_execute($stmtStatsAnnee);
$statsAnnee = oci_fetch_assoc($stmtStatsAnnee);
$total_annuel = (float)($statsAnnee["TOTAL_ANNUEL"] ?? 0);

$page_title = "Boutiques – Chiffre d'affaires";
require_once(__DIR__ . "/../includes/header.inc.php");
?>

<h2>Analyse du chiffre d'affaires des boutiques</h2>

<?php if (isset($_GET["added"]) && $_GET["added"] == "1"): ?>
    <div class="message success">Boutique / chiffre d’affaires ajouté avec succès.</div>
<?php endif; ?>

<?php if (isset($_GET["updated"]) && $_GET["updated"] == "1"): ?>
    <div class="message success">Boutique / chiffre d’affaires modifié avec succès.</div>
<?php endif; ?>

<?php if (isset($_GET["deleted"]) && $_GET["deleted"] == "1"): ?>
    <div class="message success">Boutique supprimée avec succès.</div>
<?php endif; ?>

<?php if (isset($_GET["error"]) && $_GET["error"] === "missing_id"): ?>
    <div class="message error">Impossible de supprimer : identifiant boutique manquant.</div>
<?php endif; ?>

<?php if (isset($_GET["error"]) && $_GET["error"] === "not_found"): ?>
    <div class="message error">Impossible de supprimer : boutique introuvable.</div>
<?php endif; ?>

<div class="info-box" style="margin-bottom:20px;">
    <p><strong>Total journalier :</strong>
        <?= h(number_format($total_journalier, 2, ',', ' ')) ?> €
        <?php if ($date_jour !== ""): ?>
            (pour le <?= h($date_jour) ?>)
        <?php else: ?>
            (aujourd’hui)
        <?php endif; ?>
    </p>

    <p><strong>Total de la période filtrée :</strong> <?= h(number_format($total_periode, 2, ',', ' ')) ?> €</p>
    <p><strong>Total mensuel :</strong> <?= h(number_format($total_mensuel, 2, ',', ' ')) ?> €</p>
    <p><strong>Total annuel :</strong> <?= h(number_format($total_annuel, 2, ',', ' ')) ?> €</p>

    <?php if ($is_rb): ?>
        <p><strong>Zone concernée :</strong> <?= h($_SESSION["nom_zone"] ?? "") ?></p>
    <?php endif; ?>
</div>

<form method="get" action="">
    <input type="hidden" name="vue" value="<?= h($vue) ?>">

    <label for="boutique">Boutique</label>
    <input type="text" name="boutique" id="boutique" value="<?= h($boutique) ?>">

    <label for="date_jour">Date exacte</label>
    <input type="date" name="date_jour" id="date_jour" value="<?= h($date_jour) ?>">

    <label for="date_debut">Date début</label>
    <input type="date" name="date_debut" id="date_debut" value="<?= h($date_debut) ?>">

    <label for="date_fin">Date fin</label>
    <input type="date" name="date_fin" id="date_fin" value="<?= h($date_fin) ?>">

    <button type="submit">Rechercher</button>
    <a class="btn" href="liste.php">Réinitialiser</a>
</form>

<div style="margin-top:20px; display:flex; gap:10px; flex-wrap:wrap; align-items:center;">
    <a class="btn <?= $vue === 'detail' ? 'btn-active' : '' ?>"
       href="liste.php?vue=detail&boutique=<?= urlencode($boutique) ?>&date_jour=<?= urlencode($date_jour) ?>&date_debut=<?= urlencode($date_debut) ?>&date_fin=<?= urlencode($date_fin) ?>">
        Vue détaillée
    </a>

    <a class="btn <?= $vue === 'agregee' ? 'btn-active' : '' ?>"
       href="liste.php?vue=agregee&boutique=<?= urlencode($boutique) ?>&date_jour=<?= urlencode($date_jour) ?>&date_debut=<?= urlencode($date_debut) ?>&date_fin=<?= urlencode($date_fin) ?>">
        Vue par boutique (CA total)
    </a>

    <a class="btn <?= $vue === 'mensuelle' ? 'btn-active' : '' ?>"
       href="liste.php?vue=mensuelle&boutique=<?= urlencode($boutique) ?>&date_jour=<?= urlencode($date_jour) ?>&date_debut=<?= urlencode($date_debut) ?>&date_fin=<?= urlencode($date_fin) ?>">
        Vue mensuelle
    </a>

    <?php if (has_role(["responsable", "responsable_boutique"])): ?>
        <a class="btn" href="ajouter.php" style="margin-left:auto;">+ Ajouter une saisie / boutique</a>
    <?php endif; ?>
</div>

<?php if ($vue === "detail"): ?>

    <table style="margin-top:20px;">
        <tr>
            <th>ID boutique</th>
            <th>Nom</th>
            <th>Type</th>
            <th>Zone</th>
            <th>Personnel</th>
            <th>Chiffre d'affaires</th>
            <th>Date</th>
            <?php if (has_role(["responsable", "responsable_boutique"])): ?>
                <th>Actions</th>
            <?php endif; ?>
        </tr>

        <?php
        $nb = 0;
        $total = 0;
        while ($row = oci_fetch_assoc($stmt)):
            $nb++;
            $total += (float)$row["CHIFFRE_AFFAIRE"];
        ?>
            <tr>
                <td><?= h($row["ID_BOUTIQUE"]) ?></td>
                <td><?= h($row["NOM_BOUTIQUE"]) ?></td>
                <td><?= h($row["TYPE_BOUTIQUE"]) ?></td>
                <td><?= h($row["NOM_ZONE"]) ?> (<?= h($row["ID_ZONE"]) ?>)</td>
                <td><?= h($row["PREN_PERSO"]) ?> <?= h($row["NOM_PERSO"]) ?> (<?= h($row["ID_PERSO"]) ?>)</td>
                <td><?= h($row["CHIFFRE_AFFAIRE"]) ?></td>
                <td><?= h($row["DATE_JOUR"]) ?></td>
                <?php if (has_role(["responsable", "responsable_boutique"])): ?>
                    <td>
                        <a href="modifier.php?id=<?= urlencode($row["ID_BOUTIQUE"]) ?>">Modifier</a>
                        <?php if (has_role(["responsable"])): ?>
                            | <a href="supprimer.php?id=<?= urlencode($row["ID_BOUTIQUE"]) ?>"
                                 onclick="return confirm('Voulez-vous vraiment supprimer cette boutique ?');">
                                 Supprimer
                              </a>
                        <?php endif; ?>
                    </td>
                <?php endif; ?>
            </tr>
        <?php endwhile; ?>
    </table>

    <?php if ($nb > 0): ?>
        <div class="info-box" style="margin-top:15px;">
            <p><strong>Total affiché :</strong> <?= h(number_format($total, 2, ',', ' ')) ?> €</p>
        </div>
    <?php else: ?>
        <div class="message error" style="margin-top:20px;">Aucun chiffre d'affaires trouvé.</div>
    <?php endif; ?>

<?php elseif ($vue === "agregee"): ?>

    <table style="margin-top:20px;">
        <tr>
            <th>ID boutique</th>
            <th>Nom</th>
            <th>Type</th>
            <th>Zone</th>
            <th>CA total</th>
            <th>Nombre de saisies</th>
            <th>Moyenne</th>
            <?php if (has_role(["responsable", "responsable_boutique"])): ?>
                <th>Actions</th>
            <?php endif; ?>
        </tr>

        <?php
        $nb = 0;
        $grand_total = 0;
        while ($row = oci_fetch_assoc($stmt)):
            $nb++;
            $ca = (float)($row["CA_TOTAL"] ?? 0);
            $grand_total += $ca;
        ?>
            <tr>
                <td><?= h($row["ID_BOUTIQUE"]) ?></td>
                <td><?= h($row["NOM_BOUTIQUE"]) ?></td>
                <td><?= h($row["TYPE_BOUTIQUE"]) ?></td>
                <td><?= h($row["NOM_ZONE"]) ?> (<?= h($row["ID_ZONE"]) ?>)</td>
                <td><?= h(number_format($ca, 2, ',', ' ')) ?> €</td>
                <td><?= h($row["NB_SAISIES"]) ?></td>
                <td><?= h(number_format((float)$row["MOYENNE_CA"], 2, ',', ' ')) ?> €</td>
                <?php if (has_role(["responsable", "responsable_boutique"])): ?>
                    <td>
                        <a href="modifier.php?id=<?= urlencode($row["ID_BOUTIQUE"]) ?>">Modifier</a>
                        <?php if (has_role(["responsable"])): ?>
                            | <a href="supprimer.php?id=<?= urlencode($row["ID_BOUTIQUE"]) ?>"
                                 onclick="return confirm('Voulez-vous vraiment supprimer cette boutique ?');">
                                 Supprimer
                              </a>
                        <?php endif; ?>
                    </td>
                <?php endif; ?>
            </tr>
        <?php endwhile; ?>
    </table>

    <?php if ($nb > 0): ?>
        <div class="info-box" style="margin-top:15px;">
            <p><strong>Total général :</strong> <?= h(number_format($grand_total, 2, ',', ' ')) ?> €</p>
        </div>
    <?php else: ?>
        <div class="message error" style="margin-top:20px;">Aucun résultat trouvé.</div>
    <?php endif; ?>

<?php else: ?>

    <table style="margin-top:20px;">
        <tr>
            <th>Mois</th>
            <th>Total mensuel</th>
            <th>Nombre de saisies</th>
            <th>Moyenne</th>
        </tr>

        <?php
        $nb = 0;
        $total_mois_global = 0;
        while ($row = oci_fetch_assoc($stmt)):
            $nb++;
            $montant = (float)($row["TOTAL_MOIS"] ?? 0);
            $total_mois_global += $montant;
        ?>
            <tr>
                <td><?= h($row["MOIS_AFFICHE"]) ?></td>
                <td><?= h(number_format($montant, 2, ',', ' ')) ?> €</td>
                <td><?= h($row["NB_SAISIES"]) ?></td>
                <td><?= h(number_format((float)$row["MOYENNE_MOIS"], 2, ',', ' ')) ?> €</td>
            </tr>
        <?php endwhile; ?>
    </table>

    <?php if ($nb > 0): ?>
        <div class="info-box" style="margin-top:15px;">
            <p><strong>Total des mois affichés :</strong> <?= h(number_format($total_mois_global, 2, ',', ' ')) ?> €</p>
        </div>
    <?php else: ?>
        <div class="message error" style="margin-top:20px;">Aucun résultat mensuel trouvé.</div>
    <?php endif; ?>

<?php endif; ?>

<?php
oci_free_statement($stmt);
oci_free_statement($stmtStatsJour);
oci_free_statement($stmtStatsPeriode);
oci_free_statement($stmtStatsMois);
oci_free_statement($stmtStatsAnnee);
oci_close($conn);
require_once(__DIR__ . "/../includes/footer.inc.php");
?>
