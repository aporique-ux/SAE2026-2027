function afficherMdp() {
    const mdp = document.getElementById('mdp');
    const mdp1 = document.getElementById('mdp1');
    const mdp2 = document.getElementById('mdp2');
    const checkbox = document.getElementById('voirmdp');

    if (mdp) {
        if (checkbox.checked) {
            mdp.type = 'text';
        } else {
            mdp.type = 'password';
        }
    }

    if (mdp1) {
        if (checkbox.checked) {
            mdp1.type = 'text';
        } else {
            mdp1.type = 'password';
        }
    }

    if (mdp2) {
        if (checkbox.checked) {
            mdp2.type = 'text';
        } else {
            mdp2.type = 'password';
        }
    }
}
