function showEnigme1() {
    document.getElementById("enigme").innerHTML = `
    <h2>Énigme 1 : Le code du coffre</h2>
    <p>Un coffre s'ouvre avec un code à trois chiffres. Les chiffres sont tous différents, leur somme vaut 6 et le premier est le plus grand. Quel est le code ?</p>
    <form action="resultat.php" method="get">
        <label for="reponse1">Votre réponse</label>
        <input id="reponse1" name="reponse1" type="text" required>
        <button type="submit">Valider la réponse</button>
    </form>
`;
}

function showEnigme2() {
    document.getElementById("enigme").innerHTML = `
    <h2>Énigme 2 : Le nombre mystère</h2>
    <p>Je suis un nombre à deux chiffres. La somme de mes chiffres vaut 9. Mon chiffre des dizaines est le double de mon chiffre des unités. Qui suis-je ?</p>
    <form action="resultat.php" method="get">
        <label for="reponse2">Votre réponse</label>
        <input id="reponse2" name="reponse2" type="text" required>
        <button type="submit">Valider la réponse</button>
    </form>
`;
}

function showEnigme3() {
    document.getElementById("enigme").innerHTML = `
    <h2>Énigme 3 : Les trois interrupteurs</h2>
    <p>Dans une pièce, il y a trois interrupteurs. Dans une autre pièce fermée, il y a une ampoule. Un seul interrupteur commande l'ampoule. Tu peux manipuler les interrupteurs autant que tu veux, mais tu ne peux entrer qu'une seule fois dans la pièce de l'ampoule. Comment trouver le bon interrupteur ?</p>
    <form action="resultat.php" method="get">
        <label for="reponse3">Votre réponse</label>
        <input id="reponse3" name="reponse3" type="text" required>
        <button type="submit">Valider la réponse</button>
    </form>
`;
}

function showEnigme4() {
    document.getElementById("enigme").innerHTML = `
    <h2>Énigme 4 : Les âges</h2>
    <p>Un père a 40 ans et son fils a 10 ans. Dans combien d'années le père aura-t-il exactement deux fois l'âge de son fils ?</p>
    <form action="resultat.php" method="get">
        <label for="reponse4">Votre réponse</label>
        <input id="reponse4" name="reponse4" type="text" required>
        <button type="submit">Valider la réponse</button>
    </form>
`;
}

function showEnigme5() {
    document.getElementById("enigme").innerHTML = `
    <h2>Énigme 5 : La suite mystérieuse</h2>
    <p>Quel est le prochain nombre dans cette suite : 1, 4, 9, 16, 25, ... ?</p>
    <form action="resultat.php" method="get">
        <label for="reponse5">Votre réponse</label>
        <input id="reponse5" name="reponse5" type="text" required>
        <button type="submit">Valider la réponse</button>
    </form>
`;
}

function showEnigme6() {
    document.getElementById("enigme").innerHTML = `
    <h2>Énigme 6 : Le pont et la lampe</h2>
    <p>Quatre personnes doivent traverser un pont de nuit. Elles possèdent une seule lampe et ne peuvent traverser qu'avec elle. Le pont ne peut supporter que deux personnes à la fois. Les personnes mettent respectivement 1, 2, 5 et 10 minutes pour traverser. Quand deux personnes traversent ensemble, elles avancent à la vitesse de la plus lente. Quel est le temps minimum pour que tout le monde traverse ?</p>
    <form action="resultat.php" method="get">
        <label for="reponse6">Votre réponse (en minutes)</label>
        <input id="reponse6" name="reponse6" type="text" required>
        <button type="submit">Valider la réponse</button>
    </form>
`;
}

function showEnigme7() {
    document.getElementById("enigme").innerHTML = `
    <h2>Énigme 7 : Les pièces</h2>
    <p>Tu possèdes 8 pièces identiques en apparence. Une seule est plus lourde que les autres. Avec une balance à deux plateaux, comment trouver la pièce plus lourde en seulement deux pesées ?</p>
    <form action="resultat.php" method="get">
        <label for="reponse7">Votre réponse</label>
        <input id="reponse7" name="reponse7" type="text" required>
        <button type="submit">Valider la réponse</button>
    </form>
`;
}

function showEnigme8() {
    document.getElementById("enigme").innerHTML = `
    <h2>Énigme 8 : Le nombre caché</h2>
    <p>Je pense à un nombre. Je le multiplie par 3, j'ajoute 12, puis je divise le résultat par 3. J'obtiens 11. Quel était mon nombre de départ ?</p>
    <form action="resultat.php" method="get">
        <label for="reponse8">Votre réponse</label>
        <input id="reponse8" name="reponse8" type="text" required>
        <button type="submit">Valider la réponse</button>
    </form>
`;
}