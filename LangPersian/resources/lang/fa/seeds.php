<?php

return [
    'rules' => 'قوانین عمومی کاربران سایت %SITENAME%',

    'settings' => [
        'language'       => 'fa',
        'currency'       => 'تومان',
        'guest_user'     => 'مهمان',
        'deleted_user'   => 'حساب حذف‌شده',
        'default_status' => 'روح',
        'description'    => 'توضیح کوتاه سایت شما',
        'logos'          => 'سایت ساخته‌شده با Rotor',
        'moneyname'      => 'سکه,سکه,سکه',
        'scorename'      => 'امتیاز,امتیاز,امتیاز',
    ],

    'statuses' => [
        'novice'       => 'تازه‌وارد',
        'local'        => 'اهل محل',
        'advanced'     => 'پیشرفته',
        'experienced'  => 'باتجربه',
        'specialist'   => 'متخصص',
        'expert'       => 'خبره',
        'master'       => 'استاد',
        'professional' => 'حرفه‌ای',
        'guru'         => 'گورو',
        'legend'       => 'اسطوره',
    ],

    'notices' => [
        'register_name' => 'پیام خوش‌آمد خصوصی هنگام ثبت‌نام',
        'register_text' => '<p>خوش آمدید، %username%!</p><p>اکنون شما کاربر کامل سایت هستید. نام کاربری و رمز عبور خود را در جای امنی نگه دارید؛ برای ورود به سایت به آن‌ها نیاز دارید.</p><p>پیش از استفاده از سایت پیشنهاد می‌کنیم <a href="/rules">قوانین سایت</a> را بخوانید تا با وضعیت ناخوشایندی روبه‌رو نشوید.</p><p>اوقات خوشی برایتان آرزو می‌کنیم.</p><p>با احترام، مدیریت سایت!</p>',

        'down_upload_name' => 'اعلان بارگذاری فایل',
        'down_upload_text' => '<p>اعلان بارگذاری فایل.</p><p>فایل جدید <strong>%page%</strong> برای انتشار نیاز به تأیید دارد!</p>',

        'down_publish_name' => 'اعلان انتشار فایل',
        'down_publish_text' => '<p>اعلان انتشار فایل.</p><p>فایل شما <strong>%page%</strong> با موفقیت بررسی و به دانلودها افزوده شد</p>',

        'down_unpublish_name' => 'اعلان لغو انتشار',
        'down_unpublish_text' => '<p>اعلان لغو انتشار.</p><p>انتشار فایل شما <strong>%page%</strong> در دانلودها لغو شد</p>',

        'down_change_name' => 'اعلان تغییر فایل',
        'down_change_text' => '<p>اعلان تغییر فایل.</p><p>فایل شما <strong>%page%</strong> توسط ناظر تغییر کرد؛ ممکن است اصلاحات بیشتری از سوی شما لازم باشد!</p>',

        'notify_name' => 'اشاره به کاربر',
        'notify_text' => '<p>کاربر %login% در صفحه <strong>%page%</strong> به شما اشاره کرد</p><p>%text%</p>',

        'comment_reply_name' => 'پاسخ به دیدگاه',
        'comment_reply_text' => '<p>کاربر %login% به دیدگاه شما در صفحه <strong>%page%</strong> پاسخ داد</p><p>%text%</p>',

        'comment_added_name' => 'دیدگاه جدید برای نوشته شما',
        'comment_added_text' => '<p>کاربر %login% برای نوشته شما <strong>%page%</strong> دیدگاه نوشت</p><p>%text%</p>',

        'explain_name' => 'توضیح تخلف',
        'explain_text' => '<p>توضیح تخلف: %message%</p>',

        'offer_reply_name' => 'پاسخ به مشکل / پیشنهاد',
        'offer_reply_text' => '<p>اعلان پاسخ به مشکل / پیشنهاد شما</p><p>به مشکل یا پیشنهاد شما <strong>%page%</strong> پاسخ داده شد</p><p>متن پاسخ: %text%</p><p>وضعیت: %status%</p>',

        'article_publish_name' => 'اعلان انتشار مقاله',
        'article_publish_text' => '<p>مقاله شما <strong>%page%</strong> منتشر شد</p>',

        'article_unpublish_name' => 'اعلان لغو انتشار',
        'article_unpublish_text' => '<p>انتشار مقاله شما <strong>%page%</strong> لغو شد</p>',
    ],
];
