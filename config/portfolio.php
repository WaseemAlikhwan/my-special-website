<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Locales
    |--------------------------------------------------------------------------
    */

    'supported_locales' => ['ar', 'en'],

    'default_locale' => 'ar',

    'locale_labels' => [
        'ar' => 'العربية',
        'en' => 'English',
    ],

    /*
    |--------------------------------------------------------------------------
    | Link Platforms
    |--------------------------------------------------------------------------
    */

    'link_platforms' => [
        'github' => 'GitHub',
        'linkedin' => 'LinkedIn',
        'instagram' => 'Instagram',
        'facebook' => 'Facebook',
        'telegram' => 'Telegram',
        'whatsapp' => 'WhatsApp',
    ],

    'professional_platforms' => ['github', 'linkedin'],

    'social_platforms' => ['instagram', 'facebook', 'telegram', 'whatsapp'],

    /*
    |--------------------------------------------------------------------------
    | Site Settings Schema
    |--------------------------------------------------------------------------
    */

    'settings_groups' => [
        'profile' => [
            'name' => 'text',
            'role' => 'text',
            'bio' => 'textarea',
        ],
        'hero' => [
            'availability' => 'text',
            'greeting' => 'text',
            'cta_portfolio' => 'text',
            'cta_contact' => 'text',
        ],
        'nav' => [
            'portfolio' => 'text',
            'contact' => 'text',
        ],
        'portfolio' => [
            'title' => 'text',
            'subtitle' => 'textarea',
            'empty' => 'text',
            'view_gallery' => 'text',
            'view_project' => 'text',
            'coming_soon' => 'text',
        ],
        'contact' => [
            'title' => 'text',
            'subtitle' => 'textarea',
            'email_label' => 'text',
            'role_label' => 'text',
            'name_label' => 'text',
            'name_placeholder' => 'text',
            'email_placeholder' => 'text',
            'message_label' => 'text',
            'message_placeholder' => 'text',
            'submit' => 'text',
            'success_message' => 'text',
            'professional_heading' => 'text',
            'social_heading' => 'text',
        ],
        'meta' => [
            'description' => 'textarea',
        ],
        'footer' => [
            'rights' => 'text',
        ],
    ],

];
