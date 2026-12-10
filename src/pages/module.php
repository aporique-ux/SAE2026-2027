<?php
if (session_status() == PHP_SESSION_NONE) {   //démarre la session si elle ne l'est pas déjà
    session_start();
}

//couleur de chaque bâtiment sur le plan : "reussi"(vert), "rate"(rouge) ou rien
$etat = [];
for ($i = 1; $i <= 8; $i++) {
    $etat[$i] = "";
    if (isset($_SESSION['faites'][$i])) {
        if ($_SESSION['faites'][$i] == 'ok') {
            $etat[$i] = "reussi";
        } else {
            $etat[$i] = "rate";
        }
    }
}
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
            <img src="../images/Carte IUT.png" alt="Carte IUT" usemap="#IUTmap">
            <map name="IUTmap">
                <area alt="BA1" title="BA1" href="enigme.php?n=1" target="cadre" onclick="descendreVersLeJeu()" coords="245,97,285,253" shape="rect">
                <area alt="BA2" title="BA2" href="enigme.php?n=2" target="cadre" onclick="descendreVersLeJeu()" coords="232,255,360,256,358,381,282,381,283,291,235,290" shape="poly">
                <area alt="BA3" title="BA3" href="enigme.php?n=3" target="cadre" onclick="descendreVersLeJeu()" coords="362,93,725,285" shape="rect">
                <area alt="BA4" title="BA4" href="enigme.php?n=4" target="cadre" onclick="descendreVersLeJeu()" coords="72,457,218,465,221,393,168,390,156,379,141,380,99,389" shape="poly">
                <area alt="BA5" title="BA5" href="enigme.php?n=5" target="cadre" onclick="descendreVersLeJeu()" coords="480,340,480,376,534,379,532,424,669,429,670,383,621,375,620,345" shape="poly">
                <area alt="BA6" title="BA6" href="enigme.php?n=6" target="cadre" onclick="descendreVersLeJeu()" coords="420,434,60" shape="circle">
                <area alt="BA7" title="BA7" href="enigme.php?n=7" target="cadre" onclick="descendreVersLeJeu()" coords="534,476,691,522" shape="rect">
                <area alt="BA8" title="BA8" href="enigme.php?n=8" target="cadre" onclick="descendreVersLeJeu()" coords="333,493,340,493,340,521,220,519,220,491,238,491,238,461,333,463,333,493" shape="poly">
            </map>
            <iframe name="cadre" id="cadre" src="enigme.php" title="Zone de jeu"></iframe>
        </section>
    </main>

<?php include "../parts/bottom.html";  ?>
