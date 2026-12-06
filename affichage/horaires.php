<?php

/**
 * Page d'affichage des horaires de projection.
 *
 * Ce script liste toutes les projections prévues, en incluant le numéro de la salle,
 * le film, la date, l'heure de début, et calcule l'heure de fin dynamiquement
 * en fonction de la durée du film (via la fonction SQL DATE_ADD).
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
$titre_page = "Affichage - Horaires";  
$page_active = 'horaires';
$css_page = "affich-tab.css"; 
$js_page = "tableaux.js";
include '../head.php';
?>

<body>
	<script type="text/javascript">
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
		<h1 class="visible">Affichage > Horaires</h1>
		<section>
			<form>
				<input type="text" id="monInputRech" placeholder="Rechercher ..."><select id="monSelect"></select><button type="button" id="btnReset">Effacer</button>
			</form>
			<table>
				<thead>
					<tr>
						<th scope="col">Numéro de la salle</th>
						<th scope="col">Film</th>
						<th scope="col">Date</th>
						<th scope="col">Heure de début</th>
						<th scope="col">Heure de fin</th>
					</tr>
				</thead>
				<tbody>
					<?php

					include_once("connexion.php");

					//connexion a la base de donnée + requete pour avoir les information de la table Salle
					$rq = "select Salle.num as num_salle, Film.nom as nom_film, Projection.date, Projection.heure_debut, Film.duree,
                        DATE_ADD(Projection.heure_debut, INTERVAL Film.duree MINUTE) as heure_fin
                        from Projection, Film, Salle
                        where Projection.visa = Film.visa
                        and Projection.num = Salle.num;";

					//exécution des requete
					$stmt = $maconnexion->query($rq);

					//liste des base de données
					$listes = $stmt->fetchAll(PDO::FETCH_ASSOC);

					foreach ($listes as $liste) {
						echo "<tr>";
						echo "<td>";
						echo  $liste['num_salle'];
						echo "</td>";

						echo "<td>";
						echo $liste['nom_film'];
						echo "</td>";

						echo "<td>";
						echo $liste['date'];
						echo "</td>";

						echo "<td>";
						echo  $liste['heure_debut'];
						echo "</td>";

						echo "<td>";
						echo  $liste['heure_fin'];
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