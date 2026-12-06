<?php

/**
 * Fragment HTML de l'en-tête (head) des pages.
 *
 * Ce fichier contient les balises meta, les liens vers les feuilles de style (CSS)
 * globales et spécifiques, ainsi que les scripts JavaScript. Il utilise des variables
 * PHP ($titre_page, $css_page, $js_page) pour personnaliser dynamiquement son contenu
 * en fonction de la page qui l'inclut.
 *
 * @author Quentin BULOT
 * @version 1.0
 * @project SAÉ 203 - Concevoir un site web avec une base de données
 */
?>
<head>
	<title>SAE203 - <?= isset($titre_page) ? $titre_page : 'Accueil' ?></title>
	<meta charset="utf-8">
	<base href="../">
	<meta name="author" content="Q. Bulot">
	<meta name='copyright' content='Q. Bulot'>
	<meta name="keywords" content="SAE203, Bases de données, Intégration Web, Développement Web, Hébergement">
	<meta name='date' content='Apr. 27, 2022'>
	<meta name="viewport" content="width=device-width, initial-scale=1.0">

	<link rel="stylesheet" type="text/css" href="css/sae203.css">
	<script type="text/javascript" src="js/sae203.js"></script>

	<?php if (isset($css_page)) {
		echo '<link rel="stylesheet" type="text/css" href="css/' . $css_page . '">';
	} ?>
	<?php if (isset($js_page)) {
		echo '<script type="text/javascript" src="js/' . $js_page . '"></script>';
	} ?>
</head>