<?php

/**
 * Default portfolio content — single source for seeding and runtime fallback.
 * Edit here for fresh installs; use the admin dashboard for live changes.
 */
return [

    'email' => env('PORTFOLIO_EMAIL', 'waseem@example.com'),

    'social' => [
        'github' => 'https://github.com/waseemalikhwan',
        'linkedin' => 'https://linkedin.com/in/waseemalikhwan',
        'instagram' => 'https://www.instagram.com/waseemalikhwan/',
        'facebook' => 'https://www.facebook.com/share/18xyo4ZT4o/',
        'telegram' => 'https://t.me/Waseemalikhwan',
        'whatsapp' => 'https://wa.me/qr/HS4EASBQKQWXF1',
    ],

    'profile' => [
        'ar' => [
            'name' => 'وسيم الأخوان',
            'role' => 'مطور Full-Stack',
            'bio' => 'أبني تطبيقات ويب حديثة وسريعة باستخدام Laravel و Vue و Tailwind CSS. شغوف بكتابة كود نظيف وقابل للتطوير.',
        ],
        'en' => [
            'name' => 'Waseem Al-Ikhwan',
            'role' => 'Full-Stack Developer',
            'bio' => 'I build modern, fast web applications with Laravel, Vue, and Tailwind CSS. Passionate about clean, maintainable code.',
        ],
    ],

    'hero' => [
        'ar' => [
            'availability' => 'متاح للعمل الحر والمشاريع',
            'greeting' => 'مرحباً، أنا',
            'cta_portfolio' => 'استعرض أعمالي',
            'cta_contact' => 'تواصل معي',
        ],
        'en' => [
            'availability' => 'Available for freelance & projects',
            'greeting' => 'Hi, I\'m',
            'cta_portfolio' => 'View My Work',
            'cta_contact' => 'Get In Touch',
        ],
    ],

    'nav' => [
        'ar' => [
            'portfolio' => 'الأعمال',
            'contact' => 'تواصل',
        ],
        'en' => [
            'portfolio' => 'Work',
            'contact' => 'Contact',
        ],
    ],

    'portfolio' => [
        'ar' => [
            'title' => 'معرض الأعمال',
            'subtitle' => 'مجموعة من المشاريع التي نفّذتها باستخدام أحدث التقنيات.',
            'empty' => 'لا توجد مشاريع حالياً.',
            'view_gallery' => 'عرض الصور',
            'view_project' => 'معاينة حية',
            'coming_soon' => 'قريباً',
        ],
        'en' => [
            'title' => 'Portfolio',
            'subtitle' => 'A selection of projects built with modern technologies.',
            'empty' => 'No projects yet.',
            'view_gallery' => 'View Gallery',
            'view_project' => 'Live Preview',
            'coming_soon' => 'Coming Soon',
        ],
    ],

    'contact' => [
        'ar' => [
            'title' => 'تواصل معي',
            'subtitle' => 'لديك مشروع أو فكرة؟ أرسل رسالة وسأرد عليك في أقرب وقت.',
            'email_label' => 'البريد الإلكتروني',
            'role_label' => 'التخصص',
            'name_label' => 'الاسم',
            'name_placeholder' => 'اسمك الكامل',
            'email_placeholder' => 'you@example.com',
            'message_label' => 'الرسالة',
            'message_placeholder' => 'صف مشروعك أو استفسارك...',
            'submit' => 'إرسال الرسالة',
            'success_message' => 'تم إرسال رسالتك بنجاح! سأتواصل معك قريباً.',
            'professional_heading' => 'روابط مهنية',
            'social_heading' => 'تواصل عبر',
        ],
        'en' => [
            'title' => 'Get In Touch',
            'subtitle' => 'Have a project or idea? Send a message and I\'ll get back to you soon.',
            'email_label' => 'Email',
            'role_label' => 'Specialization',
            'name_label' => 'Name',
            'name_placeholder' => 'Your full name',
            'email_placeholder' => 'you@example.com',
            'message_label' => 'Message',
            'message_placeholder' => 'Describe your project or inquiry...',
            'submit' => 'Send Message',
            'success_message' => 'Your message was sent successfully! I\'ll get back to you soon.',
            'professional_heading' => 'Professional',
            'social_heading' => 'Social',
        ],
    ],

    'meta' => [
        'ar' => [
            'description' => 'معرض أعمال وسيم الأخوان — مطور ويب متخصص في Laravel',
        ],
        'en' => [
            'description' => 'Waseem Al-Ikhwan portfolio — Laravel web developer',
        ],
    ],

    'footer' => [
        'ar' => [
            'rights' => 'جميع الحقوق محفوظة.',
        ],
        'en' => [
            'rights' => 'All rights reserved.',
        ],
    ],

];
