<?php

/**
 * Page d'insertion (planification) d'une projection.
 *
 * Ce script permet à un administrateur d'ajouter une projection pour un film dans une salle.
 * Il intègre une vérification métier avancée : il s'assure que la salle est disponible
 * et qu'aucune autre projection n'a lieu sur le même créneau (vérification d'un intervalle de 2 heures).
 *
 * @author Quentin BULOT
 * @version 1.0
 * @project SAÉ 203 - Concevoir un site web avec une base de données
 */

// ouverture de la session pour stocker les données de l'utilisateur
session_start();

// redirection si U pas admin
if (!isset($_SESSION['login']) || !isset($_SESSION['statut']) || $_SESSION['statut'] !== 'admin') {
	header("Location: auth.php");
	exit();
}

include_once 'connexion.php';

$messageInsertion = "";

// traitement du formulaire
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
	$visa = htmlspecialchars(trim($_POST['visa'] ?? ''));
	$numero_salle = intval($_POST['numero_salle'] ?? 0);
	$date_proj = htmlspecialchars(trim($_POST['date_proj'] ?? ''));
	$heure_debut = htmlspecialchars(trim($_POST['heure_debut'] ?? ''));

	if ($visa === '' || $numero_salle <= 0 || $date_proj === '' || $heure_debut === '') {
		$messageInsertion = "error_champs";
	} else {
		try {
            // verification qu'aucune autre projection ne commence moins de 2 heures avant ou après

			/** * @var string $sql_verif Requête comptant les projections en conflit.
			 * Vérifie qu'aucune autre séance ne commence moins de 2 heures avant ou après l'heure souhaitée.
			 */
			$sql_verif = "select count(*) from Projection 
                          where num = :salle 
                          and date = :date_p 
                          and (
                               (heure_debut <= :debut and DATE_ADD(heure_debut, INTERVAL 2 HOUR) > :debut)
                               OR 
                               (heure_debut > :debut and heure_debut < DATE_ADD(:debut, INTERVAL 2 HOUR))
                          )";

			$stmt_verif = $maconnexion->prepare($sql_verif);
			$stmt_verif->execute([
				'salle' => $numero_salle,
				'date_p' => $date_proj,
				'debut' => $heure_debut
			]);

			if ($stmt_verif->fetchColumn() > 0) {
				$messageInsertion = "error_indisponible";
			} else {
				// requete qui insert les valerus rentré par l'U (visa, num, date, heure_debut)
				$sql_ins = "insert into Projection (visa, num, date, heure_debut) 
                            values (:visa, :salle, :date_p, :debut)";

				$stmt_ins = $maconnexion->prepare($sql_ins);

				$stmt_ins->execute([
					'visa'   => $visa,
					'salle'  => $numero_salle,
					'date_p' => $date_proj,
					'debut'  => $heure_debut
				]);
				$messageInsertion = "success";
			}
		} catch (PDOException $e) {
			$messageInsertion = "error_sql";
		}
	}
}

// création de listes pour les liste déroulante (select)

$films  = [];
$salles = [];

try {
	$films = $maconnexion->query("select visa, nom from Film order by nom ASC");
	$films = $films->fetchAll(PDO::FETCH_ASSOC);

	$salles = $maconnexion->query("select num from Salle order by num ASC");
	$salles = $salles->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
	// listes vides en cas de défaillance
}
?>
<!DOCTYPE html>
<html lang="fr">
<?php
$titre_page = "Insertion - Projections";
$page_active = 'proj';
$css_page = "insertion.css";
include '../head.php';
?>

<body>
	<?php include 'header.php'; ?>
	<main>
		<h1 class="visible">Insertion > Projections</h1>
		<section>
			<?php
			if ($messageInsertion === "success") {
				echo '<p style="color:green; font-weight:bold;">La projection a été planifiée avec succès !</p>';
			} elseif ($messageInsertion === "error_indisponible") {
				echo '<p style="color:red; font-weight:bold;">Erreur : La salle est déjà occupée sur ce créneau horaire.</p>';
			} elseif ($messageInsertion === "error_champs" || $messageInsertion === "error_sql") {
				echo `<p style="color:red; font-weight:bold;">Erreur lors de l'enregistrement de la projection. Vérifiez les champs.</p>`;
			}
			?>

			<form action="insertion/proj.php" method="POST">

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

				<label for="numero_salle">Salle de projection</label>
				<select id="numero_salle" name="numero_salle" required>
					<option value="" disabled selected>Sélectionnez une salle</option>
					<?php
					foreach ($salles as $s) {
						echo '<option value="' . htmlspecialchars($s['num']) . '">';
						echo 'Salle n°' . htmlspecialchars($s['num']);
						echo '</option>';
					}
					?>
				</select>

				<label for="date_proj">Date de la projection</label>
				<input type="date" id="date_proj" name="date_proj" required>

				<label for="heure_debut">Heure de début</label>
				<input type="time" id="heure_debut" name="heure_debut" required>

				<fieldset>
					<input type="submit" id="submit" value="Planifier la projection">
					<input type="reset" value="Effacer" id="reset">
				</fieldset>
			</form>
		</section>
	</main>
	<?php include 'footer.php'; ?>

</body>

</html>