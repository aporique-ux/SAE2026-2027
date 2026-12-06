function outOfTime() {
    document.getElementById("enigme").innerHTML = `
    <h2>Temps écoulé !</h2>
    <p>Vous n'avez plus de temps pour résoudre cette énigme.</p>
`;
}

function startTimer() {
    let timeLeft = 30; // 30 secondes
    const timer = setInterval(() => {
        timeLeft--;
        document.getElementById("timer").innerHTML = timeLeft + "s";
        if (timeLeft <= 0) {
            clearInterval(timer);
            outOfTime();
        }
    }, 1000);
}

function showEnigme1() {
    document.getElementById("enigme").innerHTML = `
    <h2>Énigme 1 : Le code du coffre</h2>
    <p>Un coffre s'ouvre avec un code à trois chiffres. Les chiffres sont tous différents, leur somme vaut 6 et le premier est le plus grand. Quel est le code ?</p>
    <form action="resultat.php" method="get">
        <label for="reponse1">Votre réponse</label>
        <input id="reponse1" name="reponse1" type="text" required>
        <button type="submit">Valider la réponse</button>
    </form>
    <p id="timer">30s</p>
`;
    startTimer();
}// Réponse : 321

function showEnigme2() {
    document.getElementById("enigme").innerHTML = `
    <h2>Énigme 2 : Le nombre mystère</h2>
    <p>Je suis un nombre à deux chiffres. La somme de mes chiffres vaut 9. Mon chiffre des dizaines est le double de mon chiffre des unités. Qui suis-je ?</p>
    <form action="resultat.php" method="get">
        <label for="reponse2">Votre réponse</label>
        <input id="reponse2" name="reponse2" type="text" required>
        <button type="submit">Valider la réponse</button>
    </form>
    <p id="timer">30s</p>
`;
    startTimer();
}// Réponse : 63

function showEnigme3() {
    document.getElementById("enigme").innerHTML = `
    <h2>Énigme 3 : Les billes</h2>
    <p>Lucas possède 24 billes. Il donne un tiers de ses billes à son frère, puis il perd 4 billes pendant une partie. Combien de billes lui reste-t-il ?</p>
    <form action="resultat.php" method="get">
        <label for="reponse3">Votre réponse</label>
        <input id="reponse3" name="reponse3" type="number" required>
        <button type="submit">Valider la réponse</button>
    </form>
    <p id="timer">30s</p>
`;
    startTimer();
}// Réponse : 12

function showEnigme4() {
    document.getElementById("enigme").innerHTML = `
    <h2>Énigme 4 : Les âges</h2>
    <p>Un père a 40 ans et son fils a 10 ans. Dans combien d'années le père aura-t-il exactement deux fois l'âge de son fils ?</p>
    <form action="resultat.php" method="get">
        <label for="reponse4">Votre réponse</label>
        <input id="reponse4" name="reponse4" type="text" required>
        <button type="submit">Valider la réponse</button>
    </form>
    <p id="timer">30s</p>
`;
    startTimer();
}// Réponse : 20

function showEnigme5() {
    document.getElementById("enigme").innerHTML = `
    <h2>Énigme 5 : La suite mystérieuse</h2>
    <p>Quel est le prochain nombre dans cette suite : 1, 4, 9, 16, 25, ... ?</p>
    <form action="resultat.php" method="get">
        <label for="reponse5">Votre réponse</label>
        <input id="reponse5" name="reponse5" type="text" required>
        <button type="submit">Valider la réponse</button>
    </form>
    <p id="timer">30s</p>
`;
    startTimer();
}// Réponse : 36

function showEnigme6() {
    document.getElementById("enigme").innerHTML = `
    <h2>Énigme 6 : Le pont et la lampe</h2>
    <p>Quatre personnes doivent traverser un pont de nuit. Elles possèdent une seule lampe et ne peuvent traverser qu'avec elle. Le pont ne peut supporter que deux personnes à la fois. Les personnes mettent respectivement 1, 2, 5 et 10 minutes pour traverser. Quand deux personnes traversent ensemble, elles avancent à la vitesse de la plus lente. Quel est le temps minimum pour que tout le monde traverse ?</p>
    <form action="resultat.php" method="get">
        <label for="reponse6">Votre réponse (en minutes)</label>
        <input id="reponse6" name="reponse6" type="text" required>
        <button type="submit">Valider la réponse</button>
    </form>
    <p id="timer">30s</p>
`;
    startTimer();
}// Réponse : 17

function showEnigme7() {
    document.getElementById("enigme").innerHTML = `
    <h2>Énigme 7 : Le code secret</h2>
    <p>Un code est composé de deux chiffres différents. Leur somme vaut 11 et leur différence vaut 3. Quel est le plus grand des deux chiffres ?</p>
    <form action="resultat.php" method="get">
        <label for="reponse7">Votre réponse</label>
        <input id="reponse7" name="reponse7" type="number" required>
        <button type="submit">Valider la réponse</button>
    </form>
    <p id="timer">30s</p>
`;
    startTimer();
}// Réponse : 7

function showEnigme8() {
    document.getElementById("enigme").innerHTML = `
    <h2>Énigme 8 : Le nombre caché</h2>
    <p>Je pense à un nombre. Je le multiplie par 3, j'ajoute 12, puis je divise le résultat par 3. J'obtiens 11. Quel était mon nombre de départ ?</p>
    <form action="resultat.php" method="get">
        <label for="reponse8">Votre réponse</label>
        <input id="reponse8" name="reponse8" type="text" required>
        <button type="submit">Valider la réponse</button>
    </form>
    <p id="timer">30s</p>
`;
    startTimer();
}// Réponse : 7