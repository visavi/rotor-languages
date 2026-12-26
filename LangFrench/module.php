<?php

return [
    'name'        => 'Français (Французский язык)',
    'description' => 'Французский перевод интерфейса движка',
    'version'     => '1.1.0',
    'requires'    => '14.9.0',
    'author'      => 'Vantuz',
    'email'       => 'admin@visavi.net',
    'homepage'    => 'https://visavi.net',

    // Переводы не копируются: ядро подключает resources/lang как путь переводов
    'publish' => [
        'stubs/flags/fr.svg' => 'public/assets/flags/fr.svg',
    ],
];
