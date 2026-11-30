<?php 
session_start();

if (isset($_POST['login'] ) && isset($_POST['mdp']) && isset($_POST['captcha'])) {

    $bon = isset($_SESSION['captcha']) && strtoupper(trim($_POST['captcha'])) == $_SESSION['captcha']; //strtoupper = texte en majuscule, trim = pas d'espace entre texte
    
    if (!$bon) {
        header("Location: ../connexion.php?error=captcha");
        exit;
    }
    
    $login = $_POST['login'];
    $password = md5($_POST['mdp']); 
     
    if ($login == 'adminweb' && $_POST['mdp'] == 'adminweb'){
        unset($_SESSION['captcha']);   // unset = supprime la variable
        $_SESSION['login'] = $login;
        $_SESSION['password'] = $password;
        header('Location: ../adminweb.php');
        exit;
    }
    if ($login == 'adminsys' && $_POST['mdp'] == 'adminsys'){
        unset($_SESSION['captcha']); 
        $_SESSION['login'] = $login;
        $_SESSION['password'] = $password;
        header("Location: ../adminsys.php");
        exit;
    }

    try { 
        $connexion=mysqli_connect("localhost","admin","SAE26");
        $base = "SAE";
        $table = "utilisateurs";
        $db = mysqli_select_db($connexion,$base);

        $mysqli = new mysqli('localhost','admin','SAE26',$base);
        $stmt= $mysqli->prepare("SELECT * FROM $table WHERE mail = ? and password = ? ;");
        $stmt->bind_param('ss', $login, $password);
        $stmt->execute();
        $result = $stmt->get_result();
        $nom = $result->fetch_assoc();
    } catch (mysqli_sql_exception $erreur) {
        header("Location: ../connexion.php?error=bdd");
        exit;
    }
    if ($nom['mail'] ==  $login){
        unset($_SESSION['captcha']);  
        $_SESSION['login'] = $nom['nom'];
        $_SESSION['password'] = $password;
        header('Location: ../user.php');
        exit;
    }
    else {
        header("Location: ../connexion.php?error=wrong_identity");
        exit;
    }

}else {
    header('Location: ../connexion.php?error=no_input');
    exit;
}

?>
