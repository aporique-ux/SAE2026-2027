// Compte à rebours de l'énigme.
function outOfTime() {
    // temps écoulé : on envoie le formulaire, le serveur comptera l'énigme comme ratée
    document.getElementById("formulaire").submit();
}

function startTimer(secondes) {
    let timeLeft = secondes;
    const timer = setInterval(() => {
        timeLeft--;
        if (timeLeft < 0) {
            timeLeft = 0;
        }
        document.getElementById("timer").innerHTML = timeLeft + "s";
        if (timeLeft <= 0) {
            clearInterval(timer);
            outOfTime();
        }
    }, 1000);
}
