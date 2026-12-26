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

    'accepted'        => 'Siz :attribute ni qabul qilishingiz kerak.',
    'accepted_if'     => ':other qiymati :value boʻlganda :attribute qabul qilinishi kerak.',
    'active_url'      => ':attribute maydonida notoʻgʻri URL bor.',
    'after'           => ':attribute maydonidagi sana :date dan keyin boʻlishi kerak.',
    'after_or_equal'  => ':attribute maydonidagi sana :date dan keyin yoki unga teng boʻlishi kerak.',
    'alpha'           => ':attribute maydonida faqat harflar boʻlishi mumkin.',
    'alpha_dash'      => ':attribute maydonida faqat harflar, raqamlar, defis va pastki chiziq boʻlishi mumkin.',
    'alpha_num'       => ':attribute maydonida faqat harflar va raqamlar boʻlishi mumkin.',
    'array'           => ':attribute maydoni massiv boʻlishi kerak.',
    'attached'        => ':attribute maydoni allaqachon biriktirilgan.',
    'before'          => ':attribute maydonidagi sana :date dan oldin boʻlishi kerak.',
    'before_or_equal' => ':attribute maydonidagi sana :date dan oldin yoki unga teng boʻlishi kerak.',
    'between'         => [
        'array'   => ':attribute maydonidagi elementlar soni :min va :max oraligʻida boʻlishi kerak.',
        'file'    => ':attribute maydonidagi fayl hajmi :min va :max kilobayt oraligʻida boʻlishi kerak.',
        'numeric' => ':attribute maydoni :min va :max oraligʻida boʻlishi kerak.',
        'string'  => ':attribute maydonidagi belgilar soni :min va :max oraligʻida boʻlishi kerak.',
    ],
    'boolean'          => ':attribute maydoni mantiqiy turdagi qiymatga ega boʻlishi kerak.',
    'confirmed'        => ':attribute maydoni tasdiqlashga mos kelmaydi.',
    'current_password' => 'Parol notoʻgʻri.',
    'date'             => ':attribute maydoni sana emas.',
    'date_equals'      => ':attribute maydoni :date sanasiga teng boʻlishi kerak.',
    'date_format'      => ':attribute maydoni :format formatiga mos kelmaydi.',
    'different'        => ':attribute va :other maydonlari farq qilishi kerak.',
    'digits'           => ':attribute raqamli maydonining uzunligi :digits boʻlishi kerak.',
    'digits_between'   => ':attribute raqamli maydonining uzunligi :min va :max oraligʻida boʻlishi kerak.',
    'dimensions'       => ':attribute maydonidagi rasm oʻlchamlari notoʻgʻri.',
    'distinct'         => ':attribute maydonida takrorlanuvchi qiymat bor.',
    'email'            => ':attribute maydoni haqiqiy elektron manzil boʻlishi kerak.',
    'ends_with'        => ':attribute maydoni quyidagi qiymatlardan biri bilan tugashi kerak: :values',
    'exists'           => ':attribute uchun tanlangan qiymat notoʻgʻri.',
    'file'             => ':attribute maydoni fayl boʻlishi kerak.',
    'filled'           => ':attribute maydonini toʻldirish shart.',
    'gt'               => [
        'array'   => ':attribute maydonidagi elementlar soni :value dan koʻp boʻlishi kerak.',
        'file'    => ':attribute maydonidagi fayl hajmi :value kilobaytdan katta boʻlishi kerak.',
        'numeric' => ':attribute maydoni :value dan katta boʻlishi kerak.',
        'string'  => ':attribute maydonidagi belgilar soni :value dan koʻp boʻlishi kerak.',
    ],
    'gte' => [
        'array'   => ':attribute maydonidagi elementlar soni :value yoki undan koʻp boʻlishi kerak.',
        'file'    => ':attribute maydonidagi fayl hajmi :value kilobayt yoki undan katta boʻlishi kerak.',
        'numeric' => ':attribute maydoni :value yoki undan katta boʻlishi kerak.',
        'string'  => ':attribute maydonidagi belgilar soni :value yoki undan koʻp boʻlishi kerak.',
    ],
    'image'    => ':attribute maydoni rasm boʻlishi kerak.',
    'in'       => ':attribute uchun tanlangan qiymat xato.',
    'in_array' => ':attribute maydoni :other ichida mavjud emas.',
    'integer'  => ':attribute maydoni butun son boʻlishi kerak.',
    'ip'       => ':attribute maydoni haqiqiy IP manzil boʻlishi kerak.',
    'ipv4'     => ':attribute maydoni haqiqiy IPv4 manzil boʻlishi kerak.',
    'ipv6'     => ':attribute maydoni haqiqiy IPv6 manzil boʻlishi kerak.',
    'json'     => ':attribute maydoni JSON satri boʻlishi kerak.',
    'lt'       => [
        'array'   => ':attribute maydonidagi elementlar soni :value dan kam boʻlishi kerak.',
        'file'    => ':attribute maydonidagi fayl hajmi :value kilobaytdan kichik boʻlishi kerak.',
        'numeric' => ':attribute maydoni :value dan kichik boʻlishi kerak.',
        'string'  => ':attribute maydonidagi belgilar soni :value dan kam boʻlishi kerak.',
    ],
    'lte' => [
        'array'   => ':attribute maydonidagi elementlar soni :value yoki undan kam boʻlishi kerak.',
        'file'    => ':attribute maydonidagi fayl hajmi :value kilobayt yoki undan kichik boʻlishi kerak.',
        'numeric' => ':attribute maydoni :value yoki undan kichik boʻlishi kerak.',
        'string'  => ':attribute maydonidagi belgilar soni :value yoki undan kam boʻlishi kerak.',
    ],
    'max' => [
        'array'   => ':attribute maydonidagi elementlar soni :max dan oshmasligi kerak.',
        'file'    => ':attribute maydonidagi fayl hajmi :max kilobaytdan oshmasligi kerak.',
        'numeric' => ':attribute maydoni :max dan katta boʻlmasligi kerak.',
        'string'  => ':attribute maydonidagi belgilar soni :max dan oshmasligi kerak.',
    ],
    'mimes'     => ':attribute maydoni quyidagi turlardan biridagi fayl boʻlishi kerak: :values.',
    'mimetypes' => ':attribute maydoni quyidagi turlardan biridagi fayl boʻlishi kerak: :values.',
    'min'       => [
        'array'   => ':attribute maydonidagi elementlar soni kamida :min boʻlishi kerak.',
        'file'    => ':attribute maydonidagi fayl hajmi kamida :min kilobayt boʻlishi kerak.',
        'numeric' => ':attribute maydoni kamida :min boʻlishi kerak.',
        'string'  => ':attribute maydonidagi belgilar soni kamida :min boʻlishi kerak.',
    ],
    'multiple_of'          => ':attribute maydoni qiymati :value ga karrali boʻlishi kerak',
    'not_in'               => ':attribute uchun tanlangan qiymat xato.',
    'not_regex'            => ':attribute uchun tanlangan format xato.',
    'numeric'              => ':attribute maydoni son boʻlishi kerak.',
    'password'             => 'Parol notoʻgʻri.',
    'present'              => ':attribute maydoni mavjud boʻlishi kerak.',
    'prohibited'           => ':attribute maydoni taqiqlangan.',
    'prohibited_if'        => ':other qiymati :value boʻlganda :attribute maydoni taqiqlangan.',
    'prohibited_unless'    => ':other :values qiymatlari ichida boʻlmasa, :attribute maydoni taqiqlangan.',
    'regex'                => ':attribute maydoni formati xato.',
    'relatable'            => ':attribute maydonini bu resurs bilan bogʻlab boʻlmaydi.',
    'required'             => ':attribute maydonini toʻldirish shart.',
    'required_if'          => ':other qiymati :value boʻlganda :attribute maydonini toʻldirish shart.',
    'required_unless'      => ':other qiymati :values boʻlmaganda :attribute maydonini toʻldirish shart.',
    'required_with'        => ':values koʻrsatilganda :attribute maydonini toʻldirish shart.',
    'required_with_all'    => ':values koʻrsatilganda :attribute maydonini toʻldirish shart.',
    'required_without'     => ':values koʻrsatilmaganda :attribute maydonini toʻldirish shart.',
    'required_without_all' => ':values dan hech biri koʻrsatilmaganda :attribute maydonini toʻldirish shart.',
    'same'                 => ':attribute va :other maydonlari qiymatlari bir xil boʻlishi kerak.',
    'size'                 => [
        'array'   => ':attribute maydonidagi elementlar soni :size ga teng boʻlishi kerak.',
        'file'    => ':attribute maydonidagi fayl hajmi :size kilobaytga teng boʻlishi kerak.',
        'numeric' => ':attribute maydoni :size ga teng boʻlishi kerak.',
        'string'  => ':attribute maydonidagi belgilar soni :size ga teng boʻlishi kerak.',
    ],
    'starts_with' => ':attribute maydoni quyidagi qiymatlardan biri bilan boshlanishi kerak: :values',
    'string'      => ':attribute maydoni satr boʻlishi kerak.',
    'timezone'    => ':attribute maydoni haqiqiy vaqt mintaqasi boʻlishi kerak.',
    'unique'      => ':attribute maydonining bunday qiymati allaqachon mavjud.',
    'uploaded'    => ':attribute maydonini yuklab boʻlmadi.',
    'url'         => ':attribute maydonining URL formati xato.',
    'uuid'        => ':attribute maydoni toʻgʻri UUID boʻlishi kerak.',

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
            'in' => 'Seans identifikatori notoʻgʻri, amalni takrorlang!',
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
