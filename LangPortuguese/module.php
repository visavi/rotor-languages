<?php

return [
    'name'        => 'Português (Португальский язык)',
    'description' => 'Португальский перевод интерфейса движка (бразильский вариант)',
    'version'     => '1.0.0',
    'requires'    => '14.9.0',
    'author'      => 'Vantuz',
    'email'       => 'admin@visavi.net',
    'homepage'    => 'https://visavi.net',

    // Переводы не копируются: ядро подключает resources/lang как путь переводов
    'publish' => [
        'stubs/flags/pt.svg' => 'public/assets/flags/pt.svg',
    ],
];
