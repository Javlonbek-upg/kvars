<?php

// MERIT KVARS site settings. Secrets (bot token, admin password hash) live in .env.
return [
    // Canonical domain: used in <link rel="canonical">, hreflang, Open Graph and sitemap.xml.
    'base_url' => rtrim(env('SITE_BASE_URL', 'https://meritkvars.uz'), '/'),
    'langs' => ['ru', 'uz', 'en'],
    'default_lang' => 'ru',

    'phone' => '+998992071001',
    'phone_human' => '+998 99 207 10 01',
    'email' => 'info@meritkvars.uz',
    'telegram' => 'https://t.me/+998992071001',   // TODO: replace with the manager's @username if there is one
    'whatsapp' => 'https://wa.me/998992071001',

    // Leads: always saved to the `leads` table; Telegram and e-mail when configured.
    'lead_email' => env('LEAD_EMAIL', 'info@meritkvars.uz'),
    'telegram_token' => env('TELEGRAM_BOT_TOKEN', ''),     // bot token from @BotFather
    'telegram_chat_id' => env('TELEGRAM_CHAT_ID', ''),     // manager's chat or group id

    // /admin/leads — HTTP Basic. Hash: php artisan admin:hash "password". Empty hash = admin disabled.
    'admin_user' => env('ADMIN_USER', 'admin'),
    'admin_password_hash' => env('ADMIN_PASSWORD_HASH', ''),
];
