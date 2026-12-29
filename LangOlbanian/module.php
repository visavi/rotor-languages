<?php

return [
    'name'        => 'Олбанскей йазыг',
    'description' => 'Олбанский язык (ol): коверкает русский интерфейс на лету. Флаг с медведом.',
    'info'        => 'Автоперевод всего сайта, включая модули и сообщения пользователей, в стиле «языка падонкафф»',
    'version'     => '1.0.2',
    'requires'    => '14.9.0',
    'author'      => 'Vantuz',
    'email'       => 'admin@visavi.net',
    'homepage'    => 'https://visavi.net',

    // Переводы не копируются: ядро подключает resources/lang как путь переводов
    'publish' => [
        'stubs/flags/ol.svg' => 'public/assets/flags/ol.svg',
    ],
];
