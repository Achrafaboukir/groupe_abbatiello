<?php

return [
    'navigation' => [
        'franchise' => 'Franchise',
    ],

    'resources' => [
        'brand' => [
            'singular' => 'Marque',
            'plural' => 'Marques',
        ],
        'store' => [
            'singular' => 'Restaurant',
            'plural' => 'Restaurants',
        ],
        'user' => [
            'singular' => 'Utilisateur',
            'plural' => 'Utilisateurs',
        ],
        'theme' => [
            'singular' => 'Thème',
            'plural' => 'Thèmes',
        ],
    ],

    'language' => [
        'english' => 'Anglais',
        'french' => 'Français',
        'switch_to_english' => 'Basculer en anglais',
        'switch_to_french' => 'Basculer en français',
    ],

    'fields' => [
        'name' => 'Nom',
        'tag' => 'Code',
        'logo' => 'Logo',
        'brand_logo' => 'Logo marque',
        'store_logo' => 'Logo restaurant',
        'favicon' => 'Favicon',
        'sms_phone_number' => 'Téléphone SMS',
        'email_from_address' => 'Email expéditeur',
        'email_from_name' => 'Nom expéditeur',
        'theme' => 'Thème',
        'design_config' => 'Configuration design',
        'setting' => 'Paramètre',
        'value' => 'Valeur',
        'links' => 'Liens',
        'link_name' => 'Nom du lien',
        'url' => 'URL',
        'brand' => 'Marque',
        'store' => 'Restaurant',
        'parent_store' => 'Restaurant parent',
        'slug' => 'Slug',
        'franchise_number' => 'Numéro de franchise',
        'project' => 'Projet',
        'project_type' => 'Type de projet',
        'primary_color' => 'Couleur principale',
        'secondary_color' => 'Couleur secondaire',
        'background_color' => 'Couleur de fond',
        'text_color' => 'Couleur du texte',
        'font_family' => 'Famille de police',
        'address' => 'Adresse',
        'city' => 'Ville',
        'state' => 'État / Région',
        'zip_code' => 'Code postal',
        'phone' => 'Téléphone',
        'email' => 'Email',
        'start_date' => 'Date de début',
        'expected_opening_date' => 'Date d\'ouverture prévue',
        'is_active' => 'Actif',
        'first_name' => 'Prénom',
        'last_name' => 'Nom',
        'password' => 'Mot de passe',
        'role' => 'Rôle',
        'user_code' => 'Code utilisateur',
        'language' => 'Langue',
        'is_work_stoppage' => 'Arrêt de travail',
        'hired_at' => 'Date d\'embauche',
        'terminated_at' => 'Date de fin',
        'termination_reason' => 'Motif de fin',
        'work_stoppage_start_date' => 'Début arrêt de travail',
        'work_stoppage_end_date' => 'Fin arrêt de travail',
        'birth_date' => 'Date de naissance',
        'user' => 'Utilisateur',
        'created_at' => 'Créé',
        'updated_at' => 'Mis à jour',
    ],

    'helpers' => [
        'brand_tag_format' => 'Code court en majuscules, ex: BURGER_KING.',
        'password_edit' => 'Laissez vide pour conserver le mot de passe actuel en modification.',
    ],

    'actions' => [
        'add_setting' => 'Ajouter un paramètre',
        'add_link' => 'Ajouter un lien',
    ],

    'roles' => [
        'admin' => 'Admin',
        'franchise' => 'Franchise',
        'manager' => 'Manager',
        'employe' => 'Employé',
    ],

    'project_types' => [
        'new' => 'Nouveau',
        'corporate' => 'Corporate',
        'takeover' => 'Reprise',
        'sale' => 'Vente',
        'unspecified' => 'Non spécifié',
    ],

    'widgets' => [
        'franchise_overview' => [
            'heading' => 'Vue d\'ensemble franchise',
            'brands' => 'Marques',
            'stores' => 'Restaurants',
            'users' => 'Utilisateurs',
            'total_brands_managed' => 'Total des marques gérées dans le réseau',
            'active_ratio' => ':count actifs (:rate%)',
        ],
        'store_project_type' => [
            'heading' => 'Projets de restaurants par type',
            'description' => 'Répartition des projets de restaurants sur le réseau de franchise.',
            'stores_dataset' => 'Restaurants',
        ],
        'recent_users' => [
            'heading' => 'Utilisateurs récents',
        ],
        'recent_stores' => [
            'heading' => 'Restaurants récents',
        ],
    ],
];
