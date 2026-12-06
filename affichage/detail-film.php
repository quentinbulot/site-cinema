<?php

/**
 * Page d'affichage des détails d'un film.
 *
 * Ce script récupère et affiche les informations détaillées d'un film
 * (titre, réalisateur, genre, résumé) en se basant sur le paramètre
 * GET 'visa' ou 'selectFilm' transmis par l'URL.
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
$titre_page = "Détail - Films";  
$page_active = 'genres';
$css_page = "affich-detail.css"; 
include '../head.php';
?>

<body>
	<script>
		addEventListener('DOMContentLoaded', function() {
			let champs = document.querySelectorAll('main>section>form>input[type="text"]');
			for (let i of champs) i.setAttribute('readonly', 'readonly');
			champs = document.querySelectorAll('main>section>form>textarea');
			for (let i of champs) i.setAttribute('readonly', 'readonly');

			document.querySelector('header>nav>ul>li>a').addEventListener('click', function(event) {
				event.preventDefault();
				document.querySelector('main>section>form').submit();
			});
		});
	</script>
	<header>
		<nav>
			<ul>
				<li><a href="affichage/genres.php">&#9664;&ensp;Retour aux genres</a></li>
			</ul>
		</nav>
	</header>
	<main>
		<h1>Affichage > Genres > Détail Film</h1>
		<section>
			<form action="affichage/genres.php" method="GET">
				<?php

				include_once("connexion.php");

				// récupération du visa depuis l'URL
				$visa = isset($_GET['selectFilm']) ? intval($_GET['selectFilm']) : (isset($_GET['visa']) ? intval($_GET['visa']) : 1001);

				// requête pour la base de donnée
				$rq = "select Film.nom, Film.resume, Genre.nom_genre, Realisateur.nom as nom_real, Realisateur.prenom 
							from Film 
							left join Genre using(id_genre) 
							left join Realisateur using(id_real) 
							where Film.visa = :visa";

				$stmt = $maconnexion->prepare($rq);
				$stmt->execute(array(":visa" => $visa));
				$listes = $stmt->fetchAll(PDO::FETCH_ASSOC);

				foreach ($listes as $liste) {

					echo '<label for="nom">Intitulé</label>';
					echo '<input type="text" id="nom" name="nom" value="';
					echo $liste['nom'];
					echo '">';

					echo '<label for="genre">Genre</label>';
					echo '<input type="text" id="genre" name="genre" value="';
					echo $liste['nom_genre'];
					echo '">';

					echo '<label for="realis">Réalisateur</label>';
					echo '<input type="text" id="realis" name="realis" value="';
					echo $liste['prenom'] . " " . $liste['nom_real'];
					echo '">';

					echo '<label for="resume">Résumé</label>';
					echo '<textarea id="resume" name="resume">';
					echo $liste['resume'];
					echo '</textarea>';
				}

				?>

				<input type="submit" name="retour" value="Retour aux genres">
			</form>
		</section>
	</main>
	<?php include 'footer.php'; ?>
</body>

</html>