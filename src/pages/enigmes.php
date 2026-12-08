<?php
// Les énigmes du jeu. Les réponses restent ici, côté serveur : le joueur ne peut pas les lire.
// porte  = zone cliquable sur la photo (affichée en 600 px de large) : x1, y1, x2, y2
// temps  = nombre de secondes pour répondre
// reponses = la ou les bonnes réponses (on peut en mettre deux si l'énigme a deux solutions)

$enigmes = [
    1 => [
        'batiment' => 'BA1 - Garros',
        'photo'    => 'garrosboucher.jpg',
        'porte'    => '129,281,305,381',
        'temps'    => 30,
        'titre'    => 'Le code du coffre',
        'texte'    => "Un coffre s'ouvre avec un code à trois chiffres. Les chiffres sont tous différents et non nuls, leur somme vaut 6 et ils sont rangés du plus grand au plus petit. Quel est le code ?",
        'reponses' => [321],
    ],
    2 => [
        'batiment' => 'BA2 - Boucher',
        'photo'    => 'garrosboucher.jpg',
        'porte'    => '129,281,305,381',
        'temps'    => 30,
        'titre'    => 'Le nombre mystère',
        'texte'    => "Je suis un nombre à deux chiffres. La somme de mes chiffres vaut 9. Mon chiffre des dizaines est le double de mon chiffre des unités. Qui suis-je ?",
        'reponses' => [63],
    ],
    3 => [
        'batiment' => 'BA3 - Bastié',
        'photo'    => 'bastie.jpg',
        'porte'    => '346,164,422,229',
        'temps'    => 30,
        'titre'    => 'Les billes',
        'texte'    => "Lucas possède 24 billes. Il donne un tiers de ses billes à son frère, puis il perd 4 billes pendant une partie. Combien de billes lui reste-t-il ?",
        'reponses' => [12],
    ],
    4 => [
        'batiment' => 'BA4 - Saint-Exupéry',
        'photo'    => 'saintex.jpg',
        'porte'    => '111,252,199,316',
        'temps'    => 30,
        'titre'    => 'Les âges',
        'texte'    => "Un père a 40 ans et son fils a 10 ans. Dans combien d'années le père aura-t-il exactement deux fois l'âge de son fils ?",
        'reponses' => [20],
    ],
    5 => [
        'batiment' => 'BA5 - Mermoz',
        'photo'    => 'mermoz.jpg',
        'porte'    => '193,328,363,404',
        'temps'    => 30,
        'titre'    => 'La suite mystérieuse',
        'texte'    => "Quel est le prochain nombre dans cette suite : 1, 4, 9, 16, 25, ... ?",
        'reponses' => [36],
    ],
    6 => [
        'batiment' => 'BA6 - Blériot',
        'photo'    => 'blerot.jpg',
        'porte'    => '135,202,234,322',
        'temps'    => 90,
        'titre'    => 'Le pont et la lampe',
        'texte'    => "Quatre personnes doivent traverser un pont de nuit. Elles possèdent une seule lampe et ne peuvent traverser qu'avec elle. Le pont ne peut supporter que deux personnes à la fois. Les personnes mettent respectivement 1, 2, 5 et 10 minutes pour traverser. Quand deux personnes traversent ensemble, elles avancent à la vitesse de la plus lente. Quel est le temps minimum (en minutes) pour que tout le monde traverse ?",
        'reponses' => [17],
    ],
    7 => [
        'batiment' => 'BA7 - Ancienne loge du gardien',
        'photo'    => 'loge_gardien.jpg',
        'porte'    => '404,146,457,328',
        'temps'    => 30,
        'titre'    => 'Le code secret',
        'texte'    => "Un code est composé de deux chiffres différents. Leur somme vaut 11 et leur différence vaut 3. Quel est le plus grand des deux chiffres ?",
        'reponses' => [7],
    ],
    8 => [
        'batiment' => 'BA8 - Modulaires',
        'photo'    => 'modulaires.jpg',
        'porte'    => '311,185,381,290',
        'temps'    => 30,
        'titre'    => 'Le nombre caché',
        'texte'    => "Je pense à un nombre. Je le multiplie par 3, j'ajoute 12, puis je divise le résultat par 3. J'obtiens 11. Quel était mon nombre de départ ?",
        'reponses' => [7],
    ],
];
?>
