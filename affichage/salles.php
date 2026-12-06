<?php

/**
 * Page d'affichage des salles de cinéma.
 *
 * Ce script récupère et présente les informations relatives aux salles
 * de projection (numéro de salle et capacité d'accueil) dans un tableau interactif.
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
$titre_page = "Affichage - Salles";  
$page_active = 'salles';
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
		<h1 class="visible">Affichage > Salles</h1>
		<section>
			<form>
				<input type="text" id="monInputRech" placeholder="Rechercher ..."><select id="monSelect"></select><button type="button" id="btnReset">Effacer</button>
			</form>
			<table>
				<thead>
					<tr>
						<th scope="col">Numéro de salle</th>
						<th scope="col">Capacité</th>
					</tr>
				</thead>
				<tbody>
					<?php

					include_once("connexion.php");

					//connexion a la base de donnée + requete pour avoir les information de la table Salle
					$rq = "select * from Salle";

					//exécution des requete
					$stmt = $maconnexion->query($rq);

					//liste des base de données
					$listes = $stmt->fetchAll(PDO::FETCH_ASSOC);

					foreach ($listes as $liste) {
						echo "<tr>";
						echo "<td>";
						echo  $liste['num'];
						echo "</td>";

						echo "<td>";
						echo $liste['capacite'];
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