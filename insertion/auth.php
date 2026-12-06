<?php

/**
 * Page d'authentification des utilisateurs.
 *
 * Ce script vérifie les identifiants (login et mot de passe) soumis via le formulaire POST
 * en les comparant avec la table Utilisateur. Il attribue le statut 'admin' ou 'visiteur'
 * en session selon le compte utilisé, puis redirige l'utilisateur vers la page appropriée.
 *
 * @author Quentin BULOT
 * @version 1.0
 * @project SAÉ 203 - Concevoir un site web avec une base de données
 */

// ouverture de la session pour stocker les données de l'utilisateur
session_start();

$erreurAuth = false; // par défaut pas d'erreur

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['login']) && $_POST['login'] != "") {
        include_once 'connexion.php';

        $loginSaisi = htmlspecialchars(trim($_POST['login']));
        $mdpSaisi   = htmlspecialchars(trim($_POST['mdp']));

        /** @var string $sql Requête préparée pour vérifier l'existence de l'utilisateur */
        $sql  = "select * from Utilisateur where login = :login and mdp = :mdp";

        $stmt = $maconnexion->prepare($sql);

        $stmt->execute([
            'login' => $loginSaisi,
            'mdp'   => $mdpSaisi
        ]);

        $utilisateur = $stmt->fetch();

        if ($utilisateur) {
            // sauvegarde des informations basiques dans la session
            $_SESSION['login']  = $utilisateur['login'];
            $_SESSION['nom']    = $utilisateur['nom'];
            $_SESSION['prenom'] = $utilisateur['prenom'];

            // seul 'admin_jean' est autorisé
            if ($utilisateur['login'] === 'admin_jean') {
                $_SESSION['statut'] = 'admin';
                header('Location: films.php'); // redirige l'admin directement vers l'insertion
                exit();
            } else {
                // 'alice_cine' ou tout autre compte passe ici
                $_SESSION['statut'] = 'visiteur';
                header('Location: ../index.php'); // redirige alice vers l'accueil public
                exit();
            }
        } else {
            // erreur d'authentification
            $erreurAuth = true;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<?php
$titre_page = "Connexion";
$css_page = "insertion.css";
include '../head.php';
?>

<body>
    <?php include 'header.php'; ?>
    <main>
        <h1 class="visible">Insertion &gt; Connexion</h1>
        <section>
            <p>Veuillez vous authentifier pour accéder au mode insertion.</p>

            <form action="insertion/auth.php" method="POST" autocomplete="on">
                <label for="login">Login</label>
                <input type="text" id="login" name="login" placeholder="Votre login" minlength="4" maxlength="50" required pattern="[a-zA-Z0-9_\-]+" title="Uniquement lettres, chiffres, tirets et underscores (4 à 50 caractères)">

                <label for="passwd">Mot de passe</label>
                <input type="password" id="passwd" name="mdp" placeholder="Votre mot de passe" minlength="4" maxlength="50" required title="Entre 4 et 50 caractères">

                <fieldset>
                    <input type="submit" id="submit" value="Connexion">
                    <input type="reset" value="Effacer" id="reset">
                </fieldset>
            </form>

            <p id="erreur" class="<?= $erreurAuth ? 'visible' : 'invisible' ?>">
                Mauvais login ou mot de passe ! Veuillez réessayer.
            </p>
        </section>
    </main>
</body>

</html>