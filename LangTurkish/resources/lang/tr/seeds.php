<?php

return [
    'rules' => '%SITENAME% sitesi kullanıcıları için genel kurallar',

    'settings' => [
        'language'       => 'tr',
        'currency'       => 'try',
        'guest_user'     => 'Ziyaretçi',
        'deleted_user'   => 'Silinmiş hesap',
        'default_status' => 'Hayalet',
        'description'    => 'Sitenizin kısa açıklaması',
        'logos'          => 'Rotor ile çalışan site',
        'moneyname'      => 'jeton,jeton,jeton',
        'scorename'      => 'puan,puan,puan',
    ],

    'statuses' => [
        'novice'       => 'Acemi',
        'local'        => 'Müdavim',
        'advanced'     => 'İleri düzey',
        'experienced'  => 'Deneyimli',
        'specialist'   => 'Uzman',
        'expert'       => 'Bilirkişi',
        'master'       => 'Usta',
        'professional' => 'Profesyonel',
        'guru'         => 'Guru',
        'legend'       => 'Efsane',
    ],

    'notices' => [
        'register_name' => 'Kayıtta özel hoş geldiniz mesajı',
        'register_text' => '<p>Hoş geldiniz, %username%!</p><p>Artık sitenin tam yetkili kullanıcısısınız. Kullanıcı adınızı ve şifrenizi güvenli bir yerde saklayın, siteye giriş için gerekli olacaklar.</p><p>Başlamadan önce <a href="/rules">site kurallarını</a> okumanızı öneririz, böylece hoş olmayan durumlardan kaçınırsınız.</p><p>İyi vakit geçirmenizi dileriz.</p><p>Saygılarımızla, site yönetimi!</p>',

        'down_upload_name' => 'Dosya yükleme bildirimi',
        'down_upload_text' => '<p>Dosya yükleme bildirimi.</p><p>Yeni dosya <strong>%page%</strong> yayımlanmak için onay bekliyor!</p>',

        'down_publish_name' => 'Dosya yayımlama bildirimi',
        'down_publish_text' => '<p>Dosya yayımlama bildirimi.</p><p><strong>%page%</strong> dosyanız incelendi ve indirmelere eklendi</p>',

        'down_unpublish_name' => 'Yayından kaldırma bildirimi',
        'down_unpublish_text' => '<p>Yayından kaldırma bildirimi.</p><p><strong>%page%</strong> dosyanız indirmelerden kaldırıldı</p>',

        'down_change_name' => 'Dosya değişikliği bildirimi',
        'down_change_text' => '<p>Dosya değişikliği bildirimi.</p><p><strong>%page%</strong> dosyanız bir moderatör tarafından değiştirildi, ek düzeltmeler yapmanız gerekebilir!</p>',

        'notify_name' => 'Kullanıcıdan bahsetme',
        'notify_text' => '<p>%login% adlı kullanıcı <strong>%page%</strong> sayfasında sizden bahsetti</p><p>%text%</p>',

        'comment_reply_name' => 'Yoruma yanıt',
        'comment_reply_text' => '<p>%login% adlı kullanıcı <strong>%page%</strong> sayfasındaki yorumunuzu yanıtladı</p><p>%text%</p>',

        'comment_added_name' => 'Kaydınıza yeni yorum',
        'comment_added_text' => '<p>%login% adlı kullanıcı <strong>%page%</strong> kaydınıza yorum yaptı</p><p>%text%</p>',

        'explain_name' => 'İhlal açıklaması',
        'explain_text' => '<p>İhlal açıklaması: %message%</p>',

        'offer_reply_name' => 'Sorun / öneri yanıtı',
        'offer_reply_text' => '<p>Sorununuza / önerinize verilen yanıt hakkında bildirim</p><p><strong>%page%</strong> sorununuz veya öneriniz yanıtlandı</p><p>Yanıt metni: %text%</p><p>Kaydın durumu: %status%</p>',

        'article_publish_name' => 'Makale yayımlama bildirimi',
        'article_publish_text' => '<p><strong>%page%</strong> makaleniz yayımlandı</p>',

        'article_unpublish_name' => 'Yayından kaldırma bildirimi',
        'article_unpublish_text' => '<p><strong>%page%</strong> makaleniz yayından kaldırıldı</p>',
    ],
];
