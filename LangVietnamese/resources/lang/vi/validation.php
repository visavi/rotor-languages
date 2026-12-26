<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Validation Language Lines
    |--------------------------------------------------------------------------
    |
    | The following language lines contain the default error messages used by
    | the validator class. Some of these rules have multiple versions such
    | as the size rules. Feel free to tweak each of these messages here.
    |
    */

    'accepted'        => 'Bạn phải chấp nhận :attribute.',
    'accepted_if'     => 'Phải chấp nhận :attribute khi :other là :value.',
    'active_url'      => 'Trường :attribute chứa URL không hợp lệ.',
    'after'           => 'Trường :attribute phải là ngày sau :date.',
    'after_or_equal'  => 'Trường :attribute phải là ngày sau hoặc bằng :date.',
    'alpha'           => 'Trường :attribute chỉ được chứa chữ cái.',
    'alpha_dash'      => 'Trường :attribute chỉ được chứa chữ cái, chữ số, gạch nối và gạch dưới.',
    'alpha_num'       => 'Trường :attribute chỉ được chứa chữ cái và chữ số.',
    'array'           => 'Trường :attribute phải là một mảng.',
    'attached'        => 'Trường :attribute đã được đính kèm.',
    'before'          => 'Trường :attribute phải là ngày trước :date.',
    'before_or_equal' => 'Trường :attribute phải là ngày trước hoặc bằng :date.',
    'between'         => [
        'array'   => 'Số phần tử trong trường :attribute phải từ :min đến :max.',
        'file'    => 'Dung lượng tệp trong trường :attribute phải từ :min đến :max kilobyte.',
        'numeric' => 'Trường :attribute phải từ :min đến :max.',
        'string'  => 'Số ký tự trong trường :attribute phải từ :min đến :max.',
    ],
    'boolean'          => 'Trường :attribute phải có giá trị kiểu logic.',
    'confirmed'        => 'Trường :attribute không khớp với phần xác nhận.',
    'current_password' => 'Mật khẩu không đúng.',
    'date'             => 'Trường :attribute không phải là ngày.',
    'date_equals'      => 'Trường :attribute phải là ngày bằng :date.',
    'date_format'      => 'Trường :attribute không đúng định dạng :format.',
    'different'        => 'Trường :attribute và :other phải khác nhau.',
    'digits'           => 'Trường số :attribute phải dài :digits chữ số.',
    'digits_between'   => 'Trường số :attribute phải dài từ :min đến :max chữ số.',
    'dimensions'       => 'Trường :attribute có kích thước ảnh không hợp lệ.',
    'distinct'         => 'Trường :attribute chứa giá trị trùng lặp.',
    'email'            => 'Trường :attribute phải là địa chỉ email hợp lệ.',
    'ends_with'        => 'Trường :attribute phải kết thúc bằng một trong các giá trị: :values',
    'exists'           => 'Giá trị đã chọn cho :attribute không hợp lệ.',
    'file'             => 'Trường :attribute phải là một tệp.',
    'filled'           => 'Trường :attribute là bắt buộc.',
    'gt'               => [
        'array'   => 'Số phần tử trong trường :attribute phải nhiều hơn :value.',
        'file'    => 'Dung lượng tệp trong trường :attribute phải lớn hơn :value kilobyte.',
        'numeric' => 'Trường :attribute phải lớn hơn :value.',
        'string'  => 'Số ký tự trong trường :attribute phải nhiều hơn :value.',
    ],
    'gte' => [
        'array'   => 'Số phần tử trong trường :attribute phải từ :value trở lên.',
        'file'    => 'Dung lượng tệp trong trường :attribute phải từ :value kilobyte trở lên.',
        'numeric' => 'Trường :attribute phải từ :value trở lên.',
        'string'  => 'Số ký tự trong trường :attribute phải từ :value trở lên.',
    ],
    'image'    => 'Trường :attribute phải là hình ảnh.',
    'in'       => 'Giá trị đã chọn cho :attribute không đúng.',
    'in_array' => 'Trường :attribute không tồn tại trong :other.',
    'integer'  => 'Trường :attribute phải là số nguyên.',
    'ip'       => 'Trường :attribute phải là địa chỉ IP hợp lệ.',
    'ipv4'     => 'Trường :attribute phải là địa chỉ IPv4 hợp lệ.',
    'ipv6'     => 'Trường :attribute phải là địa chỉ IPv6 hợp lệ.',
    'json'     => 'Trường :attribute phải là chuỗi JSON.',
    'lt'       => [
        'array'   => 'Số phần tử trong trường :attribute phải ít hơn :value.',
        'file'    => 'Dung lượng tệp trong trường :attribute phải nhỏ hơn :value kilobyte.',
        'numeric' => 'Trường :attribute phải nhỏ hơn :value.',
        'string'  => 'Số ký tự trong trường :attribute phải ít hơn :value.',
    ],
    'lte' => [
        'array'   => 'Số phần tử trong trường :attribute phải từ :value trở xuống.',
        'file'    => 'Dung lượng tệp trong trường :attribute phải từ :value kilobyte trở xuống.',
        'numeric' => 'Trường :attribute phải từ :value trở xuống.',
        'string'  => 'Số ký tự trong trường :attribute phải từ :value trở xuống.',
    ],
    'max' => [
        'array'   => 'Số phần tử trong trường :attribute không được vượt quá :max.',
        'file'    => 'Dung lượng tệp trong trường :attribute không được lớn hơn :max kilobyte.',
        'numeric' => 'Trường :attribute không được lớn hơn :max.',
        'string'  => 'Số ký tự trong trường :attribute không được vượt quá :max.',
    ],
    'mimes'     => 'Trường :attribute phải là tệp thuộc một trong các loại: :values.',
    'mimetypes' => 'Trường :attribute phải là tệp thuộc một trong các loại: :values.',
    'min'       => [
        'array'   => 'Số phần tử trong trường :attribute phải ít nhất là :min.',
        'file'    => 'Dung lượng tệp trong trường :attribute phải ít nhất là :min kilobyte.',
        'numeric' => 'Trường :attribute phải ít nhất là :min.',
        'string'  => 'Số ký tự trong trường :attribute phải ít nhất là :min.',
    ],
    'multiple_of'          => 'Giá trị của trường :attribute phải là bội số của :value',
    'not_in'               => 'Giá trị đã chọn cho :attribute không đúng.',
    'not_regex'            => 'Định dạng đã chọn cho :attribute không đúng.',
    'numeric'              => 'Trường :attribute phải là số.',
    'password'             => 'Mật khẩu không đúng.',
    'present'              => 'Trường :attribute phải có mặt.',
    'prohibited'           => 'Trường :attribute bị cấm.',
    'prohibited_if'        => 'Trường :attribute bị cấm khi :other là :value.',
    'prohibited_unless'    => 'Trường :attribute bị cấm trừ khi :other nằm trong :values.',
    'regex'                => 'Trường :attribute có định dạng không đúng.',
    'relatable'            => 'Không thể liên kết trường :attribute với tài nguyên này.',
    'required'             => 'Trường :attribute là bắt buộc.',
    'required_if'          => 'Trường :attribute là bắt buộc khi :other là :value.',
    'required_unless'      => 'Trường :attribute là bắt buộc khi :other khác :values.',
    'required_with'        => 'Trường :attribute là bắt buộc khi có :values.',
    'required_with_all'    => 'Trường :attribute là bắt buộc khi có :values.',
    'required_without'     => 'Trường :attribute là bắt buộc khi không có :values.',
    'required_without_all' => 'Trường :attribute là bắt buộc khi không có giá trị nào trong :values.',
    'same'                 => 'Giá trị của trường :attribute và :other phải trùng nhau.',
    'size'                 => [
        'array'   => 'Số phần tử trong trường :attribute phải bằng :size.',
        'file'    => 'Dung lượng tệp trong trường :attribute phải bằng :size kilobyte.',
        'numeric' => 'Trường :attribute phải bằng :size.',
        'string'  => 'Số ký tự trong trường :attribute phải bằng :size.',
    ],
    'starts_with' => 'Trường :attribute phải bắt đầu bằng một trong các giá trị: :values',
    'string'      => 'Trường :attribute phải là chuỗi.',
    'timezone'    => 'Trường :attribute phải là múi giờ hợp lệ.',
    'unique'      => 'Giá trị này của trường :attribute đã tồn tại.',
    'uploaded'    => 'Tải lên trường :attribute không thành công.',
    'url'         => 'Trường :attribute có định dạng URL không đúng.',
    'uuid'        => 'Trường :attribute phải là UUID hợp lệ.',

    /*
    |--------------------------------------------------------------------------
    | Custom Validation Language Lines
    |--------------------------------------------------------------------------
    |
    | Here you may specify custom validation messages for attributes using the
    | convention "attribute.rule" to name the lines. This makes it quick to
    | specify a specific custom language line for a given attribute rule.
    |
    */

    'custom' => [
        '_token' => [
            'in' => 'Mã phiên không đúng, hãy thử lại!',
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Custom Validation Attributes
    |--------------------------------------------------------------------------
    |
    | The following language lines are used to swap our attribute placeholder
    | with something more reader friendly such as "E-Mail Address" instead
    | of "email". This simply helps us make our message more expressive.
    |
    */

    'attributes' => [],
];
