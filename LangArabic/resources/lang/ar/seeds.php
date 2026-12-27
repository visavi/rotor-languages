<?php

return [
    'rules' => 'القواعد العامة لأعضاء الموقع %SITENAME%',

    'settings' => [
        'language'       => 'ar',
        'currency'       => 'دولار',
        'guest_user'     => 'زائر',
        'deleted_user'   => 'حساب محذوف',
        'default_status' => 'طيف',
        'description'    => 'وصف قصير لموقعك',
        'logos'          => 'موقع مبني على منصة Rotor',
        'moneyname'      => 'عملة,عملة,عملة,عملات,عملة,عملة',
        'scorename'      => 'نقطة,نقطة,نقطة,نقاط,نقطة,نقطة',
    ],

    'statuses' => [
        'novice'       => 'مبتدئ',
        'local'        => 'مقيم',
        'advanced'     => 'متقدم',
        'experienced'  => 'خبير',
        'specialist'   => 'اختصاصي',
        'expert'       => 'عارف',
        'master'       => 'متمرس',
        'professional' => 'محترف',
        'guru'         => 'معلّم',
        'legend'       => 'أسطورة',
    ],

    'notices' => [
        'register_name' => 'ترحيب عند التسجيل في الرسائل الخاصة',
        'register_text' => '<p>أهلًا وسهلًا، %username%!</p><p>أنت الآن عضو كامل العضوية في الموقع، احفظ اسم المستخدم وكلمة المرور في مكان آمن، فستحتاج إليهما للدخول إلى موقعنا.</p><p>قبل تصفح الموقع ننصحك بالاطلاع على <a href="/rules">قواعد الموقع</a>، فهذا يساعدك على تجنب المواقف غير السارة.</p><p>نتمنى لك وقتًا ممتعًا.</p><p>مع أطيب التحيات، إدارة الموقع!</p>',

        'down_upload_name' => 'إشعار برفع ملف',
        'down_upload_text' => '<p>إشعار برفع ملف.</p><p>الملف الجديد <strong>%page%</strong> بحاجة إلى الموافقة على نشره!</p>',

        'down_publish_name' => 'إشعار بنشر ملف',
        'down_publish_text' => '<p>إشعار بنشر ملف.</p><p>اجتاز ملفك <strong>%page%</strong> المراجعة بنجاح وأُضيف إلى التنزيلات</p>',

        'down_unpublish_name' => 'إشعار بإلغاء النشر',
        'down_unpublish_text' => '<p>إشعار بإلغاء النشر.</p><p>أُلغي نشر ملفك <strong>%page%</strong> من التنزيلات</p>',

        'down_change_name' => 'إشعار بتعديل ملف',
        'down_change_text' => '<p>إشعار بتعديل ملف.</p><p>عدّل المشرف ملفك <strong>%page%</strong>، وقد تكون هناك حاجة إلى تصحيحات إضافية منك!</p>',

        'notify_name' => 'الإشارة إلى عضو',
        'notify_text' => '<p>أشار إليك العضو %login% في الصفحة <strong>%page%</strong></p><p>%text%</p>',

        'comment_reply_name' => 'رد على تعليق',
        'comment_reply_text' => '<p>رد العضو %login% على تعليقك في الصفحة <strong>%page%</strong></p><p>%text%</p>',

        'comment_added_name' => 'تعليق جديد على منشورك',
        'comment_added_text' => '<p>علّق العضو %login% على منشورك <strong>%page%</strong></p><p>%text%</p>',

        'explain_name' => 'توضيح المخالفة',
        'explain_text' => '<p>توضيح المخالفة: %message%</p>',

        'offer_reply_name' => 'رد على مشكلة / اقتراح',
        'offer_reply_text' => '<p>إشعار بالرد على مشكلتك / اقتراحك</p><p>تم الرد على مشكلتك أو اقتراحك <strong>%page%</strong></p><p>نص الرد: %text%</p><p>حالة السجل: %status%</p>',

        'article_publish_name' => 'إشعار بنشر مقال',
        'article_publish_text' => '<p>تم نشر مقالك <strong>%page%</strong></p>',

        'article_unpublish_name' => 'إشعار بإلغاء النشر',
        'article_unpublish_text' => '<p>تم إلغاء نشر مقالك <strong>%page%</strong></p>',
    ],
];
