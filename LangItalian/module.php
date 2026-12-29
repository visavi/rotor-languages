<?php

return [
    'name'        => 'Italiano (Итальянский язык)',
    'description' => 'Итальянский перевод интерфейса движка',
    'version'     => '1.1.1',
    'requires'    => '14.9.0',
    'author'      => 'Vantuz',
    'email'       => 'admin@visavi.net',
    'homepage'    => 'https://visavi.net',

    // Переводы не копируются: ядро подключает resources/lang как путь переводов
    'publish' => [
        'stubs/flags/it.svg' => 'public/assets/flags/it.svg',
    ],
];
