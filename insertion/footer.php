<?php

/**
 * Fragment HTML du pied de page (footer).
 *
 * Ce fichier génère le pied de page du site, incluant le plan du site,
 * les informations de contact et les mentions légales. Il gère également
 * l'affichage conditionnel des liens d'administration selon les droits 
 * de l'utilisateur (vérification des variables de session) et met en 
 * évidence la page courante grâce à la variable $page_active.
 *
 * @author Quentin BULOT
 * @version 1.0
 * @project SAÉ 203 - Concevoir un site web avec une base de données
 */
?>
<footer>
    <div id="listpages">
        <a href="index.php">Accueil</a><br>
        <span>Affichage</span> >
        <a href="affichage/films.php">Films</a>,
        <a href="affichage/realis.php">Réalisateurs</a>,
        <a href="affichage/salles.php">Salles</a>,
        <a href="affichage/genres.php">Genres</a>,
        <a href="affichage/horaires.php">Horaires</a><br>

        <?php
        if (isset($_SESSION['login']) && isset($_SESSION['statut']) && $_SESSION['statut'] === 'admin') {
            echo '<span class="selected">Insertion</span> > ';
            echo '<a class="' . ((isset($page_active) && $page_active === 'films') ? 'selected' : '') . '" href="insertion/films.php">Films</a>, ';
            echo '<a class="' . ((isset($page_active) && $page_active === 'salles') ? 'selected' : '') . '" href="insertion/salles.php">Salles</a>, ';
            echo '<a class="' . ((isset($page_active) && $page_active === 'proj') ? 'selected' : '') . '" href="insertion/proj.php">Projections</a>';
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
        <a href="tel:bidon">Tel bidon</a>
        <a href="mailto:bidon">Email bidon</a>
    </address>
    <span>©<span class="monom">Mon Nom</span> - <time datetime="2022-05-02">date</time></span>
</footer>