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

    'accepted'        => '您必须接受 :attribute。',
    'accepted_if'     => '当 :other 为 :value 时，必须接受 :attribute。',
    'active_url'      => ':attribute 字段包含无效的 URL。',
    'after'           => ':attribute 字段的日期必须晚于 :date。',
    'after_or_equal'  => ':attribute 字段的日期必须等于或晚于 :date。',
    'alpha'           => ':attribute 字段只能包含字母。',
    'alpha_dash'      => ':attribute 字段只能包含字母、数字、连字符和下划线。',
    'alpha_num'       => ':attribute 字段只能包含字母和数字。',
    'array'           => ':attribute 字段必须是数组。',
    'attached'        => ':attribute 字段已附加。',
    'before'          => ':attribute 字段的日期必须早于 :date。',
    'before_or_equal' => ':attribute 字段的日期必须等于或早于 :date。',
    'between'         => [
        'array'   => ':attribute 字段的元素数量必须在 :min 到 :max 之间。',
        'file'    => ':attribute 字段的文件大小必须在 :min 到 :max KB 之间。',
        'numeric' => ':attribute 字段必须在 :min 到 :max 之间。',
        'string'  => ':attribute 字段的字符数必须在 :min 到 :max 之间。',
    ],
    'boolean'          => ':attribute 字段必须为布尔值。',
    'confirmed'        => ':attribute 字段与确认内容不一致。',
    'current_password' => '密码错误。',
    'date'             => ':attribute 字段不是有效日期。',
    'date_equals'      => ':attribute 字段的日期必须等于 :date。',
    'date_format'      => ':attribute 字段与格式 :format 不符。',
    'different'        => ':attribute 和 :other 字段必须不同。',
    'digits'           => ':attribute 数字字段的长度必须为 :digits。',
    'digits_between'   => ':attribute 数字字段的长度必须在 :min 到 :max 之间。',
    'dimensions'       => ':attribute 字段的图片尺寸无效。',
    'distinct'         => ':attribute 字段包含重复的值。',
    'email'            => ':attribute 字段必须是有效的邮箱地址。',
    'ends_with'        => ':attribute 字段必须以下列值之一结尾：:values',
    'exists'           => ':attribute 的所选值不正确。',
    'file'             => ':attribute 字段必须是文件。',
    'filled'           => ':attribute 字段必填。',
    'gt'               => [
        'array'   => ':attribute 字段的元素数量必须大于 :value。',
        'file'    => ':attribute 字段的文件大小必须大于 :value KB。',
        'numeric' => ':attribute 字段必须大于 :value。',
        'string'  => ':attribute 字段的字符数必须大于 :value。',
    ],
    'gte' => [
        'array'   => ':attribute 字段的元素数量必须大于或等于 :value。',
        'file'    => ':attribute 字段的文件大小必须大于或等于 :value KB。',
        'numeric' => ':attribute 字段必须大于或等于 :value。',
        'string'  => ':attribute 字段的字符数必须大于或等于 :value。',
    ],
    'image'    => ':attribute 字段必须是图片。',
    'in'       => ':attribute 的所选值有误。',
    'in_array' => ':attribute 字段不存在于 :other 中。',
    'integer'  => ':attribute 字段必须是整数。',
    'ip'       => ':attribute 字段必须是有效的 IP 地址。',
    'ipv4'     => ':attribute 字段必须是有效的 IPv4 地址。',
    'ipv6'     => ':attribute 字段必须是有效的 IPv6 地址。',
    'json'     => ':attribute 字段必须是 JSON 字符串。',
    'lt'       => [
        'array'   => ':attribute 字段的元素数量必须小于 :value。',
        'file'    => ':attribute 字段的文件大小必须小于 :value KB。',
        'numeric' => ':attribute 字段必须小于 :value。',
        'string'  => ':attribute 字段的字符数必须小于 :value。',
    ],
    'lte' => [
        'array'   => ':attribute 字段的元素数量必须小于或等于 :value。',
        'file'    => ':attribute 字段的文件大小必须小于或等于 :value KB。',
        'numeric' => ':attribute 字段必须小于或等于 :value。',
        'string'  => ':attribute 字段的字符数必须小于或等于 :value。',
    ],
    'max' => [
        'array'   => ':attribute 字段的元素数量不能超过 :max。',
        'file'    => ':attribute 字段的文件大小不能超过 :max KB。',
        'numeric' => ':attribute 字段不能大于 :max。',
        'string'  => ':attribute 字段的字符数不能超过 :max。',
    ],
    'mimes'     => ':attribute 字段必须是以下类型之一的文件：:values。',
    'mimetypes' => ':attribute 字段必须是以下类型之一的文件：:values。',
    'min'       => [
        'array'   => ':attribute 字段的元素数量不能少于 :min。',
        'file'    => ':attribute 字段的文件大小不能小于 :min KB。',
        'numeric' => ':attribute 字段不能小于 :min。',
        'string'  => ':attribute 字段的字符数不能少于 :min。',
    ],
    'multiple_of'          => ':attribute 字段的值必须是 :value 的倍数',
    'not_in'               => ':attribute 的所选值有误。',
    'not_regex'            => ':attribute 的格式有误。',
    'numeric'              => ':attribute 字段必须是数字。',
    'password'             => '密码错误。',
    'present'              => ':attribute 字段必须存在。',
    'prohibited'           => ':attribute 字段被禁止。',
    'prohibited_if'        => '当 :other 等于 :value 时，:attribute 字段被禁止。',
    'prohibited_unless'    => '如果 :other 不在 :values 中，:attribute 字段被禁止。',
    'regex'                => ':attribute 字段格式有误。',
    'relatable'            => ':attribute 字段不能与此资源关联。',
    'required'             => ':attribute 字段必填。',
    'required_if'          => '当 :other 等于 :value 时，:attribute 字段必填。',
    'required_unless'      => '当 :other 不等于 :values 时，:attribute 字段必填。',
    'required_with'        => '当填写了 :values 时，:attribute 字段必填。',
    'required_with_all'    => '当填写了 :values 时，:attribute 字段必填。',
    'required_without'     => '当未填写 :values 时，:attribute 字段必填。',
    'required_without_all' => '当 :values 均未填写时，:attribute 字段必填。',
    'same'                 => ':attribute 和 :other 字段的值必须一致。',
    'size'                 => [
        'array'   => ':attribute 字段的元素数量必须为 :size。',
        'file'    => ':attribute 字段的文件大小必须为 :size KB。',
        'numeric' => ':attribute 字段必须等于 :size。',
        'string'  => ':attribute 字段的字符数必须为 :size。',
    ],
    'starts_with' => ':attribute 字段必须以下列值之一开头：:values',
    'string'      => ':attribute 字段必须是字符串。',
    'timezone'    => ':attribute 字段必须是有效的时区。',
    'unique'      => ':attribute 字段的值已存在。',
    'uploaded'    => ':attribute 字段上传失败。',
    'url'         => ':attribute 字段的 URL 格式有误。',
    'uuid'        => ':attribute 字段必须是有效的 UUID。',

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
            'in' => '会话标识无效，请重试！',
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
