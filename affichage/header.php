<?php

/**
 * Fragment HTML de l'en-tête de navigation (header).
 *
 * Ce fichier gère l'affichage du menu principal de navigation du site.
 * Il surligne dynamiquement la page active (via la variable $page_active) 
 * et modifie les options du menu selon que l'utilisateur est connecté,
 * et selon son statut (administrateur ou visiteur) en vérifiant la session.
 *
 * @author Quentin BULOT
 * @version 1.0
 * @project SAÉ 203 - Concevoir un site web avec une base de données
 */
?>
<header> <!-- commun à toute les pages sauf les chemins -->
    <nav>
        <ul>
            <li><a href="index.php">SAE 203</a></li>

            <li><a href="" class="rubrique selected">Affichage</a>
                <ul>
                    <li><a class="<?php if (isset($page_active) && $page_active === 'films') echo 'selected'; ?>" href="affichage/films.php">Films</a></li>
                    <li><a class="<?php if (isset($page_active) && $page_active === 'realis') echo 'selected'; ?>" href="affichage/realis.php">Réalisateurs</a></li>
                    <li><a class="<?php if (isset($page_active) && $page_active === 'salles') echo 'selected'; ?>" href="affichage/salles.php">Salles</a></li>
                    <li><a class="<?php if (isset($page_active) && $page_active === 'genres') echo 'selected'; ?>" href="affichage/genres.php">Genres</a></li>
                    <li><a class="<?php if (isset($page_active) && $page_active === 'horaires') echo 'selected'; ?>" href="affichage/horaires.php">Horaires</a></li>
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
            } elseif (isset($_SESSION['login'])) {
                echo "<li><a href='insertion/deco.php'>Déconnexion</a></li>";
            } else {
                echo "<li><a href='insertion/auth.php'>Connexion</a></li>";
            }
            ?>
        </ul>
    </nav>
</header>