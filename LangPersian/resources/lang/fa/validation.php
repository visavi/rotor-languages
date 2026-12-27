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

    'accepted'        => 'باید :attribute را بپذیرید.',
    'accepted_if'     => 'وقتی :other برابر :value است، باید :attribute را بپذیرید.',
    'active_url'      => 'فیلد :attribute نشانی URL نامعتبری دارد.',
    'after'           => 'تاریخ فیلد :attribute باید بعد از :date باشد.',
    'after_or_equal'  => 'تاریخ فیلد :attribute باید :date یا پس از آن باشد.',
    'alpha'           => 'فیلد :attribute فقط می‌تواند حروف داشته باشد.',
    'alpha_dash'      => 'فیلد :attribute فقط می‌تواند حروف، اعداد، خط تیره و زیرخط داشته باشد.',
    'alpha_num'       => 'فیلد :attribute فقط می‌تواند حروف و اعداد داشته باشد.',
    'array'           => 'فیلد :attribute باید آرایه باشد.',
    'attached'        => 'فیلد :attribute قبلاً پیوست شده است.',
    'before'          => 'تاریخ فیلد :attribute باید پیش از :date باشد.',
    'before_or_equal' => 'تاریخ فیلد :attribute باید :date یا پیش از آن باشد.',
    'between'         => [
        'array'   => 'تعداد عناصر فیلد :attribute باید بین :min و :max باشد.',
        'file'    => 'حجم فایل فیلد :attribute باید بین :min و :max کیلوبایت باشد.',
        'numeric' => 'فیلد :attribute باید بین :min و :max باشد.',
        'string'  => 'تعداد نویسه‌های فیلد :attribute باید بین :min و :max باشد.',
    ],
    'boolean'          => 'مقدار فیلد :attribute باید از نوع منطقی باشد.',
    'confirmed'        => 'فیلد :attribute با تأیید آن یکسان نیست.',
    'current_password' => 'رمز عبور نادرست است.',
    'date'             => 'فیلد :attribute تاریخ نیست.',
    'date_equals'      => 'تاریخ فیلد :attribute باید برابر :date باشد.',
    'date_format'      => 'فیلد :attribute با قالب :format مطابقت ندارد.',
    'different'        => 'فیلدهای :attribute و :other باید متفاوت باشند.',
    'digits'           => 'طول فیلد عددی :attribute باید :digits باشد.',
    'digits_between'   => 'طول فیلد عددی :attribute باید بین :min و :max باشد.',
    'dimensions'       => 'ابعاد تصویر فیلد :attribute نامعتبر است.',
    'distinct'         => 'فیلد :attribute مقدار تکراری دارد.',
    'email'            => 'فیلد :attribute باید نشانی ایمیل معتبر باشد.',
    'ends_with'        => 'فیلد :attribute باید با یکی از این مقادیر پایان یابد: :values',
    'exists'           => 'مقدار انتخاب‌شده برای :attribute نادرست است.',
    'file'             => 'فیلد :attribute باید فایل باشد.',
    'filled'           => 'پر کردن فیلد :attribute الزامی است.',
    'gt'               => [
        'array'   => 'تعداد عناصر فیلد :attribute باید بیشتر از :value باشد.',
        'file'    => 'حجم فایل فیلد :attribute باید بیشتر از :value کیلوبایت باشد.',
        'numeric' => 'فیلد :attribute باید بزرگ‌تر از :value باشد.',
        'string'  => 'تعداد نویسه‌های فیلد :attribute باید بیشتر از :value باشد.',
    ],
    'gte' => [
        'array'   => 'تعداد عناصر فیلد :attribute باید :value یا بیشتر باشد.',
        'file'    => 'حجم فایل فیلد :attribute باید :value کیلوبایت یا بیشتر باشد.',
        'numeric' => 'فیلد :attribute باید :value یا بیشتر باشد.',
        'string'  => 'تعداد نویسه‌های فیلد :attribute باید :value یا بیشتر باشد.',
    ],
    'image'    => 'فیلد :attribute باید تصویر باشد.',
    'in'       => 'مقدار انتخاب‌شده برای :attribute اشتباه است.',
    'in_array' => 'فیلد :attribute در :other وجود ندارد.',
    'integer'  => 'فیلد :attribute باید عدد صحیح باشد.',
    'ip'       => 'فیلد :attribute باید نشانی IP معتبر باشد.',
    'ipv4'     => 'فیلد :attribute باید نشانی IPv4 معتبر باشد.',
    'ipv6'     => 'فیلد :attribute باید نشانی IPv6 معتبر باشد.',
    'json'     => 'فیلد :attribute باید رشته JSON باشد.',
    'lt'       => [
        'array'   => 'تعداد عناصر فیلد :attribute باید کمتر از :value باشد.',
        'file'    => 'حجم فایل فیلد :attribute باید کمتر از :value کیلوبایت باشد.',
        'numeric' => 'فیلد :attribute باید کوچک‌تر از :value باشد.',
        'string'  => 'تعداد نویسه‌های فیلد :attribute باید کمتر از :value باشد.',
    ],
    'lte' => [
        'array'   => 'تعداد عناصر فیلد :attribute باید :value یا کمتر باشد.',
        'file'    => 'حجم فایل فیلد :attribute باید :value کیلوبایت یا کمتر باشد.',
        'numeric' => 'فیلد :attribute باید :value یا کمتر باشد.',
        'string'  => 'تعداد نویسه‌های فیلد :attribute باید :value یا کمتر باشد.',
    ],
    'max' => [
        'array'   => 'تعداد عناصر فیلد :attribute نمی‌تواند بیشتر از :max باشد.',
        'file'    => 'حجم فایل فیلد :attribute نمی‌تواند بیشتر از :max کیلوبایت باشد.',
        'numeric' => 'فیلد :attribute نمی‌تواند بزرگ‌تر از :max باشد.',
        'string'  => 'تعداد نویسه‌های فیلد :attribute نمی‌تواند بیشتر از :max باشد.',
    ],
    'mimes'     => 'فیلد :attribute باید فایلی از یکی از این انواع باشد: :values.',
    'mimetypes' => 'فیلد :attribute باید فایلی از یکی از این انواع باشد: :values.',
    'min'       => [
        'array'   => 'تعداد عناصر فیلد :attribute نباید کمتر از :min باشد.',
        'file'    => 'حجم فایل فیلد :attribute نباید کمتر از :min کیلوبایت باشد.',
        'numeric' => 'فیلد :attribute نباید کوچک‌تر از :min باشد.',
        'string'  => 'تعداد نویسه‌های فیلد :attribute نباید کمتر از :min باشد.',
    ],
    'multiple_of'          => 'مقدار فیلد :attribute باید مضرب :value باشد',
    'not_in'               => 'مقدار انتخاب‌شده برای :attribute اشتباه است.',
    'not_regex'            => 'قالب انتخاب‌شده برای :attribute اشتباه است.',
    'numeric'              => 'فیلد :attribute باید عدد باشد.',
    'password'             => 'رمز عبور نادرست است.',
    'present'              => 'فیلد :attribute باید وجود داشته باشد.',
    'prohibited'           => 'فیلد :attribute ممنوع است.',
    'prohibited_if'        => 'وقتی :other برابر :value است، فیلد :attribute ممنوع است.',
    'prohibited_unless'    => 'اگر :other در :values نباشد، فیلد :attribute ممنوع است.',
    'regex'                => 'قالب فیلد :attribute اشتباه است.',
    'relatable'            => 'فیلد :attribute را نمی‌توان به این منبع مرتبط کرد.',
    'required'             => 'پر کردن فیلد :attribute الزامی است.',
    'required_if'          => 'وقتی :other برابر :value است، پر کردن فیلد :attribute الزامی است.',
    'required_unless'      => 'وقتی :other برابر :values نیست، پر کردن فیلد :attribute الزامی است.',
    'required_with'        => 'وقتی :values مشخص شده است، پر کردن فیلد :attribute الزامی است.',
    'required_with_all'    => 'وقتی :values مشخص شده‌اند، پر کردن فیلد :attribute الزامی است.',
    'required_without'     => 'وقتی :values مشخص نشده است، پر کردن فیلد :attribute الزامی است.',
    'required_without_all' => 'وقتی هیچ‌یک از :values مشخص نشده است، پر کردن فیلد :attribute الزامی است.',
    'same'                 => 'مقدار فیلدهای :attribute و :other باید یکسان باشد.',
    'size'                 => [
        'array'   => 'تعداد عناصر فیلد :attribute باید :size باشد.',
        'file'    => 'حجم فایل فیلد :attribute باید :size کیلوبایت باشد.',
        'numeric' => 'فیلد :attribute باید برابر :size باشد.',
        'string'  => 'تعداد نویسه‌های فیلد :attribute باید :size باشد.',
    ],
    'starts_with' => 'فیلد :attribute باید با یکی از این مقادیر شروع شود: :values',
    'string'      => 'فیلد :attribute باید رشته باشد.',
    'timezone'    => 'فیلد :attribute باید منطقه زمانی معتبر باشد.',
    'unique'      => 'این مقدار برای فیلد :attribute از قبل وجود دارد.',
    'uploaded'    => 'بارگذاری فیلد :attribute ممکن نشد.',
    'url'         => 'قالب URL فیلد :attribute اشتباه است.',
    'uuid'        => 'فیلد :attribute باید UUID معتبر باشد.',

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
            'in' => 'شناسه نشست نامعتبر است، دوباره تلاش کنید!',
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
