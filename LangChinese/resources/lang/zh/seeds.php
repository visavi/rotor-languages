<?php

return [
    'rules' => '%SITENAME% 网站用户通用规则',

    'settings' => [
        'language'       => 'zh',
        'currency'       => '元',
        'guest_user'     => '游客',
        'deleted_user'   => '已删除账号',
        'default_status' => '幽灵',
        'description'    => '您的网站简介',
        'logos'          => '基于 Rotor 引擎的网站',
        'moneyname'      => '金币,金币,金币',
        'scorename'      => '积分,积分,积分',
    ],

    'statuses' => [
        'novice'       => '新手',
        'local'        => '常客',
        'advanced'     => '进阶',
        'experienced'  => '老手',
        'specialist'   => '专家',
        'expert'       => '行家',
        'master'       => '大师',
        'professional' => '专业人士',
        'guru'         => '宗师',
        'legend'       => '传奇',
    ],

    'notices' => [
        'register_name' => '注册时的私信欢迎语',
        'register_text' => '<p>欢迎您，%username%！</p><p>您现在是网站的正式用户，请妥善保管您的登录名和密码，登录本站时需要用到。</p><p>使用网站之前，建议您先阅读<a href="/rules">网站规则</a>，以避免不愉快的情况。</p><p>祝您度过愉快的时光。</p><p>网站管理团队敬上</p>',

        'down_upload_name' => '文件上传通知',
        'down_upload_text' => '<p>文件上传通知。</p><p>新文件 <strong>%page%</strong> 需要审核后才能发布！</p>',

        'down_publish_name' => '文件发布通知',
        'down_publish_text' => '<p>文件发布通知。</p><p>您的文件 <strong>%page%</strong> 已通过审核并添加到下载区</p>',

        'down_unpublish_name' => '取消发布通知',
        'down_unpublish_text' => '<p>取消发布通知。</p><p>您的文件 <strong>%page%</strong> 已从下载区取消发布</p>',

        'down_change_name' => '文件修改通知',
        'down_change_text' => '<p>文件修改通知。</p><p>您的文件 <strong>%page%</strong> 已被版主修改，可能需要您进一步修正！</p>',

        'notify_name' => '提及用户',
        'notify_text' => '<p>用户 %login% 在页面 <strong>%page%</strong> 中提到了您</p><p>%text%</p>',

        'comment_reply_name' => '评论回复',
        'comment_reply_text' => '<p>用户 %login% 回复了您在页面 <strong>%page%</strong> 的评论</p><p>%text%</p>',

        'comment_added_name' => '您的内容有新评论',
        'comment_added_text' => '<p>用户 %login% 评论了您的内容 <strong>%page%</strong></p><p>%text%</p>',

        'explain_name' => '违规说明',
        'explain_text' => '<p>违规说明：%message%</p>',

        'offer_reply_name' => '问题 / 建议的回复',
        'offer_reply_text' => '<p>您的问题 / 建议已有回复</p><p>您的问题或建议 <strong>%page%</strong> 已得到回复</p><p>回复内容：%text%</p><p>状态：%status%</p>',

        'article_publish_name' => '文章发布通知',
        'article_publish_text' => '<p>您的文章 <strong>%page%</strong> 已发布</p>',

        'article_unpublish_name' => '取消发布通知',
        'article_unpublish_text' => '<p>您的文章 <strong>%page%</strong> 已取消发布</p>',
    ],
];
