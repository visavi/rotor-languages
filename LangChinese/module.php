<?php

return [
    'name'        => '简体中文 (Китайский язык)',
    'description' => 'Китайский перевод интерфейса движка',
    'version'     => '1.0.0',
    'requires'    => '14.9.0',
    'author'      => 'Vantuz',
    'email'       => 'admin@visavi.net',
    'homepage'    => 'https://visavi.net',

    // Переводы не копируются: ядро подключает resources/lang как путь переводов
    'publish' => [
        'stubs/flags/zh.svg' => 'public/assets/flags/zh.svg',
    ],
];
