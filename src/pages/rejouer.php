<?php
session_start();
unset($_SESSION['faites'], $_SESSION['debut']);   // on efface la progression du jeu
header('Location: module.php');
exit;
?>
