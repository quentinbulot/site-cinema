<?php
/**
 * Page d'accueil du site de gestion de cinéma.
 *
 * Ce script sert de point d'entrée principal pour les internautes.
 * Il initialise la session utilisateur et adapte dynamiquement l'affichage 
 * du menu de navigation (accès aux rubriques Insertion et Modification) 
 * selon que la personne est un simple visiteur, ou un administrateur authentifié.
 *
 * @author Quentin BULOT
 * @version 1.0
 * @project SAÉ 203 - Concevoir un site web avec une base de données
 */

session_start();
?>
<!DOCTYPE html>
<html lang="fr">
	<head> <!-- commun à toute les pages sauf title dépend de la page -->
		<title>SAE203 - Accueil</title>
		<meta charset="utf-8">
		<meta name="author" content="Q.Bulot"> <!-- remplacer par votre nom -->
		<meta name='copyright' content='Q.Bulot'> <!-- idem -->
		<meta name="keywords" content="SAE203, Bases de données, Intégration Web, Développement Web, Hébergement">
		<meta name='date' content='Apr. 27, 2022'>
		<meta name="viewport" content="width=device-width, initial-scale=1.0">
		<link rel="stylesheet" type="text/css" href="css/sae203.css">
		<script type="text/javascript" src="js/sae203.js"></script>
	</head>
	<body>
		<header> <!-- commun à toute les pages -->
			<nav>
				<ul>
					<li><a class='selected' href="index.php">SAE 203</a></li>
					
					<li><a href="" class="rubrique">Affichage</a>
						<ul>
							<li><a href="affichage/films.php">Films</a></li>
							<li><a href="affichage/realis.php">Réalisateurs</a></li>
							<li><a href="affichage/salles.php">Salles</a></li>
							<li><a href="affichage/genres.php">Genres</a></li>
							<li><a href="affichage/horaires.php">Horaires</a></li>
						</ul>
					</li>
					
					<?php

					if (isset($_SESSION['login']) && isset($_SESSION['statut']) && $_SESSION['statut'] === 'admin') {
						echo "<li><a href='' class='rubrique'>Insertion</a>";
							echo "<ul>";
								echo "<li><a href='insertion/films.php'>Films</a></li>";
								echo "<li><a href='insertion/salles.php'>Salles</a></li>";
								echo "<li><a href='insertion/proj.php'>Projections</a></li>";
							echo "</ul>";
						echo "</li>";
						echo "<li><a href='' class='rubrique'>Modification</a>";
							echo "<ul>";
								echo "<li><a href='modification/proj.php'>Projections</a></li>";
								echo "<li><a href='modification/films.php'>Films</a></li>";
								echo "<li><a href='modification/salles.php'>Salles</a></li>";
							echo "</ul>";
						echo "</li>";
						echo "<li><a href='insertion/deco.php'>Déconnexion</a></li>";
					} 
					elseif (isset($_SESSION['login'])) {
						echo "<li><a href='insertion/deco.php'>Déconnexion</a></li>";
					} 
					else {
						echo "<li><a href='insertion/auth.php'>Connexion</a></li>";
					}
					?>
				</ul>
			</nav>
		</header>
		<main>
			<h1 class="invisible">Accueil</h1> <!-- au moins pour le référencement, changer la classe en invisible si nécessaire -->
			<section>
				<p>Bienvenue, voici le site Web que j'ai réalisé pour la SAE203 - Concevoir un site Web avec une base de données.</p>
				<p>Ce site permet de consulter plusieurs informations en rapport avec le cinéma (Films, Horaires, Réalisateurs...)</p>
				<div><img src="documents/monimage.jpg" alt="Mon Image" width="auto" height="120"></div> <!-- ajustez la taille -->
				<p class="monom">Mon nom</p> <!-- votre nom sera ajouté automatiquement via le script JS à partir de la balise meta auteur -->
			</section>
		</main>
		<footer> <!-- le même pour toutes les pages -->
		<div id="listpages">
				<a class='selected'href="index.php">Accueil</a><br>
				<span>Affichage</span> >
				<a href="affichage/films.php" >Films</a>,
				<a href="affichage/realis.php">Réalisateurs</a>, 
				<a href="affichage/salles.php">Salles</a>, 
				<a href="affichage/genres.php">Genres</a>, 
				<a href="affichage/horaires.php">Horaires</a><br>
				<?php
				if (isset($_SESSION['login']) && isset($_SESSION['statut']) && $_SESSION['statut'] === 'admin') {
					echo '<span>Insertion</span> > ';
					echo '<a href="insertion/films.php">Films</a>, ';
					echo '<a href="insertion/salles.php">Salles</a>, ';
					echo '<a href="insertion/proj.php">Projections</a>, ';
					echo "<br>";
					echo '<span>Modification</span> > ';
					echo '<a href="modification/proj.php">Projections</a>, ';
					echo '<a href="modification/films.php">Films</a>, ';
					echo '<a href="modification/salles.php">Salles</a>';
					}
				?>
				</div>
			<address>
				<span>BUT MMI, 50000 Saint-Lô, France</span>
				<a href="tel:bidon">Tel bidon</a> <!-- généré en JS pour éviter les spams -->
				<a href="mailto:bidon">Email bidon</a>  <!-- généré en JS pour éviter les spams -->
			</address>
			<span>©<span class="monom">Mon Nom</span> - <time datetime="2022-05-02">date</time></span> <!-- votre nom et la date seront ajoutés automatiquement via le script JS à partir des balises meta -->
		</footer>
	</body>
</html>