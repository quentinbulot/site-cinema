<?php

/**
 * Page d'insertion d'une nouvelle salle de cinéma.
 *
 * Ce script sécurisé (administrateur uniquement) permet d'ajouter une salle.
 * Avant de procéder à l'insertion, le script interroge la base de données pour vérifier
 * si le numéro de salle existe déjà, afin d'éviter les doublons et les erreurs d'intégrité.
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

$messageInsertion = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
	include_once 'connexion.php';

	$numero_salle = intval($_POST['numero_salle'] ?? 0);
	$capacite     = intval($_POST['capacite'] ?? 0);

	if ($numero_salle <= 0 || $capacite <= 0) {
		$messageInsertion = "error_champs";
	} else {
		try {
			// verification si  numéro de salle existe déjà

			/** @var PDOStatement $verif Requête pour vérifier si le numéro de salle est déjà pris */
			$verif = $maconnexion->prepare("select num from Salle where num = :num");

			$verif->execute(['num' => $numero_salle]);

			if ($verif->fetch()) {
				$messageInsertion = "error_doublon";
			} else {
				$sql = "insert into Salle (num, capacite) values (:num, :capa)";
				$stmt = $maconnexion->prepare($sql);
				$stmt->execute([
					'num'  => $numero_salle,
					'capa' => $capacite
				]);
				$messageInsertion = "success";
			}
		} catch (PDOException $e) {
			$messageInsertion = "error_sql";
		}
	}
}
?>
<!DOCTYPE html>
<html lang="fr">
<?php
$titre_page = "Insertion - Salles";
$page_active = 'salles';
$css_page = "insertion.css";
include '../head.php';
?>

<body>
	<?php include 'header.php'; ?>

	<main>
		<h1 class="visible">Insertion > Salles</h1>
		<section>
			<?php
			if ($messageInsertion === "success") {
				echo '<p style="color:green; font-weight:bold;">La salle a été ajoutée avec succès !</p>';
			} elseif ($messageInsertion === "error_doublon") {
				echo '<p style="color:red; font-weight:bold;">Erreur : Le numéro de salle existe déjà dans le système.</p>';
			} elseif ($messageInsertion === "error_champs" || $messageInsertion === "error_sql") {
				echo `<p style="color:red; font-weight:bold;">Erreur lors de l'insertion. Veuillez vérifier les valeurs saisies.</p>`;
			}
			?>

			<form action="insertion/salles.php" method="POST">
				<label for="numero_salle">Numéro de la Salle</label>
				<input type="number" id="numero_salle" name="numero_salle" placeholder="ex: 1" min="1" max="99" required>

				<label for="capacite">Capacité d'accueil</label>
				<input type="number" id="capacite" name="capacite" placeholder="Nombre de places" min="1" max="1000" required>

				<fieldset>
					<input type="submit" id="submit" value="Insérer la salle">
					<input type="reset" value="Effacer" id="reset">
				</fieldset>
			</form>
		</section>
	</main>
	<?php include 'footer.php'; ?>

</body>

</html>