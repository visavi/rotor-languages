<?php

return [
    'rules' => 'Aturan umum untuk pengguna situs %SITENAME%',

    'settings' => [
        'language'       => 'id',
        'currency'       => 'Rp',
        'guest_user'     => 'Tamu',
        'deleted_user'   => 'Akun terhapus',
        'default_status' => 'Hantu',
        'description'    => 'Deskripsi singkat situs Anda',
        'logos'          => 'Situs berbasis Rotor',
        'moneyname'      => 'koin,koin,koin',
        'scorename'      => 'poin,poin,poin',
    ],

    'statuses' => [
        'novice'       => 'Pendatang baru',
        'local'        => 'Warga',
        'advanced'     => 'Mahir',
        'experienced'  => 'Berpengalaman',
        'specialist'   => 'Spesialis',
        'expert'       => 'Pakar',
        'master'       => 'Master',
        'professional' => 'Profesional',
        'guru'         => 'Guru',
        'legend'       => 'Legenda',
    ],

    'notices' => [
        'register_name' => 'Pesan sambutan saat pendaftaran',
        'register_text' => '<p>Selamat datang, %username%!</p><p>Sekarang Anda adalah pengguna penuh situs ini. Simpan nama pengguna dan kata sandi di tempat aman, Anda membutuhkannya untuk masuk ke situs kami.</p><p>Sebelum menjelajah, sebaiknya baca <a href="/rules">aturan situs</a> agar terhindar dari situasi yang tidak menyenangkan.</p><p>Selamat menikmati waktu Anda di sini.</p><p>Salam hormat, administrator situs!</p>',

        'down_upload_name' => 'Notifikasi unggahan file',
        'down_upload_text' => '<p>Notifikasi unggahan file.</p><p>File baru <strong>%page%</strong> menunggu persetujuan untuk diterbitkan!</p>',

        'down_publish_name' => 'Notifikasi penerbitan file',
        'down_publish_text' => '<p>Notifikasi penerbitan file.</p><p>File Anda <strong>%page%</strong> lolos pemeriksaan dan ditambahkan ke unduhan</p>',

        'down_unpublish_name' => 'Notifikasi pembatalan penerbitan',
        'down_unpublish_text' => '<p>Notifikasi pembatalan penerbitan.</p><p>File Anda <strong>%page%</strong> ditarik dari unduhan</p>',

        'down_change_name' => 'Notifikasi perubahan file',
        'down_change_text' => '<p>Notifikasi perubahan file.</p><p>File Anda <strong>%page%</strong> diubah oleh moderator, mungkin Anda perlu memperbaikinya lagi!</p>',

        'notify_name' => 'Sebutan pengguna',
        'notify_text' => '<p>%login% menyebut Anda di halaman <strong>%page%</strong></p><p>%text%</p>',

        'comment_reply_name' => 'Balasan komentar',
        'comment_reply_text' => '<p>%login% membalas komentar Anda di halaman <strong>%page%</strong></p><p>%text%</p>',

        'comment_added_name' => 'Komentar baru pada entri Anda',
        'comment_added_text' => '<p>%login% mengomentari entri Anda <strong>%page%</strong></p><p>%text%</p>',

        'explain_name' => 'Penjelasan pelanggaran',
        'explain_text' => '<p>Penjelasan pelanggaran: %message%</p>',

        'offer_reply_name' => 'Balasan untuk masalah / saran',
        'offer_reply_text' => '<p>Notifikasi balasan untuk masalah / saran Anda</p><p>Masalah atau saran Anda <strong>%page%</strong> telah dibalas</p><p>Isi balasan: %text%</p><p>Status entri: %status%</p>',

        'article_publish_name' => 'Notifikasi penerbitan artikel',
        'article_publish_text' => '<p>Artikel Anda <strong>%page%</strong> telah diterbitkan</p>',

        'article_unpublish_name' => 'Notifikasi pembatalan penerbitan',
        'article_unpublish_text' => '<p>Penerbitan artikel Anda <strong>%page%</strong> dibatalkan</p>',
    ],
];
