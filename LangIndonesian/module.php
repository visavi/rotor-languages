<?php

return [
    'name'        => 'Bahasa Indonesia (Индонезийский язык)',
    'description' => 'Индонезийский перевод интерфейса движка',
    'version'     => '1.0.1',
    'requires'    => '14.9.0',
    'author'      => 'Vantuz',
    'email'       => 'admin@visavi.net',
    'homepage'    => 'https://visavi.net',

    // Переводы не копируются: ядро подключает resources/lang как путь переводов
    'publish' => [
        'stubs/flags/id.svg' => 'public/assets/flags/id.svg',
    ],
];
