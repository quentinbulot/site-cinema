<?php

/**
 * Page de modification des films.
 *
 * Ce script sécurisé (réservé aux administrateurs) permet de mettre à jour 
 * les informations d'un film existant. Il intègre une vérification pour s'assurer
 * que le nouveau numéro de visa saisi n'entre pas en conflit avec un autre film 
 * déjà enregistré dans la base. Les données sont protégées contre les injections SQL.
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

// supression du film selectionner
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action_supprimer'])) {
    $ancien_visa = htmlspecialchars(trim($_POST['ancien_visa'] ?? ''));

    if ($ancien_visa !== '') {
        try {
            $sql_del = "delete from Film where visa = :visa";
            $stmt_del = $maconnexion->prepare($sql_del);
            $stmt_del->execute(['visa' => $ancien_visa]);
            $messageModification = "success_delete";
        } catch (PDOException $e) {
            $messageModification = "error_sql";
        }
    }
}

if ($messageModification === "success_delete") {
    echo '<p style="color:green; font-weight:bold;">Le film a été supprimé avec succès !</p>';
}



if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action_modifier'])) {

    // on récupère l'identifiant (clé primaire) du film avant modification 
    // pour savoir quelle ligne mettre à jour dans la base
    $ancien_visa = htmlspecialchars(trim($_POST['ancien_visa'] ?? ''));

    // on récupère les nouvelles valeurs du formulaire
    $visa = htmlspecialchars(trim($_POST['visa'] ?? ''));
    $nom = htmlspecialchars(trim($_POST['nom'] ?? ''));
    $duree = htmlspecialchars(trim($_POST['duree'] ?? ''));
    $id_real = intval($_POST['id_real'] ?? 0);
    $id_genre = intval($_POST['id_genre'] ?? 0);
    $annee = intval($_POST['annee'] ?? 0);
    $resume = htmlspecialchars(trim($_POST['resume'] ?? ''));

    // vérification basique des champs requis
    if ($ancien_visa === '' || $visa === '' || $nom === '' || $duree === '' || $id_real <= 0 || $id_genre <= 0 || $annee <= 0) {
        $messageModification = "error_champs";
    } else {
        try {
            $doublon = false;

            // si l'utilisateure modifi le numéro de visa, on doit vérifier que ce nouveau visa 
            // n'est pas déjà pris par un autre film dans la base
            if ($visa !== $ancien_visa) {
                /** @var string $sql_verif Requête pour vérifier si le nouveau numéro de visa est déjà utilisé */
                $sql_verif = "select count(*) from Film where visa = :nouveau_visa";
                $stmt_verif = $maconnexion->prepare($sql_verif);
                $stmt_verif->execute(['nouveau_visa' => $visa]);

                if ($stmt_verif->fetchColumn() > 0) {
                    $messageModification = "error_visa_existant";
                    $doublon = true;
                }
            }

            // s'il n'y a pas de problèmes de doublon de visa, on fait la modification
            if (!$doublon) {
                    // requête UPDATE pour la table Film
                /** @var string $sql_up Requête de mise à jour (UPDATE) des informations du film */
                $sql_up = "update Film 
                               set visa = :visa, 
                                   nom = :nom, 
                                   duree = :duree, 
                                   id_real = :id_real, 
                                   id_genre = :id_genre, 
                                   annee = :annee, 
                                   resume = :resume 
                               where visa = :ancien_visa";

                $stmt_up = $maconnexion->prepare($sql_up);
                $stmt_up->execute([
                    'visa'        => $visa,
                    'nom'         => $nom,
                    'duree'       => $duree,
                    'id_real'     => $id_real,
                    'id_genre'    => $id_genre,
                    'annee'       => $annee,
                    'resume'      => $resume,
                    'ancien_visa' => $ancien_visa
                ]);

                $messageModification = "success";
            }
        } catch (PDOException $e) {
            $messageModification = "error_sql";
        }
    }
}

$films = [];
$realisateurs = [];
$genres = [];

try {
    // récupération de tous les films pour la liste de sélection principale
    $films = $maconnexion->query("select visa, nom, duree, id_real, id_genre, annee, resume from Film order by nom ASC");
    $films = $films->fetchAll(PDO::FETCH_ASSOC);

    // récupération des réalisateurs pour le menu déroulant
    $realisateurs = $maconnexion->query("select id_real, nom, prenom from Realisateur order by nom ASC");
    $realisateurs = $realisateurs->fetchAll(PDO::FETCH_ASSOC);

    // récupération des genres pour le menu déroulant
    $genres = $maconnexion->query("select id_genre, nom_genre from Genre order by nom_genre ASC");
    $genres = $genres->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    // listes vides en cas de panne
}
?>
<!DOCTYPE html>
<html lang="fr">
<?php
$titre_page = "Modification - Films";
$page_active = 'films';
$css_page = "insertion.css";
include '../head.php';
?>

