<?php
//Les énigmes du jeu.
//les réponses restent côté serveur ( donc ici) : le joueur ne peut pas les lire.
//porte = zone cliquable sur la photo (affichée en 600 px de large) : x1, y1, x2, y2
//temps = nombre de secondes pour répondre
//reponses = la ou les bonnes réponses (deux nombres si l'énigme a deux solutions)
//explication = ce qui s'affiche après l'énigme

$enigmes = [
    1 => [
        'batiment' => 'BA1 - Garros',
        'photo'    => 'garrosboucher.jpg',
        'porte'    => '129,281,305,381',
        'temps'    => 30,
        'titre'    => 'Le code du coffre',
        'texte'    => "Un coffre s'ouvre avec un code à trois chiffres. Les chiffres sont tous différents et non nuls, leur somme vaut 6 et ils sont rangés du plus grand au plus petit. Quel est le code ?",
        'reponses' => [321],
        'explication' => "Trois chiffres différents, non nuls, de somme 6 : il n'y a que 1, 2 et 3 (1 + 2 + 3 = 6). Rangés du plus grand au plus petit, cela donne 321.",
    ],
    2 => [
        'batiment' => 'BA2 - Boucher',
        'photo'    => 'garrosboucher.jpg',
        'porte'    => '129,281,305,381',
        'temps'    => 30,
        'titre'    => 'Le nombre mystère',
        'texte'    => "Je suis un nombre à deux chiffres. La somme de mes chiffres vaut 9. Mon chiffre des dizaines est le double de mon chiffre des unités. Qui suis-je ?",
        'reponses' => [63],
        'explication' => "Si le chiffre des unités vaut u, celui des dizaines vaut 2u. La somme fait 3u = 9, donc u = 3 et le chiffre des dizaines est 6. Le nombre est 63.",
    ],
    3 => [
        'batiment' => 'BA3 - Bastié',
        'photo'    => 'bastie.jpg',
        'porte'    => '346,164,422,229',
        'temps'    => 30,
        'titre'    => 'Les billes',
        'texte'    => "Lucas possède 24 billes. Il donne un tiers de ses billes à son frère, puis il perd 4 billes pendant une partie. Combien de billes lui reste-t-il ?",
        'reponses' => [12],
        'explication' => "Un tiers de 24 billes, c'est 8 billes données. Il lui reste 24 - 8 = 16 billes, puis 16 - 4 = 12.",
    ],
    4 => [
        'batiment' => 'BA4 - Saint-Exupéry',
        'photo'    => 'saintex.jpg',
        'porte'    => '111,252,199,316',
        'temps'    => 30,
        'titre'    => 'Les âges',
        'texte'    => "Un père a 40 ans et son fils a 10 ans. Dans combien d'années le père aura-t-il exactement deux fois l'âge de son fils ?",
        'reponses' => [20],
        'explication' => "Dans x années, le père aura 40 + x ans et le fils 10 + x ans. On veut 40 + x = 2 × (10 + x), donc 40 + x = 20 + 2x, donc x = 20.",
    ],
    5 => [
        'batiment' => 'BA5 - Mermoz',
        'photo'    => 'mermoz.jpg',
        'porte'    => '193,328,363,404',
        'temps'    => 30,
        'titre'    => 'La suite mystérieuse',
        'texte'    => "Quel est le prochain nombre dans cette suite : 1, 4, 9, 16, 25, ... ?",
        'reponses' => [36],
        'explication' => "Ce sont les carrés des nombres : 1², 2², 3², 4², 5². Le suivant est 6² = 36.",
    ],
    6 => [
        'batiment' => 'BA6 - Blériot',
        'photo'    => 'blerot.jpg',
        'porte'    => '135,202,234,322',
        'temps'    => 90,
        'titre'    => 'Le pont et la lampe',
        'texte'    => "Quatre personnes doivent traverser un pont de nuit. Elles possèdent une seule lampe et ne peuvent traverser qu'avec elle. Le pont ne peut supporter que deux personnes à la fois. Les personnes mettent respectivement 1, 2, 5 et 10 minutes pour traverser. Quand deux personnes traversent ensemble, elles avancent à la vitesse de la plus lente. Quel est le temps minimum (en minutes) pour que tout le monde traverse ?",
        'reponses' => [17],
        'explication' => "1 et 2 traversent (2 min), 1 revient (1 min), 5 et 10 traversent (10 min), 2 revient (2 min), 1 et 2 traversent (2 min). Total : 2 + 1 + 10 + 2 + 2 = 17 minutes.",
    ],
    7 => [
        'batiment' => 'BA7 - Ancienne loge du gardien',
        'photo'    => 'loge_gardien.jpg',
        'porte'    => '404,146,457,328',
        'temps'    => 30,
        'titre'    => 'Le code secret',
        'texte'    => "Un code est composé de deux chiffres différents. Leur somme vaut 11 et leur différence vaut 3. Quel est le plus grand des deux chiffres ?",
        'reponses' => [7],
        'explication' => "Si les deux chiffres sont a et b : a + b = 11 et a - b = 3. En additionnant les deux, 2a = 14, donc a = 7 et b = 4. Le plus grand est 7.",
    ],
    8 => [
        'batiment' => 'BA8 - Modulaires',
        'photo'    => 'modulaires.jpg',
        'porte'    => '311,185,381,290',
        'temps'    => 30,
        'titre'    => 'Le nombre caché',
        'texte'    => "Je pense à un nombre. Je le multiplie par 3, j'ajoute 12, puis je divise le résultat par 3. J'obtiens 11. Quel était mon nombre de départ ?",
        'reponses' => [7],
        'explication' => "On remonte à l'envers : 11 × 3 = 33, puis 33 - 12 = 21, puis 21 ÷ 3 = 7. Le nombre de départ était 7.",
    ],
];
?>
