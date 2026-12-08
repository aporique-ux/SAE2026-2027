<?php
session_start();
include "enigmes.php";

// La progression du joueur est gardée dans la session
if (!isset($_SESSION['faites'])) {
    $_SESSION['faites'] = [];   
}
if (!isset($_SESSION['debut'])) {
    $_SESSION['debut'] = [];  
}


$n = 0;
if (isset($_GET['n'])) {
    $n = (int) $_GET['n']; // le (int) force un nombre, ça évite qu'on écrive n'importe quoi dans l'adresse
}
if (isset($_POST['n'])) {
    $n = (int) $_POST['n'];
}

$total = count($enigmes);
$etape = 'accueil';   // accueil, photo, question, resultat ou deja
$resultat = '';
$raison = '';
$reste = 0;

if (isset($enigmes[$n])) {
    $e = $enigmes[$n];

    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
        // Le joueur vient d'envoyer sa réponse (ou le temps est fini)
        $etape = 'resultat';

        if (isset($_SESSION['faites'][$n])) {
            // déjà jouée : on garde le premier résultat
            $resultat = $_SESSION['faites'][$n];
            $raison = "Cette énigme est déjà terminée.";
        } else {
            $reponse = "";
            if (isset($_POST['reponse'])) {
                $reponse = trim($_POST['reponse']);   // trim enlève les espaces autour
            }

            $debut = 0;
            if (isset($_SESSION['debut'][$n])) {
                $debut = $_SESSION['debut'][$n];
            }

            if ($debut == 0) {
                $resultat = 'rate';
                $raison = "Vous n'avez pas ouvert cette énigme.";
            } elseif (time() - $debut > $e['temps'] + 2) {   // 2 secondes de marge
                $resultat = 'rate';
                $raison = "Temps écoulé.";
            } elseif (in_array($reponse, $e['reponses'])) {  // la réponse est dans la liste des bonnes réponses
                $resultat = 'ok';
            } else {
                $resultat = 'rate';
                $raison = "Mauvaise réponse.";
            }

            // une seule chance : l'énigme est comptée, réussie ou ratée
            $_SESSION['faites'][$n] = $resultat;
            unset($_SESSION['debut'][$n]);
        }

    } elseif (isset($_SESSION['faites'][$n])) {
        $etape = 'deja';

    } elseif (isset($_GET['entrer'])) {
        // Le joueur est entré dans le bâtiment : le chronomètre démarre
        $etape = 'question';
        if (!isset($_SESSION['debut'][$n])) {
            $_SESSION['debut'][$n] = time();
        }
        $reste = $e['temps'] - (time() - $_SESSION['debut'][$n]);
        if ($reste < 0) {
            $reste = 0;
        }

    } else {
        $etape = 'photo';
    }
}

// Progression et score
$nb_faites = count($_SESSION['faites']);
$reussies = 0;
foreach ($_SESSION['faites'] as $r) {
    if ($r == 'ok') {
        $reussies = $reussies + 1;
    }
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

<?php if ($etape == 'accueil') { ?>
            <h2>Bienvenue à l'IUT</h2>
            <p>Cliquez sur un bâtiment du plan pour commencer.</p>
            <p>Progression : <?php echo $nb_faites; ?> / <?php echo $total; ?></p>

<?php } elseif ($etape == 'photo') { ?>
            <h2><?php echo htmlspecialchars($e['batiment']); ?></h2>
            <p>Trouvez la porte et cliquez dessus pour entrer.</p>
            <img src="../images/<?php echo $e['photo']; ?>" width="600" height="450" alt="Photo du bâtiment" usemap="#porte">
            <map name="porte">
                <area shape="rect" coords="<?php echo $e['porte']; ?>" href="enigme.php?n=<?php echo $n; ?>&amp;entrer=1" alt="Entrer dans le bâtiment" title="Entrer">
            </map>
            <p>Progression : <?php echo $nb_faites; ?> / <?php echo $total; ?></p>

<?php } elseif ($etape == 'question') { ?>
            <h2>Énigme <?php echo $n; ?> : <?php echo htmlspecialchars($e['titre']); ?></h2>
            <p><?php echo htmlspecialchars($e['texte']); ?></p>
            <p id="timer" class="timer"><?php echo $reste; ?>s</p>
            <form id="formulaire" action="enigme.php" method="post">
                <input type="hidden" name="n" value="<?php echo $n; ?>">
                <label for="reponse">Votre réponse</label>
                <input id="reponse" name="reponse" type="text" autocomplete="off" autofocus>
                <button type="submit">Valider</button>
            </form>
            <script src="../scripts/timer.js"></script>
            <script>startTimer(<?php echo $reste; ?>);</script>

<?php } elseif ($etape == 'resultat') {
    if ($resultat == 'ok') { ?>
            <h2>Bonne réponse !</h2>
            <p>Vous avez résolu l'énigme <?php echo $n; ?>.</p>
    <?php } else { ?>
            <h2>Raté !</h2>
            <p><?php echo htmlspecialchars($raison); ?></p>
    <?php } ?>
            <p>Progression : <?php echo $nb_faites; ?> / <?php echo $total; ?></p>

<?php } elseif ($etape == 'deja') { ?>
            <h2>Déjà fait</h2>
            <p>Vous avez déjà joué l'énigme <?php echo $n; ?>.</p>
            <p>Progression : <?php echo $nb_faites; ?> / <?php echo $total; ?></p>
<?php } ?>

<?php if ($nb_faites == $total && $etape != 'question' && $etape != 'photo') { ?>
            <h2>Vous pouvez sortir de l'IUT !</h2>
            <p>Score : <?php echo $reussies; ?> / <?php echo $total; ?></p>
            <p><a href="rejouer.php" target="_top">Rejouer</a></p>
<?php } ?>

        </article>
    </section>
</main>
</body>
</html>
