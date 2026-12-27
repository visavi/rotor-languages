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

    'accepted'        => ':attribute кабыл алынышы керек.',
    'accepted_if'     => ':other :value болгондо :attribute кабыл алынышы керек.',
    'active_url'      => ':attribute талаасында жараксыз URL бар.',
    'after'           => ':attribute талаасындагы күн :date күнүнөн кийин болушу керек.',
    'after_or_equal'  => ':attribute талаасындагы күн :date же андан кийин болушу керек.',
    'alpha'           => ':attribute талаасында тамгалар гана болушу мүмкүн.',
    'alpha_dash'      => ':attribute талаасында тамгалар, сандар, дефис жана астынкы сызык гана болушу мүмкүн.',
    'alpha_num'       => ':attribute талаасында тамгалар жана сандар гана болушу мүмкүн.',
    'array'           => ':attribute талаасы массив болушу керек.',
    'attached'        => ':attribute талаасы буга чейин эле тиркелген.',
    'before'          => ':attribute талаасындагы күн :date күнүнөн мурун болушу керек.',
    'before_or_equal' => ':attribute талаасындагы күн :date же андан мурун болушу керек.',
    'between'         => [
        'array'   => ':attribute талаасындагы элементтердин саны :min менен :max ортосунда болушу керек.',
        'file'    => ':attribute талаасындагы файлдын өлчөмү :min менен :max килобайт ортосунда болушу керек.',
        'numeric' => ':attribute талаасы :min менен :max ортосунда болушу керек.',
        'string'  => ':attribute талаасындагы белгилердин саны :min менен :max ортосунда болушу керек.',
    ],
    'boolean'          => ':attribute талаасынын мааниси логикалык түрдө болушу керек.',
    'confirmed'        => ':attribute талаасы ырастоо менен дал келбейт.',
    'current_password' => 'Сырсөз туура эмес.',
    'date'             => ':attribute талаасындагы дата туура эмес.',
    'date_equals'      => ':attribute талаасындагы күн :date күнүнө барабар болушу керек.',
    'date_format'      => ':attribute талаасы :format форматына дал келбейт.',
    'different'        => ':attribute жана :other талаалары айырмаланышы керек.',
    'digits'           => ':attribute сан талаасынын узундугу :digits болушу керек.',
    'digits_between'   => ':attribute сан талаасынын узундугу :min менен :max ортосунда болушу керек.',
    'dimensions'       => ':attribute талаасындагы сүрөттүн өлчөмдөрү жараксыз.',
    'distinct'         => ':attribute талаасында кайталанган маани бар.',
    'email'            => ':attribute талаасы жарактуу электрондук почта дареги болушу керек.',
    'ends_with'        => ':attribute талаасы төмөнкү маанилердин бири менен бүтүшү керек: :values',
    'exists'           => ':attribute үчүн тандалган маани туура эмес.',
    'file'             => ':attribute талаасы файл болушу керек.',
    'filled'           => ':attribute талаасын толтуруу милдеттүү.',
    'gt'               => [
        'array'   => ':attribute талаасындагы элементтердин саны :value санынан көп болушу керек.',
        'file'    => ':attribute талаасындагы файлдын өлчөмү :value килобайттан чоң болушу керек.',
        'numeric' => ':attribute талаасы :value санынан чоң болушу керек.',
        'string'  => ':attribute талаасындагы белгилердин саны :value санынан көп болушу керек.',
    ],
    'gte' => [
        'array'   => ':attribute талаасындагы элементтердин саны :value же андан көп болушу керек.',
        'file'    => ':attribute талаасындагы файлдын өлчөмү :value килобайт же андан чоң болушу керек.',
        'numeric' => ':attribute талаасы :value же андан чоң болушу керек.',
        'string'  => ':attribute талаасындагы белгилердин саны :value же андан көп болушу керек.',
    ],
    'image'    => ':attribute талаасы сүрөт болушу керек.',
    'in'       => ':attribute үчүн тандалган маани туура эмес.',
    'in_array' => ':attribute талаасы :other ичинде жок.',
    'integer'  => ':attribute талаасы бүтүн сан болушу керек.',
    'ip'       => ':attribute талаасы жарактуу IP-дарек болушу керек.',
    'ipv4'     => ':attribute талаасы жарактуу IPv4-дарек болушу керек.',
    'ipv6'     => ':attribute талаасы жарактуу IPv6-дарек болушу керек.',
    'json'     => ':attribute талаасы JSON сабы болушу керек.',
    'lt'       => [
        'array'   => ':attribute талаасындагы элементтердин саны :value санынан аз болушу керек.',
        'file'    => ':attribute талаасындагы файлдын өлчөмү :value килобайттан кичине болушу керек.',
        'numeric' => ':attribute талаасы :value санынан кичине болушу керек.',
        'string'  => ':attribute талаасындагы белгилердин саны :value санынан аз болушу керек.',
    ],
    'lte' => [
        'array'   => ':attribute талаасындагы элементтердин саны :value же андан аз болушу керек.',
        'file'    => ':attribute талаасындагы файлдын өлчөмү :value килобайт же андан кичине болушу керек.',
        'numeric' => ':attribute талаасы :value же андан кичине болушу керек.',
        'string'  => ':attribute талаасындагы белгилердин саны :value же андан аз болушу керек.',
    ],
    'max' => [
        'array'   => ':attribute талаасындагы элементтердин саны :max санынан ашпашы керек.',
        'file'    => ':attribute талаасындагы файлдын өлчөмү :max килобайттан ашпашы керек.',
        'numeric' => ':attribute талаасы :max санынан чоң болбошу керек.',
        'string'  => ':attribute талаасындагы белгилердин саны :max санынан ашпашы керек.',
    ],
    'mimes'     => ':attribute талаасы төмөнкү түрлөрдүн биринин файлы болушу керек: :values.',
    'mimetypes' => ':attribute талаасы төмөнкү түрлөрдүн биринин файлы болушу керек: :values.',
    'min'       => [
        'array'   => ':attribute талаасындагы элементтердин саны :min санынан кем болбошу керек.',
        'file'    => ':attribute талаасындагы файлдын өлчөмү :min килобайттан кем болбошу керек.',
        'numeric' => ':attribute талаасы :min санынан кем болбошу керек.',
        'string'  => ':attribute талаасындагы белгилердин саны :min санынан кем болбошу керек.',
    ],
    'multiple_of'          => ':attribute талаасынын мааниси :value санына бөлүнүшү керек',
    'not_in'               => ':attribute үчүн тандалган маани туура эмес.',
    'not_regex'            => ':attribute үчүн тандалган формат туура эмес.',
    'numeric'              => ':attribute талаасы сан болушу керек.',
    'password'             => 'Сырсөз туура эмес.',
    'present'              => ':attribute талаасы болушу керек.',
    'prohibited'           => ':attribute талаасына тыюу салынган.',
    'prohibited_if'        => ':other :value болгондо :attribute талаасына тыюу салынат.',
    'prohibited_unless'    => ':other :values тизмесинде болбосо, :attribute талаасына тыюу салынат.',
    'regex'                => ':attribute талаасынын форматы туура эмес.',
    'relatable'            => ':attribute талаасын бул ресурс менен байланыштырууга болбойт.',
    'required'             => ':attribute талаасын толтуруу милдеттүү.',
    'required_if'          => ':other :value болгондо :attribute талаасын толтуруу милдеттүү.',
    'required_unless'      => ':other :values болбогондо :attribute талаасын толтуруу милдеттүү.',
    'required_with'        => ':values көрсөтүлгөндө :attribute талаасын толтуруу милдеттүү.',
    'required_with_all'    => ':values көрсөтүлгөндө :attribute талаасын толтуруу милдеттүү.',
    'required_without'     => ':values көрсөтүлбөгөндө :attribute талаасын толтуруу милдеттүү.',
    'required_without_all' => ':values ичинен бири да көрсөтүлбөгөндө :attribute талаасын толтуруу милдеттүү.',
    'same'                 => ':attribute жана :other талааларынын маанилери дал келиши керек.',
    'size'                 => [
        'array'   => ':attribute талаасындагы элементтердин саны :size болушу керек.',
        'file'    => ':attribute талаасындагы файлдын өлчөмү :size килобайт болушу керек.',
        'numeric' => ':attribute талаасы :size болушу керек.',
        'string'  => ':attribute талаасындагы белгилердин саны :size болушу керек.',
    ],
    'starts_with' => ':attribute талаасы төмөнкү маанилердин бири менен башталышы керек: :values',
    'string'      => ':attribute талаасы сап болушу керек.',
    'timezone'    => ':attribute талаасы жарактуу убакыт алкагы болушу керек.',
    'unique'      => ':attribute талаасынын мындай мааниси буга чейин эле бар.',
    'uploaded'    => ':attribute талаасын жүктөө ишке ашкан жок.',
    'url'         => ':attribute талаасындагы URL форматы туура эмес.',
    'uuid'        => ':attribute талаасы туура UUID болушу керек.',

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
            'in' => 'Сессиянын идентификатору туура эмес, аракетти кайталаңыз!',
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
