<?php
/**
 * Fichier de connexion à la base de données (Module Modification).
 *
 * Établit la connexion avec le serveur MySQL via l'extension PDO.
 * Configure le mode d'erreur pour déclencher des exceptions PDOException,
 * facilitant la capture des erreurs lors des requêtes de mise à jour.
 *
 * @author Quentin BULOT
 * @version 1.0
 * @project SAÉ 203 - Concevoir un site web avec une base de données
 */

// Identifiants de la base : config.php (non publié, voir config.exemple.php)
require __DIR__ . '/../config.php';

try {
    $maconnexion = new PDO("mysql:host=$host;port=$port;dbname=$dbname;charset=utf8", $user, $pass);
    $maconnexion->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
}
catch(PDOException $e) {
    die("Erreur de connexion à la base de données : " . $e->getMessage());
}
?>