<?php

/**
 * Script de déconnexion de l'utilisateur.
 *
 * Ce script détruit la session en cours, supprime toutes les variables de session associées,
 * puis redirige automatiquement l'utilisateur vers la page d'accueil publique du site.
 *
 * @author Quentin BULOT
 * @version 1.0
 * @project SAÉ 203 - Concevoir un site web avec une base de données
 */

session_start();
session_destroy();
session_unset();
header("Location: ../index.php");
