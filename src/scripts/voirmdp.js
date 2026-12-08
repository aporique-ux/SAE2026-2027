
function afficherMdp() {
    const mdp = document.getElementById('mdp');
    const mdp2 = document.getElementById('mdp2');
    const checkbox = document.getElementById('voirmdp');

    if (mdp) {
        mdp.type = checkbox.checked ? 'text' : 'password';
    }

    if (mdp2) {
        mdp2.type = checkbox.checked ? 'text' : 'password';
    }
}
