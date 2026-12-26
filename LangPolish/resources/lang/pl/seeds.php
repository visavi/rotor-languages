<?php

return [
    'rules' => 'Ogólne zasady dla użytkowników strony %SITENAME%',

    'settings' => [
        'language'       => 'pl',
        'currency'       => 'pln',
        'guest_user'     => 'Gość',
        'deleted_user'   => 'Usunięte konto',
        'default_status' => 'Duch',
        'description'    => 'Krótki opis Twojej strony',
        'logos'          => 'Strona na silniku Rotor',
        'moneyname'      => 'moneta,monety,monet',
        'scorename'      => 'punkt,punkty,punktów',
    ],

    'statuses' => [
        'novice'       => 'Nowicjusz',
        'local'        => 'Stały bywalec',
        'advanced'     => 'Zaawansowany',
        'experienced'  => 'Doświadczony',
        'specialist'   => 'Specjalista',
        'expert'       => 'Ekspert',
        'master'       => 'Mistrz',
        'professional' => 'Profesjonalista',
        'guru'         => 'Guru',
        'legend'       => 'Legenda',
    ],

    'notices' => [
        'register_name' => 'Prywatne powitanie przy rejestracji',
        'register_text' => '<p>Witaj, %username%!</p><p>Twoje konto na stronie jest już gotowe. Zachowaj login i hasło w bezpiecznym miejscu, będą potrzebne do logowania.</p><p>Na początek zalecamy zapoznać się z <a href="/rules">regulaminem strony</a>, pomoże to uniknąć nieprzyjemnych sytuacji.</p><p>Życzymy miło spędzonego czasu.</p><p>Z poważaniem, administracja strony!</p>',

        'down_upload_name' => 'Powiadomienie o przesłaniu pliku',
        'down_upload_text' => '<p>Powiadomienie o przesłaniu pliku.</p><p>Nowy plik <strong>%page%</strong> wymaga zatwierdzenia przed publikacją!</p>',

        'down_publish_name' => 'Powiadomienie o publikacji pliku',
        'down_publish_text' => '<p>Powiadomienie o publikacji pliku.</p><p>Twój plik <strong>%page%</strong> został sprawdzony i dodany do plików do pobrania</p>',

        'down_unpublish_name' => 'Powiadomienie o cofnięciu publikacji',
        'down_unpublish_text' => '<p>Powiadomienie o cofnięciu publikacji.</p><p>Twój plik <strong>%page%</strong> został wycofany z plików do pobrania</p>',

        'down_change_name' => 'Powiadomienie o zmianie pliku',
        'down_change_text' => '<p>Powiadomienie o zmianie pliku.</p><p>Twój plik <strong>%page%</strong> został zmieniony przez moderatora, możliwe, że potrzebne będą dodatkowe poprawki z Twojej strony!</p>',

        'notify_name' => 'Wzmianka o użytkowniku',
        'notify_text' => '<p>Użytkownik %login% wspomniał o Tobie na stronie <strong>%page%</strong></p><p>%text%</p>',

        'comment_reply_name' => 'Odpowiedź na komentarz',
        'comment_reply_text' => '<p>Użytkownik %login% odpowiedział na Twój komentarz na stronie <strong>%page%</strong></p><p>%text%</p>',

        'comment_added_name' => 'Nowy komentarz do Twojego wpisu',
        'comment_added_text' => '<p>Użytkownik %login% skomentował Twój wpis <strong>%page%</strong></p><p>%text%</p>',

        'explain_name' => 'Wyjaśnienie naruszenia',
        'explain_text' => '<p>Wyjaśnienie naruszenia: %message%</p>',

        'offer_reply_name' => 'Odpowiedź na problem / propozycję',
        'offer_reply_text' => '<p>Powiadomienie o odpowiedzi na Twój problem / propozycję</p><p>Udzielono odpowiedzi na Twój problem lub propozycję <strong>%page%</strong></p><p>Treść odpowiedzi: %text%</p><p>Status wpisu: %status%</p>',

        'article_publish_name' => 'Powiadomienie o publikacji artykułu',
        'article_publish_text' => '<p>Twój artykuł <strong>%page%</strong> został opublikowany</p>',

        'article_unpublish_name' => 'Powiadomienie o cofnięciu publikacji',
        'article_unpublish_text' => '<p>Publikacja Twojego artykułu <strong>%page%</strong> została cofnięta</p>',
    ],
];
