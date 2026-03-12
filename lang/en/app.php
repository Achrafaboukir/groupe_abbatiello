<?php

return [
    'navigation' => [
        'franchise' => 'Franchise',
    ],

    'resources' => [
        'brand' => [
            'singular' => 'Brand',
            'plural' => 'Brands',
        ],
        'store' => [
            'singular' => 'Store',
            'plural' => 'Stores',
        ],
        'user' => [
            'singular' => 'User',
            'plural' => 'Users',
        ],
        'theme' => [
            'singular' => 'Theme',
            'plural' => 'Themes',
        ],
    ],

    'language' => [
        'english' => 'English',
        'french' => 'French',
        'switch_to_english' => 'Switch to English',
        'switch_to_french' => 'Switch to French',
    ],

    'fields' => [
        'name' => 'Name',
        'tag' => 'Tag',
        'logo' => 'Logo',
        'brand_logo' => 'Brand logo',
        'store_logo' => 'Store logo',
        'favicon' => 'Favicon',
        'sms_phone_number' => 'SMS phone number',
        'email_from_address' => 'From email',
        'email_from_name' => 'From name',
        'theme' => 'Theme',
        'design_config' => 'Design configuration',
        'setting' => 'Setting',
        'value' => 'Value',
        'links' => 'Links',
        'link_name' => 'Link name',
        'url' => 'URL',
        'brand' => 'Brand',
        'store' => 'Store',
        'parent_store' => 'Parent store',
        'slug' => 'Slug',
        'franchise_number' => 'Franchise number',
        'project' => 'Project',
        'project_type' => 'Project type',
        'primary_color' => 'Primary color',
        'secondary_color' => 'Secondary color',
        'background_color' => 'Background color',
        'text_color' => 'Text color',
        'font_family' => 'Font family',
        'address' => 'Address',
        'city' => 'City',
        'state' => 'State',
        'zip_code' => 'ZIP code',
        'phone' => 'Phone',
        'email' => 'Email',
        'start_date' => 'Start date',
        'expected_opening_date' => 'Expected opening date',
        'is_active' => 'Active',
        'first_name' => 'First name',
        'last_name' => 'Last name',
        'password' => 'Password',
        'role' => 'Role',
        'user_code' => 'User code',
        'language' => 'Language',
        'is_work_stoppage' => 'Work stoppage',
        'hired_at' => 'Hired at',
        'terminated_at' => 'Terminated at',
        'termination_reason' => 'Termination reason',
        'work_stoppage_start_date' => 'Work stoppage start date',
        'work_stoppage_end_date' => 'Work stoppage end date',
        'birth_date' => 'Birth date',
        'user' => 'User',
        'created_at' => 'Created',
        'updated_at' => 'Updated',
    ],

    'helpers' => [
        'brand_tag_format' => 'Uppercase short code, e.g. BURGER_KING.',
        'password_edit' => 'Leave blank to keep current password on edit.',
    ],

    'actions' => [
        'add_setting' => 'Add setting',
        'add_link' => 'Add link',
    ],

    'roles' => [
        'admin' => 'Admin',
        'franchise' => 'Franchise',
        'manager' => 'Manager',
        'employe' => 'Employe',
    ],

    'project_types' => [
        'new' => 'New',
        'corporate' => 'Corporate',
        'takeover' => 'Takeover',
        'sale' => 'Sale',
        'unspecified' => 'Unspecified',
    ],

    'widgets' => [
        'franchise_overview' => [
            'heading' => 'Franchise Overview',
            'brands' => 'Brands',
            'stores' => 'Stores',
            'users' => 'Users',
            'total_brands_managed' => 'Total brands managed in the network',
            'active_ratio' => ':count active (:rate%)',
        ],
        'store_project_type' => [
            'heading' => 'Store Projects by Type',
            'description' => 'Distribution of store projects across the franchise network.',
            'stores_dataset' => 'Stores',
        ],
        'recent_users' => [
            'heading' => 'Recent users',
        ],
        'recent_stores' => [
            'heading' => 'Recent stores',
        ],
    ],
];
