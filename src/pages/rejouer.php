<?php
session_start();
unset($_SESSION['faites'], $_SESSION['debut'], $_SESSION['en_cours'], $_SESSION['echecs']);   // on efface la progression du jeu
header('Location: module.php');
exit;
?>
