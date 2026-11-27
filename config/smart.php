<?php

return [
    'score_min' => 1,
    'score_max' => 5,
    'criteria' => [
        'rasa' => ['label' => 'Rasa', 'weight' => 30, 'type' => 'benefit'],
        'porsi' => ['label' => 'Porsi', 'weight' => 25, 'type' => 'benefit'],
        'bahan' => ['label' => 'Bahan', 'weight' => 25, 'type' => 'benefit'],
        'harga' => ['label' => 'Harga', 'weight' => 20, 'type' => 'cost'],
    ],
];
