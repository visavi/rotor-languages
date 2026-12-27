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

    'accepted'        => 'يجب قبول :attribute.',
    'accepted_if'     => 'يجب قبول :attribute عندما يكون :other هو :value.',
    'active_url'      => 'الحقل :attribute يحتوي على رابط URL غير صالح.',
    'after'           => 'يجب أن يحتوي الحقل :attribute على تاريخ بعد :date.',
    'after_or_equal'  => 'يجب أن يحتوي الحقل :attribute على تاريخ بعد :date أو مساوٍ له.',
    'alpha'           => 'يمكن أن يحتوي الحقل :attribute على حروف فقط.',
    'alpha_dash'      => 'يمكن أن يحتوي الحقل :attribute على حروف وأرقام وشرطة وشرطة سفلية فقط.',
    'alpha_num'       => 'يمكن أن يحتوي الحقل :attribute على حروف وأرقام فقط.',
    'array'           => 'يجب أن يكون الحقل :attribute مصفوفة.',
    'attached'        => 'الحقل :attribute مرفق بالفعل.',
    'before'          => 'يجب أن يحتوي الحقل :attribute على تاريخ قبل :date.',
    'before_or_equal' => 'يجب أن يحتوي الحقل :attribute على تاريخ قبل :date أو مساوٍ له.',
    'between'         => [
        'array'   => 'يجب أن يكون عدد العناصر في الحقل :attribute بين :min و :max.',
        'file'    => 'يجب أن يكون حجم الملف في الحقل :attribute بين :min و :max كيلوبايت.',
        'numeric' => 'يجب أن يكون الحقل :attribute بين :min و :max.',
        'string'  => 'يجب أن يكون عدد الأحرف في الحقل :attribute بين :min و :max.',
    ],
    'boolean'          => 'يجب أن تكون قيمة الحقل :attribute منطقية.',
    'confirmed'        => 'الحقل :attribute لا يطابق التأكيد.',
    'current_password' => 'كلمة المرور غير صحيحة.',
    'date'             => 'الحقل :attribute ليس تاريخًا.',
    'date_equals'      => 'يجب أن يكون الحقل :attribute تاريخًا مساويًا لـ :date.',
    'date_format'      => 'الحقل :attribute لا يطابق الصيغة :format.',
    'different'        => 'يجب أن يختلف الحقلان :attribute و :other.',
    'digits'           => 'يجب أن يكون عدد أرقام الحقل :attribute هو :digits.',
    'digits_between'   => 'يجب أن يكون عدد أرقام الحقل :attribute بين :min و :max.',
    'dimensions'       => 'أبعاد الصورة في الحقل :attribute غير مسموح بها.',
    'distinct'         => 'الحقل :attribute يحتوي على قيمة مكررة.',
    'email'            => 'يجب أن يكون الحقل :attribute عنوان بريد إلكتروني صالحًا.',
    'ends_with'        => 'يجب أن ينتهي الحقل :attribute بإحدى القيم التالية: :values',
    'exists'           => 'القيمة المحددة للحقل :attribute غير صحيحة.',
    'file'             => 'يجب أن يكون الحقل :attribute ملفًا.',
    'filled'           => 'الحقل :attribute مطلوب.',
    'gt'               => [
        'array'   => 'يجب أن يكون عدد العناصر في الحقل :attribute أكبر من :value.',
        'file'    => 'يجب أن يكون حجم الملف في الحقل :attribute أكبر من :value كيلوبايت.',
        'numeric' => 'يجب أن يكون الحقل :attribute أكبر من :value.',
        'string'  => 'يجب أن يكون عدد الأحرف في الحقل :attribute أكبر من :value.',
    ],
    'gte' => [
        'array'   => 'يجب أن يكون عدد العناصر في الحقل :attribute :value أو أكثر.',
        'file'    => 'يجب أن يكون حجم الملف في الحقل :attribute :value كيلوبايت أو أكثر.',
        'numeric' => 'يجب أن يكون الحقل :attribute :value أو أكثر.',
        'string'  => 'يجب أن يكون عدد الأحرف في الحقل :attribute :value أو أكثر.',
    ],
    'image'    => 'يجب أن يكون الحقل :attribute صورة.',
    'in'       => 'القيمة المحددة للحقل :attribute خاطئة.',
    'in_array' => 'الحقل :attribute غير موجود في :other.',
    'integer'  => 'يجب أن يكون الحقل :attribute عددًا صحيحًا.',
    'ip'       => 'يجب أن يكون الحقل :attribute عنوان IP صالحًا.',
    'ipv4'     => 'يجب أن يكون الحقل :attribute عنوان IPv4 صالحًا.',
    'ipv6'     => 'يجب أن يكون الحقل :attribute عنوان IPv6 صالحًا.',
    'json'     => 'يجب أن يكون الحقل :attribute نص JSON.',
    'lt'       => [
        'array'   => 'يجب أن يكون عدد العناصر في الحقل :attribute أقل من :value.',
        'file'    => 'يجب أن يكون حجم الملف في الحقل :attribute أقل من :value كيلوبايت.',
        'numeric' => 'يجب أن يكون الحقل :attribute أقل من :value.',
        'string'  => 'يجب أن يكون عدد الأحرف في الحقل :attribute أقل من :value.',
    ],
    'lte' => [
        'array'   => 'يجب أن يكون عدد العناصر في الحقل :attribute :value أو أقل.',
        'file'    => 'يجب أن يكون حجم الملف في الحقل :attribute :value كيلوبايت أو أقل.',
        'numeric' => 'يجب أن يكون الحقل :attribute :value أو أقل.',
        'string'  => 'يجب أن يكون عدد الأحرف في الحقل :attribute :value أو أقل.',
    ],
    'max' => [
        'array'   => 'لا يمكن أن يتجاوز عدد العناصر في الحقل :attribute :max.',
        'file'    => 'لا يمكن أن يتجاوز حجم الملف في الحقل :attribute :max كيلوبايت.',
        'numeric' => 'لا يمكن أن يكون الحقل :attribute أكبر من :max.',
        'string'  => 'لا يمكن أن يتجاوز عدد الأحرف في الحقل :attribute :max.',
    ],
    'mimes'     => 'يجب أن يكون الحقل :attribute ملفًا من أحد الأنواع التالية: :values.',
    'mimetypes' => 'يجب أن يكون الحقل :attribute ملفًا من أحد الأنواع التالية: :values.',
    'min'       => [
        'array'   => 'يجب ألا يقل عدد العناصر في الحقل :attribute عن :min.',
        'file'    => 'يجب ألا يقل حجم الملف في الحقل :attribute عن :min كيلوبايت.',
        'numeric' => 'يجب ألا يقل الحقل :attribute عن :min.',
        'string'  => 'يجب ألا يقل عدد الأحرف في الحقل :attribute عن :min.',
    ],
    'multiple_of'          => 'يجب أن تكون قيمة الحقل :attribute من مضاعفات :value',
    'not_in'               => 'القيمة المحددة للحقل :attribute خاطئة.',
    'not_regex'            => 'الصيغة المحددة للحقل :attribute خاطئة.',
    'numeric'              => 'يجب أن يكون الحقل :attribute رقمًا.',
    'password'             => 'كلمة المرور غير صحيحة.',
    'present'              => 'يجب أن يكون الحقل :attribute موجودًا.',
    'prohibited'           => 'الحقل :attribute ممنوع.',
    'prohibited_if'        => 'الحقل :attribute ممنوع عندما يكون :other مساويًا لـ :value.',
    'prohibited_unless'    => 'الحقل :attribute ممنوع ما لم يكن :other ضمن :values.',
    'regex'                => 'صيغة الحقل :attribute خاطئة.',
    'relatable'            => 'لا يمكن ربط الحقل :attribute بهذا المورد.',
    'required'             => 'الحقل :attribute مطلوب.',
    'required_if'          => 'الحقل :attribute مطلوب عندما يكون :other مساويًا لـ :value.',
    'required_unless'      => 'الحقل :attribute مطلوب عندما لا يكون :other مساويًا لـ :values.',
    'required_with'        => 'الحقل :attribute مطلوب عند تحديد :values.',
    'required_with_all'    => 'الحقل :attribute مطلوب عند تحديد :values.',
    'required_without'     => 'الحقل :attribute مطلوب عند عدم تحديد :values.',
    'required_without_all' => 'الحقل :attribute مطلوب عند عدم تحديد أي من :values.',
    'same'                 => 'يجب أن تتطابق قيمتا الحقلين :attribute و :other.',
    'size'                 => [
        'array'   => 'يجب أن يكون عدد العناصر في الحقل :attribute مساويًا لـ :size.',
        'file'    => 'يجب أن يكون حجم الملف في الحقل :attribute مساويًا لـ :size كيلوبايت.',
        'numeric' => 'يجب أن يكون الحقل :attribute مساويًا لـ :size.',
        'string'  => 'يجب أن يكون عدد الأحرف في الحقل :attribute مساويًا لـ :size.',
    ],
    'starts_with' => 'يجب أن يبدأ الحقل :attribute بإحدى القيم التالية: :values',
    'string'      => 'يجب أن يكون الحقل :attribute نصًا.',
    'timezone'    => 'يجب أن يكون الحقل :attribute منطقة زمنية صالحة.',
    'unique'      => 'هذه القيمة للحقل :attribute موجودة بالفعل.',
    'uploaded'    => 'فشل رفع الحقل :attribute.',
    'url'         => 'صيغة رابط URL في الحقل :attribute خاطئة.',
    'uuid'        => 'يجب أن يكون الحقل :attribute معرّف UUID صحيحًا.',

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
            'in' => 'معرّف الجلسة غير صحيح، كرّر الإجراء!',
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
