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
                <h2>Connexion</h2>
                <form action="./actions/connect_action.php" method="post">
                    <label for="login">Adresse e-mail</label>
                    <input id="login" name="login" type="text" required>

                    <label for="mdp">Mot de passe</label>
                    <input id="mdp" name="mdp" type="password" required>

                    <label class="voir-mdp">
                    <input type="checkbox" id="voirmdp" onclick="afficherMdp()">
                    Voir le mot de passe
                    </label>
                    
                    <label for="captcha">Recopiez ce code : <strong><?= $code ?></strong></label>
                    <input id="captcha" name="captcha" type="text" maxlength="6" autocomplete="off" required>
                    
                    <button type="submit">Se connecter</button>  
                    
                </form>
                <p>Pas encore de compte ? <a href="inscription.php">Créer un compte</a></p>
                <p><a href="mdp_oublie.php">Mot de passe oublié ?</a></p>   <!-- AJOUT -->
            </article>
        </section>

        <?php 
        if (isset($_GET['error'])) {   // MODIFIÉ : tout ce bloc
            $erreur = $_GET['error'];
            if ($erreur == 'no_input') {
                $message = "Veuillez remplir l'identifiant et le mot de passe.";
            } elseif ($erreur == 'wrong_identity') {
                $message = "Identifiant ou mot de passe incorrect.";
            } elseif ($erreur == 'not_connected') {
                $message = "Vous devez être connecté pour accéder à cette page.";
            } elseif ($erreur == 'bdd') {
                $message = "Problème technique, veuillez réessayer plus tard.";
            } elseif ($erreur == 'captcha') {   
                $message = "Code de vérification incorrect.";  
            } else {
                $message = "Une erreur est survenue.";
            }
            echo "<div class='error'><p>" . $message . "</p></div>";
        }
        ?> 


    </main>
    <script src="../scripts/voirmdp.js"></script>

<?php include "../parts/bottom.html";  ?>
