<?php

return [
    'rules' => 'Reglas generales para los usuarios del sitio %SITENAME%',

    'settings' => [
        'language'       => 'es',
        'currency'       => 'eur',
        'guest_user'     => 'Invitado',
        'deleted_user'   => 'Cuenta eliminada',
        'default_status' => 'Fantasma',
        'description'    => 'Breve descripción de tu sitio',
        'logos'          => 'Sitio creado con Rotor',
        'moneyname'      => 'moneda,monedas,monedas',
        'scorename'      => 'punto,puntos,puntos',
    ],

    'statuses' => [
        'novice'       => 'Novato',
        'local'        => 'Habitual',
        'advanced'     => 'Avanzado',
        'experienced'  => 'Experimentado',
        'specialist'   => 'Especialista',
        'expert'       => 'Experto',
        'master'       => 'Maestro',
        'professional' => 'Profesional',
        'guru'         => 'Gurú',
        'legend'       => 'Leyenda',
    ],

    'notices' => [
        'register_name' => 'Saludo privado al registrarse',
        'register_text' => '<p>¡Te damos la bienvenida, %username%!</p><p>Ya eres usuario del sitio. Guarda tu usuario y tu contraseña en un lugar seguro, los necesitarás para entrar.</p><p>Antes de empezar te recomendamos leer las <a href="/rules">reglas del sitio</a>, así evitarás situaciones desagradables.</p><p>¡Que lo pases bien!</p><p>Un saludo, la administración del sitio</p>',

        'down_upload_name' => 'Notificación de archivo subido',
        'down_upload_text' => '<p>Notificación de archivo subido.</p><p>¡El nuevo archivo <strong>%page%</strong> necesita aprobación para publicarse!</p>',

        'down_publish_name' => 'Notificación de publicación de archivo',
        'down_publish_text' => '<p>Notificación de publicación de archivo.</p><p>Tu archivo <strong>%page%</strong> ha sido revisado y añadido a las descargas</p>',

        'down_unpublish_name' => 'Notificación de retirada de publicación',
        'down_unpublish_text' => '<p>Notificación de retirada de publicación.</p><p>Tu archivo <strong>%page%</strong> se ha retirado de las descargas</p>',

        'down_change_name' => 'Notificación de modificación de archivo',
        'down_change_text' => '<p>Notificación de modificación de archivo.</p><p>Un moderador ha modificado tu archivo <strong>%page%</strong>, ¡es posible que debas hacer más correcciones!</p>',

        'notify_name' => 'Mención de un usuario',
        'notify_text' => '<p>El usuario %login% te ha mencionado en la página <strong>%page%</strong></p><p>%text%</p>',

        'comment_reply_name' => 'Respuesta a un comentario',
        'comment_reply_text' => '<p>El usuario %login% ha respondido a tu comentario en la página <strong>%page%</strong></p><p>%text%</p>',

        'comment_added_name' => 'Nuevo comentario en tu entrada',
        'comment_added_text' => '<p>El usuario %login% ha comentado tu entrada <strong>%page%</strong></p><p>%text%</p>',

        'explain_name' => 'Explicación de la infracción',
        'explain_text' => '<p>Explicación de la infracción: %message%</p>',

        'offer_reply_name' => 'Respuesta a un problema / sugerencia',
        'offer_reply_text' => '<p>Notificación de respuesta a tu problema / sugerencia</p><p>Han respondido a tu problema o sugerencia <strong>%page%</strong></p><p>Texto de la respuesta: %text%</p><p>Estado de la entrada: %status%</p>',

        'article_publish_name' => 'Notificación de publicación de artículo',
        'article_publish_text' => '<p>Tu artículo <strong>%page%</strong> se ha publicado</p>',

        'article_unpublish_name' => 'Notificación de retirada de publicación',
        'article_unpublish_text' => '<p>Tu artículo <strong>%page%</strong> se ha retirado de la publicación</p>',
    ],
];
