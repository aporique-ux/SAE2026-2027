<?php
if (session_status() == PHP_SESSION_NONE) {   //démarre la session si elle ne l'est pas déjà
    session_start();
}

//position des bâtiments sur le plan : gauche, haut, largeur, hauteur
$batiments = [
    1 => [245, 97, 40, 156],
    2 => [232, 255, 128, 126],
    3 => [362, 93, 363, 192],
    4 => [72, 379, 149, 86],
    5 => [480, 340, 190, 89],
    6 => [360, 374, 120, 120],
    7 => [534, 476, 157, 46],
    8 => [220, 461, 120, 60],
];
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>MasterLag</title>
    <link href="../style/style.css" rel="stylesheet" type="text/css">
    <script src="../scripts/module.js"></script>
</head>

<body>
    <header>
        <h1>MasterLag</h1>
        <h2>Plateforme de jeux et de défis</h2>
    </header>
    <nav>
        <ul>
            <li><a href="index.php">Accueil</a></li>
            <li><a href="module.php">Défis</a></li>
        </ul>

        <ul>
            <?php
            if (isset($_SESSION['login'])) {
                if ($_SESSION['login'] == 'adminweb') {
                    $page_profil = 'adminweb.php';
                } elseif ($_SESSION['login'] == 'adminsys') {
                    $page_profil = 'adminsys.php';
                } else {
                    $page_profil = 'user.php';
                }
                echo "<li><a href='" . $page_profil . "'>Profil</a></li>";
            } else {
                echo "<li><a href='connexion.php'>Connexion</a></li>";
                echo "<li><a href='inscription.php'>Inscription</a></li>";
            }
            ?>
        </ul>
    </nav>

    <main>
        <section>
            <article>
                <h2>Évadez-vous de l'IUT !</h2>
                <p>Vous venez d'entrer à l'IUT de Vélizy et les portes se sont verrouillées derrière vous. Pour sortir, il faut résoudre les 8 énigmes cachées dans les bâtiments. Cliquez sur un bâtiment du plan, trouvez la porte sur la photo, puis résolvez l'énigme avant la fin du temps.</p>
            </article>
            <div class="plan">
                <img src="../images/Carte IUT.png" alt="Carte IUT" usemap="#IUTmap">
                <?php
                //un carré par-dessus chaque bâtiment
                for ($num = 1; $num <= 8; $num++) {
                    $b = $batiments[$num];   //les 4 nombres du bâtiment
                    $classe = "batiment";
                    if ($num == 6) {
                        $classe = $classe . " rond";   //BA6 est un cercle
                    }
                    if (isset($_SESSION['faites'][$num])) {
                        $classe = $classe . " fait";   //énigme réussie : carré vert
                    }
                    echo "<div id='bat" . $num . "' class='" . $classe . "' style='left: " . $b[0] . "px; top: " . $b[1] . "px; width: " . $b[2] . "px; height: " . $b[3] . "px;'></div>";
                }
                ?>
            </div>
            <map name="IUTmap">
                <area alt="BA1" title="BA1" href="enigme.php?n=1" target="cadre" onclick="descendreVersLeJeu()" onmouseover="survolDebut(1)" onmouseout="survolFin(1)" coords="245,97,285,253" shape="rect">
                <area alt="BA2" title="BA2" href="enigme.php?n=2" target="cadre" onclick="descendreVersLeJeu()" onmouseover="survolDebut(2)" onmouseout="survolFin(2)" coords="232,255,360,256,358,381,282,381,283,291,235,290" shape="poly">
                <area alt="BA3" title="BA3" href="enigme.php?n=3" target="cadre" onclick="descendreVersLeJeu()" onmouseover="survolDebut(3)" onmouseout="survolFin(3)" coords="362,93,725,285" shape="rect">
                <area alt="BA4" title="BA4" href="enigme.php?n=4" target="cadre" onclick="descendreVersLeJeu()" onmouseover="survolDebut(4)" onmouseout="survolFin(4)" coords="72,457,218,465,221,393,168,390,156,379,141,380,99,389" shape="poly">
                <area alt="BA5" title="BA5" href="enigme.php?n=5" target="cadre" onclick="descendreVersLeJeu()" onmouseover="survolDebut(5)" onmouseout="survolFin(5)" coords="480,340,480,376,534,379,532,424,669,429,670,383,621,375,620,345" shape="poly">
                <area alt="BA6" title="BA6" href="enigme.php?n=6" target="cadre" onclick="descendreVersLeJeu()" onmouseover="survolDebut(6)" onmouseout="survolFin(6)" coords="420,434,60" shape="circle">
                <area alt="BA7" title="BA7" href="enigme.php?n=7" target="cadre" onclick="descendreVersLeJeu()" onmouseover="survolDebut(7)" onmouseout="survolFin(7)" coords="534,476,691,522" shape="rect">
                <area alt="BA8" title="BA8" href="enigme.php?n=8" target="cadre" onclick="descendreVersLeJeu()" onmouseover="survolDebut(8)" onmouseout="survolFin(8)" coords="333,493,340,493,340,521,220,519,220,491,238,491,238,461,333,463,333,493" shape="poly">
            </map>
            <iframe name="cadre" id="cadre" src="enigme.php" title="Zone de jeu"></iframe>
        </section>
    </main>

<?php include "../parts/bottom.html";  ?>
