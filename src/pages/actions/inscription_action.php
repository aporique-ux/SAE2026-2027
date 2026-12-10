<?php
session_start(); 
if (isset($_POST['nom'], $_POST['mdp1'], $_POST['mdp2'], $_POST['email'], $_POST['captcha'])) {   // MODIFIÉ : on attend aussi le captcha

    $login = trim($_POST['nom']);    
    $email = trim($_POST['email']);

    //on interdit de s'inscrire avec le nom d'un admin
    if ($login == 'adminweb' || $login == 'adminsys') {
        header('Location: ../inscription.php?error=already_used');
        exit;
    }

    
    if ($login === '' || $email === '' || $_POST['mdp1'] === '') {
        header('Location: ../inscription.php?error=no_input');
        exit;
    }

    $bon = isset($_SESSION['captcha']) && strtoupper(trim($_POST['captcha'])) == $_SESSION['captcha'];
    if (!$bon) {
        header('Location: ../inscription.php?error=captcha');
        exit;
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {  
        header('Location: ../inscription.php?error=invalid_mail');
        exit;
    }

    try {
        $mysqli = new mysqli('localhost', 'admin', 'SAE26', 'SAE');
        $stmt = $mysqli->prepare("SELECT nom FROM utilisateurs WHERE nom = ? OR mail = ?");
        $stmt->bind_param('ss', $login, $email);
        $stmt->execute();
        if ($stmt->get_result()->num_rows > 0) {              // vérifie si nom ou mail déjà existant
            header('Location: ../inscription.php?error=already_used');
            exit;
        }

        if ($_POST['mdp1'] != $_POST['mdp2']) {
            header('Location: ../inscription.php?error=different_mdp');
            exit;
        }
        if (!estComplexe($_POST['mdp1'])) {
            header('Location: ../inscription.php?error=weak_psw');
            exit;
        }

        $password = md5($_POST['mdp1']);
        $stmt = $mysqli->prepare("INSERT INTO utilisateurs (nom, password, mail) VALUES (?, ?, ?)");
        $stmt->bind_param('sss', $login, $password, $email);
        $stmt->execute();
    } catch (mysqli_sql_exception $erreur) {
        if ($erreur->getCode() == 1062) {        //code officiel d'SQL pour UNIQUE()
            header('Location: ../inscription.php?error=already_used');
        } else {
            header('Location: ../inscription.php?error=bdd');
        }
        exit;
    }

    unset($_SESSION['captcha']);
    session_regenerate_id(true); //nouveau identifiant de session après l'inscription
    $_SESSION['login'] = $login;    
    header('Location: ../user.php');
    exit;

} else {
    header('Location: ../inscription.php?error=no_input');
    exit;
}


function estComplexe($password) {
    // Vérifie : minuscule, majuscule, chiffre, caractère spécial, longueur >= 8
    $pattern = '/^(?=.*?[a-z])(?=.*?[A-Z])(?=.*?[0-9])(?=.*?[#?!@$%^&*.-]).{8,}$/';
    return preg_match($pattern, $password) === 1;
}

?>