<body>
    <script type="text/javascript">
        // fonction qui remplit automatique les champs lorsqu'un film est sélectionné
        function dispatcherAnciennesValeurs(selectElement) {
            if (selectElement.value === "") return;

            // je sépare la chaîne de texte à chaque '|'
            const donnees = selectElement.value.split('|');

            // permet de remplacer chaques champ de texte parr les anciennes données
            document.getElementById('ancien_visa').value = donnees[0];
            document.getElementById('visa').value = donnees[0];
            document.getElementById('nom').value = donnees[1];
            document.getElementById('duree').value = donnees[2];
            document.getElementById('id_real').value = donnees[3];
            document.getElementById('id_genre').value = donnees[4];
            document.getElementById('annee').value = donnees[5];
            document.getElementById('resume').value = donnees[6];
        }
    </script>
    <?php include 'header.php'; ?>
    <main>
        <h1 class="visible">Modification > Films</h1>
        <section>
            <?php
            if ($messageModification === "success") {
                echo '<p style="color:green; font-weight:bold;">Le film a été modifié avec succès !</p>';
            } elseif ($messageModification === "error_visa_existant") {
                echo '<p style="color:red; font-weight:bold;">Erreur : Ce numéro de visa est déjà utilisé par un autre film.</p>';
            } elseif ($messageModification === "error_champs" || $messageModification === "error_sql") {
                echo '<p style="color:red; font-weight:bold;">Erreur lors de la modification. Vérifiez les champs.</p>';
            }
            ?>

            <form action="" method="POST">

                <label for="film_select">Sélectionner le film à modifier</label>
                <select id="film_select" onchange="dispatcherAnciennesValeurs(this)" required>
                    <option value="" disabled selected>-- Choisir un film existant --</option>
                    <?php
                    foreach ($films as $f) {
                        // pour que les caractères spéciaux ne soit pas retranscrit bizarement 
                        $nom_propre = htmlspecialchars_decode($f['nom'], ENT_QUOTES);
                        $resume_propre = htmlspecialchars_decode($f['resume'], ENT_QUOTES);

                        // séparateur pour que ce soit plus propre
                        $valeurs_groupees = $f['visa'] . '|' . $nom_propre . '|' . $f['duree'] . '|' . $f['id_real'] . '|' . $f['id_genre'] . '|' . $f['annee'] . '|' . $resume_propre;

                        // affiche la balise option
                        echo '<option value="' . htmlspecialchars($valeurs_groupees, ENT_QUOTES) . '">';
                        echo htmlspecialchars($f['nom']) . ' (Visa: ' . htmlspecialchars($f['visa']) . ')';
                        echo '</option>';
                    }
                    ?>
                </select>

                <input type="hidden" name="ancien_visa" id="ancien_visa">

                <hr style="margin: 20px 0; border: 0; border-top: 1px dotted #ccc;">
                <p style="font-style: italic; color: #555;">Saisissez ci-dessous les nouvelles valeurs :</p>

                <label for="visa">Visa</label>
                <input type="number" id="visa" name="visa" required>

                <label for="nom">Nom du film</label>
                <input type="text" id="nom" name="nom" required>

                <label for="duree">Durée (en minutes)</label>
                <input type="number" id="duree" name="duree" required>

                <label for="id_real">Réalisateur</label>
                <select id="id_real" name="id_real" required>
                    <option value="" disabled selected>Sélectionnez le réalisateur</option>
                    <?php
                    foreach ($realisateurs as $r) {
                        echo '<option value="' . htmlspecialchars($r['id_real']) . '">';
                        echo htmlspecialchars($r['prenom'] . ' ' . $r['nom']);
                        echo '</option>';
                    }
                    ?>
                </select>

                <label for="id_genre">Genre</label>
                <select id="id_genre" name="id_genre" required>
                    <option value="" disabled selected>Sélectionnez le genre</option>
                    <?php
                    foreach ($genres as $g) {
                        echo '<option value="' . htmlspecialchars($g['id_genre']) . '">';
                        echo htmlspecialchars($g['nom_genre']);
                        echo '</option>';
                    }
                    ?>
                </select>

                <label for="annee">Année</label>
                <input type="number" id="annee" name="annee" required>

                <label for="resume">Résumé</label>
                <textarea id="resume" name="resume" rows="5" required></textarea>

                <fieldset>
                    <input type="submit" name="action_modifier" id="submit" value="Enregistrer les modifications">
                    <input type="submit" name="action_supprimer" value="Supprimer ce film" style="background-color: #cc0000; color: white; margin-left: 10px;" onclick="return confirm('Êtes-vous sûr de vouloir supprimer définitivement ce film ?');">
                    <input type="reset" value="Effacer" id="reset">
                </fieldset>
            </form>
        </section>
    </main>
    <?php include 'footer.php'; ?>
</body>

</html>