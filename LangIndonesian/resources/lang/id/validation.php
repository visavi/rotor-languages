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

    'accepted'        => 'Anda harus menyetujui :attribute.',
    'accepted_if'     => ':attribute harus disetujui jika :other bernilai :value.',
    'active_url'      => 'Kolom :attribute berisi URL yang tidak valid.',
    'after'           => 'Kolom :attribute harus berisi tanggal setelah :date.',
    'after_or_equal'  => 'Kolom :attribute harus berisi tanggal setelah atau sama dengan :date.',
    'alpha'           => 'Kolom :attribute hanya boleh berisi huruf.',
    'alpha_dash'      => 'Kolom :attribute hanya boleh berisi huruf, angka, tanda hubung, dan garis bawah.',
    'alpha_num'       => 'Kolom :attribute hanya boleh berisi huruf dan angka.',
    'array'           => 'Kolom :attribute harus berupa array.',
    'attached'        => 'Kolom :attribute sudah dilampirkan.',
    'before'          => 'Kolom :attribute harus berisi tanggal sebelum :date.',
    'before_or_equal' => 'Kolom :attribute harus berisi tanggal sebelum atau sama dengan :date.',
    'between'         => [
        'array'   => 'Jumlah elemen kolom :attribute harus antara :min dan :max.',
        'file'    => 'Ukuran file kolom :attribute harus antara :min dan :max kilobita.',
        'numeric' => 'Kolom :attribute harus antara :min dan :max.',
        'string'  => 'Jumlah karakter kolom :attribute harus antara :min dan :max.',
    ],
    'boolean'          => 'Kolom :attribute harus bernilai logika (ya/tidak).',
    'confirmed'        => 'Kolom :attribute tidak cocok dengan konfirmasi.',
    'current_password' => 'Kata sandi salah.',
    'date'             => 'Kolom :attribute bukan tanggal.',
    'date_equals'      => 'Kolom :attribute harus berupa tanggal yang sama dengan :date.',
    'date_format'      => 'Kolom :attribute tidak sesuai dengan format :format.',
    'different'        => 'Kolom :attribute dan :other harus berbeda.',
    'digits'           => 'Kolom :attribute harus terdiri dari :digits digit.',
    'digits_between'   => 'Kolom :attribute harus terdiri dari :min sampai :max digit.',
    'dimensions'       => 'Kolom :attribute memiliki dimensi gambar yang tidak valid.',
    'distinct'         => 'Kolom :attribute berisi nilai yang berulang.',
    'email'            => 'Kolom :attribute harus berupa alamat email yang valid.',
    'ends_with'        => 'Kolom :attribute harus diakhiri salah satu dari: :values',
    'exists'           => 'Nilai yang dipilih untuk :attribute tidak valid.',
    'file'             => 'Kolom :attribute harus berupa file.',
    'filled'           => 'Kolom :attribute wajib diisi.',
    'gt'               => [
        'array'   => 'Jumlah elemen kolom :attribute harus lebih dari :value.',
        'file'    => 'Ukuran file kolom :attribute harus lebih dari :value kilobita.',
        'numeric' => 'Kolom :attribute harus lebih dari :value.',
        'string'  => 'Jumlah karakter kolom :attribute harus lebih dari :value.',
    ],
    'gte' => [
        'array'   => 'Jumlah elemen kolom :attribute harus :value atau lebih.',
        'file'    => 'Ukuran file kolom :attribute harus :value kilobita atau lebih.',
        'numeric' => 'Kolom :attribute harus :value atau lebih.',
        'string'  => 'Jumlah karakter kolom :attribute harus :value atau lebih.',
    ],
    'image'    => 'Kolom :attribute harus berupa gambar.',
    'in'       => 'Nilai yang dipilih untuk :attribute salah.',
    'in_array' => 'Kolom :attribute tidak ada di :other.',
    'integer'  => 'Kolom :attribute harus berupa bilangan bulat.',
    'ip'       => 'Kolom :attribute harus berupa alamat IP yang valid.',
    'ipv4'     => 'Kolom :attribute harus berupa alamat IPv4 yang valid.',
    'ipv6'     => 'Kolom :attribute harus berupa alamat IPv6 yang valid.',
    'json'     => 'Kolom :attribute harus berupa string JSON.',
    'lt'       => [
        'array'   => 'Jumlah elemen kolom :attribute harus kurang dari :value.',
        'file'    => 'Ukuran file kolom :attribute harus kurang dari :value kilobita.',
        'numeric' => 'Kolom :attribute harus kurang dari :value.',
        'string'  => 'Jumlah karakter kolom :attribute harus kurang dari :value.',
    ],
    'lte' => [
        'array'   => 'Jumlah elemen kolom :attribute harus :value atau kurang.',
        'file'    => 'Ukuran file kolom :attribute harus :value kilobita atau kurang.',
        'numeric' => 'Kolom :attribute harus :value atau kurang.',
        'string'  => 'Jumlah karakter kolom :attribute harus :value atau kurang.',
    ],
    'max' => [
        'array'   => 'Jumlah elemen kolom :attribute tidak boleh lebih dari :max.',
        'file'    => 'Ukuran file kolom :attribute tidak boleh lebih dari :max kilobita.',
        'numeric' => 'Kolom :attribute tidak boleh lebih dari :max.',
        'string'  => 'Jumlah karakter kolom :attribute tidak boleh lebih dari :max.',
    ],
    'mimes'     => 'Kolom :attribute harus berupa file berjenis: :values.',
    'mimetypes' => 'Kolom :attribute harus berupa file berjenis: :values.',
    'min'       => [
        'array'   => 'Jumlah elemen kolom :attribute minimal :min.',
        'file'    => 'Ukuran file kolom :attribute minimal :min kilobita.',
        'numeric' => 'Kolom :attribute minimal :min.',
        'string'  => 'Jumlah karakter kolom :attribute minimal :min.',
    ],
    'multiple_of'          => 'Nilai kolom :attribute harus kelipatan :value',
    'not_in'               => 'Nilai yang dipilih untuk :attribute salah.',
    'not_regex'            => 'Format yang dipilih untuk :attribute salah.',
    'numeric'              => 'Kolom :attribute harus berupa angka.',
    'password'             => 'Kata sandi salah.',
    'present'              => 'Kolom :attribute harus ada.',
    'prohibited'           => 'Kolom :attribute dilarang.',
    'prohibited_if'        => 'Kolom :attribute dilarang jika :other bernilai :value.',
    'prohibited_unless'    => 'Kolom :attribute dilarang kecuali :other termasuk :values.',
    'regex'                => 'Format kolom :attribute salah.',
    'relatable'            => 'Kolom :attribute tidak dapat dikaitkan dengan sumber daya ini.',
    'required'             => 'Kolom :attribute wajib diisi.',
    'required_if'          => 'Kolom :attribute wajib diisi jika :other bernilai :value.',
    'required_unless'      => 'Kolom :attribute wajib diisi kecuali :other bernilai :values.',
    'required_with'        => 'Kolom :attribute wajib diisi jika :values diisi.',
    'required_with_all'    => 'Kolom :attribute wajib diisi jika :values diisi.',
    'required_without'     => 'Kolom :attribute wajib diisi jika :values tidak diisi.',
    'required_without_all' => 'Kolom :attribute wajib diisi jika tidak satu pun dari :values diisi.',
    'same'                 => 'Nilai kolom :attribute dan :other harus sama.',
    'size'                 => [
        'array'   => 'Jumlah elemen kolom :attribute harus sama dengan :size.',
        'file'    => 'Ukuran file kolom :attribute harus sama dengan :size kilobita.',
        'numeric' => 'Kolom :attribute harus sama dengan :size.',
        'string'  => 'Jumlah karakter kolom :attribute harus sama dengan :size.',
    ],
    'starts_with' => 'Kolom :attribute harus diawali salah satu dari: :values',
    'string'      => 'Kolom :attribute harus berupa teks.',
    'timezone'    => 'Kolom :attribute harus berupa zona waktu yang valid.',
    'unique'      => 'Nilai kolom :attribute ini sudah ada.',
    'uploaded'    => 'Gagal mengunggah kolom :attribute.',
    'url'         => 'Format URL kolom :attribute salah.',
    'uuid'        => 'Kolom :attribute harus berupa UUID yang valid.',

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
            'in' => 'ID sesi salah, ulangi tindakan!',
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
