<?php

/**
 * Page de filtrage et d'affichage par genres.
 *
 * Ce script génère dynamiquement un formulaire contenant une liste déroulante
 * des genres cinématographiques récupérés depuis la base de données.
 * La soumission ou la sélection permet ensuite d'accéder aux films du genre sélectionné.
 *
 * @author Quentin BULOT
 * @version 1.0
 * @project SAÉ 203 - Concevoir un site web avec une base de données
 */

// ouverture de la session pour stocker les données de l'utilisateur
session_start();
?>
<!DOCTYPE html>
<html lang="fr">
<?php
$titre_page = "Affichage - Genres";  
$page_active = 'genres';
$css_page = "affich-genres.css"; 
$js_page = "genres.js";
include '../head.php';
?>

<body>
	<?php include 'header.php'; ?>
	<main>
		<h1>Affichage > Genres</h1>
		<section>
			<form action="affichage/detail-film.php" method="GET">
				<label for="selectGenre" class="invisible">Genre</label>
				<select name="selectGenre" id="selectGenre">
					<?php

					include_once("connexion.php");

					// récupération du genre : via l'url, sinon via la session
					if (isset($_GET['selectGenre'])) {
						$genre_selectionne = intval($_GET['selectGenre']);
						$_SESSION['selectGenre'] = $genre_selectionne; // on garde le choix initial
					} elseif (isset($_SESSION['selectGenre'])) {
						$genre_selectionne = intval($_SESSION['selectGenre']); // récupère le dernier choix mémorisé
					} else {
						$genre_selectionne = 0;
					}

					// requete sql
					$rq = "select id_genre, nom_genre from Genre order by nom_genre asc";
					$stmt = $maconnexion->query($rq);
					$listes = $stmt->fetchAll(PDO::FETCH_ASSOC);

					// par défaut (désactivée, et sélectionnée uniquement si aucun genre n'est choisi)
					echo '<option value="defaut" disabled="disabled"';
					if ($genre_selectionne == 0) {
						echo ' selected="selected"';
					}
					echo '>Sélectionnez un genre</option>';

					// creation d'un uboucle pour afficher les genres de la BDD
					foreach ($listes as $liste) {
						echo '<option value="';
						echo $liste['id_genre'];
						echo '"';
						if ($liste['id_genre'] == $genre_selectionne) {
							echo ' selected="selected"';
						}
						echo '>';
						echo $liste['nom_genre'];
						echo '</option>';
					}

					?>
				</select>

				<select name="selectFilm" id="selectFilm">
					<?php

					// option par défaut du film
					echo '<option value="defaut" disabled="disabled"';
					if ($genre_selectionne == 0) {
						echo ' selected="selected"';
					}
					echo '>Sélectionnez un film</option>';

					// si genre choisi, on charge ses films associés
					if ($genre_selectionne > 0) {

						$rq_films = "select visa, nom from Film where id_genre = :genre order by nom asc";
						$stmt_films = $maconnexion->prepare($rq_films);
						$stmt_films->execute(array(":genre" => $genre_selectionne));
						$listes_films = $stmt_films->fetchAll(PDO::FETCH_ASSOC);

						foreach ($listes_films as $liste_f) {
							echo '<option value="';
							echo $liste_f['visa'];
							echo '">';
							echo $liste_f['nom'];
							echo '</option>';
						}
					}

					?>
				</select>
				<input type="submit" name="detail" value="Détail">
				<p></p>
			</form>
		</section>
	</main>
	<?php include 'footer.php'; ?>
</body>

</html>