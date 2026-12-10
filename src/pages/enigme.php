<?php
session_start();
include "enigmes.php";

//on garde la progression du joueur dans la session
if (!isset($_SESSION['faites'])) {
    $_SESSION['faites'] = [];
}
if (!isset($_SESSION['echecs'])) {
    $_SESSION['echecs'] = 0;
}
//en_cours = énigme où le joueur est enfermé, debut = heure de départ du chrono
//(ces deux-là sont créées plus bas)

//numéro de l'énigme (le (int) force un nombre)
$n = 0;
if (isset($_GET['n'])) {
    $n = (int) $_GET['n'];
}
//si le joueur est déjà dans une énigme, il ne peut pas en changer
if (isset($_SESSION['en_cours'])) {
    $n = $_SESSION['en_cours'];
}

$total = count($enigmes);
$etape = 'accueil';   //accueil, photo, porte, question, resultat ou deja
$reussi = false;
$raison = "";
$reste = 0;

if (isset($enigmes[$n])) {
    $e = $enigmes[$n];

    if (isset($_SESSION['faites'][$n])) {
        $etape = 'deja';

    } elseif (isset($_POST['reponse']) && isset($_SESSION['debut'])) {
        //le joueur envoie sa réponse (ou le temps est fini et le formulaire part tout seul)
        $etape = 'resultat';
        $reponse = trim($_POST['reponse']);   //trim enlève les espaces

        $duree = time() - $_SESSION['debut'];   //temps passé depuis le début
        if ($duree >= $e['temps']) {
            $raison = "Temps écoulé.";
        } elseif ($reponse == $e['reponse']) {
            $reussi = true;
        } else {
            $raison = "Mauvaise réponse.";
        }

        unset($_SESSION['debut']);   //le chrono s'arrête
        if ($reussi) {
            $_SESSION['faites'][$n] = 'ok';
            unset($_SESSION['en_cours']);   //le joueur est libre
        } else {
            $_SESSION['echecs'] = $_SESSION['echecs'] + 1;   //raté : il doit recommencer
        }

    } elseif (isset($_SESSION['debut'])) {
        //le chrono tourne déjà
        $etape = 'question';
        $reste = $e['temps'] - (time() - $_SESSION['debut']);
        if ($reste < 0) {
            $reste = 0;
        }

    } elseif (isset($_GET['entrer'])) {
        //le joueur a dit oui : on l'enferme et le chrono démarre
        $etape = 'question';
        $_SESSION['en_cours'] = $n;
        $_SESSION['debut'] = time();
        $reste = $e['temps'];

    } elseif (isset($_GET['porte']) || isset($_SESSION['en_cours'])) {
        $etape = 'porte';

    } else {
        $etape = 'photo';
    }
}

//progression
$nb_faites = count($_SESSION['faites']);
$restantes = $total - $nb_faites;
$message = "Vous avez accompli " . $nb_faites . " / " . $total . " !";
if ($restantes > 0) {
    $message = $message . " Il vous reste " . $restantes . " énigme(s) à finir pour sortir de l'IUT.";
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Énigme - MasterLag</title>
    <link href="../style/style.css" rel="stylesheet" type="text/css">
</head>

<body class="cadre">
<main>
    <section>
        <article>
<?php
if ($etape == 'accueil') {
    echo "<h2>Bienvenue à l'IUT</h2>";
    echo "<p>Cliquez sur un bâtiment du plan pour commencer.</p>";

} elseif ($etape == 'photo') {
    echo "<h2>" . $e['batiment'] . "</h2>";
    echo "<p>Trouvez la porte et cliquez dessus.</p>";
    echo "<img src='../images/" . $e['photo'] . "' width='600' height='450' alt='Photo du bâtiment' usemap='#porte'>";
    echo "<map name='porte'>";
    echo "<area shape='rect' coords='" . $e['porte'] . "' href='enigme.php?n=" . $n . "&amp;porte=1' alt='La porte' title='La porte'>";
    echo "</map>";

} elseif ($etape == 'porte') {
    echo "<h2>Vous avez trouvé la porte !</h2>";
    echo "<p>Êtes-vous prêt à résoudre l'énigme ? Vous aurez " . $e['temps'] . " secondes et vous ne pourrez plus changer de bâtiment.</p>";
    echo "<form action='enigme.php' method='get'>";
    echo "<input type='hidden' name='n' value='" . $n . "'>";
    echo "<input type='hidden' name='entrer' value='1'>";
    echo "<button type='submit'>Oui, j'entre</button>";
    echo "</form>";
    if (!isset($_SESSION['en_cours'])) {
        //pas de bouton Quitter si le joueur est enfermé
        echo "<form action='enigme.php' method='get'><button type='submit'>Quitter</button></form>";
    } else {
        //le joueur est enfermé : on lui explique pourquoi il n'y a pas de Quitter
        echo "<p>Vous avez déjà commencé cette énigme : il faut la terminer pour pouvoir sortir.</p>";
    }

} elseif ($etape == 'question') {
    echo "<h2>Énigme " . $n . " : " . $e['titre'] . "</h2>";
    echo "<p>" . $e['texte'] . "</p>";
    echo "<p id='timer' class='timer'>" . $reste . "s</p>";
    echo "<form id='formulaire' action='enigme.php' method='post'>";
    echo "<label for='reponse'>Votre réponse</label>";
    echo "<input id='reponse' name='reponse' type='text' autocomplete='off' autofocus>";
    echo "<button type='submit'>Valider</button>";
    echo "</form>";
    echo "<script src='../scripts/timer.js'></script>";
    echo "<script>startTimer(" . $reste . ");</script>";

} elseif ($etape == 'resultat') {
    if ($reussi) {
        echo "<h2>Bonne réponse !</h2>";
        echo "<p>La bonne réponse était : " . $e['reponse'] . "</p>";
        echo "<p>" . $e['explication'] . "</p>";
        //target='_top' recharge toute la page : le plan devient vert
        echo "<form action='module.php' method='get' target='_top'><button type='submit'>Continuer</button></form>";
    } else {
        echo "<h2>Raté !</h2>";
        echo "<p>" . $raison . " Vous devez recommencer cette énigme pour continuer.</p>";
        echo "<form action='enigme.php' method='get'><button type='submit'>Recommencer</button></form>";
    }

} elseif ($etape == 'deja') {
    echo "<h2>Déjà fait</h2>";
    echo "<p>Vous avez déjà résolu l'énigme " . $n . ".</p>";
    echo "<p>La bonne réponse était : " . $e['reponse'] . "</p>";
    echo "<p>" . $e['explication'] . "</p>";
}

//message de progression
if ($etape != 'question' && $etape != 'porte') {
    echo "<p>" . $message . "</p>";
}

//fin du jeu
if ($nb_faites == $total) {
    echo "<h2>Vous pouvez sortir de l'IUT !</h2>";
    echo "<p>Nombre d'erreurs : " . $_SESSION['echecs'] . "</p>";
    echo "<p><a href='rejouer.php' target='_top'>Rejouer</a></p>";
}
?>
        </article>
    </section>
</main>
</body>
</html>
