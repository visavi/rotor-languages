<?php

return [
    'rules' => 'Allgemeine Regeln für die Benutzer der Website %SITENAME%',

    'settings' => [
        'language'       => 'de',
        'currency'       => 'eur',
        'guest_user'     => 'Gast',
        'deleted_user'   => 'Gelöschtes Konto',
        'default_status' => 'Geist',
        'description'    => 'Kurze Beschreibung deiner Website',
        'logos'          => 'Website auf Basis von Rotor',
        'moneyname'      => 'Münze,Münzen,Münzen',
        'scorename'      => 'Punkt,Punkte,Punkte',
    ],

    'statuses' => [
        'novice'       => 'Neuling',
        'local'        => 'Stammgast',
        'advanced'     => 'Fortgeschrittener',
        'experienced'  => 'Erfahrener',
        'specialist'   => 'Spezialist',
        'expert'       => 'Experte',
        'master'       => 'Meister',
        'professional' => 'Profi',
        'guru'         => 'Guru',
        'legend'       => 'Legende',
    ],

    'notices' => [
        'register_name' => 'Private Begrüßung bei der Registrierung',
        'register_text' => '<p>Willkommen, %username%!</p><p>Du bist jetzt vollwertiger Benutzer der Website. Bewahre Benutzername und Passwort an einem sicheren Ort auf, du brauchst sie für die Anmeldung.</p><p>Wir empfehlen dir, zuerst die <a href="/rules">Regeln der Website</a> zu lesen, so vermeidest du unangenehme Situationen.</p><p>Wir wünschen dir viel Spaß.</p><p>Mit freundlichen Grüßen, die Administration der Website!</p>',

        'down_upload_name' => 'Benachrichtigung über eine hochgeladene Datei',
        'down_upload_text' => '<p>Benachrichtigung über eine hochgeladene Datei.</p><p>Die neue Datei <strong>%page%</strong> muss zur Veröffentlichung freigegeben werden!</p>',

        'down_publish_name' => 'Benachrichtigung über die Veröffentlichung einer Datei',
        'down_publish_text' => '<p>Benachrichtigung über die Veröffentlichung einer Datei.</p><p>Deine Datei <strong>%page%</strong> wurde geprüft und zu den Downloads hinzugefügt</p>',

        'down_unpublish_name' => 'Benachrichtigung über die Aufhebung der Veröffentlichung',
        'down_unpublish_text' => '<p>Benachrichtigung über die Aufhebung der Veröffentlichung.</p><p>Deine Datei <strong>%page%</strong> wurde aus den Downloads genommen</p>',

        'down_change_name' => 'Benachrichtigung über die Änderung einer Datei',
        'down_change_text' => '<p>Benachrichtigung über die Änderung einer Datei.</p><p>Deine Datei <strong>%page%</strong> wurde von einem Moderator geändert, möglicherweise sind weitere Korrekturen von dir nötig!</p>',

        'notify_name' => 'Erwähnung eines Benutzers',
        'notify_text' => '<p>Benutzer %login% hat dich auf der Seite <strong>%page%</strong> erwähnt</p><p>%text%</p>',

        'comment_reply_name' => 'Antwort auf einen Kommentar',
        'comment_reply_text' => '<p>Benutzer %login% hat auf deinen Kommentar auf der Seite <strong>%page%</strong> geantwortet</p><p>%text%</p>',

        'comment_added_name' => 'Neuer Kommentar zu deinem Eintrag',
        'comment_added_text' => '<p>Benutzer %login% hat deinen Eintrag <strong>%page%</strong> kommentiert</p><p>%text%</p>',

        'explain_name' => 'Erklärung zum Verstoß',
        'explain_text' => '<p>Erklärung zum Verstoß: %message%</p>',

        'offer_reply_name' => 'Antwort auf ein Problem / einen Vorschlag',
        'offer_reply_text' => '<p>Benachrichtigung über eine Antwort auf dein Problem / deinen Vorschlag</p><p>Auf dein Problem oder deinen Vorschlag <strong>%page%</strong> wurde geantwortet</p><p>Text der Antwort: %text%</p><p>Status des Eintrags: %status%</p>',

        'article_publish_name' => 'Benachrichtigung über die Veröffentlichung eines Artikels',
        'article_publish_text' => '<p>Dein Artikel <strong>%page%</strong> wurde veröffentlicht</p>',

        'article_unpublish_name' => 'Benachrichtigung über die Aufhebung der Veröffentlichung',
        'article_unpublish_text' => '<p>Die Veröffentlichung deines Artikels <strong>%page%</strong> wurde aufgehoben</p>',
    ],
];
