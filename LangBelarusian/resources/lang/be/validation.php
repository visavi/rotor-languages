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

    'accepted'        => 'Вы павінны прыняць :attribute.',
    'accepted_if'     => 'Вы павінны прыняць :attribute, калі :other роўна :value.',
    'active_url'      => 'Поле :attribute змяшчае несапраўдны URL.',
    'after'           => 'У полі :attribute павінна быць дата пазней за :date.',
    'after_or_equal'  => 'У полі :attribute павінна быць дата не раней за :date.',
    'alpha'           => 'Поле :attribute можа змяшчаць толькі літары.',
    'alpha_dash'      => 'Поле :attribute можа змяшчаць толькі літары, лічбы, злучок і ніжняе падкрэсліванне.',
    'alpha_num'       => 'Поле :attribute можа змяшчаць толькі літары і лічбы.',
    'array'           => 'Поле :attribute павінна быць масівам.',
    'attached'        => 'Поле :attribute ужо прымацавана.',
    'before'          => 'У полі :attribute павінна быць дата раней за :date.',
    'before_or_equal' => 'У полі :attribute павінна быць дата не пазней за :date.',
    'between'         => [
        'array'   => 'Колькасць элементаў у полі :attribute павінна быць паміж :min і :max.',
        'file'    => 'Памер файла ў полі :attribute павінен быць паміж :min і :max кілабайт.',
        'numeric' => 'Поле :attribute павінна быць паміж :min і :max.',
        'string'  => 'Колькасць сімвалаў у полі :attribute павінна быць паміж :min і :max.',
    ],
    'boolean'          => 'Поле :attribute павінна мець значэнне лагічнага тыпу.',
    'confirmed'        => 'Поле :attribute не супадае з пацвярджэннем.',
    'current_password' => 'Няправільны пароль.',
    'date'             => 'Поле :attribute не з\'яўляецца датай.',
    'date_equals'      => 'Поле :attribute павінна быць датай, роўнай :date.',
    'date_format'      => 'Поле :attribute не адпавядае фармату :format.',
    'different'        => 'Палі :attribute і :other павінны адрознівацца.',
    'digits'           => 'Даўжыня лічбавага поля :attribute павінна быць :digits.',
    'digits_between'   => 'Даўжыня лічбавага поля :attribute павінна быць паміж :min і :max.',
    'dimensions'       => 'Поле :attribute мае недапушчальныя памеры выявы.',
    'distinct'         => 'Поле :attribute змяшчае значэнне, якое паўтараецца.',
    'email'            => 'Поле :attribute павінна быць сапраўдным электронным адрасам.',
    'ends_with'        => 'Поле :attribute павінна заканчвацца адным з наступных значэнняў: :values',
    'exists'           => 'Выбранае значэнне для :attribute некарэктнае.',
    'file'             => 'Поле :attribute павінна быць файлам.',
    'filled'           => 'Поле :attribute абавязковае для запаўнення.',
    'gt'               => [
        'array'   => 'Колькасць элементаў у полі :attribute павінна быць большай за :value.',
        'file'    => 'Памер файла ў полі :attribute павінен быць большым за :value кілабайт.',
        'numeric' => 'Поле :attribute павінна быць большым за :value.',
        'string'  => 'Колькасць сімвалаў у полі :attribute павінна быць большай за :value.',
    ],
    'gte' => [
        'array'   => 'Колькасць элементаў у полі :attribute павінна быць :value або больш.',
        'file'    => 'Памер файла ў полі :attribute павінен быць :value кілабайт або больш.',
        'numeric' => 'Поле :attribute павінна быць :value або больш.',
        'string'  => 'Колькасць сімвалаў у полі :attribute павінна быць :value або больш.',
    ],
    'image'    => 'Поле :attribute павінна быць выявай.',
    'in'       => 'Выбранае значэнне для :attribute памылковае.',
    'in_array' => 'Поле :attribute не існуе ў :other.',
    'integer'  => 'Поле :attribute павінна быць цэлым лікам.',
    'ip'       => 'Поле :attribute павінна быць сапраўдным IP-адрасам.',
    'ipv4'     => 'Поле :attribute павінна быць сапраўдным IPv4-адрасам.',
    'ipv6'     => 'Поле :attribute павінна быць сапраўдным IPv6-адрасам.',
    'json'     => 'Поле :attribute павінна быць JSON-радком.',
    'lt'       => [
        'array'   => 'Колькасць элементаў у полі :attribute павінна быць меншай за :value.',
        'file'    => 'Памер файла ў полі :attribute павінен быць меншым за :value кілабайт.',
        'numeric' => 'Поле :attribute павінна быць меншым за :value.',
        'string'  => 'Колькасць сімвалаў у полі :attribute павінна быць меншай за :value.',
    ],
    'lte' => [
        'array'   => 'Колькасць элементаў у полі :attribute павінна быць :value або менш.',
        'file'    => 'Памер файла ў полі :attribute павінен быць :value кілабайт або менш.',
        'numeric' => 'Поле :attribute павінна быць :value або менш.',
        'string'  => 'Колькасць сімвалаў у полі :attribute павінна быць :value або менш.',
    ],
    'max' => [
        'array'   => 'Колькасць элементаў у полі :attribute не можа перавышаць :max.',
        'file'    => 'Памер файла ў полі :attribute не можа быць большым за :max кілабайт.',
        'numeric' => 'Поле :attribute не можа быць большым за :max.',
        'string'  => 'Колькасць сімвалаў у полі :attribute не можа перавышаць :max.',
    ],
    'mimes'     => 'Поле :attribute павінна быць файлам аднаго з наступных тыпаў: :values.',
    'mimetypes' => 'Поле :attribute павінна быць файлам аднаго з наступных тыпаў: :values.',
    'min'       => [
        'array'   => 'Колькасць элементаў у полі :attribute павінна быць не меншай за :min.',
        'file'    => 'Памер файла ў полі :attribute павінен быць не меншым за :min кілабайт.',
        'numeric' => 'Поле :attribute павінна быць не меншым за :min.',
        'string'  => 'Колькасць сімвалаў у полі :attribute павінна быць не меншай за :min.',
    ],
    'multiple_of'          => 'Значэнне поля :attribute павінна быць кратным :value',
    'not_in'               => 'Выбранае значэнне для :attribute памылковае.',
    'not_regex'            => 'Выбраны фармат для :attribute памылковы.',
    'numeric'              => 'Поле :attribute павінна быць лікам.',
    'password'             => 'Няправільны пароль.',
    'present'              => 'Поле :attribute павінна прысутнічаць.',
    'prohibited'           => 'Поле :attribute забаронена.',
    'prohibited_if'        => 'Поле :attribute забаронена, калі :other роўна :value.',
    'prohibited_unless'    => 'Поле :attribute забаронена, калі :other не ўваходзіць у :values.',
    'regex'                => 'Поле :attribute мае памылковы фармат.',
    'relatable'            => 'Поле :attribute не можа быць звязана з гэтым рэсурсам.',
    'required'             => 'Поле :attribute абавязковае для запаўнення.',
    'required_if'          => 'Поле :attribute абавязковае для запаўнення, калі :other роўна :value.',
    'required_unless'      => 'Поле :attribute абавязковае для запаўнення, калі :other не роўна :values.',
    'required_with'        => 'Поле :attribute абавязковае для запаўнення, калі :values указана.',
    'required_with_all'    => 'Поле :attribute абавязковае для запаўнення, калі :values указана.',
    'required_without'     => 'Поле :attribute абавязковае для запаўнення, калі :values не ўказана.',
    'required_without_all' => 'Поле :attribute абавязковае для запаўнення, калі ніводнае з :values не ўказана.',
    'same'                 => 'Значэнні палёў :attribute і :other павінны супадаць.',
    'size'                 => [
        'array'   => 'Колькасць элементаў у полі :attribute павінна быць роўнай :size.',
        'file'    => 'Памер файла ў полі :attribute павінен быць роўны :size кілабайт.',
        'numeric' => 'Поле :attribute павінна быць роўным :size.',
        'string'  => 'Колькасць сімвалаў у полі :attribute павінна быць роўнай :size.',
    ],
    'starts_with' => 'Поле :attribute павінна пачынацца з аднаго з наступных значэнняў: :values',
    'string'      => 'Поле :attribute павінна быць радком.',
    'timezone'    => 'Поле :attribute павінна быць сапраўдным гадзінным поясам.',
    'unique'      => 'Такое значэнне поля :attribute ужо існуе.',
    'uploaded'    => 'Загрузка поля :attribute не ўдалася.',
    'url'         => 'Поле :attribute мае памылковы фармат URL.',
    'uuid'        => 'Поле :attribute павінна быць карэктным UUID.',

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
            'in' => 'Няправільны ідэнтыфікатар сесіі, паўтарыце дзеянне!',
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
