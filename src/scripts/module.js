
// Quand on clique sur un bâtiment du plan, on descend jusqu'à la fenêtre du jeu (l'iframe)
function descendreVersLeJeu() {
    document.getElementById("cadre").scrollIntoView();
}
 
//quand la souris est sur un bâtiment, on ajoute la classe gris
function survolDebut(num) {
    document.getElementById("bat" + num).classList.add("gris");
}
 
//quand elle part, on l'enlève
function survolFin(num) {
    document.getElementById("bat" + num).classList.remove("gris");
}
 
