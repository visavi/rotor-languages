<?php

return [
    'name'        => 'Deutsch (Немецкий язык)',
    'description' => 'Немецкий перевод интерфейса движка',
    'version'     => '1.0.0',
    'requires'    => '14.9.0',
    'author'      => 'Vantuz',
    'email'       => 'admin@visavi.net',
    'homepage'    => 'https://visavi.net',

    // Переводы не копируются: ядро подключает resources/lang как путь переводов
    'publish' => [
        'stubs/flags/de.svg' => 'public/assets/flags/de.svg',
    ],
];
