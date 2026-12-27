<?php

return [
    'rules' => '%SITENAME% saytının istifadəçiləri üçün ümumi qaydalar',

    'settings' => [
        'language'       => 'az',
        'currency'       => '₼',
        'guest_user'     => 'Qonaq',
        'deleted_user'   => 'Silinmiş hesab',
        'default_status' => 'Ruh',
        'description'    => 'Saytınızın qısa təsviri',
        'logos'          => 'Rotor mühərriki üzərində sayt',
        'moneyname'      => 'sikkə,sikkə,sikkə',
        'scorename'      => 'bal,bal,bal',
    ],

    'statuses' => [
        'novice'       => 'Yeni gələn',
        'local'        => 'Yerli',
        'advanced'     => 'Qabaqcıl',
        'experienced'  => 'Təcrübəli',
        'specialist'   => 'Mütəxəssis',
        'expert'       => 'Bilici',
        'master'       => 'Usta',
        'professional' => 'Peşəkar',
        'guru'         => 'Guru',
        'legend'       => 'Əfsanə',
    ],

    'notices' => [
        'register_name' => 'Qeydiyyat zamanı şəxsi mesajla salamlama',
        'register_text' => '<p>Xoş gəlmisiniz, %username%!</p><p>İndi siz saytın tamhüquqlu istifadəçisisiniz, login və şifrənizi etibarlı yerdə saxlayın, onlar saytımıza daxil olmaq üçün lazım olacaq.</p><p>Saytdan istifadə etməzdən əvvəl <a href="/rules">sayt qaydaları</a> ilə tanış olmağı tövsiyə edirik, bu sizə xoşagəlməz hallardan qaçmağa kömək edəcək.</p><p>Xoş vaxt keçirməyinizi arzulayırıq.</p><p>Hörmətlə, sayt administrasiyası!</p>',

        'down_upload_name' => 'Fayl yüklənməsi barədə bildiriş',
        'down_upload_text' => '<p>Fayl yüklənməsi barədə bildiriş.</p><p>Yeni <strong>%page%</strong> faylının dərci üçün təsdiq tələb olunur!</p>',

        'down_publish_name' => 'Faylın dərci barədə bildiriş',
        'down_publish_text' => '<p>Faylın dərci barədə bildiriş.</p><p><strong>%page%</strong> faylınız yoxlamadan uğurla keçdi və yükləmələrə əlavə edildi</p>',

        'down_unpublish_name' => 'Dərcdən çıxarılma barədə bildiriş',
        'down_unpublish_text' => '<p>Dərcdən çıxarılma barədə bildiriş.</p><p><strong>%page%</strong> faylınız yükləmələrdə dərcdən çıxarıldı</p>',

        'down_change_name' => 'Faylın dəyişdirilməsi barədə bildiriş',
        'down_change_text' => '<p>Faylın dəyişdirilməsi barədə bildiriş.</p><p><strong>%page%</strong> faylınız moderator tərəfindən dəyişdirildi, sizdən əlavə düzəlişlər tələb oluna bilər!</p>',

        'notify_name' => 'İstifadəçinin adının çəkilməsi',
        'notify_text' => '<p>%login% istifadəçisi <strong>%page%</strong> səhifəsində adınızı çəkdi</p><p>%text%</p>',

        'comment_reply_name' => 'Şərhə cavab',
        'comment_reply_text' => '<p>%login% istifadəçisi <strong>%page%</strong> səhifəsindəki şərhinizə cavab verdi</p><p>%text%</p>',

        'comment_added_name' => 'Yazınıza yeni şərh',
        'comment_added_text' => '<p>%login% istifadəçisi <strong>%page%</strong> yazınıza şərh yazdı</p><p>%text%</p>',

        'explain_name' => 'Pozuntunun izahı',
        'explain_text' => '<p>Pozuntunun izahı: %message%</p>',

        'offer_reply_name' => 'Problemə / təklifə cavab',
        'offer_reply_text' => '<p>Probleminizə / təklifinizə cavab barədə bildiriş</p><p><strong>%page%</strong> probleminizə və ya təklifinizə cavab verildi</p><p>Cavabın mətni: %text%</p><p>Yazının statusu: %status%</p>',

        'article_publish_name' => 'Məqalənin dərci barədə bildiriş',
        'article_publish_text' => '<p><strong>%page%</strong> məqaləniz dərc edildi</p>',

        'article_unpublish_name' => 'Dərcdən çıxarılma barədə bildiriş',
        'article_unpublish_text' => '<p><strong>%page%</strong> məqaləniz dərcdən çıxarıldı</p>',
    ],
];
