<?php

return [
    'name'        => 'Беларуская (Белорусский язык)',
    'description' => 'Белорусский перевод интерфейса движка',
    'version'     => '1.0.0',
    'requires'    => '14.9.0',
    'author'      => 'Vantuz',
    'email'       => 'admin@visavi.net',
    'homepage'    => 'https://visavi.net',

    // Переводы не копируются: ядро подключает resources/lang как путь переводов
    'publish' => [
        'stubs/flags/be.svg' => 'public/assets/flags/be.svg',
    ],
];
