<?php

return [
    'score_min' => 1,
    'score_max' => 5,
    'criteria' => [
        'C1' => ['label' => 'Kualitas Rasa', 'weight' => 40, 'type' => 'benefit'],
        'C2' => ['label' => 'Porsi', 'weight' => 15, 'type' => 'benefit'],
        'C3' => ['label' => 'Kualitas Bahan', 'weight' => 20, 'type' => 'benefit'],
        'C4' => ['label' => 'Keterjangkauan Harga', 'weight' => 25, 'type' => 'cost'],
    ],
];
