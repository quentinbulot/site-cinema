<?php

/**
 * Page de modification des salles de cinéma.
 *
 * Ce script administrateur permet de mettre à jour le numéro et la capacité d'une salle.
 * Avant d'exécuter la modification, il vérifie que le nouveau numéro de salle souhaité 
 * n'est pas déjà attribué à une autre salle afin de préserver l'intégrité de la base de données.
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

// supression de la salle selectionnée
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action_supprimer'])) {
    $ancien_num = intval($_POST['ancien_num'] ?? 0);

    if ($ancien_num > 0) {
        try {
            $sql_del = "delete from Salle where num = :num";
            $stmt_del = $maconnexion->prepare($sql_del);
            $stmt_del->execute(['num' => $ancien_num]);
            $messageModification = "success_delete";
        } catch (PDOException $e) {
            $messageModification = "error_sql";
        }
    }
}

if ($messageModification === "success_delete") {
    echo '<p style="color:green; font-weight:bold;">La salle a été supprimée avec succès !</p>';
}



if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action_modifier'])) {

    // on récupère l'identifiant (clé primaire) avant modification 
    $ancien_num = intval($_POST['ancien_num'] ?? 0);

    // on récupère les nouvelles valeurs issues du formulaire
    $num = intval($_POST['num'] ?? 0);
    $capacite = intval($_POST['capacite'] ?? 0);

    // vérification basique des champs requis
    if ($ancien_num <= 0 || $num <= 0 || $capacite <= 0) {
        $messageModification = "error_champs";
    } else {
        try {
            $doublon = false;

            // si l'utilisateur modifie le numéro de salle, on vérifie que le nouveau n'existe pas déjà
            if ($num !== $ancien_num) {
                $sql_verif = "select count(*) from salle where num = :nouveau_num";
                $stmt_verif = $maconnexion->prepare($sql_verif);
                $stmt_verif->execute(['nouveau_num' => $num]);

                if ($stmt_verif->fetchColumn() > 0) {
                    $messageModification = "error_num_existant";
                    $doublon = true;
                }
            }

            // s'il n'y a pas de problème de doublon, on fait la modification
            if (!$doublon) {
                // requête update pour la table salle en minuscule
                $sql_up = "update Salle 
                               set num = :num, 
                                   capacite = :capacite 
                               where num = :ancien_num";

                $stmt_up = $maconnexion->prepare($sql_up);
                $stmt_up->execute([
                    'num'         => $num,
                    'capacite'    => $capacite,
                    'ancien_num'  => $ancien_num
                ]);

                $messageModification = "success";
            }
        } catch (PDOException $e) {
            $messageModification = "error_sql";
        }
    }
}

$salles = [];

try {
    // récupération de toutes les salles pour la liste de sélection principale
    $salles = $maconnexion->query("select num, capacite from Salle order by num asc");
    $salles = $salles->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    // listes vides en cas de panne
}
?>
<!DOCTYPE html>
<html lang="fr">
<?php
$titre_page = "Modification - Salles";
$page_active = 'salles';
$css_page = "insertion.css";
include '../head.php';
?>

<body>
    <script type="text/javascript">
        // fonction qui remplit automatique les champs lorsqu'un film est sélectionné
        function dispatcherAnciennesValeurs(selectElement) {
            if (selectElement.value === "") return;

            // on coupe la chaîne de texte à chaque '|'
            const donnees = selectElement.value.split('|');

            // on met chaque morceau dans le bon champ de texte
            document.getElementById('ancien_num').value = donnees[0];
            document.getElementById('num').value = donnees[0];
            document.getElementById('capacite').value = donnees[1];
        }
    </script>
    <?php include 'header.php'; ?>
    <main>
        <h1 class="visible">Modification > Salles</h1>
        <section>
            <?php
            if ($messageModification === "success") {
                echo '<p>La salle a été modifiée avec succès !</p>';
            } elseif ($messageModification === "error_num_existant") {
                echo '<p>Erreur : Ce numéro de salle est déjà utilisé.</p>';
            } elseif ($messageModification === "error_champs" || $messageModification === "error_sql") {
                echo '<p>Erreur lors de la modification. Vérifiez les champs.</p>';
            }
            ?>

            <form action="" method="POST">

                <label for="salle_select">Sélectionner la salle à modifier</label>
                <select id="salle_select" onchange="dispatcherAnciennesValeurs(this)" required>
                    <option value="" disabled selected>-- Choisir une salle existante --</option>
                    <?php
                    foreach ($salles as $s) {
                        // séparateur pour que ce soit plus propre
                        $valeurs_groupees = $s['num'] . '|' . $s['capacite'];

                        // affiche la balise option
                        echo '<option value="' . htmlspecialchars($valeurs_groupees, ENT_QUOTES) . '">';
                        echo 'Salle n°' . htmlspecialchars($s['num']) . ' (Capacité: ' . htmlspecialchars($s['capacite']) . ')';
                        echo '</option>';
                    }
                    ?>
                </select>

                <input type="hidden" name="ancien_num" id="ancien_num">

                <hr style="margin: 20px 0; border: 0; border-top: 1px dotted #ccc;">
                <p style="font-style: italic; color: #555;">Saisissez ci-dessous les nouvelles valeurs :</p>

                <label for="num">Numéro de la salle</label>
                <input type="number" id="num" name="num" required>

                <label for="capacite">Capacité</label>
                <input type="number" id="capacite" name="capacite" required>

                <fieldset>
                    <input type="submit" name="action_modifier" id="submit" value="Enregistrer les modifications">
                    <input type="submit" name="action_supprimer" value="Supprimer cette salle" style="background-color: #cc0000; color: white; margin-left: 10px;" onclick="return confirm('Supprimer cette salle et toutes ses programmations ?');">
                    <input type="reset" value="Effacer" id="reset">
                </fieldset>
            </form>
        </section>
    </main>
    <?php include 'footer.php'; ?>
</body>

</html>