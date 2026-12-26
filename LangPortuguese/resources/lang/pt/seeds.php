<?php

return [
    'rules' => 'Regras gerais para os usuários do site %SITENAME%',

    'settings' => [
        'language'       => 'pt',
        'currency'       => 'brl',
        'guest_user'     => 'Visitante',
        'deleted_user'   => 'Conta excluída',
        'default_status' => 'Fantasma',
        'description'    => 'Breve descrição do seu site',
        'logos'          => 'Site feito com Rotor',
        'moneyname'      => 'moeda,moedas,moedas',
        'scorename'      => 'ponto,pontos,pontos',
    ],

    'statuses' => [
        'novice'       => 'Novato',
        'local'        => 'Frequentador',
        'advanced'     => 'Avançado',
        'experienced'  => 'Experiente',
        'specialist'   => 'Especialista',
        'expert'       => 'Perito',
        'master'       => 'Mestre',
        'professional' => 'Profissional',
        'guru'         => 'Guru',
        'legend'       => 'Lenda',
    ],

    'notices' => [
        'register_name' => 'Mensagem privada de boas-vindas no cadastro',
        'register_text' => '<p>Boas-vindas, %username%!</p><p>Agora você é um usuário pleno do site. Guarde seu nome de usuário e sua senha em um lugar seguro, eles serão necessários para entrar.</p><p>Antes de começar, recomendamos a leitura das <a href="/rules">regras do site</a>, isso ajudará a evitar situações desagradáveis.</p><p>Desejamos que você se divirta.</p><p>Atenciosamente, a administração do site!</p>',

        'down_upload_name' => 'Notificação de envio de arquivo',
        'down_upload_text' => '<p>Notificação de envio de arquivo.</p><p>O novo arquivo <strong>%page%</strong> precisa de aprovação para ser publicado!</p>',

        'down_publish_name' => 'Notificação de publicação de arquivo',
        'down_publish_text' => '<p>Notificação de publicação de arquivo.</p><p>Seu arquivo <strong>%page%</strong> foi verificado e adicionado aos downloads</p>',

        'down_unpublish_name' => 'Notificação de cancelamento da publicação',
        'down_unpublish_text' => '<p>Notificação de cancelamento da publicação.</p><p>Seu arquivo <strong>%page%</strong> foi retirado dos downloads</p>',

        'down_change_name' => 'Notificação de alteração de arquivo',
        'down_change_text' => '<p>Notificação de alteração de arquivo.</p><p>Seu arquivo <strong>%page%</strong> foi alterado por um moderador, talvez você precise fazer outras correções!</p>',

        'notify_name' => 'Menção a um usuário',
        'notify_text' => '<p>O usuário %login% mencionou você na página <strong>%page%</strong></p><p>%text%</p>',

        'comment_reply_name' => 'Resposta a um comentário',
        'comment_reply_text' => '<p>O usuário %login% respondeu ao seu comentário na página <strong>%page%</strong></p><p>%text%</p>',

        'comment_added_name' => 'Novo comentário na sua publicação',
        'comment_added_text' => '<p>O usuário %login% comentou a sua publicação <strong>%page%</strong></p><p>%text%</p>',

        'explain_name' => 'Explicação da infração',
        'explain_text' => '<p>Explicação da infração: %message%</p>',

        'offer_reply_name' => 'Resposta a um problema / sugestão',
        'offer_reply_text' => '<p>Notificação de resposta ao seu problema / sugestão</p><p>Seu problema ou sugestão <strong>%page%</strong> recebeu uma resposta</p><p>Texto da resposta: %text%</p><p>Status: %status%</p>',

        'article_publish_name' => 'Notificação de publicação de artigo',
        'article_publish_text' => '<p>Seu artigo <strong>%page%</strong> foi publicado</p>',

        'article_unpublish_name' => 'Notificação de cancelamento da publicação',
        'article_unpublish_text' => '<p>A publicação do seu artigo <strong>%page%</strong> foi cancelada</p>',
    ],
];
