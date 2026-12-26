<?php

return [
    'rules' => 'Regole generali per gli utenti del sito %SITENAME%',

    'settings' => [
        'language'       => 'it',
        'currency'       => 'eur',
        'guest_user'     => 'Ospite',
        'deleted_user'   => 'Account eliminato',
        'default_status' => 'Fantasma',
        'description'    => 'Breve descrizione del tuo sito',
        'logos'          => 'Sito realizzato con Rotor',
        'moneyname'      => 'moneta,monete,monete',
        'scorename'      => 'punto,punti,punti',
    ],

    'statuses' => [
        'novice'       => 'Novellino',
        'local'        => 'Frequentatore',
        'advanced'     => 'Avanzato',
        'experienced'  => 'Veterano',
        'specialist'   => 'Specialista',
        'expert'       => 'Esperto',
        'master'       => 'Maestro',
        'professional' => 'Professionista',
        'guru'         => 'Guru',
        'legend'       => 'Leggenda',
    ],

    'notices' => [
        'register_name' => 'Messaggio privato di benvenuto alla registrazione',
        'register_text' => '<p>Benvenuto, %username%!</p><p>Ora sei un utente a tutti gli effetti del sito. Conserva nome utente e password in un luogo sicuro, ti serviranno per accedere.</p><p>Prima di iniziare ti consigliamo di leggere le <a href="/rules">regole del sito</a>, così eviterai situazioni spiacevoli.</p><p>Ti auguriamo buon divertimento.</p><p>Cordiali saluti, l\'amministrazione del sito!</p>',

        'down_upload_name' => 'Notifica di caricamento di un file',
        'down_upload_text' => '<p>Notifica di caricamento di un file.</p><p>Il nuovo file <strong>%page%</strong> richiede l\'approvazione per la pubblicazione!</p>',

        'down_publish_name' => 'Notifica di pubblicazione di un file',
        'down_publish_text' => '<p>Notifica di pubblicazione di un file.</p><p>Il tuo file <strong>%page%</strong> è stato verificato e aggiunto ai download</p>',

        'down_unpublish_name' => 'Notifica di ritiro dalla pubblicazione',
        'down_unpublish_text' => '<p>Notifica di ritiro dalla pubblicazione.</p><p>Il tuo file <strong>%page%</strong> è stato rimosso dai download</p>',

        'down_change_name' => 'Notifica di modifica di un file',
        'down_change_text' => '<p>Notifica di modifica di un file.</p><p>Il tuo file <strong>%page%</strong> è stato modificato da un moderatore, potrebbero essere necessarie altre correzioni da parte tua!</p>',

        'notify_name' => 'Menzione di un utente',
        'notify_text' => '<p>L\'utente %login% ti ha menzionato nella pagina <strong>%page%</strong></p><p>%text%</p>',

        'comment_reply_name' => 'Risposta a un commento',
        'comment_reply_text' => '<p>L\'utente %login% ha risposto al tuo commento nella pagina <strong>%page%</strong></p><p>%text%</p>',

        'comment_added_name' => 'Nuovo commento al tuo contenuto',
        'comment_added_text' => '<p>L\'utente %login% ha commentato il tuo contenuto <strong>%page%</strong></p><p>%text%</p>',

        'explain_name' => 'Spiegazione della violazione',
        'explain_text' => '<p>Spiegazione della violazione: %message%</p>',

        'offer_reply_name' => 'Risposta a un problema / suggerimento',
        'offer_reply_text' => '<p>Notifica di risposta al tuo problema / suggerimento</p><p>È stata data una risposta al tuo problema o suggerimento <strong>%page%</strong></p><p>Testo della risposta: %text%</p><p>Stato: %status%</p>',

        'article_publish_name' => 'Notifica di pubblicazione di un articolo',
        'article_publish_text' => '<p>Il tuo articolo <strong>%page%</strong> è stato pubblicato</p>',

        'article_unpublish_name' => 'Notifica di ritiro dalla pubblicazione',
        'article_unpublish_text' => '<p>Il tuo articolo <strong>%page%</strong> è stato ritirato dalla pubblicazione</p>',
    ],
];
