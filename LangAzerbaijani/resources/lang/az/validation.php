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

    'accepted'        => ':attribute qəbul edilməlidir.',
    'accepted_if'     => ':other :value olduqda :attribute qəbul edilməlidir.',
    'active_url'      => ':attribute sahəsindəki URL etibarsızdır.',
    'after'           => ':attribute sahəsindəki tarix :date tarixindən sonra olmalıdır.',
    'after_or_equal'  => ':attribute sahəsindəki tarix :date və ya ondan sonra olmalıdır.',
    'alpha'           => ':attribute sahəsində yalnız hərflər ola bilər.',
    'alpha_dash'      => ':attribute sahəsində yalnız hərflər, rəqəmlər, defis və alt xətt ola bilər.',
    'alpha_num'       => ':attribute sahəsində yalnız hərflər və rəqəmlər ola bilər.',
    'array'           => ':attribute sahəsi massiv olmalıdır.',
    'attached'        => ':attribute sahəsi artıq əlavə edilib.',
    'before'          => ':attribute sahəsindəki tarix :date tarixindən əvvəl olmalıdır.',
    'before_or_equal' => ':attribute sahəsindəki tarix :date və ya ondan əvvəl olmalıdır.',
    'between'         => [
        'array'   => ':attribute sahəsindəki elementlərin sayı :min ilə :max arasında olmalıdır.',
        'file'    => ':attribute sahəsindəki faylın ölçüsü :min ilə :max kilobayt arasında olmalıdır.',
        'numeric' => ':attribute sahəsi :min ilə :max arasında olmalıdır.',
        'string'  => ':attribute sahəsindəki simvolların sayı :min ilə :max arasında olmalıdır.',
    ],
    'boolean'          => ':attribute sahəsinin dəyəri məntiqi tipdə olmalıdır.',
    'confirmed'        => ':attribute sahəsi təsdiqlə uyğun gəlmir.',
    'current_password' => 'Şifrə yanlışdır.',
    'date'             => ':attribute sahəsi tarix deyil.',
    'date_equals'      => ':attribute sahəsindəki tarix :date ilə eyni olmalıdır.',
    'date_format'      => ':attribute sahəsi :format formatına uyğun gəlmir.',
    'different'        => ':attribute və :other sahələri fərqli olmalıdır.',
    'digits'           => ':attribute rəqəm sahəsinin uzunluğu :digits olmalıdır.',
    'digits_between'   => ':attribute rəqəm sahəsinin uzunluğu :min ilə :max arasında olmalıdır.',
    'dimensions'       => ':attribute sahəsindəki şəklin ölçüləri yolverilməzdir.',
    'distinct'         => ':attribute sahəsində təkrarlanan dəyər var.',
    'email'            => ':attribute sahəsi etibarlı elektron poçt ünvanı olmalıdır.',
    'ends_with'        => ':attribute sahəsi bu dəyərlərdən biri ilə bitməlidir: :values',
    'exists'           => ':attribute üçün seçilmiş dəyər yanlışdır.',
    'file'             => ':attribute sahəsi fayl olmalıdır.',
    'filled'           => ':attribute sahəsi mütləq doldurulmalıdır.',
    'gt'               => [
        'array'   => ':attribute sahəsindəki elementlərin sayı :value dəyərindən çox olmalıdır.',
        'file'    => ':attribute sahəsindəki faylın ölçüsü :value kilobaytdan çox olmalıdır.',
        'numeric' => ':attribute sahəsi :value dəyərindən böyük olmalıdır.',
        'string'  => ':attribute sahəsindəki simvolların sayı :value dəyərindən çox olmalıdır.',
    ],
    'gte' => [
        'array'   => ':attribute sahəsindəki elementlərin sayı ən azı :value olmalıdır.',
        'file'    => ':attribute sahəsindəki faylın ölçüsü ən azı :value kilobayt olmalıdır.',
        'numeric' => ':attribute sahəsi ən azı :value olmalıdır.',
        'string'  => ':attribute sahəsindəki simvolların sayı ən azı :value olmalıdır.',
    ],
    'image'    => ':attribute sahəsi şəkil olmalıdır.',
    'in'       => ':attribute üçün seçilmiş dəyər səhvdir.',
    'in_array' => ':attribute sahəsi :other daxilində mövcud deyil.',
    'integer'  => ':attribute sahəsi tam ədəd olmalıdır.',
    'ip'       => ':attribute sahəsi etibarlı IP ünvanı olmalıdır.',
    'ipv4'     => ':attribute sahəsi etibarlı IPv4 ünvanı olmalıdır.',
    'ipv6'     => ':attribute sahəsi etibarlı IPv6 ünvanı olmalıdır.',
    'json'     => ':attribute sahəsi JSON sətri olmalıdır.',
    'lt'       => [
        'array'   => ':attribute sahəsindəki elementlərin sayı :value dəyərindən az olmalıdır.',
        'file'    => ':attribute sahəsindəki faylın ölçüsü :value kilobaytdan az olmalıdır.',
        'numeric' => ':attribute sahəsi :value dəyərindən kiçik olmalıdır.',
        'string'  => ':attribute sahəsindəki simvolların sayı :value dəyərindən az olmalıdır.',
    ],
    'lte' => [
        'array'   => ':attribute sahəsindəki elementlərin sayı ən çoxu :value olmalıdır.',
        'file'    => ':attribute sahəsindəki faylın ölçüsü ən çoxu :value kilobayt olmalıdır.',
        'numeric' => ':attribute sahəsi ən çoxu :value olmalıdır.',
        'string'  => ':attribute sahəsindəki simvolların sayı ən çoxu :value olmalıdır.',
    ],
    'max' => [
        'array'   => ':attribute sahəsindəki elementlərin sayı :max dəyərindən çox ola bilməz.',
        'file'    => ':attribute sahəsindəki faylın ölçüsü :max kilobaytdan çox ola bilməz.',
        'numeric' => ':attribute sahəsi :max dəyərindən böyük ola bilməz.',
        'string'  => ':attribute sahəsindəki simvolların sayı :max dəyərindən çox ola bilməz.',
    ],
    'mimes'     => ':attribute sahəsi bu tiplərdən birinə aid fayl olmalıdır: :values.',
    'mimetypes' => ':attribute sahəsi bu tiplərdən birinə aid fayl olmalıdır: :values.',
    'min'       => [
        'array'   => ':attribute sahəsindəki elementlərin sayı :min dəyərindən az olmamalıdır.',
        'file'    => ':attribute sahəsindəki faylın ölçüsü :min kilobaytdan az olmamalıdır.',
        'numeric' => ':attribute sahəsi :min dəyərindən kiçik olmamalıdır.',
        'string'  => ':attribute sahəsindəki simvolların sayı :min dəyərindən az olmamalıdır.',
    ],
    'multiple_of'          => ':attribute sahəsinin dəyəri :value dəyərinə bölünməlidir',
    'not_in'               => ':attribute üçün seçilmiş dəyər səhvdir.',
    'not_regex'            => ':attribute üçün seçilmiş format səhvdir.',
    'numeric'              => ':attribute sahəsi ədəd olmalıdır.',
    'password'             => 'Şifrə yanlışdır.',
    'present'              => ':attribute sahəsi mövcud olmalıdır.',
    'prohibited'           => ':attribute sahəsi qadağandır.',
    'prohibited_if'        => ':other :value olduqda :attribute sahəsi qadağandır.',
    'prohibited_unless'    => ':other :values siyahısında olmadıqda :attribute sahəsi qadağandır.',
    'regex'                => ':attribute sahəsinin formatı səhvdir.',
    'relatable'            => ':attribute sahəsi bu resursla əlaqələndirilə bilməz.',
    'required'             => ':attribute sahəsi mütləq doldurulmalıdır.',
    'required_if'          => ':other :value olduqda :attribute sahəsi mütləq doldurulmalıdır.',
    'required_unless'      => ':other :values olmadıqda :attribute sahəsi mütləq doldurulmalıdır.',
    'required_with'        => ':values göstərildikdə :attribute sahəsi mütləq doldurulmalıdır.',
    'required_with_all'    => ':values göstərildikdə :attribute sahəsi mütləq doldurulmalıdır.',
    'required_without'     => ':values göstərilmədikdə :attribute sahəsi mütləq doldurulmalıdır.',
    'required_without_all' => ':values dəyərlərindən heç biri göstərilmədikdə :attribute sahəsi mütləq doldurulmalıdır.',
    'same'                 => ':attribute və :other sahələrinin dəyərləri eyni olmalıdır.',
    'size'                 => [
        'array'   => ':attribute sahəsindəki elementlərin sayı :size olmalıdır.',
        'file'    => ':attribute sahəsindəki faylın ölçüsü :size kilobayt olmalıdır.',
        'numeric' => ':attribute sahəsi :size olmalıdır.',
        'string'  => ':attribute sahəsindəki simvolların sayı :size olmalıdır.',
    ],
    'starts_with' => ':attribute sahəsi bu dəyərlərdən biri ilə başlamalıdır: :values',
    'string'      => ':attribute sahəsi sətir olmalıdır.',
    'timezone'    => ':attribute sahəsi etibarlı saat qurşağı olmalıdır.',
    'unique'      => ':attribute sahəsinin belə dəyəri artıq mövcuddur.',
    'uploaded'    => ':attribute sahəsini yükləmək mümkün olmadı.',
    'url'         => ':attribute sahəsindəki URL formatı səhvdir.',
    'uuid'        => ':attribute sahəsi düzgün UUID olmalıdır.',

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
            'in' => 'Sessiya identifikatoru yanlışdır, əməliyyatı təkrarlayın!',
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
