function afficherMdp() {
    const mdp = document.getElementById('mdp');
    const mdp1 = document.getElementById('mdp1');
    const mdp2 = document.getElementById('mdp2');
    const checkbox = document.getElementById('voirmdp');

    if (mdp) {
        mdp.type = checkbox.checked ? 'text' : 'password';
    }

    if (mdp1) {
        mdp1.type = checkbox.checked ? 'text' : 'password';
    }

    if (mdp2) {
        mdp2.type = checkbox.checked ? 'text' : 'password';
    }
}
