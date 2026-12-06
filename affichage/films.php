<?php

/**
 * Page d'affichage de la liste des films.
 *
 * Ce script interroge la base de données pour lister tous les films
 * avec leurs informations de base (titre, réalisateur, genres, durée, année).
 * L'affichage se fait sous forme d'un tableau HTML dynamique (filtrable et triable côté client).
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
$titre_page = "Affichage - Films";  
$page_active = 'films';
$css_page = "affich-tab.css"; 
$js_page = "tableaux.js";
include '../head.php';
?>

<body>
	<script>
		addEventListener('DOMContentLoaded', function() {

			// appel pour mise en place des écouteur sur les colonnes du tableau
			let tableau = document.querySelector('body>main>section>table');

			trier(tableau);

			// appel pour la recherche
			preparerRecherche(
				document.querySelector('#monSelect'),
				document.querySelector('#monInputRech'),
				document.querySelector('#btnReset'),
				tableau
			);

		});
	</script>
	<?php include 'header.php'; ?>
	<main>
		<h1 class="visible">Affichage > Films</h1>
		<section>
			<form>
				<input type="text" id="monInputRech" placeholder="Rechercher ..."><select id="monSelect"></select><button type="button" id="btnReset">Effacer</button>
			</form>
			<table>
				<thead>
					<tr>
						<th scope="col">Titre</th>
						<th scope="col">Réalisateur</th>
						<th scope="col">Genres</th>
						<th scope="col">Durée (min)</th>
						<th scope="col">Année</th>
					</tr>
				</thead>
				<tbody>
					<?php

					include_once("connexion.php");

					//connexion a la base de donnée + requete pour avoir les information de la table Salle
					$rq = "select Film.nom as nom_film, Realisateur.nom, Realisateur.prenom, Genre.nom_genre, Film.duree, Film.annee 
							from Film
							inner join Realisateur using(id_real) 
							inner join	 Genre USING(id_genre)";

					//exécution des requete
					$stmt = $maconnexion->query($rq);

					//liste des base de données
					$listes = $stmt->fetchAll(PDO::FETCH_ASSOC);

					foreach ($listes as $liste) {
						echo "<tr>";
						echo "<td>";
						echo  $liste['nom_film'];
						echo "</td>";

						echo "<td>";
						echo $liste['prenom'] . " " . $liste['nom'];
						echo "</td>";

						echo "<td>";
						echo $liste['nom_genre'];
						echo "</td>";

						echo "<td>";
						echo  $liste['duree'];
						echo "</td>";

						echo "<td>";
						echo  $liste['annee'];
						echo "</td>";
						echo "</tr>";
					}

					?>
				</tbody>
			</table>
		</section>
	</main>
	<?php include 'footer.php'; ?>
</body>

</html>