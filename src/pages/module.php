<?php include "../parts/top.php";  ?>


    <main>
        <section>
            <img src="../images/Carte IUT.png" alt="Carte IUT" usemap="#IUTmap">
            <map name="IUTmap">
                <area alt="BA1" title="BA1" onclick="" coords="245,97,285,253" shape="rect">
                <area alt="BA2" title="BA2" onclick="" coords="232,255,360,256,358,381,282,381,283,291,235,290" shape="poly">
                <area alt="BA3" title="BA3" onclick="" coords="362,93,725,285" shape="rect">
                <area alt="BA4" title="BA4" onclick="" coords="72,457,218,465,221,393,168,390,156,379,141,380,99,389" shape="poly">
                <area alt="BA5" title="BA5" onclick="" coords="480,340,480,376,534,379,532,424,669,429,670,383,621,375,620,345" shape="poly">
                <area alt="BA6" title="BA6" onclick="" coords="420,434,60" shape="circle">
                <area alt="BA7" title="BA7" onclick="" coords="534,476,691,522" shape="rect">
                <area alt="BA8" title="BA8" onclick="" coords="333,493,340,493,340,521,220,519,220,491,238,491,238,461,333,463,333,493" shape="poly">
            </map>
            <article>
                <h2>Le code du coffre</h2>
                <p>Un coffre s'ouvre avec un code à trois chiffres. Les chiffres sont tous différents, leur somme vaut 6 et le premier est le plus grand. Quel est le code ?</p>
                <form action="resultat.php" method="get">
                    <label for="reponse">Votre réponse</label>
                    <input id="reponse" name="reponse" type="text" required>
                    <button type="submit">Valider la réponse</button>
                </form>
            </article>
        </section>
    </main>

<?php include "../parts/bottom.html";  ?>