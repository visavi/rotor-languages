<?php

return [
    'rules' => 'Nội quy chung dành cho người dùng trang web %SITENAME%',

    'settings' => [
        'language'       => 'vi',
        'currency'       => 'VND',
        'guest_user'     => 'Khách',
        'deleted_user'   => 'Tài khoản đã xóa',
        'default_status' => 'Bóng ma',
        'description'    => 'Mô tả ngắn về trang web của bạn',
        'logos'          => 'Trang web chạy trên Rotor',
        'moneyname'      => 'xu,xu,xu',
        'scorename'      => 'điểm,điểm,điểm',
    ],

    'statuses' => [
        'novice'       => 'Người mới',
        'local'        => 'Dân bản địa',
        'advanced'     => 'Nâng cao',
        'experienced'  => 'Dày dạn',
        'specialist'   => 'Chuyên viên',
        'expert'       => 'Am hiểu',
        'master'       => 'Bậc thầy',
        'professional' => 'Chuyên nghiệp',
        'guru'         => 'Cao thủ',
        'legend'       => 'Huyền thoại',
    ],

    'notices' => [
        'register_name' => 'Lời chào gửi tin nhắn riêng khi đăng ký',
        'register_text' => '<p>Chào mừng, %username%!</p><p>Bây giờ bạn là thành viên chính thức của trang web, hãy lưu tên đăng nhập và mật khẩu ở nơi an toàn, bạn sẽ cần chúng để đăng nhập.</p><p>Trước khi sử dụng trang web, bạn nên đọc <a href="/rules">nội quy trang web</a>, điều này sẽ giúp bạn tránh những tình huống khó chịu.</p><p>Chúc bạn có khoảng thời gian vui vẻ.</p><p>Trân trọng, ban quản trị trang web!</p>',

        'down_upload_name' => 'Thông báo tải tệp lên',
        'down_upload_text' => '<p>Thông báo tải tệp lên.</p><p>Tệp mới <strong>%page%</strong> cần được duyệt để đăng!</p>',

        'down_publish_name' => 'Thông báo đăng tệp',
        'down_publish_text' => '<p>Thông báo đăng tệp.</p><p>Tệp <strong>%page%</strong> của bạn đã được kiểm duyệt và thêm vào mục tải xuống</p>',

        'down_unpublish_name' => 'Thông báo gỡ đăng',
        'down_unpublish_text' => '<p>Thông báo gỡ đăng.</p><p>Tệp <strong>%page%</strong> của bạn đã bị gỡ khỏi mục tải xuống</p>',

        'down_change_name' => 'Thông báo thay đổi tệp',
        'down_change_text' => '<p>Thông báo thay đổi tệp.</p><p>Tệp <strong>%page%</strong> của bạn đã được điều hành viên sửa đổi, có thể bạn cần chỉnh sửa thêm!</p>',

        'notify_name' => 'Nhắc đến người dùng',
        'notify_text' => '<p>%login% đã nhắc đến bạn trên trang <strong>%page%</strong></p><p>%text%</p>',

        'comment_reply_name' => 'Trả lời bình luận',
        'comment_reply_text' => '<p>%login% đã trả lời bình luận của bạn trên trang <strong>%page%</strong></p><p>%text%</p>',

        'comment_added_name' => 'Bình luận mới cho mục của bạn',
        'comment_added_text' => '<p>%login% đã bình luận về mục <strong>%page%</strong> của bạn</p><p>%text%</p>',

        'explain_name' => 'Giải trình vi phạm',
        'explain_text' => '<p>Giải trình vi phạm: %message%</p>',

        'offer_reply_name' => 'Trả lời vấn đề / đề xuất',
        'offer_reply_text' => '<p>Thông báo trả lời vấn đề / đề xuất của bạn</p><p>Vấn đề hoặc đề xuất <strong>%page%</strong> của bạn đã được trả lời</p><p>Nội dung trả lời: %text%</p><p>Trạng thái: %status%</p>',

        'article_publish_name' => 'Thông báo đăng bài viết',
        'article_publish_text' => '<p>Bài viết <strong>%page%</strong> của bạn đã được đăng</p>',

        'article_unpublish_name' => 'Thông báo gỡ đăng',
        'article_unpublish_text' => '<p>Bài viết <strong>%page%</strong> của bạn đã bị gỡ đăng</p>',
    ],
];
