<?php

/**
 * Page de modification des projections.
 *
 * Ce script permet à un administrateur de modifier les détails d'une séance (film, salle, date, heure).
 * Une vérification métier rigoureuse est effectuée pour empêcher la double réservation d'une salle
 * sur un même créneau horaire. Le script vérifie un intervalle de 2 heures, tout en prenant soin
 * d'exclure l'ancienne séance en cours de modification pour éviter les faux positifs.
 *
 * @author Quentin BULOT
 * @version 1.0
 * @project SAÉ 203 - Concevoir un site web avec une base de données
 */

session_start();

// redirection si U pas admin
if (!isset($_SESSION['login']) || !isset($_SESSION['statut']) || $_SESSION['statut'] !== 'admin') {
    header("Location: auth.php");
    exit();
}

include_once 'connexion.php';

$messageModification = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action_modifier'])) {

    // récupération des anciennes valeurs via le select
    if (!empty($_POST['projection_select'])) {
        $anciennes_valeurs = explode('|', $_POST['projection_select']);
        $ancien_num = intval($anciennes_valeurs[0] ?? 0);
        $ancienne_date = htmlspecialchars(trim($anciennes_valeurs[1] ?? ''));
        $ancienne_heure = htmlspecialchars(trim($anciennes_valeurs[2] ?? ''));
    } else {
        $ancien_num = 0;
        $ancienne_date = '';
        $ancienne_heure = '';
    }

    $visa = htmlspecialchars(trim($_POST['visa'] ?? ''));
    $numero_salle = intval($_POST['numero_salle'] ?? 0);
    $date_proj = htmlspecialchars(trim($_POST['date_proj'] ?? ''));
    $heure_debut = htmlspecialchars(trim($_POST['heure_debut'] ?? ''));

    if ($ancien_num <= 0 || $ancienne_date === '' || $ancienne_heure === '' || $visa === '' || $numero_salle <= 0 || $date_proj === '' || $heure_debut === '') {
        $messageModification = "error_champs";
    } else {
        try {
                // on exclut l'ancienne ligne qu'on est en train de modifier

            /** * @var string $sql_verif Requête vérifiant la disponibilité de la salle.
             * Elle s'assure qu'aucune autre séance ne se chevauche dans un intervalle de 2 heures,
             * en ignorant l'ancienne projection que l'on est justement en train de modifier.
             */
            $sql_verif = "select count(*) from Projection 
                            where num = :salle 
                            and date = :date_p 
                            and not (num = :anc_num and date = :anc_date and heure_debut = :anc_heure)
                            and (
                                (heure_debut <= :debut and date_add(heure_debut, interval 2 hour) > :debut)
                                or 
                                (heure_debut > :debut and heure_debut < date_add(:debut, interval 2 hour))
                            )";

            $stmt_verif = $maconnexion->prepare($sql_verif);
            $stmt_verif->execute([
                'salle'     => $numero_salle,
                'date_p'    => $date_proj,
                'debut'     => $heure_debut,
                'anc_num'   => $ancien_num,
                'anc_date'  => $ancienne_date,
                'anc_heure' => $ancienne_heure
            ]);

            if ($stmt_verif->fetchColumn() > 0) {
                $messageModification = "error_indisponible";
            } else {
                    // requête de mise à jour (UPDATE) basée sur les colonnes de la table

                /** @var string $sql_up Requête de mise à jour (UPDATE) de la projection */
                $sql_up = "update Projection 
                            set visa = :visa, num = :nouveau_num, date = :nouvelle_date, heure_debut = :nouveau_debut 
                            where num = :anc_num and date = :anc_date and heure_debut = :anc_heure";

                $stmt_up = $maconnexion->prepare($sql_up);
                $stmt_up->execute([
                    'visa' => $visa,
                    'nouveau_num' => $numero_salle,
                    'nouvelle_date' => $date_proj,
                    'nouveau_debut' => $heure_debut,
                    'anc_num' => $ancien_num,
                    'anc_date' => $ancienne_date,
                    'anc_heure' => $ancienne_heure
                ]);
                $messageModification = "success";
            }
        } catch (PDOException $e) {
            $messageModification = "error_sql";
        }
    }
}

