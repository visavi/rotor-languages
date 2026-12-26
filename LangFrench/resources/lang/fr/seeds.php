<?php

return [
    'rules' => 'Règles générales pour les utilisateurs du site %SITENAME%',

    'settings' => [
        'language'       => 'fr',
        'currency'       => 'eur',
        'guest_user'     => 'Invité',
        'deleted_user'   => 'Compte supprimé',
        'default_status' => 'Fantôme',
        'description'    => 'Brève description de votre site',
        'logos'          => 'Site propulsé par Rotor',
        'moneyname'      => 'pièce,pièces,pièces',
        'scorename'      => 'point,points,points',
    ],

    'statuses' => [
        'novice'       => 'Débutant',
        'local'        => 'Habitué',
        'advanced'     => 'Avancé',
        'experienced'  => 'Expérimenté',
        'specialist'   => 'Spécialiste',
        'expert'       => 'Expert',
        'master'       => 'Maître',
        'professional' => 'Professionnel',
        'guru'         => 'Gourou',
        'legend'       => 'Légende',
    ],

    'notices' => [
        'register_name' => 'Message privé de bienvenue à l\'inscription',
        'register_text' => '<p>Bienvenue, %username% !</p><p>Vous êtes maintenant membre à part entière du site. Conservez votre identifiant et votre mot de passe en lieu sûr, ils vous serviront à vous connecter.</p><p>Avant de commencer, nous vous recommandons de lire les <a href="/rules">règles du site</a>, cela vous évitera des situations désagréables.</p><p>Nous vous souhaitons un agréable moment.</p><p>Cordialement, l\'administration du site !</p>',

        'down_upload_name' => 'Notification d\'envoi d\'un fichier',
        'down_upload_text' => '<p>Notification d\'envoi d\'un fichier.</p><p>Le nouveau fichier <strong>%page%</strong> doit être approuvé avant sa publication !</p>',

        'down_publish_name' => 'Notification de publication d\'un fichier',
        'down_publish_text' => '<p>Notification de publication d\'un fichier.</p><p>Votre fichier <strong>%page%</strong> a été vérifié et ajouté aux téléchargements</p>',

        'down_unpublish_name' => 'Notification de retrait de la publication',
        'down_unpublish_text' => '<p>Notification de retrait de la publication.</p><p>Votre fichier <strong>%page%</strong> a été retiré des téléchargements</p>',

        'down_change_name' => 'Notification de modification d\'un fichier',
        'down_change_text' => '<p>Notification de modification d\'un fichier.</p><p>Votre fichier <strong>%page%</strong> a été modifié par un modérateur, des corrections supplémentaires de votre part sont peut-être nécessaires !</p>',

        'notify_name' => 'Mention d\'un utilisateur',
        'notify_text' => '<p>L\'utilisateur %login% vous a mentionné sur la page <strong>%page%</strong></p><p>%text%</p>',

        'comment_reply_name' => 'Réponse à un commentaire',
        'comment_reply_text' => '<p>L\'utilisateur %login% a répondu à votre commentaire sur la page <strong>%page%</strong></p><p>%text%</p>',

        'comment_added_name' => 'Nouveau commentaire sur votre publication',
        'comment_added_text' => '<p>L\'utilisateur %login% a commenté votre publication <strong>%page%</strong></p><p>%text%</p>',

        'explain_name' => 'Explication de l\'infraction',
        'explain_text' => '<p>Explication de l\'infraction : %message%</p>',

        'offer_reply_name' => 'Réponse à un problème / une suggestion',
        'offer_reply_text' => '<p>Notification de réponse à votre problème / suggestion</p><p>Une réponse a été apportée à votre problème ou suggestion <strong>%page%</strong></p><p>Texte de la réponse : %text%</p><p>Statut : %status%</p>',

        'article_publish_name' => 'Notification de publication d\'un article',
        'article_publish_text' => '<p>Votre article <strong>%page%</strong> a été publié</p>',

        'article_unpublish_name' => 'Notification de retrait de la publication',
        'article_unpublish_text' => '<p>Votre article <strong>%page%</strong> a été retiré de la publication</p>',
    ],
];
