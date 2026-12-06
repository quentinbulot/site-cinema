<?php

/**
 * Page d'insertion d'un nouveau film.
 *
 * Ce script est protégé et strictement réservé aux administrateurs.
 * Il récupère les données soumises par le formulaire (POST), les sécurise contre
 * les failles XSS avec htmlspecialchars, et effectue l'insertion dans la base
 * de données via une requête préparée pour contrer les injections SQL.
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

// message de retour après tentative d'insertion
$messageInsertion = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    include_once 'connexion.php';

    $nom    = htmlspecialchars(trim($_POST['nom']    ?? ''));
    $visa   = htmlspecialchars(trim($_POST['visa']   ?? ''));
    $duree  = intval($_POST['duree']  ?? 0);
    $rea    = intval($_POST['rea']    ?? 0);
    $genre  = htmlspecialchars(trim($_POST['genre']  ?? ''));
    $resume = htmlspecialchars(trim($_POST['resume'] ?? ''));
    $annee = htmlspecialchars(trim($_POST['annee'] ?? 0));

    // verification qu'il n'y a aucunes erreurs
    if ($nom === '' || $visa === '' || $duree <= 0 || $rea <= 0 || $genre === '' || $annee === 0) {
        $messageInsertion = "error";
    } else {
        try {
            /** @var string $sql Requête d'insertion d'un nouveau film dans la table Film */
            $sql  = "insert into Film (visa, nom, duree, id_real, id_genre, annee, resume)
                     values (:visa, :nom, :duree, :id_real, :id_genre, :annee, :resume)";

            $stmt = $maconnexion->prepare($sql);

            $stmt->execute([
                'visa'     => $visa,
                'nom'      => $nom,
                'duree'    => $duree,
                'id_real'  => $rea,
                'id_genre' => $genre,
                'resume' => $resume,
                'annee' => $annee
            ]);
            $messageInsertion = "success";
        } catch (PDOException $e) {
            $messageInsertion = "error";
        }
    }
}

// création de listes pour les liste déroulante (select)
include_once 'connexion.php';
$realisateurs = [];
$genres       = [];

try {
    $stmtRea = $maconnexion->query("select id_real, nom, prenom from Realisateur order by nom, prenom");
    $realisateurs = $stmtRea->fetchAll();

    $stmtGenre = $maconnexion->query("select id_genre, nom_genre from Genre order by nom_genre");
    $genres = $stmtGenre->fetchAll();
} catch (PDOException $e) {
    // listes vides si erreur
}
?>
<!DOCTYPE html>
<html lang="fr">
<?php
$titre_page = "Insertion - Films";
$page_active = 'films';
$css_page = "insertion.css";
include '../head.php';
?>

<body>
    <?php include 'header.php'; ?>
    <main>
        <h1 class="visible">Insertion &gt; Films</h1>
        <section>

            <?php
            if ($messageInsertion === "success") {
                echo '<p style="color:green; font-weight:bold;">Film inséré avec succès !</p>';
            } elseif ($messageInsertion === "error") {
                echo `<p style="color:red; font-weight:bold;">Erreur lors de l'insertion. Vérifiez les champs et réessayez.</p>`;
            };
            ?>

            <form action="insertion/films.php" method="POST">

                <label for="nom">Nom</label>
                <input type="text" id="nom" name="nom" placeholder="Intitulé du film" minlength="1" maxlength="100" required>

                <label for="annee">Année</label>
                <input type="number" id="annee" name="annee" placeholder="Année du film" minlength="1" maxlength="4" required>

                <label for="visa">Visa</label>
                <input type="number" id="visa" name="visa" placeholder="Visa d'exploitation" minlength="1" maxlength="20" required pattern="[0-9A-Za-z\-]+" title="Lettres, chiffres et tirets uniquement">

                <label for="minutes">Durée</label>
                <span>
                    <input type="number" name="duree" id="minutes" class="verif" placeholder="ex : 90" min="1" max="600" required title="Durée en minutes (1 à 600)">
                    minutes
                </span>

                <label for="rea">Réalisateur</label>
                <select id="rea" name="rea" class="verif" required>
                    <option value="" disabled selected>Sélectionnez un réalisateur</option>
                    <?php
                    foreach ($realisateurs as $r) {
                        echo '<option value="' . htmlspecialchars($r['id_real']) . '">';
                        echo htmlspecialchars($r['prenom'] . ' ' . $r['nom']);
                        echo '</option>';
                    }
                    if (empty($realisateurs)) {
                        echo '<option value="1">Rea 1</option>';
                    }
                    ?>
                </select>
                <label for="genre">Genre</label>
                <select id="genre" name="genre" class="entities" required>
                    <option value="" disabled selected>Sélectionnez un genre</option>
                    <?php
                    foreach ($genres as $g) {
                        echo '<option value="' . htmlspecialchars($g['id_genre']) . '">';
                        echo htmlspecialchars($g['nom_genre']);
                        echo '</option>';
                    }
                    if (empty($genres)) {
                        echo '<option value="1">Action</option>';
                    }
                    ?>
                </select>

                <fieldset>
                    <input type="submit" id="submit" value="Insérer le film">
                    <input type="reset" value="Effacer" id="reset">
                </fieldset>
            </form>
        </section>
    </main>
    <?php include 'footer.php'; ?>
</body>

</html>