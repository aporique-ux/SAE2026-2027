<?php include "../parts/top.php";  ?>
<?php   //on ne crée un code que s'il n'y en a pas déjà un
if (!isset($_SESSION['captcha'])) {
    $code = '';
    for ($i = 0; $i < 6; $i++) {
        $code .= chr(random_int(65, 90));   // 65 = A, 90 = Z
    }
    $_SESSION['captcha'] = $code;
}
$code = $_SESSION['captcha'];   //on affiche toujours le code de la session
?>

    <main>
        <section>
            <article>
                <h2>Créer un compte</h2>
                <form action="./actions/inscription_action.php" method="post">
                    <label for="nom">Identifiant</label>
                    <input id="nom" name="nom" type="text" required>

                    <label for="email">Adresse e-mail</label>
                    <input id="email" name="email" type="email" required>

                    <label for="mdp1">Mot de passe</label>
                    <input id="mdp1" name="mdp1" type="password" required>

                    <label for="mdp2">Confirmer le mot de passe</label>
                    <input id="mdp2" name="mdp2" type="password" required>

                    <label class="voir-mdp">
                    <input type="checkbox" id="voirmdp" onclick="afficherMdp()">
                    Voir le mot de passe
                    </label>

                    <label for="captcha">Recopiez ce code : <strong><?= $code ?></strong></label>
                    <input id="captcha" name="captcha" type="text" maxlength="6" autocomplete="off" required> 

                    <button type="submit">Créer mon compte</button>
                </form>
                <p>Déjà inscrit ? <a href="connexion.php">Se connecter</a></p>
            </article>
        </section>

        <?php
        if (isset($_GET['error'])) {
            $erreur = $_GET['error'];
            if ($erreur == 'no_input') {
                $message = "Veuillez remplir tous les champs.";
            } elseif ($erreur == 'different_mdp') {
                $message = "Les deux mots de passe sont différents.";
            } elseif ($erreur == 'taken_login') {
                $message = "Cet identifiant est déjà pris.";
            } elseif ($erreur == 'bdd') {
                $message = "Problème technique, veuillez réessayer plus tard.";
            } elseif ($erreur == 'invalid_mail') {
                $message = "L'adresse mail n'est pas valide";
            } elseif ($erreur == 'weak_psw'){
                $message = "Mot de passe trop faible, le mot de passe doit contenir au moins une lettre majuscule, une lettre minuscule, un chiffre, un caractère spécial et doit faire au minimum 8 caractères.";
            } elseif ($erreur == 'captcha') { 
                $message = "Code de vérification incorrect.";  
            } elseif ($erreur == 'already_used') {
                $message = "Votre adresse e-mail ou votre identifiant est déjà utilisé.";
            }else {
                $message = "Une erreur est survenue.";
            }
            echo "<div class='error'><p>" . $message . "</p></div>";
        } 

        ?>
    </main>
    <script src="../scripts/voirmdp.js"></script>

<?php include "../parts/bottom.html";  ?>
