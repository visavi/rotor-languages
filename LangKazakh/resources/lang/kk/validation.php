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

    'accepted'        => 'Сіз :attribute қабылдауыңыз керек.',
    'accepted_if'     => ':other мәні :value болғанда, :attribute қабылдануы керек.',
    'active_url'      => ':attribute өрісінде жарамсыз URL бар.',
    'after'           => ':attribute өрісіндегі күн :date күнінен кейін болуы керек.',
    'after_or_equal'  => ':attribute өрісіндегі күн :date күнінен кейін немесе сол күні болуы керек.',
    'alpha'           => ':attribute өрісінде тек әріптер болуы мүмкін.',
    'alpha_dash'      => ':attribute өрісінде тек әріптер, цифрлар, дефис және астын сызу болуы мүмкін.',
    'alpha_num'       => ':attribute өрісінде тек әріптер мен цифрлар болуы мүмкін.',
    'array'           => ':attribute өрісі массив болуы керек.',
    'attached'        => ':attribute өрісі бұрыннан тіркелген.',
    'before'          => ':attribute өрісіндегі күн :date күнінен бұрын болуы керек.',
    'before_or_equal' => ':attribute өрісіндегі күн :date күнінен бұрын немесе сол күні болуы керек.',
    'between'         => [
        'array'   => ':attribute өрісіндегі элементтер саны :min мен :max аралығында болуы керек.',
        'file'    => ':attribute өрісіндегі файл өлшемі :min мен :max килобайт аралығында болуы керек.',
        'numeric' => ':attribute өрісі :min мен :max аралығында болуы керек.',
        'string'  => ':attribute өрісіндегі таңбалар саны :min мен :max аралығында болуы керек.',
    ],
    'boolean'          => ':attribute өрісінің мәні логикалық түрде болуы керек.',
    'confirmed'        => ':attribute өрісі растауға сәйкес келмейді.',
    'current_password' => 'Құпиясөз қате.',
    'date'             => ':attribute өрісі күн емес.',
    'date_equals'      => ':attribute өрісі :date күніне тең болуы керек.',
    'date_format'      => ':attribute өрісі :format пішіміне сәйкес келмейді.',
    'different'        => ':attribute және :other өрістері әртүрлі болуы керек.',
    'digits'           => ':attribute сандық өрісінің ұзындығы :digits болуы керек.',
    'digits_between'   => ':attribute сандық өрісінің ұзындығы :min мен :max аралығында болуы керек.',
    'dimensions'       => ':attribute өрісіндегі сурет өлшемдері жарамсыз.',
    'distinct'         => ':attribute өрісінде қайталанатын мән бар.',
    'email'            => ':attribute өрісі жарамды электрондық мекенжай болуы керек.',
    'ends_with'        => ':attribute өрісі мына мәндердің бірімен аяқталуы керек: :values',
    'exists'           => ':attribute үшін таңдалған мән жарамсыз.',
    'file'             => ':attribute өрісі файл болуы керек.',
    'filled'           => ':attribute өрісін толтыру міндетті.',
    'gt'               => [
        'array'   => ':attribute өрісіндегі элементтер саны :value мәнінен көп болуы керек.',
        'file'    => ':attribute өрісіндегі файл өлшемі :value килобайттан үлкен болуы керек.',
        'numeric' => ':attribute өрісі :value мәнінен үлкен болуы керек.',
        'string'  => ':attribute өрісіндегі таңбалар саны :value мәнінен көп болуы керек.',
    ],
    'gte' => [
        'array'   => ':attribute өрісіндегі элементтер саны :value немесе одан көп болуы керек.',
        'file'    => ':attribute өрісіндегі файл өлшемі :value килобайт немесе одан үлкен болуы керек.',
        'numeric' => ':attribute өрісі :value немесе одан үлкен болуы керек.',
        'string'  => ':attribute өрісіндегі таңбалар саны :value немесе одан көп болуы керек.',
    ],
    'image'    => ':attribute өрісі сурет болуы керек.',
    'in'       => ':attribute үшін таңдалған мән қате.',
    'in_array' => ':attribute өрісі :other ішінде жоқ.',
    'integer'  => ':attribute өрісі бүтін сан болуы керек.',
    'ip'       => ':attribute өрісі жарамды IP мекенжайы болуы керек.',
    'ipv4'     => ':attribute өрісі жарамды IPv4 мекенжайы болуы керек.',
    'ipv6'     => ':attribute өрісі жарамды IPv6 мекенжайы болуы керек.',
    'json'     => ':attribute өрісі JSON жолы болуы керек.',
    'lt'       => [
        'array'   => ':attribute өрісіндегі элементтер саны :value мәнінен аз болуы керек.',
        'file'    => ':attribute өрісіндегі файл өлшемі :value килобайттан кіші болуы керек.',
        'numeric' => ':attribute өрісі :value мәнінен кіші болуы керек.',
        'string'  => ':attribute өрісіндегі таңбалар саны :value мәнінен аз болуы керек.',
    ],
    'lte' => [
        'array'   => ':attribute өрісіндегі элементтер саны :value немесе одан аз болуы керек.',
        'file'    => ':attribute өрісіндегі файл өлшемі :value килобайт немесе одан кіші болуы керек.',
        'numeric' => ':attribute өрісі :value немесе одан кіші болуы керек.',
        'string'  => ':attribute өрісіндегі таңбалар саны :value немесе одан аз болуы керек.',
    ],
    'max' => [
        'array'   => ':attribute өрісіндегі элементтер саны :max мәнінен аспауы керек.',
        'file'    => ':attribute өрісіндегі файл өлшемі :max килобайттан аспауы керек.',
        'numeric' => ':attribute өрісі :max мәнінен үлкен болмауы керек.',
        'string'  => ':attribute өрісіндегі таңбалар саны :max мәнінен аспауы керек.',
    ],
    'mimes'     => ':attribute өрісі мына түрлердің біріндегі файл болуы керек: :values.',
    'mimetypes' => ':attribute өрісі мына түрлердің біріндегі файл болуы керек: :values.',
    'min'       => [
        'array'   => ':attribute өрісіндегі элементтер саны кемінде :min болуы керек.',
        'file'    => ':attribute өрісіндегі файл өлшемі кемінде :min килобайт болуы керек.',
        'numeric' => ':attribute өрісі кемінде :min болуы керек.',
        'string'  => ':attribute өрісіндегі таңбалар саны кемінде :min болуы керек.',
    ],
    'multiple_of'          => ':attribute өрісінің мәні :value мәніне еселі болуы керек',
    'not_in'               => ':attribute үшін таңдалған мән қате.',
    'not_regex'            => ':attribute үшін таңдалған пішім қате.',
    'numeric'              => ':attribute өрісі сан болуы керек.',
    'password'             => 'Құпиясөз қате.',
    'present'              => ':attribute өрісі болуы керек.',
    'prohibited'           => ':attribute өрісіне тыйым салынған.',
    'prohibited_if'        => ':other мәні :value болғанда, :attribute өрісіне тыйым салынған.',
    'prohibited_unless'    => ':other мына мәндердің ішінде болмаса, :attribute өрісіне тыйым салынған: :values.',
    'regex'                => ':attribute өрісінің пішімі қате.',
    'relatable'            => ':attribute өрісін бұл ресурспен байланыстыруға болмайды.',
    'required'             => ':attribute өрісін толтыру міндетті.',
    'required_if'          => ':other мәні :value болғанда, :attribute өрісін толтыру міндетті.',
    'required_unless'      => ':other мәні :values болмағанда, :attribute өрісін толтыру міндетті.',
    'required_with'        => ':values көрсетілгенде, :attribute өрісін толтыру міндетті.',
    'required_with_all'    => ':values көрсетілгенде, :attribute өрісін толтыру міндетті.',
    'required_without'     => ':values көрсетілмегенде, :attribute өрісін толтыру міндетті.',
    'required_without_all' => ':values ішінен ешқайсысы көрсетілмегенде, :attribute өрісін толтыру міндетті.',
    'same'                 => ':attribute және :other өрістерінің мәндері бірдей болуы керек.',
    'size'                 => [
        'array'   => ':attribute өрісіндегі элементтер саны :size мәніне тең болуы керек.',
        'file'    => ':attribute өрісіндегі файл өлшемі :size килобайтқа тең болуы керек.',
        'numeric' => ':attribute өрісі :size мәніне тең болуы керек.',
        'string'  => ':attribute өрісіндегі таңбалар саны :size мәніне тең болуы керек.',
    ],
    'starts_with' => ':attribute өрісі мына мәндердің бірінен басталуы керек: :values',
    'string'      => ':attribute өрісі жол болуы керек.',
    'timezone'    => ':attribute өрісі жарамды уақыт белдеуі болуы керек.',
    'unique'      => ':attribute өрісінің мұндай мәні бұрыннан бар.',
    'uploaded'    => ':attribute өрісін жүктеу мүмкін болмады.',
    'url'         => ':attribute өрісінің URL пішімі қате.',
    'uuid'        => ':attribute өрісі дұрыс UUID болуы керек.',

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
            'in' => 'Сеанс идентификаторы қате, әрекетті қайталаңыз!',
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