$films  = [];
$salles = [];
$projections = [];

try {
    $films  = $maconnexion->query("select visa, nom from Film order by nom asc");
    $films = $films->fetchAll(PDO::FETCH_ASSOC);

    $salles = $maconnexion->query("select num from Salle order by num asc");
    $salles = $salles->fetchAll(PDO::FETCH_ASSOC);

    // requete pour afficher les projections existantes
    $projections = $maconnexion->query("select Projection.num, Projection.date, Projection.heure_debut, Film.nom 
                                            from Projection 
                                            inner join Film on Projection.visa = Film.visa 
                                            order by Projection.date desc, Projection.heure_debut desc");
    $projections = $projections->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    // listes vides en cas de pblm
}
?>
<!DOCTYPE html>
<html lang="fr">
<?php
$titre_page = "Modification - Projections";
$page_active = 'proj';
$css_page = "insertion.css";
include '../head.php';
?>

<body>
    <?php include 'header.php'; ?>
    <main>
        <h1 class="visible">Modification > Projections</h1>
        <section>
            <?php
            if ($messageModification === "success") {
                echo '<p style="color:green; font-weight:bold;">La projection a été modifiée avec succès !</p>';
            } elseif ($messageModification === "error_indisponible") {
                echo '<p style="color:red; font-weight:bold;">Erreur : La salle est déjà occupée par une autre séance sur ce créneau horaire.</p>';
            } elseif ($messageModification === "error_champs" || $messageModification === "error_sql") {
                echo '<p style="color:red; font-weight:bold;">Erreur lors de la modification. Vérifiez les champs.</p>';
            }
            ?>

            <form action="" method="POST">

                <label for="projection_select">Sélectionner la projection à modifier</label>
                <select id="projection_select" name="projection_select" required>
                    <option value="" disabled selected>-- Choisir une séance existante --</option>
                    <?php
                    foreach ($projections as $p) {
                        echo '<option value="' . htmlspecialchars($p['num'] . '|' . $p['date'] . '|' . $p['heure_debut']) . '">';
                        echo 'Film : ' . htmlspecialchars($p['nom']) . ' | Salle n°' . htmlspecialchars($p['num']) . ' | Le ' . htmlspecialchars($p['date']) . ' à ' . htmlspecialchars($p['heure_debut']);
                        echo '</option>';
                    }
                    ?>
                </select>

                <input type="hidden" name="ancien_num" id="ancien_num">
                <input type="hidden" name="ancienne_date" id="ancienne_date">
                <input type="hidden" name="ancienne_heure" id="ancienne_heure">

                <hr style="margin: 20px 0; border: 0; border-top: 1px dotted #ccc;">
                <p style="font-style: italic; color: #555;">Saisissez ci-dessous les nouvelles valeurs de remplacement :</p>

                <label for="visa">Nouveau Film</label>
                <select id="visa" name="visa" required>
                    <option value="" disabled selected>Sélectionnez le film</option>
                    <?php
                    foreach ($films as $f) {
                        echo '<option value="' . htmlspecialchars($f['visa']) . '">';
                        echo htmlspecialchars($f['nom']);
                        echo '</option>';
                    }
                    ?>
                </select>

                <label for="numero_salle">Nouvelle Salle</label>
                <select id="numero_salle" name="numero_salle" required>
                    <option value="" disabled selected>Sélectionnez la salle</option>
                    <?php
                    foreach ($salles as $s) {
                        echo '<option value="' . htmlspecialchars($s['num']) . '">';
                        echo 'Salle n°' . htmlspecialchars($s['num']);
                        echo '</option>';
                    }
                    ?>
                </select>

                <label for="date_proj">Nouvelle Date</label>
                <input type="date" id="date_proj" name="date_proj" required>

                <label for="heure_debut">Nouvelle Heure de début</label>
                <input type="time" id="heure_debut" name="heure_debut" required>

                <fieldset>
                    <input type="submit" name="action_modifier" id="submit" value="Enregistrer les modifications">
                    <input type="reset" value="Effacer" id="reset">
                </fieldset>
            </form>
        </section>
    </main>
    <?php include 'footer.php'; ?>
</body>

</html>