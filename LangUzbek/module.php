<?php

return [
    'name'        => 'Oʻzbekcha (Узбекский язык)',
    'description' => 'Узбекский перевод интерфейса движка',
    'version'     => '1.0.1',
    'requires'    => '14.9.0',
    'author'      => 'Vantuz',
    'email'       => 'admin@visavi.net',
    'homepage'    => 'https://visavi.net',

    // Переводы не копируются: ядро подключает resources/lang как путь переводов
    'publish' => [
        'stubs/flags/uz.svg' => 'public/assets/flags/uz.svg',
    ],
];
